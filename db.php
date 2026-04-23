<?php
$host = "localhost";
$dbname = "form_test";
$username = "root";
$password = "root";

// Vytvoření nového PDO připojení k MySQL databázi
    // DSN (Data Source Name) určuje typ databáze a parametry připojení
    // https://www.php.net/manual/en/class.pdo.php
    // https://www.w3schools.com/php/php_mysql_connect.asp
try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Nastavení režimu chyb – vyhazuje výjimky (lepší pro ladění)
    // https://www.php.net/manual/en/pdo.setattribute.php
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Zachycení chyby při připojení k databázi
    // https://www.php.net/manual/en/class.pdoexception.php

    // Ukončení skriptu a vypsání chybové hlášky
    // https://www.php.net/manual/en/function.die.php
    die("Chyba připojení: " . $e->getMessage());
}

/*kdyby se tabulka nevytvořila: 
    CREATE TABLE messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    gamename VARCHAR(100),
    message TEXT,
    rating INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
*/   