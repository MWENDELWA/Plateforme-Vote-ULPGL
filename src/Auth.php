<?php
namespace App;

use App\security\forbiddenException;
use App\security\notAjax;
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
    public static function checkMatriculeAuth(){
        Auth::startSession();
        if(!(isset($_SESSION['matricule']))){
            throw new voteException();
        }
    }
    public static function checkVoteAuthAjax():bool{
        Auth::startSession();
        if(!(isset($_SESSION['authVote']))){
            return false;
        }
        return true;
    }
    public static function startSession(){
        if(session_status()===PHP_SESSION_NONE)
        {
                session_start();
        }
    }
}