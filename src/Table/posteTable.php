<?php
namespace App\Table;

use App\Model\poste;
use PDO;
class posteTable extends Table{
    protected $table = "poste";
    protected $tableMapping = poste::class;
    public function createPoste($nom,$candidatMax,$candidatMin,$siege,$required,$id)
    {
    
        $query = $this->pdo->prepare("INSERT INTO $this->table SET idElection=:id, nom=:nom, siege=:siege,statusposte=:st,candidatmin=:mini,candidatmax=:maxi");
        $query->bindParam(":id",$id);
        $query->bindParam(":nom",$nom);
        $query->bindParam(":siege",$siege);
        $query->bindParam(":st",$required);
        $query->bindParam(":mini",$candidatMin);
        $query->bindParam(":maxi",$candidatMax);
        $query->execute();
    }
    public function getAllPost($id)
    {
        $query = $this->pdo->prepare("SELECT * FROM $this->table WHERE idElection=:id  ORDER BY id DESC");
        $query->execute(['id'=>$id]);
        $query->setFetchMode(PDO::FETCH_CLASS,$this->tableMapping);
        $result = $query->fetchAll();
        return $result;
    }
    public function findById($id)
    {
        $query = $this->pdo->prepare("SELECT * FROM $this->table WHERE id=:id");
        $query->execute(['id'=>$id]);
        $query->setFetchMode(PDO::FETCH_CLASS,$this->tableMapping);
        $result = $query->fetch();
        return $result;
    }
}
?>