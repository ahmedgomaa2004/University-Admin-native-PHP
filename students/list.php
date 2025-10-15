<?php
include "../database/db.php";

$sql = "SELECT 
    s.id,
    s.age,
    s.address,
    s.gender,
    s.sname,
    d.name AS doctor_name,
    IFNULL(GROUP_CONCAT(c.name SEPARATOR ', '), '--') AS courses,
    IFNULL(SUM(c.hours), 0) AS total_hours
FROM students s
LEFT JOIN doctors d ON s.doctor_id = d.id
LEFT JOIN student_courses sc ON s.id = sc.student_id
LEFT JOIN courses c ON sc.courses_id = c.id
GROUP BY s.id, s.age, s.address, s.gender, s.sname, d.name;";

$results = mysqli_query($conn, $sql);



if (isset($_GET['id'])) {
  $id = $_GET['id'];
  mysqli_query($conn, "DELETE FROM student_courses WHERE student_id = $id");
 
  $Sql = "DELETE FROM students WHERE id = $id";
  $deleteResult = mysqli_query($conn, $Sql);
  if ($deleteResult) {
    header("Location: list.php");
  }
}


?>
<?php include "../shared/fun.php" ?>

<?php auth(); ?>

<?php include "../shared/openpage.php" ?>
<?php include "../shared/navbar.php" ?>

<div class="center-box">
  <h2 class="text-center mb-4">List All Student</h2>
  <table class="table table-dark table-striped text-center align-middle">
    <thead>
      <tr>
        <th>Id</th>
        <th>Name</th>
        <th>Age</th>
        <th>Address</th>
        <th>Gender</th>
        <th>Courses</th>
        <th>total hours</th>
        <th>Doctor</th>
        <?php if ($_SESSION['role'] == "admin") { ?>
          <th>Actions</th>
        <?php } ?>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($results as $obj => $students): ?>
        <tr>
          <td><?= $obj + 1?></td>
          <td><?= $students['sname'] ?></td>
          <td><?= $students['age'] ?></td>
          <td><?= $students['address'] ?></td>
          <td><?= $students['gender'] ?></td>
          <td><?= $students['courses'] ?></td>
          <td><?= $students['total_hours'] ?></td>
          <td><?= $students['doctor_name'] == "" ? "no one" : $students['doctor_name'] ?></td>
          <?php if ($_SESSION['role'] == "admin") { ?>
            <td>
              <a href="?id=<?= $students['id'] ?>" class="btn btn-danger btn-sm">Delete</a>
              <a href="edit.php?id=<?= $students['id'] ?>" class="btn btn-primary btn-sm">Edit</a>
            </td>
          <?php } ?>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>


<?php include "../shared/closedpage.php" ?>