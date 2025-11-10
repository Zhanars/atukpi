
<?php declare(strict_types=1);
namespace App\Services;

final class Mailer {
    public static function log(string $to, string $subject, string $body): void {
        $file = getenv('MAIL_LOG') ?: __DIR__.'/../../storage/logs/app.log';
        @mkdir(dirname($file), 0775, true);
        $line = date('c')." TO:$to SUBJECT:$subject BODY:".str_replace(["\n","\r"],' ', $body).PHP_EOL;
        file_put_contents($file, $line, FILE_APPEND);
    }
}
