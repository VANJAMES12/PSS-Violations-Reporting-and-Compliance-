<?php
	include('conn.php');
	
	$id=$_GET['id'];
	
	$firstname=$_POST['firstname'];
	$lastname=$_POST['lastname'];
	$address=$_POST['address'];
	$contact_number=$_POST['contact_number'];
    $price = $_POST['price'];
	$product_name = $_POST['product_name'];
	$quantity = $_POST['quantity'];
    $total = $price * $quantity;

	

	mysqli_query($conn,"update user set firstname='$firstname', lastname='$lastname', address='$address', contact_number='$contact_number', price='$price', product_name='$product_name', quantity='$quantity', total='$total' where userid='$id'");
	header('location:index.php');

?>