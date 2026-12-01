<?php
include "includes/header.php";
include "includes/db.php";
?>


<form action = "bedankt.php" method= "post" class="formulier">
    <div class="veld">
    <label for="voornaam">Voornaam</label>
    <input type="text" id="voornaam" name="voornaam" placeholder="Bijvoorbeeld: Sanne" required>
</div>

<div class="veld">
    <label for="achternaam">Achternaam</label>
    <input type="text" id="achternaam" name="achternaam" required>
</div>
<div class="veld">
    <label for="email">E-mailadres</label>
    <input type="email" id="email" name="email" required>
</div>
<div class="veld">
    <input type="checkbox" id="voorwaarden" name="voorwaarden" required>
    <label for="voorwaarden">Ik ga akkoord met de voorwaarden</label>
</div>

<input type="submit" value="Bestelling plaatsen" class="knop">
</form>
<?php
include "includes/footer.php";
?>