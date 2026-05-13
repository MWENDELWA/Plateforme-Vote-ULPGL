<?php
namespace App\Table;

use App\connexion;
use App\Model\Personne;

final class personneTable extends Table{

    protected $table = "personnes";
    protected $tableMapping = Personne::class;
     public function findByUsename(string $username): ?Personne
     {
        $query = $this->pdo->prepare("SELECT * FROM $this->table WHERE personnes.nom=:username");
        $query->execute(['username'=>$username]);
        $query->setFetchMode(\PDO::FETCH_CLASS ,$this->tableMapping);
        $result = $query->fetch();
        if($result == false){
            throw new \Exception();
        }
        return $result;
     }
     public function findPerson(int $id){
        $query = $this->pdo->prepare('SELECT * FROM '.$this->table.' WHERE idPers=:id');
        $query->execute(['id'=>$id]);
        $query->setFetchMode(\PDO::FETCH_CLASS ,$this->tableMapping);
        $result = $query->fetch();
        if($result == false){
            throw new \Exception();
        }
        return $result;
     }
     public  function createPerson($nom,$postName,$prenom,$sexe)
     {
         
         $query =$this->pdo->prepare("INSERT INTO personnes SET nom=:nom , postNom=:postnom, prenom=:prenom, sexe=:sexe");
         $query->bindParam(":nom",$nom);
         $query->bindParam(":postnom",$postName);
         $query->bindParam(":prenom",$prenom);
         $query->bindParam(":sexe",$sexe);
         $query->execute();
         return $this->pdo->lastInsertId();
     }

    }
