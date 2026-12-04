<?php
include "includes/header.php";
include "includes/db.php";
?>


<?php
$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM producten WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();
?>

<!-- <h1><?php $product['id']?></h1> -->

<?php if ($product) { ?>
    <div class="card">
        <img src="images/<?php echo$product['afbeelding']; ?>" alt="<?php echo$product['naam']; ?>">
        <div class="info">
            <h2><?php echo $product['naam']; ?></h2>
            <p class="prijs">&euro; <?php echo number_format($product['prijs'], 2, ',', '.'); ?></p>
            <p><?php echo $product['omschrijving']; ?></p>
            <a href="formulier.php?id=<?php echo $product['id']; ?>"><button>Bestellen</button></a>
        </div>
    </div>
<?php } else { ?>
    <p>Dit product bestaat niet.</p>
<?php } ?>

<?php include "includes/footer.php"; ?>
