<?php 
namespace App\Model;

use DateTime;

class Election{
    /**
     * @var int
     */
    private $idVote;
    /**
     * @var string
     */
    private $designation;
    /**
     * @var DateTime
     */
    private $dateDebut;
    /**
     * @var DateTime
     */
    private $dateFin;
    /**
     * @var string
     */
    private $etat;
    
    public function getIdVote()
    {
        return $this->idVote;
    }

    public function setIdVote(int $idVote)
    {
        $this->idVote = $idVote;

        return $this;
    }

    public function getDesignation()
    {
        return $this->designation;
    }
    public function setDesignation(string $designation)
    {
        $this->designation = $designation;

        return $this;
    }

    public function getDateDebut()
    {
        return $this->dateDebut;
    }

    public function setDateDebut(DateTime $dateDebut)
    {
        $this->dateDebut = $dateDebut;

        return $this;
    }
    public function getDateFin()
    {
        return $this->dateFin;
    }

    public function setDateFin(DateTime $dateFin)
    {
        $this->dateFin = $dateFin;

        return $this;
    }
}