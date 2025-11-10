
<?php declare(strict_types=1);
namespace App\Core;

final class Router {
    private Request $req; private Response $res; private array $routes = [];
    public function __construct(Request $r, Response $s){ $this->req=$r; $this->res=$s; }
    public function get(string $p, array $h, array $m=[]){ $this->map('GET',$p,$h,$m); }
    public function post(string $p, array $h, array $m=[]){ $this->map('POST',$p,$h,$m); }
    public function patch(string $p, array $h, array $m=[]){ $this->map('PATCH',$p,$h,$m); }
    public function delete(string $p, array $h, array $m=[]){ $this->map('DELETE',$p,$h,$m); }
    private function map(string $method, string $path, array $handler, array $middlewares): void {
        $this->routes[] = compact('method','path','handler','middlewares');
    }
    public function run(): void {
        $method = $this->req->method(); $path = $this->req->path();
        foreach ($this->routes as $r){
            if ($r['method']!==$method) continue;
            $params = $this->match($r['path'], $path);
            if ($params===null) continue;
            [$class,$action] = $r['handler'];
            $controller = new $class($this->req,$this->res);
            foreach ($r['middlewares'] as $mw) {
                (new $mw())->handle($this->req,$this->res);
            }
            $controller->$action(...array_values($params));
            return;
        }
        http_response_code(404); echo "404 Not Found";
    }
    private function match(string $pattern, string $path): ?array {
        if (!str_contains($pattern,'{')) return $pattern===$path ? [] : null;
        $regex = preg_replace('#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#', '(?P<$1>[^/]+)', $pattern);
        if (preg_match('#^'.$regex.'$#', $path, $m)){
            return array_filter($m, 'is_string', ARRAY_FILTER_USE_KEY);
        }
        return null;
    }
}
