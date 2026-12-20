<?php
   // Credentials live in config.php at the repo root (not committed).
   // Copy config.example.php to config.php and fill in your own values.
   $config_file = __DIR__ . '/../../config.php';
   if (!file_exists($config_file)) {
       exit('Missing config.php - copy config.example.php to config.php and fill it in.');
   }
   $config = require $config_file;

   $dsn = 'mysql:host=' . $config['db_host'] . ';dbname=event_tracker';
   $username = $config['db_user'];
   $password = $config['db_pass'];

   try {
       $db = new PDO($dsn, $username, $password);
   } catch (PDOException $e) {
       $error_message = $e->getMessage();
       echo 'Error Message ' . $error_message;
       exit();
   }
?>
