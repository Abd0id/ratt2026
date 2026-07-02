<?php
abstract class Personne
{
    private $id;
    private $nom;
    private $email;
    private static $cmpt;

    public function __construct($nom, $email)
    {

        $this->nom = $nom;
        $this->email = $email;

        $this->id = self::$cmpt;
        self::$cmpt++;

    }

    public function getId()
    {
        return $this->id;
    }

    public function getNom()
    {
        return $this->nom;
    }
    public function getEmail()
    {
        return $this->email;
    }

    public function setNom($nom){
        $this->nom = $nom;
    }
    public function setEmail($email){
        $this->email = $email;
    }

}