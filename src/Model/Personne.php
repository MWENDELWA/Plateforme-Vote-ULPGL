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
    public function getNom()
    {
        return $this->nom;
    }

    /**
     * Set the value of nom
     *
     * @param  string  $nom
     *
     * @return  self
     */ 
    public function setNom(string $nom)
    {
        $this->nom = $nom;

        return $this;
    }
}
