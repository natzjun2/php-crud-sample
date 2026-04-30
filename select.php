<?php
require 'db.php';

$stmt = $pdo->query("SELECT * FROM students");
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<html>
<body>
	<a href="/add_student.php">Add Student</a>
	<table border="1" width="100%">
		<tr>
		<th>Student ID</th>
		<th>Name</th>
		<th>Course</th>
		<th>Action</th>
	</tr>
<?php foreach ($students as $stud) { ?>
		<tr>
			<td><?php echo $stud['student_id']; ?></td>
			<td><?php echo $stud['name']; ?></td>
			<td><?php echo $stud['course']; ?></td>
			<td><a href="/delete.php?id=<?php echo $stud['student_id']; ?>" onclick="return confirm('Do you want to delete this recrod');">Delete</a></td>
		</tr>
	<?php } ?>

</table>
</body>
</html>

