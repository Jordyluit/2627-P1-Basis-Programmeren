<?php
include "includes/header.php";
include "includes/db.php";
?>


<?php
$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM producten WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

print_r($id);
print_r($product);
?>

<h1><?php $product['id']?></h1>

<a href="formulier.php"><button>Buy Now</button></a>
<?php
include "includes/footer.php";
?>
<a href="index.php"><button>thuis</button></a>