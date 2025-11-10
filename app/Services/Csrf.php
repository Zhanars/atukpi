
<?php declare(strict_types=1);
namespace App\Services;
use App\Core\Request;

final class Csrf {
    public static function token(): string {
        $_SESSION['_csrf'] = $_SESSION['_csrf'] ?? bin2hex(random_bytes(16));
        return $_SESSION['_csrf'];
    }
    public static function verify(Request $req): bool {
        $token = $_POST['_csrf'] ?? $req->header('X-CSRF-Token');
        return is_string($token) && isset($_SESSION['_csrf']) && hash_equals($_SESSION['_csrf'], $token);
    }
}
