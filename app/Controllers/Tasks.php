<?php

namespace App\Controllers;

use App\Models\TaskModel;
use App\Models\ProjectModel;
use App\Models\UserModel;
use CodeIgniter\Controller;

class Tasks extends Controller
{
    protected TaskModel    $taskModel;
    protected ProjectModel $projectModel;
    protected UserModel    $userModel;

    public function __construct()
    {
        $this->taskModel    = new TaskModel();
        $this->projectModel = new ProjectModel();
        $this->userModel    = new UserModel();
        helper(['url', 'form']);
    }

    public function index()
    {
        $userId  = session()->get('user_id');
        $role    = session()->get('user_role');
        $filters = $this->request->getGet();

        // Admin sees all; others see only their tasks
        $uid = in_array($role, ['admin','manager']) ? null : $userId;

        $tasks    = $this->taskModel->getTasksWithDetails($filters, $uid);
        $projects = $this->projectModel->getProjectsForUser($userId);
        $users    = $this->userModel->getActiveUsers();

        return view('tasks/index', compact('tasks', 'projects', 'users', 'filters'));
    }

    public function kanban()
    {
        $userId    = session()->get('user_id');
        $role      = session()->get('user_role');
        $projectId = $this->request->getGet('project_id');
        $uid       = in_array($role, ['admin','manager']) ? null : $userId;

        $board    = $this->taskModel->getKanbanTasks($uid, $projectId);
        $projects = $this->projectModel->getProjectsForUser($userId);

        return view('tasks/kanban', compact('board', 'projects', 'projectId'));
    }

    public function create()
    {
        $userId   = session()->get('user_id');
        $projects = $this->projectModel->getProjectsForUser($userId);
        $users    = $this->userModel->getActiveUsers();
        $tags     = $this->db()->table('tags')->orderBy('name')->get()->getResultArray();

        return view('tasks/create', compact('projects', 'users', 'tags'));
    }

    public function store()
    {
        $userId = session()->get('user_id');

        $rules = [
            'title'    => 'required|min_length[3]|max_length[255]',
            'status'   => 'required|in_list[backlog,todo,in_progress,review,done,cancelled]',
            'priority' => 'required|in_list[low,medium,high,critical]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'title'            => $this->request->getPost('title'),
            'description'      => $this->request->getPost('description'),
            'project_id'       => $this->request->getPost('project_id') ?: null,
            'assigned_to'      => $this->request->getPost('assigned_to') ?: null,
            'created_by'       => $userId,
            'status'           => $this->request->getPost('status'),
            'priority'         => $this->request->getPost('priority'),
            'due_date'         => $this->request->getPost('due_date') ?: null,
            'estimated_hours'  => $this->request->getPost('estimated_hours') ?: null,
        ];

        $taskId = $this->taskModel->insert($data);

        // Tags
        $tagIds = $this->request->getPost('tags');
        if ($tagIds) {
            foreach ($tagIds as $tagId) {
                $this->db()->table('task_tags')->insert(['task_id' => $taskId, 'tag_id' => $tagId]);
            }
        }

        $this->taskModel->logActivity($userId, 'task', $taskId, 'created', "Tarefa '{$data['title']}' criada");

        return redirect()->to(base_url('tasks/' . $taskId))->with('success', 'Tarefa criada com sucesso!');
    }

    public function show(int $id)
    {
        $task = $this->taskModel->getTaskById($id);

        if (!$task) {
            return redirect()->to(base_url('tasks'))->with('error', 'Tarefa não encontrada.');
        }

        $comments  = $this->taskModel->getComments($id);
        $subtasks  = $this->taskModel->getSubtasks($id);
        $users     = $this->userModel->getActiveUsers();
        $projects  = $this->projectModel->getProjectsForUser(session()->get('user_id'));
        $tags      = $this->db()->table('tags')->orderBy('name')->get()->getResultArray();
        $taskTags  = $this->db()->table('task_tags')->where('task_id', $id)->get()->getResultArray();
        $taskTagIds = array_column($taskTags, 'tag_id');

        return view('tasks/show', compact('task', 'comments', 'subtasks', 'users', 'projects', 'tags', 'taskTagIds'));
    }

