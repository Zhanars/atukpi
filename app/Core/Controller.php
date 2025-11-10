
<?php declare(strict_types=1);
namespace App\Core;

abstract class Controller {
    protected Request $req;
    protected Response $res;
    public function __construct(Request $req, Response $res){ $this->req=$req; $this->res=$res; }
}
