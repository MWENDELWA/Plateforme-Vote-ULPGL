<?php
namespace App\Table;

use App\connexion;
use App\Model\voteExprime;
use PDO;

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
        // $query=$this->pdo->prepare("UPDATE voteexprime SET reponse=:reponse, dateVote=:date, WHERE idVote=:id AND matricule:matricule");
        // $query->bindParam(":reponse",$reponse);
        // $query->bindParam(":dateVote",$date);
        // $query->bindParam(":id",$electionId);
        // $query->bindParam(":matricule",$matricule);
        // $query->execute();
        $this->pdo->exec("UPDATE voteexprime SET reponse = '{$reponse}' WHERE idVote = '{$electionId}' AND matricule = '{$matricule}'");
    }
    public function findNumberOfVoters($electionId):int
    {
        $query =$this->pdo->prepare("SELECT COUNT(matricule) AS voters FROM $this->table WHERE idVote=:id");
        $query->execute(['id'=>$electionId]);
        $query->setFetchMode(\PDO::FETCH_ASSOC);
        $result = $query->fetch();
        return ($result['voters']);
    }
    public function attribueVoixCandidats($candidats,$electionId)
    {
        $voteCandidat = new votecandidatTable(connexion::getPdo());
        $voteCandidat->initialiseDepouillement($electionId);
        
        foreach($candidats as $candidat){
             $matricule = $candidat->getMatricule();
            $voix[]=[$matricule,0];
        }
       
        $query = $this->pdo->prepare("SELECT reponse FROM $this->table WHERE idVote=:id");
        $query->execute(['id'=>$electionId]);
        $query->setFetchMode(PDO::FETCH_ASSOC);
        $reponses = $query->fetchAll();
        
        foreach($reponses as $reponse){
            foreach($candidats as $candidat){
                if(password_verify($candidat->getMatricule(),$reponse['reponse'])){
                    
                        $voteCandidat->updateVoixCandidat($candidat->getMatricule(),$electionId);
                }
            }
        }
    }
   
    
}