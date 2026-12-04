

<?php
 include "includes/header.php"; 
// Verbinding met de database. Dit bestand hoef je niet aan te passen.
// $pdo = new PDO("mysql:host=mysql_db;dbname=mijn_webshop;charset=utf8mb4", "root", "root");
// $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

?>

   <?php
   $path = "./images/";
   
include "includes/db.php";
$producten = $pdo->query("SELECT * FROM producten")->fetchAll();
echo "Er staan " . count($producten) . " producten in de database.";?>
<p>Bij ons vind je alle auto's die door de Red Bull brand zijn ontwikkeld en gelicensed.</p>

<div class="products">
<?php
foreach($producten as $product){
   ?>
   <div class = card>
      <div class = 'productnaam'> naam: <?php echo $product['naam'];?></div>
      <div class = 'prijs'> prijs: <?php echo $product['prijs'];?></div>
      <img src=<?php echo $path . $product['afbeelding'];?> />
       <a href="detail.php?id=<?php echo $product['id'];?>"><button>Details</button></a>


   </div>
<?php
}
?>
 </div>  
 <?php 
include ('includes/footer.php');
 ?>
 