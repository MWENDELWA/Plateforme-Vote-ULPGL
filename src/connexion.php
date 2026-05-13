<?php
namespace App;
use \PDO;
class connexion{

    public static function getPdo(): PDO
    {
       return new PDO('mysql:dbname=voteetudiant;host=localhost:3307','root','root',[
            PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
    }
}