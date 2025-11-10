
<?php declare(strict_types=1);
namespace App\Controllers;
use App\Core\{Controller};

final class AuthController extends Controller {
    public function loginForm(): void { $this->res->view('auth/login', ['title'=>'Вход']); }
    public function registerForm(): void { $this->res->view('auth/register', ['title'=>'Регистрация']); }
    public function login(): void {
        $email = $_POST['email'] ?? ''; $pass = $_POST['password'] ?? '';
        if ($email === 'admin@example.com' && password_verify($pass, password_hash('admin123', PASSWORD_DEFAULT))) {
            $_SESSION['user'] = ['email'=>$email, 'role'=>'admin'];
            $this->res->redirect('/admin');
        } else {
            $_SESSION['user'] = ['email'=>$email, 'role'=>'user'];
            $this->res->redirect('/');
        }
    }
    public function register(): void { $this->res->redirect('/login'); }
    public function logout(): void { session_destroy(); $this->res->redirect('/'); }
}
