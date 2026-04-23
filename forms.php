<?php
// Načtení souboru s připojením k databázi
// require_once zajistí, že se soubor načte pouze jednou
// https://www.w3schools.com/php/keyword_require_once.asp
// https://www.php.net/manual/en/function.require-once.php
require_once "db.php";


// =========================
// SMAZÁNÍ RECENZE
// =========================

// Kontrola, zda byl odeslán formulář metodou POST a existuje delete_id
// $_SERVER["REQUEST_METHOD"] – zjistí typ HTTP požadavku
// https://www.w3schools.com/php/php_superglobals_server.asp
// https://www.php.net/manual/en/reserved.variables.server.php
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete_id"])) {

    // intval převede hodnotu na celé číslo (ochrana proti špatnému vstupu)
// https://www.w3schools.com/php/func_var_intval.asp
// https://www.php.net/manual/en/function.intval.php
    $delete_id = intval($_POST["delete_id"]);

    // Připravený SQL dotaz (prepared statement) – ochrana proti SQL injection
    // https://www.w3schools.com/php/php_mysql_prepared_statements.asp
    // https://www.php.net/manual/en/pdo.prepare.php
    $stmt = $pdo->prepare("DELETE FROM messages WHERE id = :id");

    // Provede dotaz s parametrem
    // https://www.php.net/manual/en/pdostatement.execute.php
    $stmt->execute([":id" => $delete_id]);
}


// =========================
// PŘIDÁNÍ RECENZE
// =========================

// Pokud je POST a NENÍ delete_id → jedná se o přidání
if ($_SERVER["REQUEST_METHOD"] === "POST" && !isset($_POST["delete_id"])) {

    // trim odstraní mezery na začátku a konci
    // ?? (null coalescing operator) nastaví výchozí hodnotu
    // https://www.w3schools.com/php/func_string_trim.asp
    // https://www.php.net/manual/en/migration70.new-features.php
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $gamename = trim($_POST["gamename"] ?? "");
    $message = trim($_POST["message"] ?? "");

    // Kontrola existence ratingu + převod na číslo
    $rating = isset($_POST["rating"]) ? intval($_POST["rating"]) : 0;

    // Pole pro ukládání chyb
    $errors = [];

    // Validace vstupů
    // empty – kontrola prázdné hodnoty
    // https://www.w3schools.com/php/func_var_empty.asp
    if (empty($name)) $errors[] = "Jméno je povinné";

    // Validace emailu pomocí filter_var
    // https://www.w3schools.com/php/filter_validate_email.asp
    // https://www.php.net/manual/en/function.filter-var.php
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Neplatný email";

    if (empty($gamename)) $errors[] = "Název hry je povinný";
    if (empty($message)) $errors[] = "Zpráva je povinná";

    // Kontrola rozsahu hodnocení
    if ($rating < 1 || $rating > 5) $errors[] = "Hodnocení musí být 1–5";

    // Pokud nejsou chyby → uloží se do DB
    if (empty($errors)) {

        // SQL INSERT dotaz
        $sql = "INSERT INTO messages (name, email, gamename, message, rating)
                VALUES (:name, :email, :gamename, :message, :rating)";

        // Prepared statement
        $stmt = $pdo->prepare($sql);

        // Vykonání dotazu s parametry
        $stmt->execute([
            ":name" => $name,
            ":email" => $email,
            ":gamename" => $gamename,
            ":message" => $message,
            ":rating" => $rating
        ]);

        // Přesměrování (POST-Redirect-GET pattern)
        // zabrání opětovnému odeslání formuláře
        // https://www.w3schools.com/php/func_network_header.asp
        // https://www.php.net/manual/en/function.header.php
        header("Location: " . $_SERVER["PHP_SELF"]);
        exit;
    }
    
}


// =========================
// NAČTENÍ RECENZÍ
// =========================

// SQL SELECT dotaz – načtení všech recenzí
// ORDER BY – seřazení podle data (nejnovější první)
// https://www.w3schools.com/sql/sql_orderby.asp
$stmt = $pdo->query("SELECT * FROM messages ORDER BY created_at DESC");

// fetchAll – vrátí všechny výsledky jako pole
// PDO::FETCH_ASSOC – asociativní pole (sloupec => hodnota)
// https://www.w3schools.com/php/php_mysql_select.asp
// https://www.php.net/manual/en/pdostatement.fetchall.php
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>