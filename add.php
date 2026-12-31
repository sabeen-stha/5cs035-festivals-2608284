<?php
	require __DIR__ . '/connect.php';
	if ($_SERVER["REQUEST_METHOD"] == "POST") {
	    $festival_name = $_POST['festival_name'];
	    $days = $_POST['days'];
	    $city_id = $_POST['city_id'];
	}

	try {
	  $sql = "INSERT INTO exam_festivals(festival_name, days, city_id) VALUES (:festival_name, :days, :city_id)";
	  // Prepare the SQL query template
	  $stmt = $pdo->prepare($sql);
	  // Bind parameters
	  $stmt->bindParam(':festival_name', $festival_name, PDO::PARAM_STR);
	  $stmt->bindParam(':days', $days, PDO::PARAM_INT);
	  $stmt->bindParam(':city_id', $city_id, PDO::PARAM_INT);
	  $stmt->execute();
	  echo "Added new festival return to main page";
	} catch(PDOException $e) {
	  echo "Error: " . $e->getMessage();
	}

	$stmt = null;
	$conn = null;
?>