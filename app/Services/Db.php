
<?php declare(strict_types=1);
namespace App\Services;
use PDO; use PDOException;

final class Db {
    public static function pdo(): ?PDO {
        $host=getenv('DB_HOST'); $db=getenv('DB_NAME'); $user=getenv('DB_USER'); $pass=getenv('DB_PASS'); $port=getenv('DB_PORT') ?: '5432';
        if (!$host || !$db || !$user) return null;
        try {
            $dsn="pgsql:host=$host;port=$port;dbname=$db;options='--client_encoding=UTF8'";
            $pdo=new PDO($dsn,$user,$pass,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
            return $pdo;
        } catch (PDOException $e){ return null; }
    }
}
