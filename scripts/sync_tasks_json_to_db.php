
<?php declare(strict_types=1);
require __DIR__.'/../vendor/autoload.php';

use App\Services\{TaskService, Db};

$t = new TaskService();
$list = $t->list();
$pdo = Db::pdo();
if(!$pdo){ echo "No DB; nothing to sync.\n"; exit(0); }
foreach ($list as $row){
    $t->update($row['id'], $row);
}
echo "Sync complete.\n";
