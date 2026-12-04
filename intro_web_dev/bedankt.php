<?php
include "includes/header.php";
include "includes/db.php";
?>

<?php
// Gegevens uit het formulier
$voornaam = htmlspecialchars($_POST['voornaam'] ?? '');
$aantal = (int) ($_POST['aantal'] ?? 1); // (int) maakt er altijd een heel getal van

// Zoek het bestelde product op in de database
$id =  $_POST['product_id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM producten WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

?>
<?php if ($product): ?>
    <h2>Bedankt, <?php echo $voornaam; ?>!</h2>
    <p>Je bestelling van de <strong><?php echo htmlspecialchars($product['naam']); ?></strong> is ontvangen.</p>
<?php else: ?>
    <p>Er is geen geldig product gevonden voor deze bestelling.</p>
<?php endif; ?>
<?php $totaal = $aantal * $product['prijs']; ?>
<p>
    Aantal: <?php echo htmlspecialchars($aantal); ?><br>
    Totaal: &euro; <?php echo number_format($totaal, 2, ',', '.'); ?>
</p>




<?php
include "includes/footer.php";
?>