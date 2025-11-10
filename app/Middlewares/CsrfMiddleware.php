
<?php declare(strict_types=1);
namespace App\Middlewares;
use App\Core\{Request, Response};
use App\Services\Csrf;

final class CsrfMiddleware {
    public function handle(Request $req, Response $res): void {
        if (!Csrf::verify($req)) {
            http_response_code(403);
            echo "CSRF verification failed";
            exit;
        }
    }
}
