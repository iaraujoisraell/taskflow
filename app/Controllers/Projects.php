<?php

namespace App\Controllers;

use App\Models\ProjectModel;
use App\Models\TaskModel;
use App\Models\UserModel;
use CodeIgniter\Controller;

class Projects extends Controller
{
    protected ProjectModel $projectModel;
    protected TaskModel    $taskModel;
    protected UserModel    $userModel;

    public function __construct()
    {
        $this->projectModel = new ProjectModel();
        $this->taskModel    = new TaskModel();
        $this->userModel    = new UserModel();
        helper(['url', 'form']);
    }

    public function index()
    {
        $userId   = session()->get('user_id');
        $projects = $this->projectModel->getProjectsForUser($userId);

        foreach ($projects as &$p) {
            $p['progress'] = $this->projectModel->getProgress($p['id']);
        }

        return view('projects/index', compact('projects'));
    }

    public function create()
    {
        return view('projects/create');
    }

    public function store()
    {
        $userId = session()->get('user_id');

        $rules = [
            'name'     => 'required|min_length[2]|max_length[150]',
            'status'   => 'required|in_list[active,paused,completed,archived]',
            'priority' => 'required|in_list[low,medium,high,critical]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'name'        => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'color'       => $this->request->getPost('color') ?? '#6366f1',
            'status'      => $this->request->getPost('status'),
            'priority'    => $this->request->getPost('priority'),
            'owner_id'    => $userId,
            'start_date'  => $this->request->getPost('start_date') ?: null,
            'end_date'    => $this->request->getPost('end_date') ?: null,
        ];

        $projectId = $this->projectModel->insert($data);

        // Add owner as manager
        $this->projectModel->addMember($projectId, $userId, 'manager');

        return redirect()->to(base_url('projects/' . $projectId))->with('success', 'Projeto criado!');
    }

    public function show(int $id)
    {
        $userId  = session()->get('user_id');
        $project = $this->projectModel->getProjectWithDetails($id);

        if (!$project) {
            return redirect()->to(base_url('projects'))->with('error', 'Projeto não encontrado.');
        }

        $project['progress'] = $this->projectModel->getProgress($id);

        $tasks = $this->taskModel->getTasksWithDetails(['project_id' => $id]);
        $users = $this->userModel->getActiveUsers();

        $tasksByStatus = [
            'backlog'     => array_filter($tasks, fn($t) => $t['status'] === 'backlog'),
            'todo'        => array_filter($tasks, fn($t) => $t['status'] === 'todo'),
            'in_progress' => array_filter($tasks, fn($t) => $t['status'] === 'in_progress'),
            'review'      => array_filter($tasks, fn($t) => $t['status'] === 'review'),
            'done'        => array_filter($tasks, fn($t) => $t['status'] === 'done'),
        ];

        return view('projects/show', compact('project', 'tasks', 'tasksByStatus', 'users'));
    }

    public function edit(int $id)
    {
        $project = $this->projectModel->find($id);
        return view('projects/edit', compact('project'));
    }

    public function update(int $id)
    {
        $rules = [
            'name'     => 'required|min_length[2]|max_length[150]',
            'status'   => 'required|in_list[active,paused,completed,archived]',
            'priority' => 'required|in_list[low,medium,high,critical]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->projectModel->update($id, [
            'name'        => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'color'       => $this->request->getPost('color'),
            'status'      => $this->request->getPost('status'),
            'priority'    => $this->request->getPost('priority'),
            'start_date'  => $this->request->getPost('start_date') ?: null,
            'end_date'    => $this->request->getPost('end_date') ?: null,
        ]);

        return redirect()->to(base_url('projects/' . $id))->with('success', 'Projeto atualizado!');
    }

    public function delete(int $id)
    {
        $this->projectModel->delete($id);
        return redirect()->to(base_url('projects'))->with('success', 'Projeto excluído!');
    }

    public function addMember(int $id)
    {
        $userId = $this->request->getPost('user_id');
        $role   = $this->request->getPost('role') ?? 'member';

        if ($this->projectModel->isMember($id, $userId)) {
            return redirect()->back()->with('error', 'Usuário já é membro deste projeto.');
        }

        $this->projectModel->addMember($id, $userId, $role);

        return redirect()->back()->with('success', 'Membro adicionado!');
    }

    public function removeMember(int $id)
    {
        $userId = $this->request->getPost('user_id');
        $this->projectModel->removeMember($id, $userId);
        return redirect()->back()->with('success', 'Membro removido!');
    }
}
