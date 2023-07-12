<?php

class User
{
    protected $id, $username, $password_hash;

    function __construct($id, $username, $password_hash)
    {
        $this->id = $id;
        $this->username = $username;
        $this->password_hash = $password_hash;
    }

    function __get($prop)
    {
        return $this->$prop;
    }
    function __set($prop, $val)
    {
        return $this->$prop = $val;
    }
}

?>