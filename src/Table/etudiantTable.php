<?php 
namespace App\Table;

use App\Model\Etudiant;
use App\Model\Personne;

class etudiantTable extends Table{
    protected $table = "etudiants";
    protected $tableMapping = Etudiant::class;
    public function findEtudiantByMatricule(int $matricule): ?Etudiant
    {
        $query = $this->pdo->prepare("SELECT * FROM personnes  INNER JOIN etudiants ON 
        personnes.idPers = etudiants.idPers WHERE etudiants.matricule = :matricule");
        $query->execute(['matricule'=>$matricule]);
        $query->setFetchMode(\PDO::FETCH_CLASS ,$this->tableMapping);
        $result = $query->fetch();
        if($result == false){
            throw new \Exception();
        }
        $result->setNom($result->nom);
        $result->setPostNom($result->postNom);
        $result->setPrenom($result->prenom);
        $result->setTelephone($result->telephone);
        $result->setEmail($result->email);
        $result->setIcone($result->icone);
        return $result;
    }
}