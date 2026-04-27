<?php

namespace App\Models;

use CodeIgniter\Model;

class TaskModel extends Model
{
    protected $table      = 'tasks';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'title', 'description', 'project_id', 'parent_id',
        'assigned_to', 'created_by', 'status', 'priority',
        'due_date', 'estimated_hours', 'logged_hours',
        'position', 'completed_at'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getTasksWithDetails(array $filters = [], ?int $userId = null): array
    {
        $builder = $this->db->table('tasks t')
            ->select('t.*, 
                      u.name as assigned_name, u.avatar as assigned_avatar,
                      c.name as creator_name,
                      p.name as project_name, p.color as project_color')
            ->join('users u', 'u.id = t.assigned_to', 'left')
            ->join('users c', 'c.id = t.created_by', 'left')
            ->join('projects p', 'p.id = t.project_id', 'left');

        if (!empty($filters['status'])) {
            $builder->where('t.status', $filters['status']);
        }
        if (!empty($filters['priority'])) {
            $builder->where('t.priority', $filters['priority']);
        }
        if (!empty($filters['project_id'])) {
            $builder->where('t.project_id', $filters['project_id']);
        }
        if (!empty($filters['assigned_to'])) {
            $builder->where('t.assigned_to', $filters['assigned_to']);
        }
        if (!empty($filters['search'])) {
            $builder->groupStart()
                ->like('t.title', $filters['search'])
                ->orLike('t.description', $filters['search'])
                ->groupEnd();
        }
        if (!empty($filters['due_date'])) {
            $builder->where('t.due_date <=', $filters['due_date']);
        }
        if (isset($filters['no_project']) && $filters['no_project']) {
            $builder->where('t.project_id IS NULL');
        }

        if ($userId) {
            $builder->groupStart()
                ->where('t.created_by', $userId)
                ->orWhere('t.assigned_to', $userId)
                ->groupEnd();
        }

        $builder->orderBy('t.priority', 'DESC')
                ->orderBy('t.due_date', 'ASC')
                ->orderBy('t.position', 'ASC');

        return $builder->get()->getResultArray();
    }

    public function getTaskById(int $id): ?array
    {
        return $this->db->table('tasks t')
            ->select('t.*, 
                      u.name as assigned_name, u.avatar as assigned_avatar,
                      c.name as creator_name,
                      p.name as project_name, p.color as project_color, p.id as project_id')
            ->join('users u', 'u.id = t.assigned_to', 'left')
            ->join('users c', 'c.id = t.created_by', 'left')
            ->join('projects p', 'p.id = t.project_id', 'left')
            ->where('t.id', $id)
            ->get()->getRowArray();
    }

    public function getKanbanTasks(?int $userId = null, ?int $projectId = null): array
    {
        $statuses = ['backlog', 'todo', 'in_progress', 'review', 'done'];
        $board = [];

        foreach ($statuses as $status) {
            $builder = $this->db->table('tasks t')
                ->select('t.*, u.name as assigned_name, u.avatar as assigned_avatar, p.name as project_name, p.color as project_color')
                ->join('users u', 'u.id = t.assigned_to', 'left')
                ->join('projects p', 'p.id = t.project_id', 'left')
                ->where('t.status', $status)
                ->where('t.status !=', 'cancelled');

            if ($projectId) {
                $builder->where('t.project_id', $projectId);
            }
            if ($userId) {
                $builder->groupStart()
                    ->where('t.created_by', $userId)
                    ->orWhere('t.assigned_to', $userId)
                    ->groupEnd();
            }

            $builder->orderBy('t.position', 'ASC')->orderBy('t.priority', 'DESC');
            $board[$status] = $builder->get()->getResultArray();
        }

        return $board;
    }

    public function getComments(int $taskId): array
    {
        return $this->db->table('task_comments tc')
            ->select('tc.*, u.name as user_name, u.avatar as user_avatar')
            ->join('users u', 'u.id = tc.user_id')
            ->where('tc.task_id', $taskId)
            ->orderBy('tc.created_at', 'ASC')
            ->get()->getResultArray();
    }

    public function addComment(int $taskId, ?int $userId, string $comment): int
    {
        $this->db->table('task_comments')->insert([
            'task_id'    => $taskId,
            'user_id'    => $userId,
            'comment'    => $comment,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
        return $this->db->insertID();
    }

    public function getSubtasks(int $parentId): array
    {
        return $this->where('parent_id', $parentId)
                    ->where('status !=', 'cancelled')
                    ->orderBy('position', 'ASC')
                    ->findAll();
    }

    public function getDashboardStats(?int $userId = null): array
    {
        $base = $this->db->table('tasks');

        $total      = (clone $base)->countAllResults(false);
        $done       = (clone $base)->where('status', 'done')->countAllResults(false);
        $in_progress = (clone $base)->where('status', 'in_progress')->countAllResults(false);
        $overdue    = (clone $base)->where('due_date <', date('Y-m-d'))->whereNotIn('status', ['done','cancelled'])->countAllResults(false);

        return compact('total', 'done', 'in_progress', 'overdue');
    }

    public function getRecentActivity(int $limit = 10): array
    {
        return $this->db->table('activity_log al')
            ->select('al.*, u.name as user_name, u.avatar as user_avatar')
            ->join('users u', 'u.id = al.user_id')
            ->orderBy('al.created_at', 'DESC')
            ->limit($limit)
            ->get()->getResultArray();
    }

    public function logActivity(?int $userId, string $entityType, ?int $entityId, string $action, ?string $description = null, $old = null, $new = null): void
    {
        $this->db->table('activity_log')->insert([
            'user_id'     => $userId,
            'entity_type' => $entityType,
            'entity_id'   => $entityId,
            'action'      => $action,
            'description' => $description,
            'old_value'   => $old ? json_encode($old) : null,
            'new_value'   => $new ? json_encode($new) : null,
            'created_at'  => date('Y-m-d H:i:s'),
        ]);
    }
}
