<?php
namespace App\Model;
class poste{
    private $id;
    private $nom;
    private $siege;
    private $statusposte;
    private $candidatmin;
    private $candidatmax;

    /**
     * Get the value of nom
     */ 
    public function getNom()
    {
        return $this->nom;
    }

    /**
     * Set the value of nom
     *
     * @return  self
     */ 
    public function setNom($nom)
    {
        $this->nom = $nom;

        return $this;
    }

    /**
     * Get the value of siege
     */ 
    public function getSiege()
    {
        return $this->siege;
    }

    /**
     * Set the value of siege
     *
     * @return  self
     */ 
    public function setSiege($siege)
    {
        $this->siege = $siege;

        return $this;
    }

    /**
     * Get the value of statusposte
     */ 
    public function getStatusposte()
    {
        return $this->statusposte;
    }

    /**
     * Set the value of statusposte
     *
     * @return  self
     */ 
    public function setStatusposte($statusposte)
    {
        $this->statusposte = $statusposte;

        return $this;
    }

    /**
     * Get the value of candidatmin
     */ 
    public function getCandidatmin()
    {
        return $this->candidatmin;
    }

    /**
     * Set the value of candidatmin
     *
     * @return  self
     */ 
    public function setCandidatmin($candidatmin)
    {
        $this->candidatmin = $candidatmin;

        return $this;
    }

    /**
     * Get the value of candidatmax
     */ 
    public function getCandidatmax()
    {
        return $this->candidatmax;
    }

    /**
     * Set the value of candidatmax
     *
     * @return  self
     */ 
    public function setCandidatmax($candidatmax)
    {
        $this->candidatmax = $candidatmax;

        return $this;
    }

    /**
     * Get the value of id
     */ 
    public function getId()
    {
        return $this->id;
    }

    /**
     * Set the value of id
     *
     * @return  self
     */ 
    public function setId($id)
    {
        $this->id = $id;

        return $this;
    }
}
?>