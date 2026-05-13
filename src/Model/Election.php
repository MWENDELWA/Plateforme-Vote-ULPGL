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
    /**
     * @var string
     */
    private $description;
    /**
     * @var int
     */
    private $electionType;
    /**
     * @var int
     */
    private $electionTriage;
    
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
    public function getEtat()
    {
        return $this->etat;
    }
    public function setEtat(string $etat)
    {
        $this->etat = $etat;

        return $this;
    }
    public function getDescription()
    {
        return $this->description;
    }
    public function setDescription(string $description)
    {
        $this->description = $description;

        return $this;
    }

    /**
     * Get the value of electionType
     *
     * @return  int
     */ 
    public function getElectionType()
    {
        return $this->electionType;
    }

    /**
     * Set the value of electionType
     *
     * @param  int  $electionType
     *
     * @return  self
     */ 
    public function setElectionType(int $electionType)
    {
        $this->electionType = $electionType;

        return $this;
    }

    /**
     * Get the value of electionTriage
     *
     * @return  int
     */ 
    public function getElectionTriage()
    {
        return $this->electionTriage;
    }

    /**
     * Set the value of electionTriage
     *
     * @param  int  $electionTriage
     *
     * @return  self
     */ 
    public function setElectionTriage(int $electionTriage)
    {
        $this->electionTriage = $electionTriage;

        return $this;
    }
}