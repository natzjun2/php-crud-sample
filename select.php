<?php
require 'db.php';

$stmt = $pdo->query("SELECT * FROM students");
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<html>
<body>

	<table border="1" width="100%">
		<tr>
		<th>Student ID</th>
		<th>Name</th>
		<th>Course</th>
	</tr>
<?php foreach ($students as $student) { ?>
		<tr>
			<td><?php echo $student['student_id']; ?></td>
			<td><?php echo $student['name']; ?></td>
			<td><?php echo $student['course']; ?></td>
		</tr>
	<?php } ?>


</table>
</body>
</html>

