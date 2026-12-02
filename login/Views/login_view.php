<?php
require_once("helpers/error_all.php");
require_once("Controllers/login_controller.php");

error_all();

require_once("templates/header.php");
$plantilla = new TemplatesPrincipal("Login principal");
?>
<br>

<h2>HTML Forms</h2>

<form action="/action_page.php">
  <label for="fname">First name:</label><br>
  <input type="text" id="fname" name="fname" value="John"><br>
  <label for="lname">Last name:</label><br>
  <input type="text" id="lname" name="lname" value="Doe"><br><br>
  <input type="submit" value="Submit">
</form> 