    public function edit(int $id)
    {
        $task     = $this->taskModel->find($id);
        $userId   = session()->get('user_id');
        $projects = $this->projectModel->getProjectsForUser($userId);
        $users    = $this->userModel->getActiveUsers();
        $tags     = $this->db()->table('tags')->orderBy('name')->get()->getResultArray();
        $taskTags = $this->db()->table('task_tags')->where('task_id', $id)->get()->getResultArray();
        $taskTagIds = array_column($taskTags, 'tag_id');

        return view('tasks/edit', compact('task', 'projects', 'users', 'tags', 'taskTagIds'));
    }

    public function update(int $id)
    {
        $userId  = session()->get('user_id');
        $oldTask = $this->taskModel->find($id);

        $rules = [
            'title'    => 'required|min_length[3]|max_length[255]',
            'status'   => 'required|in_list[backlog,todo,in_progress,review,done,cancelled]',
            'priority' => 'required|in_list[low,medium,high,critical]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'title'           => $this->request->getPost('title'),
            'description'     => $this->request->getPost('description'),
            'project_id'      => $this->request->getPost('project_id') ?: null,
            'assigned_to'     => $this->request->getPost('assigned_to') ?: null,
            'status'          => $this->request->getPost('status'),
            'priority'        => $this->request->getPost('priority'),
            'due_date'        => $this->request->getPost('due_date') ?: null,
            'estimated_hours' => $this->request->getPost('estimated_hours') ?: null,
        ];

        if ($data['status'] === 'done' && $oldTask['status'] !== 'done') {
            $data['completed_at'] = date('Y-m-d H:i:s');
        }

        $this->taskModel->update($id, $data);

        // Update tags
        $this->db()->table('task_tags')->where('task_id', $id)->delete();
        $tagIds = $this->request->getPost('tags');
        if ($tagIds) {
            foreach ($tagIds as $tagId) {
                $this->db()->table('task_tags')->insert(['task_id' => $id, 'tag_id' => $tagId]);
            }
        }

        $this->taskModel->logActivity($userId, 'task', $id, 'updated', "Tarefa '{$data['title']}' atualizada", $oldTask, $data);

        return redirect()->to(base_url('tasks/' . $id))->with('success', 'Tarefa atualizada!');
    }

    public function delete(int $id)
    {
        $task   = $this->taskModel->find($id);
        $userId = session()->get('user_id');

        if (!$task) {
            return redirect()->to(base_url('tasks'))->with('error', 'Tarefa não encontrada.');
        }

        $this->taskModel->delete($id);
        $this->taskModel->logActivity($userId, 'task', $id, 'deleted', "Tarefa '{$task['title']}' excluída");

        return redirect()->to(base_url('tasks'))->with('success', 'Tarefa excluída!');
    }

    public function updateStatus(int $id)
    {
        $status = $this->request->getPost('status');
        $userId = session()->get('user_id');
        $task   = $this->taskModel->find($id);

        $update = ['status' => $status];
        if ($status === 'done') {
            $update['completed_at'] = date('Y-m-d H:i:s');
        }

        $this->taskModel->update($id, $update);
        $this->taskModel->logActivity($userId, 'task', $id, 'status_changed', "Status alterado para '{$status}'", $task['status'], $status);

        if ($this->request->isAJAX()) {
            return $this->response->setJSON(['success' => true]);
        }

        return redirect()->back()->with('success', 'Status atualizado!');
    }

    public function addComment(int $id)
    {
        $userId  = session()->get('user_id');
        $comment = $this->request->getPost('comment');

        if (!$comment) {
            return redirect()->back()->with('error', 'Comentário não pode ser vazio.');
        }

        $commentId = $this->taskModel->addComment($id, $userId, $comment);
        $this->taskModel->logActivity($userId, 'comment', $commentId, 'created', 'Comentário adicionado');

        return redirect()->back()->with('success', 'Comentário adicionado!');
    }

    public function reorder()
    {
        $items = $this->request->getJSON(true);
        foreach ($items as $item) {
            $this->taskModel->update($item['id'], [
                'status'   => $item['status'],
                'position' => $item['position'],
            ]);
        }
        return $this->response->setJSON(['success' => true]);
    }

    private function db()
    {
        return \Config\Database::connect();
    }
}
