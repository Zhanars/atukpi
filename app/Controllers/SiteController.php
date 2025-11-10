
<?php declare(strict_types=1);
namespace App\Controllers;
use App\Core\{Controller};

final class SiteController extends Controller {
    public function home(): void { $this->res->view('home', ['title'=>'Главная']); }
    public function about(): void { $this->res->view('about', ['title'=>'О нас']); }
    public function contacts(): void { $this->res->view('contacts', ['title'=>'Контакты']); }
    public function contactsSubmit(): void {
        $email = $_POST['email'] ?? ''; $msg = $_POST['message'] ?? '';
        \App\Services\Mailer::log('support@example.com','Feedback',$email.': '.$msg);
        $this->res->redirect('/contacts');
    }
}
