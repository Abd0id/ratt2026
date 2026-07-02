<?php
class Client extends Personne
{
    private $locations;


    public function ajouterLocation($location)
    {
        $this->locations[] = $location;
    }

    public function afficherLocations()
    {
        print_r($this->locations);
    }

    public function getLocations()
    {
        return $this->locations;
    }

}