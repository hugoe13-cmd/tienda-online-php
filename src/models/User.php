<?php
namespace models;

class User
{
    public $id;
    public $username;
    public $password;
    public $nombre;
    public $apellidos;
    public $email;
    public $roles = [];

    public function __construct($id, $username, $password, $nombre, $apellidos, $email, $roles = [])
    {
        $this->id = $id;
        $this->username = $username;
        $this->password = $password;
        $this->nombre = $nombre;
        $this->apellidos = $apellidos;
        $this->email = $email;
        $this->roles = $roles;
    }
}
