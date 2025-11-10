
<?php declare(strict_types=1);
use PHPUnit\Framework\TestCase;
use App\Services\TaskService;

final class TaskServiceTest extends TestCase {
    public function testCreateAndList(): void {
        $svc = new TaskService();
        $created = $svc->create(['title'=>'Test']);
        $list = $svc->list();
        $this->assertNotEmpty($list);
        $this->assertTrue(in_array($created['id'], array_column($list,'id')));
    }
}
