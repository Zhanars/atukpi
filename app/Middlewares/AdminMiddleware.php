
<?php declare(strict_types=1);
namespace App\Middlewares;
use App\Core\{Request, Response};

final class AdminMiddleware {
    public function handle(Request $req, Response $res): void {
        $u = $_SESSION['user'] ?? null;
        if (!$u || ($u['role']??'user')!=='admin'){
            http_response_code(403); echo "Forbidden"; exit;
        }
    }
}
