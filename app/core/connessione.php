<?php 
  try {
    $db = new PDO("mysql:host=lab.isit100.fe.it; dbname=info5p2627_proj_gare; charset=utf8", "info5p2627", "[Mi]ngh1ni");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  } catch(PDOException $e) {
    die("Errore di connessione: " . $e->getMessage());
  }