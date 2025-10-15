<?php include "../shared/fun.php" ?>


<?php
include "../database/db.php";


$sql = "SELECT * FROM doctors";
$results = mysqli_query($conn, $sql);

if(isset($_GET['id'])){
  $id = $_GET['id'];
  $Sql = "DELETE FROM doctors WHERE id = $id";
  $deleteResult = mysqli_query($conn, $Sql);
  if($deleteResult){
    header("Location: list.php");
  }
}
?>
<?php auth(); ?>




<?php include "../shared/openpage.php" ?>
<?php include "../shared/navbar.php"    ?>

<div class="center-box">
    <h2 class="text-center mb-4">List All Doctors</h2>
    <table class="table table-dark table-striped text-center align-middle">
      <thead>
        <tr>
          <th>Id</th>
          <th>Name</th>
          <th>Age</th>
          <th>Address</th>
          <th>Gender</th>
          <th>Salary</th>
          <?php if($_SESSION['role'] == "admin"){?>
          <th>Actions</th>
          <?php } ?>
        </tr>
      </thead>
      <tbody>
        <?php foreach($results as $obj => $doctor): ?>
        <tr>
          <td><?= $obj + 1?></td>
          <td><?= $doctor['name'] ?></td>
          <td><?= $doctor['age'] ?></td>
          <td><?= $doctor['address'] ?></td>
          <td><?= $doctor['gender'] ?></td>
          <td><?= number_format($doctor['salary'], 2) ?></td>
          <?php if($_SESSION['role'] == "admin"){?>
          <td>
            <a href="?id=<?= $doctor['id'] ?>" class="btn btn-danger btn-sm">Delete</a>
            <a href="edit.php?id=<?= $doctor['id'] ?>" class="btn btn-primary btn-sm">Edit</a>
          </td>
          <?php }?>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>


<?php include "../shared/closedpage.php" ?>