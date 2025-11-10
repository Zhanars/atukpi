
<?php declare(strict_types=1);
namespace App\Services;
use RuntimeException; use PDO;

final class TaskService {
    private string $file;
    public function __construct(){
        $this->file = __DIR__.'/../../storage/tasks/tasks.json';
        @mkdir(dirname($this->file), 0775, true);
        if (!is_file($this->file)) file_put_contents($this->file, "[]");
    }
    public function list(array $filters=[]): array {
        $all = $this->read();
        return array_values(array_filter($all, function($t) use($filters){
            foreach ($filters as $k=>$v){
                if ($v===null || $v==='') continue;
                if (!isset($t[$k]) || (string)$t[$k] !== (string)$v) return false;
            }
            return true;
        }));
    }
    public function create(array $data): array {
        $data['id'] = $data['id'] ?? $this->nextId();
        $data['createdAt'] = date('c'); $data['updatedAt'] = date('c');
        $all = $this->read(); $all[] = $data; $this->write($all); $this->upsertDb($data);
        return $data;
    }
    public function update(string $id, array $patch): ?array {
        $all = $this->read();
        foreach ($all as &$t){
            if ($t['id']===$id){
                $t = array_merge($t, $patch); $t['updatedAt']=date('c');
                $this->write($all); $this->upsertDb($t); return $t;
            }
        }
        return null;
    }
    public function delete(string $id): bool {
        $all = $this->read();
        $n = count($all);
        $all = array_values(array_filter($all, fn($t)=>$t['id']!==$id));
        $this->write($all); $this->deleteDb($id);
        return count($all) < $n;
    }
    private function nextId(): string {
        $all = $this->read(); $max=0;
        foreach ($all as $t){ if (preg_match('/T-(\d+)/',$t['id'],$m)){ $max=max($max,(int)$m[1]); } }
        return sprintf('T-%04d', $max+1);
    }
    private function read(): array {
        $fp = fopen($this->file, 'r');
        if (!$fp) return [];
        flock($fp, LOCK_SH); $data = json_decode(stream_get_contents($fp) ?: "[]", true) ?: [];
        flock($fp, LOCK_UN); fclose($fp); return $data;
    }
    private function write(array $data): void {
        $fp = fopen($this->file, 'c+'); if (!$fp) throw new RuntimeException('Cannot open tasks.json');
        flock($fp, LOCK_EX); ftruncate($fp, 0);
        fwrite($fp, json_encode($data, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_PRETTY_PRINT));
        fflush($fp); flock($fp, LOCK_UN); fclose($fp);
    }
    private function upsertDb(array $t): void {
        $pdo = Db::pdo(); if(!$pdo) return;
        $sql = "insert into tasks(id,title,description,status,priority,assignee,due_date,created_at,updated_at)
                values(:id,:title,:description,:status,:priority,:assignee,:due_date,:created_at,:updated_at)
                on conflict (id) do update set
                title=excluded.title, description=excluded.description, status=excluded.status, priority=excluded.priority,
                assignee=excluded.assignee, due_date=excluded.due_date, updated_at=excluded.updated_at";
        $stmt=$pdo->prepare($sql);
        $stmt->execute([
            ':id'=> $t.get('id'),
            ':title'=> $t.get('title',''),
            ':description'=> $t.get('description',''),
            ':status'=> $t.get('status','backlog'),
            ':priority'=> $t.get('priority','normal'),
            ':assignee'=> $t.get('assignee', None),
            ':due_date'=> $t.get('dueDate', None),
            ':created_at'=> $t.get('createdAt', date('c')),
            ':updated_at'=> $t.get('updatedAt', date('c'))
        ]);
    }
    private function deleteDb(string $id): void {
        $pdo = Db::pdo(); if(!$pdo) return;
        $pdo->prepare("delete from tasks where id=:id")->execute([':id'=>$id]);
    }
}
