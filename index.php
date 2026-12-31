<?php
require __DIR__ . '/connect.php';
?>

<!DOCTYPE html>
<html>

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>

<body>
	<header>
		<h1>Festivals</h1>
	</header>
	<main>
		<form method="post" action="add.php">
			<label>Festival name: <input type="text" name="festival_name"></label>
			<label>Days: <input type="number" name="days"></label>
			<label>City ID: <input type="number" name="city_id"></label>
			<button type="submit">Submit</button>
		</form>
		<h2>Diplaying Festivals</h2>
		<?php
		$sql = "SELECT festival_id, festival_name, days, city_id
FROM exam_festivals
RIGHT JOIN exam_cities
ON exam_festivals.city_id = exam_cities.city_id;";
		$result = $pdo->query($sql);
		if ($result->rowCount() > 0) {
			echo "<table><tr><th>Festival Names</th><th>Days</th></tr>";
			// Output data of each row
			while ($row = $result->fetch()) {
				echo "<tr>";
				echo "<td>" . $row['festival_name'] . "</td>";
				echo "<td>" . $row['days'] . "</td>";
				$id = $row['city_id'];
				$sql = 'SELECT city_name from exam_cities where city_id = $id';

				echo "</tr>";
			}
			echo "</table>";
			unset($result);
		} else {
			echo "No records found.";
		}
		?>
	</main>
</body>

</html>