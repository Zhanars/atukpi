
<?php declare(strict_types=1);

use App\Core\{Router, Request, Response, Env};
use App\Middlewares\{CsrfMiddleware, AuthMiddleware, AdminMiddleware};
use App\Controllers\{SiteController, AuthController, AdminController, TaskController};
use App\Controllers\Api\TaskApiController;

require __DIR__.'/../vendor/autoload.php';

Env::bootstrap(__DIR__.'/..');

session_name(getenv('SESSION_NAME') ?: 'ATUSESSID');
session_start();

$router = new Router(new Request(), new Response());

$router->get('/', [SiteController::class, 'home']);
$router->get('/about', [SiteController::class, 'about']);
$router->get('/contacts', [SiteController::class, 'contacts']);
$router->post('/contacts', [SiteController::class, 'contactsSubmit'], [CsrfMiddleware::class]);

$router->get('/login', [AuthController::class, 'loginForm']);
$router->post('/login', [AuthController::class, 'login'], [CsrfMiddleware::class]);
$router->get('/register', [AuthController::class, 'registerForm']);
$router->post('/register', [AuthController::class, 'register'], [CsrfMiddleware::class]);
$router->post('/logout', [AuthController::class, 'logout'], [CsrfMiddleware::class, AuthMiddleware::class]);

$router->get('/admin', [AdminController::class, 'index'], [AuthMiddleware::class, AdminMiddleware::class]);
$router->get('/admin/kanban', [TaskController::class, 'kanban'], [AuthMiddleware::class]);

$router->get('/api/tasks', [TaskApiController::class, 'index'], [AuthMiddleware::class]);
$router->post('/api/tasks', [TaskApiController::class, 'create'], [CsrfMiddleware::class, AuthMiddleware::class, AdminMiddleware::class]);
$router->patch('/api/tasks/{id}', [TaskApiController::class, 'update'], [CsrfMiddleware::class, AuthMiddleware::class]);
$router->delete('/api/tasks/{id}', [TaskApiController::class, 'delete'], [CsrfMiddleware::class, AuthMiddleware::class, AdminMiddleware::class]);

$router->run();
