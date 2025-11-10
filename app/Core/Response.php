
<?php declare(strict_types=1);
namespace App\Core;

final class Response {
    public function json(array $data, int $code=200): void {
        http_response_code($code);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
    }
    public function view(string $view, array $vars=[]): void {
        extract($vars);
        require __DIR__.'/../../resources/views/layout.php';
    }
    public function redirect(string $to): void {
        header('Location: '.$to); exit;
    }
}
