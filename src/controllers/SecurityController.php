<?php

require_once 'AppController.php';

class SecurityController extends AppController{

    public function login() {

        $userRepository = new UserRepository();
        $users = $userRepository.getUsers();

        if (!$this->isPost()){
            return $this->render("login");
        }
        var_dump($_POST);

        $email=$_POST['email'] ?? '';
        $password=$_POST['password'] ?? '';

        $userRepository = new UserRepository();
        $users = $userRepository.getUsers(); // tutaj zrobić getUser zamiast getUsers - trzeba dodać z repo do UserRepository

        // tutaj logika logowania(sprawdzanie uzytkownika, zabezpieczenie inputu itd.)
        // return $this->render("login");

        return $this->render("dashboard");
    }


    public function register() {
        // TODO tutaj dodać zapisywanie do bazy przez addUser - UserRepository
        // if (!$this->isPost()){
        // return $this->render("register");
        // }
        // return $this->render("login", ["message" => ]);
    }

    // zaimplementować z Teams funkcjonalność register/login 

    // TODO
    // Postylować aplikacje trochę

}