<?php
$pdo = new PDO("mysql:host=localhost;dbname=db_auth", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);