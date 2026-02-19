<?php
// public/index.php — Single entry point

declare(strict_types=1);

// ── Bootstrap ────────────────────────────────────────────────────────────────
require_once dirname(__DIR__) . '/config/app.php';

// ── Session setup ─────────────────────────────────────────────────────────────
session_name(env('SESSION_NAME', 'gm_session'));
session_set_cookie_params([
    'lifetime' => (int) env('SESSION_LIFETIME', 7200),
    'path'     => '/',
    'domain'   => '',
    'secure'   => isset($_SERVER['HTTPS']),   // HTTPS only in production
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

// ── Core classes ─────────────────────────────────────────────────────────────
require_once ROOT_PATH . '/core/Lang.php';
require_once ROOT_PATH . '/core/Auth.php';
require_once ROOT_PATH . '/core/Model.php';
require_once ROOT_PATH . '/core/Controller.php';
require_once ROOT_PATH . '/core/Router.php';
require_once ROOT_PATH . '/config/database.php';

// ── Language detection ────────────────────────────────────────────────────────
// Priority: (1) URL param ?lang=xx  (2) session  (3) user preference  (4) default
$lang = $_GET['lang'] ?? $_SESSION['lang'] ?? DEFAULT_LANG;
if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $lang;     // persist across requests
}
Lang::load($lang);

// ── Session timeout ───────────────────────────────────────────────────────────
if (Auth::check()) {
    Auth::checkTimeout();
}

// ── Router ────────────────────────────────────────────────────────────────────
$router = new Router();

// Auth routes
$router->get( 'login',  'AuthController@showLogin');
$router->post('login',  'AuthController@login');
$router->get( 'logout', 'AuthController@logout');

// Teacher routes
$router->get( 'teacher/dashboard',              'TeacherController@dashboard');
$router->get( 'teacher/assignments',            'TeacherController@assignments');
$router->get( 'teacher/assignments/create',     'TeacherController@createAssignment');
$router->post('teacher/assignments/store',      'TeacherController@storeAssignment');
$router->get( 'teacher/assignments/:id/edit',   'TeacherController@editAssignment');
$router->post('teacher/assignments/:id/update', 'TeacherController@updateAssignment');
$router->post('teacher/assignments/:id/delete', 'TeacherController@deleteAssignment');
$router->get( 'teacher/grades',                 'TeacherController@grades');
$router->post('teacher/grades/save',            'TeacherController@saveGrade');
$router->get( 'teacher/reports',                'TeacherController@reports');

// Principal routes
$router->get('principal/dashboard', 'PrincipalController@dashboard');
$router->get('principal/reports',   'PrincipalController@reports');
$router->get('principal/users',     'PrincipalController@users');
$router->get('principal/classes',   'PrincipalController@classes');

// Student routes
$router->get( 'student/dashboard',            'StudentController@dashboard');
$router->get( 'student/grades',               'StudentController@grades');
$router->get( 'student/assignments',          'StudentController@assignments');
$router->post('student/assignments/:id/submit','StudentController@submit');

// Parent routes
$router->get('parent/dashboard',              'ParentController@dashboard');
$router->get('parent/grades',                 'ParentController@grades');
$router->get('parent/grades/:studentId',      'ParentController@gradesForChild');

// Shared profile routes
$router->get( 'profile',        'ProfileController@show');
$router->post('profile/update', 'ProfileController@update');

// Notifications (AJAX)
$router->get( 'notifications',           'NotificationController@index');
$router->post('notifications/:id/read',  'NotificationController@markRead');
$router->post('notifications/read-all',  'NotificationController@markAllRead');

// Default: redirect to login
$router->get('', 'AuthController@showLogin');

$router->dispatch();
