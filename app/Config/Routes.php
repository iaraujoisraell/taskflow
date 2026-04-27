<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ─── Auth (público) ─────────────────────────────────────────
$routes->get('/', 'Auth::login');
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::doLogin');
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::doRegister');
$routes->get('logout', 'Auth::logout');
$routes->get('forgot-password', 'Auth::forgotPassword');
$routes->post('forgot-password', 'Auth::doForgotPassword');
$routes->get('reset-password/(:segment)', 'Auth::resetPassword/$1');
$routes->post('reset-password', 'Auth::doResetPassword');

// ─── App (autenticado) ──────────────────────────────────────
$routes->group('', ['filter' => 'auth'], function($routes) {

    // Dashboard
    $routes->get('dashboard', 'Dashboard::index');

    // Tasks
    $routes->get('tasks', 'Tasks::index');
    $routes->get('tasks/kanban', 'Tasks::kanban');
    $routes->get('tasks/create', 'Tasks::create');
    $routes->post('tasks/create', 'Tasks::store');
    $routes->get('tasks/(:num)', 'Tasks::show/$1');
    $routes->get('tasks/(:num)/edit', 'Tasks::edit/$1');
    $routes->post('tasks/(:num)/edit', 'Tasks::update/$1');
    $routes->post('tasks/(:num)/delete', 'Tasks::delete/$1');
    $routes->post('tasks/(:num)/status', 'Tasks::updateStatus/$1');
    $routes->post('tasks/(:num)/comment', 'Tasks::addComment/$1');
    $routes->post('tasks/reorder', 'Tasks::reorder');

    // Projects
    $routes->get('projects', 'Projects::index');
    $routes->get('projects/create', 'Projects::create');
    $routes->post('projects/create', 'Projects::store');
    $routes->get('projects/(:num)', 'Projects::show/$1');
    $routes->get('projects/(:num)/edit', 'Projects::edit/$1');
    $routes->post('projects/(:num)/edit', 'Projects::update/$1');
    $routes->post('projects/(:num)/delete', 'Projects::delete/$1');
    $routes->post('projects/(:num)/members', 'Projects::addMember/$1');
    $routes->post('projects/(:num)/members/remove', 'Projects::removeMember/$1');

    // Users (admin only)
    $routes->group('users', ['filter' => 'role:admin'], function($routes) {
        $routes->get('/', 'Users::index');
        $routes->get('create', 'Users::create');
        $routes->post('create', 'Users::store');
        $routes->get('(:num)/edit', 'Users::edit/$1');
        $routes->post('(:num)/edit', 'Users::update/$1');
        $routes->post('(:num)/delete', 'Users::delete/$1');
        $routes->post('(:num)/toggle', 'Users::toggle/$1');
    });

    // Profile
    $routes->get('profile', 'Profile::index');
    $routes->post('profile/update', 'Profile::update');
    $routes->post('profile/password', 'Profile::updatePassword');

    // Notifications (AJAX)
    $routes->get('notifications', 'Notifications::index');
    $routes->post('notifications/read/(:num)', 'Notifications::markRead/$1');
    $routes->post('notifications/read-all', 'Notifications::markAllRead');

    // Tags
    $routes->get('tags', 'Tags::index');
    $routes->post('tags/create', 'Tags::store');
    $routes->post('tags/(:num)/delete', 'Tags::delete/$1');

    // API (AJAX endpoints)
    $routes->get('api/tasks', 'Api::tasks');
    $routes->get('api/projects', 'Api::projects');
    $routes->get('api/users', 'Api::users');
    $routes->get('api/stats', 'Api::stats');
});
