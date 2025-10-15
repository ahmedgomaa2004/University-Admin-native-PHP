<?php

include("../database/db.php");

$manger = [];
$doctorResult = mysqli_query($conn, "SELECT id, name FROM employees");
if ($doctorResult) {
	while ($row = mysqli_fetch_assoc($doctorResult)) {
		$manger[] = $row;
	}
}

if (isset($_GET["id"])) {
	$id = $_GET["id"];
	$sql = "SELECT e.*, m.name AS manager_name FROM employees e LEFT JOIN employees m ON e.manager_id = m.id where e.id = $id";
	$result = mysqli_query($conn, $sql);
	$row = mysqli_num_rows($result);
	if ($row > 0) {
		$emp = mysqli_fetch_assoc($result);
	}
	$name = $emp["name"];
	$age = $emp["age"];
	$gender = $emp["gender"];
	$doc_name = $emp["name"];
	$manager_id = $emp['manager_id'];
	$m_id= $emp['manager_id'];
}

if (isset($_POST["btn"])) {
	$namep = $_POST["name"];
	$agep = $_POST["age"];
	$genderp = $_POST["gender"];
	$managerp_id = $_POST["doctor_id"];

	$sql = "UPDATE employees SET age =$agep ,gender ='$genderp', manager_id = $managerp_id , name ='$namep' where id = $id;";
	$result = mysqli_query($conn, $sql);

	if ($result) {
		header("Location: edit.php?id=$id&updated=1");
	}
}



?>

<?php include "../shared/fun.php" ?>

<?php auth(); ?>

<?php include "../shared/openpage.php" ?>
<?php include "../shared/navbar.php" ?>

<div class="center-box">
	<h2>Edit employee</h2>

	<?php
	if (isset($_GET["updated"])) {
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
			<div>employee updated successfully</div>
			<button type="button" class="btn-close ms-auto" style="position: absolute; top: auto; right: 12px;" aria-label="Close" data-bs-dismiss="alert"></button>
			</div>';
	}
	?>

	<form method="POST" action="">
		<div class="mb-3">
			<label for="name" class="form-label">Name</label>
			<input name="name" type="text" value="<?= htmlspecialchars($name) ?>" class="form-control" id="name"
				placeholder="Enter name">
		</div>
		<div class="mb-3">
			<label for="age" class="form-label">Age</label>
			<input name="age" type="number" value="<?= htmlspecialchars($age) ?>" class="form-control" id="age"
				placeholder="Enter age">
		</div>
		<div class="mb-3">
			<label for="gender" class="form-label">Gender</label>
			<select name="gender" class="form-select" id="gender">
				<option <?php $gender == "male" ? print ("selected") : "" ?>>Male </option>
				<option <?php $gender == "female" ? print ("selected") : "" ?>>Female</option>
			</select>
		</div>
		<div class="mb-3">
			<label for="doctor_id" class="form-label">Manger name</label>
			<select name="doctor_id" class="form-select" id="doctor_id" required>
				<option value="">select doctor</option>
				<?php foreach ($manger as $man): ?>
					<option value="<?= $man['id'] ?>" <?php $man["id"] == $m_id ? print ("selected") : "" ?>><?= htmlspecialchars($man['name']) ?></option>
				<?php endforeach; ?>
			</select>man
		</div>
		<button name="btn" type="submit" class="btn btn-primary">Update<button>
	</form>
</div>

<?php


?>



<?php include "../shared/closedpage.php" ?>