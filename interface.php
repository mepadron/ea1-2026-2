<?php
interface Printable {
    public function print();
}


class Lolo implements Printable{
    public function print(){
        return "Lolol loloi";
    }
}