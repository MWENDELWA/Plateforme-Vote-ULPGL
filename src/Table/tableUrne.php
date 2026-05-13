<?php
namespace App\Table;

use App\Model\Election;
use App\Model\Urne;
use DateTime;
use PDO;
class tableUrne extends Table {
    protected $table = 'pointdevote';
    protected $tableMapping= Urne::class;
    public function createUrne(string $nom, $adresseIp,$adressePysique,$status)
    {
            $query =$this->pdo->prepare("INSERT INTO $this->table SET nom =:nom , adressePysique=:adresse,status=:st, adresseIp=:ip");
            $query->bindParam(":nom",$nom);
            $query->bindParam(":adresse",$adressePysique);
            $query->bindParam(":st",$status,\PDO::PARAM_INT);
            $query->bindParam(":ip",$adresseIp);
            $query->execute();
    }
    public function updateUrne(string $nom, $adresseIp,$adressePysique,$status)
    {
            $query =$this->pdo->prepare("UPDATE $this->table SET nom =:nom , adressePysique=:adresse,status=:st WHERE adresseIp=:ip");
            $query->bindParam(":nom",$nom);
            $query->bindParam(":adresse",$adressePysique);
            $query->bindParam(":st",$status,\PDO::PARAM_INT);
            $query->bindParam(":ip",$adresseIp);
            $query->execute();
    }
    public function findUrneByIp(string $ip)
    {
        $query =$this->pdo->prepare("SELECT * FROM $this->table WHERE adresseIp=:ip");
        $query->execute(['ip'=>$ip]);
        $query->setFetchMode(PDO::FETCH_CLASS ,$this->tableMapping);
        $result = $query->fetch();
        return $result;
    }
    public function testAssociation(int $idElection, int $idUrne)
    {
        $query = $this->pdo->prepare("SELECT COUNT(id) as found FROM pointdevoteelection WHERE idVote=:idV AND idPointVote=:idPointVote");
        $query->execute(['idV'=>$idElection,'idPointVote'=>$idUrne]);
        $query->setFetchMode(PDO::FETCH_ASSOC);
        $result = $query->fetch();
        return $result;
    }
    public function associeElectionUrne(int $idElection , int $idUrne)
    {
        $this->pdo->exec("INSERT INTO pointdevoteelection SET idVote='{$idElection}' , idPointVote='{$idUrne}'");
    }
    public function getLastElection(int $idUrne,$id)
    {
        $query=$this->pdo->prepare("SELECT * FROM election INNER JOIN pointdevoteelection WHERE idPointVote=:id AND election.idVote!=:idElection ORDER BY election.idVote DESC");
        $query->execute(['id'=>$idUrne,'idElection'=>$id]);
        $query->setFetchMode(PDO::FETCH_CLASS,Election::class);
        $result = $query->fetch();
        return $result;

    }
    public function findAllUrnesForElection($id)
    {
        $query= $this->pdo->prepare("SELECT * FROM pointdevote INNER JOIN pointdevoteelection WHERE idVote=:id");
        $query->execute(['id'=>$id]);
        $query->setFetchMode(PDO::FETCH_CLASS,$this->tableMapping);
        $result = $query->fetchAll();
        return $result;
    }

}