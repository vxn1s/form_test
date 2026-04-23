<?php

// Připojení k databázi a logice formuláře
// require_once zajistí, že soubor bude načten pouze jednou
// https://www.php.net/manual/en/function.require-once.php
// https://www.w3schools.com/php/keyword_require_once.asp
require_once "db.php";
require_once "forms.php";

?>

<!DOCTYPE html>
<html lang="cs">
<head>
    <!-- Nastavení kódování stránky -->
    <!-- https://www.w3schools.com/html/html_charset.asp -->
    <meta charset="UTF-8">

    <!-- Název stránky -->
    <title>Recenze her</title>

    <!-- Připojení CSS stylů -->
    <!-- https://www.w3schools.com/html/html_css.asp -->
    <link rel="stylesheet" href="style.css">
</head>
<body>


<?php if (!empty($errors)): ?>
    <!-- Výpis chyb (validace formuláře) -->
    <!-- https://www.php.net/manual/en/function.empty.php -->
    <div style="color:red;">
        <?php 
        // Projde všechny chyby a vypíše je
        // https://www.php.net/manual/en/control-structures.foreach.php
        foreach ($errors as $error) echo "<p>$error</p>"; 
        ?>
    </div>
<?php endif; ?>


<div class="container">

    <!-- Nadpis formuláře -->
    <h2>Přidat recenzi</h2>

    <div class="form-section">

        <!-- HTML formulář odesílaný metodou POST -->
        <!-- https://www.w3schools.com/html/html_forms.asp -->
        <form method="POST">

            <!-- Řádek s jménem a emailem -->
            <div class="form-row">
                <input type="text" name="name" placeholder="Jméno">
                <input type="email" name="email" placeholder="Email">
            </div>

            <!-- Název hry -->
            <div class="form-row">
                <input type="text" name="gamename" placeholder="Název hry">
            </div>

            <!-- Hodnocení pomocí radio buttonů -->
            <!-- https://www.w3schools.com/html/html_form_input_types.asp -->
            <div class="form-row rating-row">
                <label><input type="radio" name="rating" value="1">1</label>
                <label><input type="radio" name="rating" value="2">2</label>
                <label><input type="radio" name="rating" value="3">3</label>
                <label><input type="radio" name="rating" value="4">4</label>
                <label><input type="radio" name="rating" value="5">5</label>
            </div>

            <!-- Textová oblast pro recenzi -->
            <div class="form-row">
                <textarea name="message" placeholder="Text recenze"></textarea>
            </div>

            <!-- Tlačítka -->
            <div class="form-buttons">
                <button type="submit">Odeslat recenzi</button>
                <button type="reset">Vymazat</button>
            </div>

        </form>
    </div>

<hr>

<h2>Recenze</h2>

<?php foreach ($messages as $row): ?>
    <!-- Výpis jedné recenze -->
    <div class="review">

        <!-- Výpis názvu hry (ochrana proti XSS) -->
        <!-- https://www.php.net/manual/en/function.htmlspecialchars.php -->
        <!-- https://www.w3schools.com/php/func_string_htmlspecialchars.asp -->
        <h3><?= htmlspecialchars($row["gamename"]) ?></h3>

        <!-- Jméno autora -->
        <p><strong><?= htmlspecialchars($row["name"]) ?></strong></p>

        <!-- Text zprávy -->
        <p><?= htmlspecialchars($row["message"]) ?></p>

        <!-- Výpis hodnocení pomocí hvězdiček -->
        <p>
            <?php
            // Cyklus od 1 do 5 (počet hvězdiček)
            // https://www.php.net/manual/en/control-structures.for.php
            for ($i = 1; $i <= 5; $i++) {

                // Pokud je aktuální číslo menší nebo rovno ratingu → plná hvězda
                // jinak prázdná hvězda
                echo $i <= $row["rating"] ? "&#9733;" : "&#9734;";
            }
            ?>
        </p>

        
        <!-- Formulář pro smazání recenze -->
        <form method="POST" style="display:inline;">

            <!-- Skryté pole s ID recenze -->
            <!-- https://www.w3schools.com/tags/att_input_type_hidden.asp -->
            <input type="hidden" name="delete_id" value="<?= $row["id"] ?>">

            <!-- Tlačítko pro smazání -->
            <button type="submit" class="btn">Smazat recenzi</button>
        </form>

    </div>
<?php endforeach; ?>

</body>
</html>