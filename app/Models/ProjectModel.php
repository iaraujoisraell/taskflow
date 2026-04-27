<?php

namespace App\Models;

use CodeIgniter\Model;

class ProjectModel extends Model
{
    protected $table      = 'projects';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'name', 'description', 'color', 'status',
        'priority', 'owner_id', 'start_date', 'end_date'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getProjectsForUser(int $userId, string $role = null): array
    {
        $builder = $this->db->table('projects p')
            ->select('p.*, u.name as owner_name,
                     (SELECT COUNT(*) FROM tasks t WHERE t.project_id = p.id AND t.status != "cancelled") as task_count,
                     (SELECT COUNT(*) FROM tasks t WHERE t.project_id = p.id AND t.status = "done") as done_count,
                     (SELECT COUNT(*) FROM project_members pm2 WHERE pm2.project_id = p.id) as member_count')
            ->join('users u', 'u.id = p.owner_id')
            ->join('project_members pm', 'pm.project_id = p.id AND pm.user_id = ' . $userId, 'left')
            ->groupStart()
                ->where('p.owner_id', $userId)
                ->orWhere('pm.user_id', $userId)
            ->groupEnd()
            ->orderBy('p.created_at', 'DESC');

        if ($role) {
            $builder->where('pm.role', $role);
        }

        return $builder->get()->getResultArray();
    }

    public function getProjectWithDetails(int $id): ?array
    {
        $project = $this->db->table('projects p')
            ->select('p.*, u.name as owner_name, u.email as owner_email,
                     (SELECT COUNT(*) FROM tasks t WHERE t.project_id = p.id AND t.status != "cancelled") as task_count,
                     (SELECT COUNT(*) FROM tasks t WHERE t.project_id = p.id AND t.status = "done") as done_count')
            ->join('users u', 'u.id = p.owner_id')
            ->where('p.id', $id)
            ->get()->getRowArray();

        if ($project) {
            $project['members'] = $this->getMembers($id);
        }

        return $project;
    }

    public function getMembers(int $projectId): array
    {
        return $this->db->table('project_members pm')
            ->select('pm.*, u.name, u.email, u.avatar, u.role as user_role')
            ->join('users u', 'u.id = pm.user_id')
            ->where('pm.project_id', $projectId)
            ->get()->getResultArray();
    }

    public function addMember(int $projectId, ?int $userId, string $role = 'member'): bool
    {
        try {
            $this->db->table('project_members')->insert([
                'project_id' => $projectId,
                'user_id'    => $userId,
                'role'       => $role,
                'joined_at'  => date('Y-m-d H:i:s'),
            ]);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    public function removeMember(int $projectId, ?int $userId): bool
    {
        return $this->db->table('project_members')
            ->where('project_id', $projectId)
            ->where('user_id', $userId)
            ->delete();
    }

    public function isMember(int $projectId, ?int $userId): bool
    {
        $count = $this->db->table('project_members')
            ->where('project_id', $projectId)
            ->where('user_id', $userId)
            ->countAllResults();
        return $count > 0;
    }

    public function getProgress(int $projectId): int
    {
        $total = $this->db->table('tasks')->where('project_id', $projectId)->where('status !=', 'cancelled')->countAllResults();
        if ($total === 0) return 0;
        $done  = $this->db->table('tasks')->where('project_id', $projectId)->where('status', 'done')->countAllResults();
        return (int) round(($done / $total) * 100);
    }
}
