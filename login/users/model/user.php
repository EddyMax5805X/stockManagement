<?php
class User {
    private $id;
    private $nome;
    private $username;
    private $email;
    private $password;
    private $isActive;
    private $idPerfil;

    public function __construct($id, $nome, $username, $email, $password, $isActive, $idPerfil)
    {
        $this->id = $id;
        $this->nome = $nome;
        $this->username = $username;
        $this->email = $email;
        $this->password = password_hash($password, PASSWORD_DEFAULT);
        $this->isActive = $isActive;
        $this->idPerfil = $idPerfil;
    }

    public function getId() {
        return $this->id;
    }
    public function getNome() {
        return $this->nome;
    }
    public function getUsername() {
        return $this->username;
    }
    public function getEmail() {
        return $this->email;
    }
    public function getPassword() {
        return $this->password;
    }
    public function isActive() {
        return $this->isActive;
    }
    public function getIdPerfil() {
        return $this->idPerfil;
    }

    public function setId($id) {
        $this->id = $id;
    }
    public function setNome($nome) {
        $this->nome = $nome;
    }
    public function setUsername($username) {
        $this->username = $username;
    }
    public function setEmail($email) {
        $this->email = $email;
    }
    public function setPassword($password) {
        $this->password = password_hash($password, PASSWORD_DEFAULT);
    }
    public function setActive($isActive) {
        $this->isActive = $isActive;
    }
    public function setIdPerfil($idPerfil) {
        $this->idPerfil = $idPerfil;
    }

}
