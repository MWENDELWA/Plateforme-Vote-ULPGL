<?php
namespace App;

use App\security\forbiddenException;
use App\security\voteException;

class Auth{

    public static function checkAuth()
    {
        Auth::startSession();
        if(!(isset($_SESSION['auth'])))
        {
           throw new forbiddenException();
        } 
    }
    public static function checkVoteAuth(){
        Auth::startSession();
        if(!(isset($_SESSION['authVote']))){
            throw new voteException();
        }

    }
    public static function startSession(){
        if(session_status()===PHP_SESSION_NONE)
        {
                session_start();
        }
    }
}