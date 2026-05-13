<?php

use App\Router;


require '../vendor/autoload.php';
$whoops = new \Whoops\Run;
$whoops->pushHandler(new \Whoops\Handler\PrettyPageHandler);
$whoops->register();
define('VIEW_PATH', dirname(__DIR__) .'/view');
define('VIEW_STYLE',dirname(__DIR__).'/assets');
$router = new Router(VIEW_PATH);
$router->match("/","user/userlog-in","home")
        ->match("/user-login","user/userinfo","userinfo")
        ->match("/logout","user/logout","logout")
        ->match("/admin","admin/index","homeAdmin")
        ->get("/admin-sign-up","admin/adminsign-up","signUpAdmin")
        ->get("/admin-login","admin/adminhome","adminhome")
        ->match('/user-vote',"user/vote","userVote")
        ->post('/store-vote','user/test','storevote')
        ->get('/admin-logout','admin/logoutadmin','adminLogout')
        ->match('/admin-create','admin/createelection','adminCreateElection')
        ->get("/admin-overview","admin/electionoverview",'electionoverview')
        ->get("/admin-viewelection-[i:id]","admin/viewelection",'viewelection')
        ->get("/admin-urnes-[i:id]","admin/urneoverview","urneoverview")
        ->match("/admin-createUrne-[i:id]","admin/formcreateurne","createurne")
        ->match("/admin-createposte-[i:id]","admin/createposte","createposte")
        ->get("/admin-allposte-[i:id]","admin/allposte","allposte")
        ->get("/admin-candidat-[i:id]","admin/allcandidates","createcandidat")
        ->match("/admin-createcandidat-[i:id]","admin/createcandidate","formcreatecandidat")
        ->get("/admin-allvoters-[i:id]","admin/allvoters","allvoters")
        ->match("/admin-createvoters-[i:id]","admin/createvoter","createvoter")
        ->match("/admin-uploadElecteur-[i:id]","admin/uploadElecteur","uploadElecteur")
        ->get("/admin-lunch-[i:id]","admin/lunchstep1","step1")
        ->get("/admin-lunch2-[i:id]","admin/lunchstep2","step2")
        ->get("/admin-lunch3-[i:id]","admin/lunchstep3","step3")
        ->match("/admin-lunch4-[i:id]","admin/lunchstep4","step4")
        ->match("/admin-lancement-[i:id]","admin/electionlaunched","electionlunch")
        ->get("/admin-statistic-[i:id]","admin/statistics","statistics")
        ->match("/admin-settings-[i:id]","admin/settings","settings")
        ->match("/admin-deleteElection-[i:id]","admin/deleteElection","delete")
        ->get("/error","e404",'error')
        ->run();