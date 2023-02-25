<?php
use App\connexion;
require dirname(__DIR__).'/vendor/autoload.php';
echo(password_hash("1234",PASSWORD_BCRYPT));
echo("\n");
$e =password_hash("9234",PASSWORD_BCRYPT);
echo("\n");
dd(password_verify("9234",$e));