<?php
require __DIR__.'/config.php';
require __DIR__.'/app/helpers.php';
verify_csrf();

$page = $_GET['page'] ?? (current_user() ? 'dashboard' : 'login');
$public = ['login', 'ppdb'];
if (!in_array($page, $public, true)) require_login();

if ($page === 'login' && current_user()) { header('Location: '.url('dashboard')); exit; }

$routes = [
    'login' => 'auth.php',
    'logout' => 'auth.php',
    'dashboard' => 'dashboard.php',
    'students' => 'students.php',
    'teachers' => 'teachers.php',
    'classes' => 'classes.php',
    'majors' => 'majors.php',
    'attendance' => 'attendance.php',
    'grades' => 'grades.php',
    'internships' => 'internships.php',
    'payments' => 'payments.php',
    'library' => 'library.php',
    'ppdb' => 'ppdb.php',
    'event-hfc' => 'event-hfc.php',
    'elearning' => 'elearning.php',
    'reports' => 'reports.php',
    'users' => 'users.php',
    'profile' => 'profile.php'
];

if (!isset($routes[$page])) { http_response_code(404); $page='dashboard'; }
require __DIR__.'/app/'.$routes[$page];


