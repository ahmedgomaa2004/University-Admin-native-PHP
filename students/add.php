<?php
include("../database/db.php");

$doctors = [];
$doctorResult = mysqli_query($conn, "SELECT id, name FROM doctors");
if ($doctorResult) {
	while ($row = mysqli_fetch_assoc($doctorResult)) {
		$doctors[] = $row;
	}
}


$courses = [];

$C_sql = "SELECT id, name FROM courses";
$coursesResult = mysqli_query($conn, $C_sql);
if ($coursesResult) {
	while ($row = mysqli_fetch_assoc($coursesResult)) {
		$courses[] = $row;
	}
}


if (isset($_POST["btn"])) {
	$name = $_POST["name"];
	$age = $_POST["age"];
	$address = $_POST["address"];
	$gender = $_POST["gender"];
	$doctor_id = $_POST["doctor_id"];
	$courses_selected = isset($_POST['courses']) ? $_POST['courses'] : [];

	$Sql = "INSERT INTO `students`(`id`, `age`, `address`, `gender`, `doctor_id`, `sname`) VALUES (NULL,$age,'$address','$gender',$doctor_id,'$name')";
	$insertResult = mysqli_query($conn, $Sql);

	if ($insertResult && !empty($courses_selected)) {
		$student_id = mysqli_insert_id($conn);
		foreach ($courses_selected as $course_id) {
			$sql_course = "INSERT INTO student_courses (student_id, courses_id) VALUES ($student_id, $course_id)";
			mysqli_query($conn, $sql_course);
		}
	}
}
?>

<?php include "../shared/fun.php" ?>

<?php auth(); ?>


<?php include "../shared/openpage.php" ?>
<?php include "../shared/navbar.php" ?>



<div class="center-box">
	<h2>Add New Student</h2>

	<?php
	if (isset($_POST["btn"])) {
		if ($insertResult) {
			echo '<svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
				<symbol id="check-circle-fill" fill="currentColor" viewBox="0 0 16 16">
					<path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
				</symbol>
				<symbol id="info-fill" fill="currentColor" viewBox="0 0 16 16">
					<path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm.93-9.412-1 4.705c-.07.34.029.533.304.533.194 0 .487-.07.686-.246l-.088.416c-.287.346-.92.598-1.465.598-.703 0-1.002-.422-.808-1.319l.738-3.468c.064-.293.006-.399-.287-.47l-.451-.081.082-.381 2.29-.287zM8 5.5a1 1 0 1 1 0-2 1 1 0 0 1 0 2z"/>
				</symbol>
				<symbol id="exclamation-triangle-fill" fill="currentColor" viewBox="0 0 16 16">
					<path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/>
				</symbol>
				</svg>
				<div id="alert-mem" class="alert alert-success d-flex align-items-center position-relative" role="alert">
				<svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Success:"><use xlink:href="#check-circle-fill"/></svg>
				<div>Student added successfully</div>
				<button type="button" class="btn-close ms-auto" style="position: absolute; top: auto; right: 12px;" aria-label="Close" data-bs-dismiss="alert"></button>
				</div>';

		} else {
			echo '<svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
				<symbol id="check-circle-fill" fill="currentColor" viewBox="0 0 16 16">
					<path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
				</symbol>
				<symbol id="info-fill" fill="currentColor" viewBox="0 0 16 16">
					<path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm.93-9.412-1 4.705c-.07.34.029.533.304.533.194 0 .487-.07.686-.246l-.088.416c-.287.346-.92.598-1.465.598-.703 0-1.002-.422-.808-1.319l.738-3.468c.064-.293.006-.399-.287-.47l-.451-.081.082-.381 2.29-.287zM8 5.5a1 1 0 1 1 0-2 1 1 0 0 1 0 2z"/>
				</symbol>
				<symbol id="exclamation-triangle-fill" fill="currentColor" viewBox="0 0 16 16">
					<path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/>
				</symbol>
				</svg>
				<div id="alert-mem" class="alert alert-danger d-flex align-items-center position-relative" role="alert">
				<svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Success:"><use xlink:href="#check-circle-fill"/></svg>
				<div>Thier are some errors</div>
				<button type="button" class="btn-close ms-auto" style="position: absolute; top: auto; right: 12px;" aria-label="Close" data-bs-dismiss="alert"></button>
				</div>';
		}
	}
	?>

	<form action="" method="POST">
		<div class="mb-3">
			<label for="name" class="form-label">Name</label>
			<input name="name" type="text" class="form-control" id="name" placeholder="Enter name">
		</div>
		<div class="mb-3">
			<label for="age" class="form-label">age</label>
			<input name="age" type="number" class="form-control" id="age" placeholder="Enter age">
		</div>
		<div class="mb-3">
			<label for="address" class="form-label">address</label>
			<input name="address" type="text" class="form-control" id="address" placeholder="Enter address">
		</div>
		<div class="mb-3">
			<label for="gender" class="form-label">Gender</label>
			<select name="gender" class="form-select" id="gender">
				<option value="male">Male</option>
				<option value="female">Female</option>
			</select>
		</div>

		<div class="mb-3"></div>
		<label for="gender" class="form-label">courses</label>
		<div class="border border-2 border-white px-5 py-2 d-flex flex-wrap gap-3 rounded justify-content-between">
			<?php foreach ($courses as $cou): ?>
				<div class="form-check form-check-inline ">
					<input class="form-check-input mb-0" style="margin-top: 9px;" type="checkbox" name="courses[]"
						value="<?= $cou['id'] ?>" id="course_<?= $cou['id'] ?>" ?>>
					<label class="form-check-label mt-1 mb-0" for="course_<?= $cou['id'] ?>">
						<?= htmlspecialchars($cou['name']) ?>
					</label>
				</div>
			<?php endforeach; ?>
		</div>

		<div class="mb-3">
			<label for="doctor_id" class="form-label">Doctor name</label>
			<select name="doctor_id" class="form-select" id="doctor_id" required>
				<option value="">select doctor</option>
				<?php foreach ($doctors as $doc): ?>
					<option value="<?= $doc['id'] ?>"><?= htmlspecialchars($doc['name']) ?></option>
				<?php endforeach; ?>
			</select>
		</div>
		<button name="btn" href="" class="btn btn-primary">Add</button>
	</form>
</div>





<?php include "../shared/closedpage.php" ?>