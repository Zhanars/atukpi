
<?php
declare(strict_types=1);
require __DIR__.'/../../vendor/autoload.php';

use App\Services\Db;

$pdo = Db::pdo();
if (!$pdo){ echo "No DB connection. Skip.\n"; exit(0); }

$hash = password_hash('admin123', PASSWORD_DEFAULT);
$pdo->prepare("insert into users(email,password_hash,role) values('admin@example.com', :h, 'admin') on conflict (email) do nothing;")
    ->execute([':h'=>$hash]);

echo "Seeded admin user.\n";
