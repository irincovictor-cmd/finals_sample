<?php
include "connection.php";


if ($_SERVER['REQUEST_METHOD'] === 'POST') {


   $product_name = $_POST['name'] ?? "";
   $product_stocks = $_POST['stock'] ?? "";
   $date_of_delivery = $_POST['date_delivery'] ?? "";
   $product_status = $_POST['status'] ?? "";


   // Image upload
   $uploadDir = "uploads/";
   $photoPath = null;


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


   // Check if product exists
   $checkProductIfExist = mysqli_query($connection, "SELECT * FROM products WHERE product_name = '$product_name'");
  
   if (mysqli_num_rows($checkProductIfExist) > 0) {
       echo "<script>alert('Product name already exists!');</script>";
       echo "<script>window.location.href='dashboard.php';</script>";
       exit;
   }


   // Insert product with image
   $sql = "INSERT INTO products(product_name, product_stocks, date_of_delivery, product_status, product_image)
           VALUES ('$product_name', '$product_stocks', '$date_of_delivery', '$product_status', '$photoPath')";


   if (mysqli_query($connection, $sql)) {
       echo "<script>alert('Product added successfully!');</script>";
       echo "<script>window.location.href='dashboard.php';</script>";
   } else {
       echo "<script>alert('Error adding product!');</script>";
       echo "<script>window.location.href='dashboard.php';</script>";
   }
}
?>
