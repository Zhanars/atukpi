
<?php declare(strict_types=1);
namespace App\Controllers\Api;
use App\Core\{Controller};
use App\Services\TaskService;

final class TaskApiController extends Controller {
    public function index(): void {
        $filters = $this->req->query();
        $list = (new TaskService())->list($filters);
        $this->res->json(['data'=>$list]);
    }
    public function create(): void {
        $payload = $this->req->json() ?: $_POST;
        $created = (new TaskService())->create([
            'title'=>$payload['title'] ?? 'Без названия',
            'description'=>$payload['description'] ?? '',
            'status'=>$payload['status'] ?? 'backlog',
            'priority'=>$payload['priority'] ?? 'normal',
            'assignee'=>$payload['assignee'] ?? null,
            'dueDate'=>$payload['dueDate'] ?? null
        ]);
        $this->res->json(['data'=>$created], 201);
    }
    public function update(string $id): void {
        $patch = $this->req->json() ?: $_POST;
        $updated = (new TaskService())->update($id, $patch);
        if (!$updated){ $this->res->json(['error'=>'Not found'], 404); return; }
        $this->res->json(['data'=>$updated]);
    }
    public function delete(string $id): void {
        $ok = (new TaskService())->delete($id);
        $this->res->json(['deleted'=>$ok]);
    }
}
