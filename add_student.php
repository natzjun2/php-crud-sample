<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
	$name = $_POST['name'];
	$course = $_POST['course'];

	$statement = $pdo->prepare("INSERT INTO students (name, course) VALUES(?, ?)");
	$statement->execute([$name, $course]);

	echo "Record saved!";
}

?>


<html>
<body>
<div>

<a href="/select.php">List of Students</a>

<form method="POST">
<div><span>Name</span><input type="text" name="name" required></div>
<div><span>Course</span><input type="text" name="course" required></div>
<div><input type="submit" value="Submit"></div>

</form>

</div>

</body>
</html>