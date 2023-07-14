<?php

class Message implements JsonSerializable{
    public $object;
    public $message;

    function __construct($object, $message){
        $this->object = $object;
        $this->message = $message;
    }
    function __set($prop, $val) {
        if(property_exists($this, $prop)) $this -> $prop = $val;
    }
    public function __get( $property ) {
        
        if( property_exists( $this, $property ) )
        return $this->$property;
    }
    public function jsonSerialize() {

        $vars = get_object_vars($this);
        return $vars;
    }
}

?>