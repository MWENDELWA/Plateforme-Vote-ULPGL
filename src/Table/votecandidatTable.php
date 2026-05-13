<?php
namespace App\Table;

use App\connexion;
use App\Model\Etudiant;
use App\Model\votecandidat;
use App\security\candidatDejaDefinie;
use App\security\candidatNotFound;
use Exception;
use PDO;

class votecandidatTable extends Table{
    protected $table = "votecandidat";
    protected $tableMapping = votecandidat::class;
    public function findCandidatsByMatricule($matricule)
    {
        $query=$this->pdo->prepare("SELECT * FROM $this->table WHERE matricule=:matricule");
        $query->execute(['matricule'=>$matricule]);
        $query->setFetchMode(\PDO::FETCH_CLASS,$this->tableMapping);
        $result = $query->fetch();
        if($result == false){
            throw new candidatNotFound();
        }
        return $result;
    }
    public function createCandidat($idVote, $matricule)
    {
        $query = $this->pdo->prepare("INSERT INTO $this->table SET idvote=:id, matricule=:matricule");
        $query->bindParam(":id",$idVote);
        $query->bindParam(":matricule",$matricule);
        $query->execute();
    }
    public function createCandidatWithImage($id,$matricule,$file,$isNotSecondaire)
    {
        if($isNotSecondaire){
            $this->createCandidat($id,$matricule);
        }
        $target_dir = dirname(dirname(__DIR__)).DIRECTORY_SEPARATOR."public".DIRECTORY_SEPARATOR."assets".DIRECTORY_SEPARATOR."img".DIRECTORY_SEPARATOR;
        
        $target_file = $target_dir . basename($file["name"]);
        $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));
        if (file_exists($target_file)) {
           $error = "Veuillez renomer votre fichier car un autre fichier existe avec le meme nom";
           return $error;
       }
       if ($file["size"] > 5120000) {
        $error = "le fichier que vous avez charger est trop grand";
        return $error;
      }
      if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
        && $imageFileType != "gif" ) {
        return "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
        }
        if (move_uploaded_file($file["tmp_name"], $target_file)) {
            $etudiantTable = new etudiantTable(connexion::getPdo());
            $candidat = $etudiantTable->findEtudiantByMatricule($matricule);
            $target = "..".DIRECTORY_SEPARATOR."assets".DIRECTORY_SEPARATOR."img".DIRECTORY_SEPARATOR.basename($file["name"]);
            $etudiantTable->updateIcone($target,$candidat->getIdPers());
            return 1;
          } else {
            return "Sorry, there was an error uploading your file.";
          }
    }
    public function createCandidatWithRef($idVote,$matricule,$matriculeRef)
    {
        $query = $this->pdo->prepare("INSERT INTO $this->table SET idVote=:id, matricule=:matricule, candidatRef=:ref");
        $query->bindParam(":id",$idVote);
        $query->bindParam(":matricule",$matricule);
        $query->bindParam(":ref",$matriculeRef);
       
        $query->execute();
    }
    public function createCandidatWithImageRef($idVote,$matricule,$matriculeRef,$file){
        $this->createCandidatWithRef($idVote,$matricule,$matriculeRef);
        $this->createCandidatWithImage($idVote,$matricule,$file,false);
    }
    public function testRelation($matricule,$idVote):int
    {
        $query=$this->pdo->prepare("SELECT COUNT(idVote) AS relation FROM $this->table WHERE idVote=:id AND matricule=:matricule");
        $query->execute(['id'=>$idVote,'matricule'=>$matricule]);
        $query->setFetchMode(PDO::FETCH_OBJ);
        $result = $query->fetch();
        if((int)$result->relation > 0){
             throw new candidatDejaDefinie();
        }
        return $result->relation;

    }
    public function updateStatusCandidat($idPers, $status,$nomPoste,$idElection)
    {
        try{
            $query = $this->pdo->prepare("INSERT INTO statuspersonne SET idPers=:idPers, idStatus=:stat, idVote=:id, commentaire=:com");
            $query->bindParam(":idPers",$idPers);
            $query->bindParam(":stat",$status);
            $query->bindParam(":id",$idElection);
            $query->bindParam(":com",$nomPoste);
            $query->execute();
        }catch(Exception $e){
              dd("probleme avec la requette sql");
        }
        

    }
    public function updateVoixCandidat($matricule,$electionId)
    {
        $voix = $this->findVoix($matricule,$electionId)+1;
        $query = $this->pdo->prepare("UPDATE $this->table SET voixObtenue=:voix WHERE matricule=:matricule AND idVote=:id");
        $query->bindParam(":voix",$voix);
        $query->bindParam(":matricule",$matricule);
        $query->bindParam(":id",$electionId);
        $query->execute();
    }
    public function findVoix($matricule,$electionId)
    {
        $query =$this->pdo->prepare("SELECT voixObtenue FROM $this->table WHERE matricule=:matr AND idVote=:id");
        $query->execute(['matr'=>$matricule,'id'=>$electionId]);
        $query->setFetchMode(PDO::FETCH_ASSOC);
        $result = $query->fetch();
        return((int)$result['voixObtenue']);
    }
    public function initialiseDepouillement($electionId)
    {
        $initial =0;
        $query= $this->pdo->prepare("UPDATE $this->table SET voixObtenue=:voix WHERE idVote=:id ");
        $query->bindParam(":voix",$initial);
        $query->bindParam(":id",$electionId);
        $query->execute();
    }
    public function findVoixCandidat($matricule,$electionId)
    {
        $query=$this->pdo->prepare("SELECT voixObtenue FROM $this->table WHERE matricule=:matricule AND idVote=:id");
        $query->execute(['matricule'=>$matricule,'id'=>$electionId]);
        $query->setFetchMode(PDO::FETCH_ASSOC);
        $result = $query->fetch();
        return (int)$result['voixObtenue'];
    }
}  
?>