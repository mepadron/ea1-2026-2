<?php

class LoginController {
    
    
    public function index($l="",$c=""):void{
        require_once("Models/login_model.php");
        $loginModel = new LoginModel();
        echo "<br />";
        echo "Soy login desde el controlador {$l} {$c}";
    }
}
