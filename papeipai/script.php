<?php
require_once 'player.php';
require_once 'game.php';


$human = new Human();
$ai = new AI();
$ai2 = new AI();
$ai3 = new AI();
$game = new Game([$human, $ai, $ai2, $ai3]);

$game->start();