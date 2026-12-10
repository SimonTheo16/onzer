<?php 
session_start();
require_once __DIR__ . '/core/functions.php';

render('index', ['pageTitle' => 'Onzer — Toute ta musique', 'authLayout' => false, 'homeLayout' => true]);
?>
