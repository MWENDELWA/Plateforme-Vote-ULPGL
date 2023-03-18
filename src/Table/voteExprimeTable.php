<?php
namespace App\Table;

use App\Model\voteExprime;

class voteExprimeTable extends Table{
    protected $table = "voteexprime";
    protected $tableMapping = voteExprime::class;
    public function findVoteByEtudiant(string $matricule,$electionId)
    {
        $query = $this->pdo->prepare("SELECT * FROM $this->table WHERE idVote=:id AND matricule=:matr");
        $query->execute(['id'=>$electionId,'matr'=>$matricule]);
        $query->setFetchMode(\PDO::FETCH_CLASS,$this->tableMapping);
        $result = $query->fetch();
        return $result;
    }
    public function exprimeVote($matricule,$electionI){
        $this->pdo->exec("INSERT INTO voteExprime SET idVote = '{$electionI}',matricule='{$matricule}',dateVote='".date('d/m/Y  h:i:sa')."'");
    }
    public function updateVote($matricule,$electionId,$reponse)
    {
        // $date = date('d/m/Y  h:i:sa');
        // $query=$this->pdo->prepare("UPDATE voteexprime SET reponse=:reponse, dateVote=:date, WHERE idVote=:id AND matricule-:matricule");
        // $query->bindParam(":reponse",$reponse);
        // $query->bindParam(":dateVote",$date);
        // $query->bindParam(":id",$electionId);
        // $query->bindParam(":matricule",$matricule);
        // $query->execute();
        $this->pdo->exec("UPDATE voteexprime SET reponse = '{$reponse}' WHERE idVote = '{$electionId}' AND matricule = '{$matricule}'");
    }
}