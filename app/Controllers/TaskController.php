
<?php declare(strict_types=1);
namespace App\Controllers;
use App\Core\{Controller};
use App\Services\{TaskService, Csrf};

final class TaskController extends Controller {
    public function kanban(): void {
        $csrf = Csrf::token();
        $this->res->view('admin/kanban', ['title'=>'Kanban', 'csrf'=>$csrf]);
    }
}
