<?php

namespace Model;

class Usuarios extends ActiveRecord{
    protected static $tabla = 'usuarios';
    protected static $columnasDB = ['id', 'nombre', 'apellido', 'email', 'password', 'telefono', 'admin', 'confirmado', 'token']; 

    public $id;
    public $nombre;
    public $apellido;
    public $email;
    public $password;
    public $telefono;
    public $admin;
    public $confirmado;
    public $token;

    public function __construct($args = []) {
        $this->id = $args['id'] ?? NULL;
        $this->nombre = $args['nombre'] ?? '';
        $this->apellido = $args['apellido'] ?? '';
        $this->email = $args['email'] ?? '';
        $this->password = $args['password'] ?? '';
        $this->telefono = $args['telefono'] ?? '';
        $this->admin = $args['admin'] ?? 0;
        $this->confirmado = $args['confirmado'] ?? 0;
        $this->token = $args['token'] ?? '';
    }

    public function validar(){
        if(!$this->nombre){
            self::$alertas['error'][] = "es obligatorio el nombre";
        }
        if(!$this->apellido){
            self::$alertas['error'][] = "es obligatorio el apellido";
        }
        if(!$this->email){
            self::$alertas['error'][] = "es obligatorio el correo";
        }
        if(!$this->password){
            self::$alertas['error'][] = "es obligatorio la contraseña";
        }
        if(strlen($this->password) < 8){
            self::$alertas['error'][] = "La contraseña debe contener al menos 8 caracteres";
        }
        if(!$this->telefono){
            self::$alertas['error'][] = "es obligatorio el numero de telefono";
        }
        if(!(strlen($this->telefono) == 10)){
            self::$alertas['error'][] = "El numero de telefono debe contener 10 caracteres";
        }
        

        return self::$alertas;
    }

    public function validarLogin(){
        if(!$this->email){
            self::$alertas['error'][] = "es obligatorio el correo";
        }
        if(!$this->password){
            self::$alertas['error'][] = "es obligatorio la contraseña";
        }

        return self::$alertas;
    }

    public function validarEmail(){
        if(!$this->email){
            self::$alertas['error'][] = "es obligatorio el correo";
        }
        return self::$alertas;
    }

    public function validarPass(){
        if(!$this->password){
            self::$alertas['error'][] = "es obligatorio la contraseña";
        }
        if(strlen($this->password) < 8){
            self::$alertas['error'][] = "La contraseña debe contener al menos 8 caracteres";
        }

        return self::$alertas;
    }

    public function usuarioExiste(){
        $query = "SELECT * FROM " . self::$tabla . " WHERE email = '" . $this->email . "' LIMIT 1";
        
        $resultado = self::$db->query($query);

        return $resultado;
    }

    public function passHash(){
        $this->password = password_hash($this->password, PASSWORD_BCRYPT);
    }

    public function crearToken(){
        $this->token = uniqid();
    }

    public function validarPassAndVerify($password){
        $resultado = password_verify($password, $this->password);

        if(!$resultado || !$this->confirmado){
            self::$alertas['error'][] = "La contraseña es incorrecta o cuenta no confirmada";
        }else{
            return true;
        }
    }
}