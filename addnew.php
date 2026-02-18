<?php
	include('conn.php');
	
	$student_name =$_POST['student_name'];
	$student_id=$_POST['student_id'];
	$grade=$_POST['grade'];
	$violation_type=$_POST['violation_type'];
    $severity = $_POST['severity'];
    $status = $_POST['status'];
    $date = $_POST['date'];
     $time = $_POST['time'];
    $description = $_POST['description'];
 $errors = [];
 $uploaded_files = [];



	mysqli_query($conn,"insert into user (student_name, student_id, grade, violation_type, severity, status, date, time, description, errors, uploaded_files) values ('$student_name', '$student_id', '$grade', '$violation_type', '$severity', '$status', '$date', '$time', '$description',    '$errors', '$uploaded_files')");
	header('location:Violation  Reports.php');

?>