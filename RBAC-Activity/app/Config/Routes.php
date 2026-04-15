<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// --- PUBLIC ROUTES ---
// Redirect the root URL to the login page
$routes->get('/', 'AuthController::index');
$routes->get('login', 'AuthController::index');
$routes->post('auth/auth', 'AuthController::auth');
$routes->get('logout', 'AuthController::logout');
$routes->get('unauthorized', 'AuthController::unauthorized');

// --- STUDENT ROUTES ---
$routes->group('', ['filter' => 'auth', 'student'], function ($routes) {
    $routes->get('student/dashboard', 'StudentController::dashboard');
    $routes->get('profile', 'ProfileController::show');
    $routes->get('profile/edit', 'ProfileController::edit');
});

// --- TEACHER ROUTES ---
$routes->group('', ['filter' => ['auth', 'teacher']], function ($routes) {
    $routes->get('dashboard', 'Dashboard::index', ['filter' => ['auth', 'teacher']]);
    $routes->get('students', 'StudentManagementController::index');
    $routes->get('students/show/(:num)', 'StudentManagementController::show/$1');
});

// --- ADMIN ROUTES ---
$routes->group('admin', ['filter' => ['auth', 'admin']], function ($routes) {
    $routes->get('roles', 'Admin\RoleController::index');
    $routes->get('users', 'Admin\UserAdminController::index');
    $routes->post('users/update', 'Admin\UserAdminController::updateRole');
});