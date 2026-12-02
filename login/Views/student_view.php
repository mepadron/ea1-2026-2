<?php
require_once("helpers/error_all.php");
require_once("Controllers/login_controller.php");

error_all();

require_once("templates/header.php");
$plantilla = new TemplatesPrincipal("Vista de Estudiante");
?>