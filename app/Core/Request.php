
<?php declare(strict_types=1);
namespace App\Core;

final class Request {
    public function method(): string { return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET'); }
    public function path(): string {
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        return parse_url($uri, PHP_URL_PATH) ?: '/';
    }
    public function input(): array { return $_POST; }
    public function query(): array { return $_GET; }
    public function json(): array {
        $raw = file_get_contents('php://input') ?: '';
        $data = json_decode($raw, true);
        return is_array($data) ? $data : [];
    }
    public function header(string $name, ?string $default=null): ?string {
        $h = 'HTTP_'.strtoupper(str_replace('-', '_', $name));
        return $_SERVER[$h] ?? $default;
    }
}
