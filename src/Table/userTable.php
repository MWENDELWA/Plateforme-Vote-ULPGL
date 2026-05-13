<?php 
namespace App\Table;

use App\Model\User;

final class userTable extends Table{

    protected $table = "administrateurs";
    protected $tableMapping = User::class;
     public function findByUsename(string $username): ?User
     {
        $query = $this->pdo->prepare("SELECT * FROM personnes INNER JOIN ".$this->table." ON personnes.idPers = $this->table.idPers". " WHERE personnes.nom=:username");
        $query->execute(['username'=>$username]);
        $query->setFetchMode(\PDO::FETCH_CLASS ,$this->tableMapping);
        $result = $query->fetch();
        if($result == false){
            throw new \Exception();
        }
        return $result;
     }
     public function findAdminById(int $id):?User{
        $query = $this->pdo->prepare('SELECT * FROM personnes WHERE idPers=:id');
        $query->execute(['id'=>$id]);
        $query->setFetchMode(\PDO::FETCH_CLASS ,$this->tableMapping);
        $result = $query->fetch();
        if($result == false){
            throw new \Exception();
        }
        return $result;
     }
}