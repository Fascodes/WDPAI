<?php

require_once 'AppController.php';

class SecurityController extends AppController{

    public function login() {

        
        // tutaj logika logowania(sprawdzanie uzytkownika, zabezpieczenie inputu itd.)
        return $this->render("login");
    }

}