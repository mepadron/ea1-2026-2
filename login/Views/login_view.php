<?php

require_once("Controllers/login_controller.php");

$loginController = new LoginController();
$loginController->index("Juan","1234");
// $loginController->index();
echo "<br />";
echo "Soy login desde la vista";