<?php
namespace App\Model;
class Etudiant extends Personne{
    /**
     * @var int
     */
    private $idPers;
    /**
     * @var int
     */
    private $matricule;
    /**
     * @var string
     */
    private $faculte;
        /**
     * @var string
     */
    private $promotion;
    private $filiaire;

    public function getIdPers()
    {
        return $this->idPers;
    }

    public function setIdPers(int $idPers)
    {
        $this->idPers = $idPers;

        return $this;
    }

    public function getMatricule()
    {
        return $this->matricule;
    }
    public function setMatricule(int $matricule)
    {
        $this->matricule = $matricule;

        return $this;
    }
    public function getFaculte()
    {
        return $this->faculte;
    }

    public function setFaculte(string $faculte)
    {
        $this->faculte = $faculte;

        return $this;
    }
    public function getPromotion()
    {
        return $this->promotion;
    }
    public function setPromotion(string $promotion)
    {
        $this->promotion = $promotion;

        return $this;
    }
    public function getFiliaire()
    {
        return $this->filiaire;
    }

    public function setFiliaire($filiaire)
    {
        $this->filiaire = $filiaire;

        return $this;
    }
}