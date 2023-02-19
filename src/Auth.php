<?php
namespace App;

use App\security\forbiddenException;

class Auth{

    public static function checkAuth()
    {
        if(session_status()===PHP_SESSION_NONE)
        {
                session_start();
        }
        if(!(isset($_SESSION['auth'])))
        {
           throw new forbiddenException();
        } 
    }
}