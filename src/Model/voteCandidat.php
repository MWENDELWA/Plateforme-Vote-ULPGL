<?php
namespace App\Model;
class votecandidat {
    private $idVote;
    private $matricule;
    private $voixObtenue;
    /**
     * @var DateTime
     */
    private $dateElection;
    private $candidatRef;

    /**
     * Get the value of idVote
     */ 
    public function getIdVote()
    {
        return $this->idVote;
    }

    /**
     * Set the value of idVote
     *
     * @return  self
     */ 
    public function setIdVote($idVote)
    {
        $this->idVote = $idVote;

        return $this;
    }

    /**
     * Get the value of matricule
     */ 
    public function getMatricule()
    {
        return $this->matricule;
    }

    /**
     * Set the value of matricule
     *
     * @return  self
     */ 
    public function setMatricule($matricule)
    {
        $this->matricule = $matricule;

        return $this;
    }

    /**
     * Get the value of voixObtenue
     */ 
    public function getVoixObtenue()
    {
        return $this->voixObtenue;
    }

    /**
     * Set the value of voixObtenue
     *
     * @return  self
     */ 
    public function setVoixObtenue($voixObtenue)
    {
        $this->voixObtenue = $voixObtenue;

        return $this;
    }

    /**
     * Get the value of dateElection
     *
     * @return  DateTime
     */ 
    public function getDateElection()
    {
        return $this->dateElection;
    }

    /**
     * Set the value of dateElection
     *
     * @param  DateTime  $dateElection
     *
     * @return  self
     */ 
    public function setDateElection(\DateTime $dateElection)
    {
        $this->dateElection = $dateElection;

        return $this;
    }

    /**
     * Get the value of candidatRef
     */ 
    public function getCandidatRef()
    {
        return $this->candidatRef;
    }

    /**
     * Set the value of candidatRef
     *
     * @return  self
     */ 
    public function setCandidatRef($candidatRef)
    {
        $this->candidatRef = $candidatRef;

        return $this;
    }
}
?>