<?php

namespace App\Controllers;

use App\Models\TaskModel;
use App\Models\ProjectModel;
use CodeIgniter\Controller;

class Dashboard extends Controller
{
    protected TaskModel    $taskModel;
    protected ProjectModel $projectModel;

    public function __construct()
    {
        $this->taskModel    = new TaskModel();
        $this->projectModel = new ProjectModel();
        helper(['url', 'form']);
    }

    public function index()
    {
        $userId = session()->get('user_id');
        $role   = session()->get('user_role');

        // Stats
        $stats = $this->taskModel->getDashboardStats($userId);

        // My tasks due soon
        $myTasks = $this->taskModel->getTasksWithDetails([
            'assigned_to' => $userId,
        ]);

        // Filter overdue and due soon
        $overdueTasks = array_filter($myTasks, fn($t) =>
            $t['due_date'] && $t['due_date'] < date('Y-m-d') && !in_array($t['status'], ['done','cancelled'])
        );

        $dueSoonTasks = array_filter($myTasks, fn($t) =>
            $t['due_date'] &&
            $t['due_date'] >= date('Y-m-d') &&
            $t['due_date'] <= date('Y-m-d', strtotime('+7 days')) &&
            !in_array($t['status'], ['done','cancelled'])
        );

        // In progress tasks
        $inProgressTasks = $this->taskModel->getTasksWithDetails([
            'status'      => 'in_progress',
            'assigned_to' => $userId,
        ]);

        // Recent activity
        $activity = $this->taskModel->getRecentActivity(8);

        // Projects
        $projects = $this->projectModel->getProjectsForUser($userId);
        $projects = array_slice($projects, 0, 4);

        // Task counts by status
        $tasksByStatus = [
            'backlog'     => count(array_filter($myTasks, fn($t) => $t['status'] === 'backlog')),
            'todo'        => count(array_filter($myTasks, fn($t) => $t['status'] === 'todo')),
            'in_progress' => count(array_filter($myTasks, fn($t) => $t['status'] === 'in_progress')),
            'review'      => count(array_filter($myTasks, fn($t) => $t['status'] === 'review')),
            'done'        => count(array_filter($myTasks, fn($t) => $t['status'] === 'done')),
        ];

        return view('dashboard/index', compact(
            'stats', 'overdueTasks', 'dueSoonTasks',
            'inProgressTasks', 'activity', 'projects', 'tasksByStatus'
        ));
    }
}
