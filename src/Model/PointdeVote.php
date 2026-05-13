<?php
namespace App\Model;
class PointdeVote{
    private $idPointVote;
    private $adresseIp;
    private $nom;
    private $adressePysique;
    private $status;

    public function getIdPointVote()
    {
        return $this->idPointVote;
    }
    public function setIdPointVote($idPointVote)
    {
        $this->idPointVote = $idPointVote;

        return $this;
    }
    public function getAdresseIp()
    {
        return $this->adresseIp;
    }
    public function setAdresseIp($adresseIp)
    {
        $this->adresseIp = $adresseIp;

        return $this;
    }
    public function getNom()
    {
        return $this->nom;
    }
    public function setNom($nom)
    {
        $this->nom = $nom;

        return $this;
    }
    public function getAdressePysique()
    {
        return $this->adressePysique;
    }
    public function setAdressePysique($adressePysique)
    {
        $this->adressePysique = $adressePysique;

        return $this;
    }
    public function getStatus()
    {
        return $this->status;
    }
    public function setStatus($status)
    {
        $this->status = $status;

        return $this;
    }
}