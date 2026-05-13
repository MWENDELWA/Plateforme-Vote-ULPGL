<?php 
namespace App;

use App\security\forbiddenElection;
use App\security\forbiddenException;
use App\security\notAjax;
use App\security\voteException;

class Router {


    private $viewPath;
    private $router;
    public function __construct($viewPath)
    {
        $this->viewPath = $viewPath;
        $this->router = new \AltoRouter();
    }
    public function get(string $url, string $view, string $name=null):self
    {
        $this->router->map("GET",$url,$view,$name);
        return $this;
    }
    public function post(string $url, string $view, string $name=null):self
    {
        $this->router->map("POST",$url,$view,$name);
        return $this;
    }
    public function match(string $url, string $view, string $name=null):self
    {
        $this->router->map("POST|GET",$url,$view,$name);
        return $this;
    }
    public function url(string $name, array $params=[])
    {
        return $this->router->generate($name,$params);
    }
    public function run():self
    {
        $match = $this->router->match();
        
        $view = $match !== false ? $match['target'] : 'e404';
        $params = $view !=='e404'?$match['params']:'';
        $router = $this;
        $layout = 'layout/default';
        try{
            ob_start();
            require $this->viewPath.DIRECTORY_SEPARATOR.$view.".php";
            $content = ob_get_clean();
            require $this->viewPath.DIRECTORY_SEPARATOR. $layout .'.php';
            return $this;
        }catch(forbiddenException $e){
            header('Location: '.$router->url('homeAdmin').'?forbidden=1');
            exit();
        }catch(voteException $e){
            header('Location: '.$router->url('home').'?voteException =1');
            exit();
        }catch(forbiddenElection $e){
            header('Location: '.$router->url('error'));
            exit();
        }
    }
}