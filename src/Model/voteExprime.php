<?php
namespace App\Model;
class voteExprime {
    private $idVote;
    private $matricule;
    private $dateVote;
    private $reponse;
    public function getIdVote()
    {
        return $this->idVote;
    }

    public function setIdVote($idVote)
    {
        $this->idVote = $idVote;

        return $this;
    }
    public function getMatricule()
    {
        return $this->matricule;
    }
    public function setMatricule($matricule)
    {
        $this->matricule = $matricule;

        return $this;
    }
    public function getDateVote()
    {
        return $this->dateVote;
    }
    public function setDateVote($dateVote)
    {
        $this->dateVote = $dateVote;

        return $this;
    }
    public function getReponse()
    {
        return $this->reponse;
    }
    public function setReponse($reponse)
    {
        $this->reponse = $reponse;

        return $this;
    }
}