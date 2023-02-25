<?php
use App\Auth;
Auth::startSession();
Auth::checkVoteAuth();
$matricule = $_SESSION['authVote'];
dd($_POST);