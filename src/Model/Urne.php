<?php
namespace App\Model;
class Urne {
    /**
     * @var int
     */
    private $idPointVote;
    
    private $adresseIp;
    private $nom;
    private $adressePysique;
    private $status;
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
    public function setAdressePysique($adressePhysique)
    {
        $this->adressePysique = $adressePhysique;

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

    /**
     * Get the value of idPointVote
     *
     * @return  int
     */ 
    public function getIdPointVote()
    {
        return $this->idPointVote;
    }

    /**
     * Set the value of idPointVote
     *
     * @param  int  $idPointVote
     *
     * @return  self
     */ 
    public function setIdPointVote(int $idPointVote)
    {
        $this->idPointVote = $idPointVote;

        return $this;
    }
    public function getStatusFormatter()
    {
        if($this->getStatus()=='1'){
            return "Urne pour verification";
        }
        return "Urne pour vote";
    }
}