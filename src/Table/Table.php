<?php
namespace App\Table;

use App\Table\Exception\notFoundException;
use PDO;

abstract class Table{

    protected  $pdo;
    protected $table = null;
    protected $tableMapping = null;
    public function __construct(\PDO $pdo)
    {
        if($this->table === null){
            throw new \Exception(" la classe ".get_class($this))."n'a pas de propriete table";
        }
        if($this->tableMapping === null){
            throw new \Exception(" la classe ".get_class($this))."n'a pas de propriete table";
        }
        $this->pdo= $pdo;
    }
    public function find(int $id)
    {
        $query = $this->pdo->prepare('SELECT * FROM '.$this->table.' WHERE id=:id');
        $query->execute(['id'=>$id]);
        $query->setFetchMode(\PDO::FETCH_CLASS ,$this->tableMapping);
        $result = $query->fetch();
        if($result == false){
            throw new \Exception("{$this->table}", $id);
        }
        return $result;
    }
    public function delete(int $id):void
    {
        $query=$this->pdo->prepare("DELETE FROM {$this->table} WHERE id=:id");
        $result=$query->execute(['id'=>$id]); 
        if($result == false){
            throw new \Exception("la suppression de l'id {$id} dans la table {$this->table} a etait impossible a realiser");
        } 
    }
    public function exist(string $field,$value, ?int $except=null):bool
    {
        $sql = "SELECT COUNT(id) FROM {$this->table} WHERE $field=?";
        $params =[$value];
        if($except !== null){
            $sql .= "AND id != ?";
            $params[]=$except;
        }
        $query=$this->pdo->prepare($sql);
        $query->execute($params);
        return (int)$query->fetch(PDO::FETCH_NUM)[0] > 0;
    }
    public function all():array
    {
        $sql = "SELECT * FROM {$this->table} ORDER BY name";
        return $this->pdo->query($sql,PDO::FETCH_CLASS,$this->tableMapping)->fetchAll();
    }
    public function create(array $data):int
    {
        $sqlparts=[];
        foreach($data as $k=>$value){
                 $sqlparts[]="$k=:$k";
        }
        $query=$this->pdo->prepare("INSERT INTO {$this->table} SET ".implode(", ",$sqlparts)."");
        $result=$query->execute($data); 
        return (int)$this->pdo->lastInsertId();
        if($result == false){
            throw new \Exception("Impossible d'enregistrer ces donnes dans la table {$this->table}");
        } 
    }
    public function update(array $data , int $id)
    {
        $sqlparts=[];
        foreach($data as $k=>$value){
                 $sqlparts[]="$k=:$k";
        }
        $query=$this->pdo->prepare("UPDATE {$this->table} SET ".implode(", ",$sqlparts)." WHERE id=:id");
        $result=$query->execute(array_merge($data,['id'=>$id])); 
        if($result == false){
            throw new \Exception("Impossible d'enregistrer ces donnes dans la table {$this->table}");
        } 
    }

}