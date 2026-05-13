<?php
namespace App\Table;

use App\Model\PointdeVote;
use App\security\machineDontAllow;

class tablePointVote extends Table{
    protected $table = "PointdeVote";
    protected $tableMapping = PointdeVote::class;
    public function getStatusPointVote(string $ip):int
    {
        $query = $this->pdo->prepare("SELECT status FROM $this->table WHERE adresseIp=:ip");
        $query->execute(['ip'=>$ip]);
        $query->setFetchMode(\PDO::FETCH_CLASS ,$this->tableMapping);
        $result = $query->fetch();
        if($result == false){
            throw new machineDontAllow();
        }
        return $result->getStatus();
    }
}