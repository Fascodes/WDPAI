<?php

require_once 'AppController.php';

class SecurityController extends AppController{

    public function login() {

        if (!$this->isPost()){
            return $this->render("login");
        }
        var_dump($_POST);

        $email=$_POST['email'] ?? '';
        $password=$_POST['password'] ?? '';

        // tutaj logika logowania(sprawdzanie uzytkownika, zabezpieczenie inputu itd.)
        // return $this->render("login");

        return $this->render("dashboard");
    }


    public function register() {
        if (!$this->isPost()){
        return $this->render("register");
        }
        return $this->render("login", ["message" => ]);
    }

    // zaimplementować z Teams funkcjonalność register/login 

    // TODO
    // Postylować aplikacje trochę

}