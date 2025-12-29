<?php 

spl_autoload_register(function($class){
        require_once $class.'.php';

});


Interface Participant{
    public function create();

      public function delete();

     public function update();

     public function selectAll();



}




?>