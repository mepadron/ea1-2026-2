<?php
class Sistemas{

    public function verificacion( string $login, string $clave): bool{
    
    if(($login === "admin") && ($clave === "1234")){
        return true;
    }else{
        return false;
    }

}
    static function Saludar(){
            echo "Hola, bienvenido \n";
        }
}