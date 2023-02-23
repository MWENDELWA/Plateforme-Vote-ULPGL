<?php

use App\Router;


require '../vendor/autoload.php';
$whoops = new \Whoops\Run;
$whoops->pushHandler(new \Whoops\Handler\PrettyPageHandler);
$whoops->register();
define('VIEW_PATH', dirname(__DIR__) .'/view');
define('VIEW_STYLE',dirname(__DIR__).'/assets');
$router = new Router(VIEW_PATH);
$router->get("/","user/userlog-in","home")
        ->match("/user-login","user/userinfo","userinfo")
        ->match("/admin","auth/index","homeAdmin")
        ->get("/admin-sign-up","admin/adminsign-up","signUpAdmin")
        ->get("/admin-login","admin/adminlogin","adminlogin")
        ->match('/user-vote',"user/vote","userVote")
        ->post('/store-vote','user/test','storevote')
        ->run();