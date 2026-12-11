<?php
include "includes/header.php";
include "includes/db.php";


$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM producten WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();
?>


<?php if ($product): ?>
    <div class = 'productnaam'> naam: <?php echo $product['naam'];?></div>
    <div class = 'prijs'> prijs: &euro; <?php echo $product['prijs'];?></div>
    <form action="bedankt.php" method="post" class="formulier">

        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">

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
    <label for="aantal">Aantal</label>
    <input type="number" id="aantal" name="aantal" min="1" max="10" value="1" required>
      </div>

        <div class="veld">
            <input type="checkbox" id="voorwaarden" name="voorwaarden" required>
            <label for="voorwaarden">Ik ga akkoord met de voorwaarden</label>
        </div>


        <input type="submit" value="Bestelling plaatsen" class="knop">
    </form>
<?php else: ?>
    <p>Geen geldig product geselecteerd.</p>
<?php endif; ?>

<?php
include "includes/footer.php";
?>
