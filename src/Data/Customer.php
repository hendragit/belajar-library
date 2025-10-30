<?php 

namespace ProgrammerZamanNow\Belajar;

class Customer{
    function __construct(private string $name){}
    function sayHello(string $name  = "Pelanggan"){
        echo "Halo $name, saya $this->name" . PHP_EOL;
    }
}