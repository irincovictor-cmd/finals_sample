
<?php


include "connection.php";


if($_SERVER["REQUEST_METHOD"] == "POST") {


   $id = $_POST['id'];
   $name = $_POST['name'];
   $stock = $_POST['stock'];
   $date = $_POST['date_delivery'];
   $status = $_POST['status'];


   // Get current product info
   $getProduct = mysqli_query($connection, "SELECT * FROM products WHERE id='$id'");
   $row = mysqli_fetch_assoc($getProduct);
   $currentName = $row['product_name'];
   $currentImage = $row['product_image']; // existing image path


   // Check if product name changed and if new name already exists
   if($name !== $currentName) {
       $checkProduct = mysqli_query($connection, "SELECT * FROM products WHERE product_name='$name'");
       if(mysqli_num_rows($checkProduct) > 0) {
           echo "<script>alert('Product name already exists!');</script>";
           echo "<script>window.location.href='dashboard.php';</script>";
           exit();
       }
   }


   // Image upload
   $uploadDir = "uploads/";
   $photoPath = $currentImage; // default to existing image


   if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
       if (!file_exists($uploadDir)) {
           mkdir($uploadDir, 0777, true);
       }


       $fileName = basename($_FILES["image"]["name"]);
       $fileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
       $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'tiff']; // all common image types


       if (in_array($fileType, $allowedTypes)) {
           $uniqueName = uniqid('product_') . "_" . $fileName;
           $targetFile = $uploadDir . $uniqueName;


           if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
               $photoPath = $targetFile;


               // Optionally delete old image if it exists
               if($currentImage && file_exists($currentImage)) {
                   unlink($currentImage);
               }


           } else {
               echo "<script>alert('Error uploading image.');</script>";
               echo "<script>window.location.href='dashboard.php';</script>";
               exit;
           }
       } else {
           echo "<script>alert('Invalid image type. Allowed: JPG, JPEG, PNG, GIF, WebP, BMP, TIFF');</script>";
           echo "<script>window.location.href='dashboard.php';</script>";
           exit;
       }
   }


   // Update product with new values
   $sql = "UPDATE products
           SET product_name='$name',
               product_stocks='$stock',
               date_of_delivery='$date',
               product_status='$status',
               product_image='$photoPath'
           WHERE id='$id'";


   if(mysqli_query($connection, $sql)) {
       header("Location: dashboard.php");
       exit();
   } else {
       echo "Error updating product: " . mysqli_error($connection);
   }
}
?>
// include "connection.php";


// if($_SERVER["REQUEST_METHOD"] == "POST"){


// $id = $_POST['id'];
// $name = $_POST['name']; //aces4
// $stock = $_POST['stock'];
// $date = $_POST['date_delivery'];
// $status = $_POST['status'];




// $getProduct = mysqli_query($connection, "SELECT product_name FROM products WHERE id='$id'");
// $row = mysqli_fetch_assoc($getProduct);
// $currentName = $row['product_name']; //aces




// if($name !== $currentName){


// $checkProduct = mysqli_query($connection,
// "SELECT * FROM products WHERE product_name='$name'"
// );


// if(mysqli_num_rows($checkProduct) > 0){
// echo "<script>
alert('Product name already exists!');
</script>";
// echo "<script>
window.location.href = 'dashboard.php';
</script>";
// exit();
// }


// }


// // Update product
// $sql = "UPDATE products
// SET product_name='$name',
// product_stocks='$stock',
// date_of_delivery='$date',
// product_status='$status'
// WHERE id='$id'";


// if(mysqli_query($connection,$sql)){
// header("Location: dashboard.php");
// exit();
// }else{
// echo "Error updating product: " . mysqli_error($connection);
// }


// }
?>
