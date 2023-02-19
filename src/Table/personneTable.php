<?php
namespace App\Table;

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
    }