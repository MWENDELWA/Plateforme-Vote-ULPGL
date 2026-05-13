<?php 
namespace App;
class URL {

    public static function getUrl(string $name, ?int $default = null):?int
    {
        if(!isset($_GET["$name"])) return $default;
        if($_GET["$name"] === '0') return 0;
        if(!filter_var($_GET["$name"],FILTER_VALIDATE_INT)){
            throw new \Exception("le parametre $name n'est pas valide ");
        }
        return (int)$_GET["$name"];
    }
    public static function getUrlPositif(string $name, ?int $default = null):?int
    {
        $params = self::getUrl($name,$default);
        if($params !== null && $params <= 0){
            throw new \Exception("le parametre $name n'est pas un entier positif");
        }
        return $params;
    }
}