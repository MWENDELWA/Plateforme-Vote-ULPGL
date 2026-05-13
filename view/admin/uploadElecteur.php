<?php

use App\connexion;
use App\Table\etudiantTable;
use App\Table\personneTable;

$target_dir = __DIR__.DIRECTORY_SEPARATOR."uploads".DIRECTORY_SEPARATOR;
$id = (int)$params['id'];
if(isset($_FILES['electeur'])){
    $target_file = $target_dir . basename($_FILES["electeur"]["name"]);
    $FileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));
    // if (file_exists($target_file)) {
    //     $error = "Veuillez renommer votre fichier pour resoudre le conflit";
    //     header("Location: ".$router->url("allvoters",['id'=>$id])."?error=$error");
    //     exit();
    //   }
    // Check file size
    if ($_FILES["electeur"]["size"] > 5120000) {
        $error = "le fichier que vous avez charger est trop grand";
        header("Location: ".$router->url("allvoters",['id'=>$id])."?error=$error");
        exit();
      }
      // Allow certain file formats
     
    if($FileType != "csv" && $FileType != "tsv" ) {
        $error = "nous ne supportons pas ce genre de fichier";
        header("Location: ".$router->url("allvoters",['id'=>$id])."?error=$error");
        exit();
    }
    if(move_uploaded_file($_FILES["electeur"]["tmp_name"], $target_file)){
        $error = "fichier uploader avec sucees";
        $lignes = file($target_file);
        foreach($lignes as $k =>$ligne){
            $lignes[$k] = (explode(",",$ligne));
        }
        $table = new personneTable(connexion::getPdo());
        $etudiantTable = new etudiantTable(connexion::getPdo());
        // 
        if($lignes[0][0] == "Nom" && (intval($lignes[0][6])==0)){
               array_shift($lignes);
        }
        foreach($lignes as $k => $ligne){
            $test = $etudiantTable->testMatricule(intval($ligne[6]));
            if($test == 0){
                if($ligne[3] =="M" || $ligne[3]=="F" || $ligne[3]=="m" || $ligne[3]=="f"){
                    $ligne[3] = strtoupper($ligne[3]);
                    $etudiantTable->createEtudiant($table,$ligne[0],$ligne[1],$ligne[2],$ligne[3],$ligne[4],$ligne[5],intval($ligne[6]));
                }
            }
        }
        unlink($target_file);
        header("Location: ".$router->url("allvoters",['id'=>$id])."?error=$error");
        exit();
    }else{
        $error = "fichier non uploader";
        header("Location: ".$router->url("allvoters",['id'=>$id])."?error=$error");
        exit();
    }
}else{
    $error = "le fichier que vous avez charger est trop grand!!";
    header("Location: ".$router->url("allvoters",['id'=>$id])."?error=$error");
    exit();
}

?>