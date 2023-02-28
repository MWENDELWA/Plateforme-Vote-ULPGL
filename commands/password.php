<?php
use App\connexion;
require dirname(__DIR__).'/vendor/autoload.php';
$date = new DateTimeImmutable('2023-02-28T12:25');
$dateFin = new DateTimeImmutable('2023-03-01T12:25');
 dd($date->format('d-m-Y'));
// dd(strtotime($date->format('Y-m-d H:i:s')) < strtotime($dateFin->format('Y-m-d H:i:s')));
// echo(strtotime($dateFin->format('Y-m-d H:i:s')));
// $d = date('Y-m-d H:i:s');
// dd($d);