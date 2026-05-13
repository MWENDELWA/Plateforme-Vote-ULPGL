<?php
namespace App\Model;
class Personne {
    /**
     * @var int
     */
    private $idPers; 
    /**
     * @var string
     */
    private $nom;
    /**
     * @var string
     */
    private $postNom;
    /**
     * @var string
     */
    private $prenom;
        /**
     * @var string
     */
    private $telephone;
        /**
     * @var string
     */
    private $email;
        /**
     * @var string
     */
    private $icone;
    private $sexe;
    public function getNom()
    {
        return $this->nom;
    }

    public function setNom(string $nom)
    {
        $this->nom = $nom;

        return $this;
    }

    public function getPostNom()
    {
        return $this->postNom;
    }

    public function setPostNom(string $postNom)
    {
        $this->postNom = $postNom;

        return $this;
    }
    public function getIdPers()
    {
        return $this->idPers;
    }

    public function setIdPers(int $idPers)
    {
        $this->idPers = $idPers;

        return $this;
    }
    public function getPrenom()
    {
        return $this->prenom;
    }

    public function setPrenom(?string $prenom)
    {
        $this->prenom = $prenom;

        return $this;
    }
    public function getTelephone()
    {
        return $this->telephone;
    }
    public function setTelephone(?string $telephone)
    {
        $this->telephone = $telephone;

        return $this;
    }
    public function getEmail()
    {
        return $this->email;
    }
    public function setEmail(?string $email)
    {
        $this->email = $email;

        return $this;
    }
    public function getIcone()
    {
        if($this->icone == null){
            if($this->getSexe() == "M"){
                return "../assets/img/electereur-home.png";
            }else{
                return "../assets/img/electeur-femme.png";
            }
        }
        return $this->icone;
    }

    public function setIcone(? string $icone)
    {
        $this->icone = $icone;

        return $this;
    }

    public function getSexe()
    {
        return $this->sexe;
    }
    public function setSexe($sexe)
    {
        $this->sexe = $sexe;

        return $this;
    }
}
