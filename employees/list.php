<?php
include "../database/db.php";


$sql = "SELECT e.*, m.name AS manager_name FROM employees e LEFT JOIN employees m ON e.manager_id = m.id";
$results = mysqli_query($conn, $sql);

if (isset($_GET['id'])) {
  $id = $_GET['id'];
  // try{
  $Sql = "DELETE FROM employees WHERE id = $id";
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
  <h2 class="text-center mb-4">List All employees</h2>
  <table class="table table-dark table-striped text-center align-middle">
    <thead>
      <tr>
        <th>Id</th>
        <th>Name</th>
        <th>Age</th>
        <th>Manager</th>
        <th>Gender</th>
        <?php if ($_SESSION['role'] == "admin") { ?>
        <th>Actions</th>
        <?php } ?>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($results as $obj => $emp): ?>
        <tr>
          <td><?= $obj + 1?></td>
          <td><?= $emp['name'] ?></td>
          <td><?= $emp['age']?></td>
          <td><?= $emp['manager_name'] ?? 'No Manager' ?></td>
          <td><?= $emp['gender'] ?></td>
          <?php if($_SESSION['role'] == "admin"){?>
          <td>
            <a href="?id=<?= $emp['id'] ?>" class="btn btn-danger btn-sm">Delete</a>
            <a href="edit.php?id=<?= $emp['id'] ?>" class="btn btn-primary btn-sm">Edit</a>
          </td>
          <?php } ?>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>


<?php include "../shared/closedpage.php" ?>