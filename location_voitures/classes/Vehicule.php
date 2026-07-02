<?php
class Vehicule
{
    private $nom;
    private $prix;
    private $statut;

    public function __construct($nom, $prix)
    {
        $this->nom = $nom;
        $this->prix = $prix;



    }

    public function getNom()
    {
        return $this->nom;
    }
    public function getPrix()
    {
        return $this->prix;
    }
    public function getStatut()
    {
        return $this->statut;
    }
    public function afficherVehicule()
    {
        print_r($this->nom);
        print_r($this->prix);
        print_r($this->statut);

    }

    public function calculStatut()
    {
        if ($this->prix >= 100) {
            $this->statut = StatutVehicule::LUXE;
        } elseif ($this->prix < 20) {
            $this->statut = StatutVehicule::ECO;
        } else {
            $this->statut = StatutVehicule::CONFORT;
        }
    }
}