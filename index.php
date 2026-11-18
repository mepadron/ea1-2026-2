<?php

include_once "./funciones/Autentificcaion.php";


$validarUsuario = new Sistemas();
Sistemas::Saludar();


echo "Ingrese su login: ";
$login = trim(fgets(STDIN));

echo "Ingrese su clave: ";
$clave = trim(fgets(STDIN));

$resultado = $validarUsuario->verificacion($login, $clave);

if($resultado){
    echo "Usuario autentificado\n";
}else{
    echo "Usuario no autentificado\n";
}
