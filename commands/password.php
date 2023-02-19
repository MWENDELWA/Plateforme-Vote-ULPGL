<?php
use App\connexion;
require dirname(__DIR__).'/vendor/autoload.php';
$faker = Faker\Factory::create('fr_FR');
$pdo = connexion::getPdo();
dd($pdo->query("SELECT idPers FROM administrateurs")->fetchAll(PDO::FETCH_ASSOC));