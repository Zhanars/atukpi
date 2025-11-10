
<?php declare(strict_types=1);
namespace App\Middlewares;
use App\Core\{Request, Response};

final class AuthMiddleware {
    public function handle(Request $req, Response $res): void {
        if (!isset($_SESSION['user'])){
            $res->redirect('/login');
        }
    }
}
