
<?php declare(strict_types=1);
namespace App\Core;

final class Env {
    public static function bootstrap(string $root): void {
        $envPath = $root.'/.env';
        if (is_file($envPath)) {
            $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                if (str_starts_with(trim($line), '#')) continue;
                [$k,$v] = array_pad(explode('=', $line, 2), 2, '');
                $k = trim($k); $v = trim($v);
                if ($k !== '') putenv($k.'='.$v);
            }
        }
        date_default_timezone_set(getenv('APP_TIMEZONE') ?: 'Asia/Almaty');
    }
}
