<?php
include "../database/db.php";

$sql = "SELECT * FROM courses";
$results = mysqli_query($conn, $sql);

if(isset($_GET['id'])){
  $id = $_GET['id'];
  // try{
  $Sql = "DELETE FROM courses WHERE id = $id";
  $deleteResult = mysqli_query($conn, $Sql);
  if($deleteResult){
    header("Location: list.php");
  }
}
?>
<?php include "../shared/fun.php" ?>

<?php auth(); ?>




<?php include "../shared/openpage.php" ?>
<?php include "../shared/navbar.php"    ?>

<div class="center-box">
    <h2 class="text-center mb-4">List All Courses</h2>
    <table class="table table-dark table-striped text-center align-middle">
      <thead>
        <tr>
          <th>Id</th>
          <th>Name</th>
          <th>Cost</th>
          <th>hours</th>
          <?php if($_SESSION['role'] == "admin"){?>
          <th>Actions</th>
          <?php } ?>
        </tr>
      </thead>
      <tbody>
        <?php foreach($results as $obj => $course): ?>
        <tr>
          <td><?= $obj + 1?></td>
          <td><?= $course['name'] ?></td>
          <td><?= $course['cost'] ?></td>
          <td><?= $course['hours'] ?></td>
          <?php if ($_SESSION['role'] == "admin") { ?>
          <td>
            <a href="?id=<?= $course['id'] ?>" class="btn btn-danger btn-sm">Delete</a>
            <a href="edit.php?id=<?= $course['id'] ?>" class="btn btn-primary btn-sm">Edit</a>
          </td>
          <?php } ?>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>


<?php include "../shared/closedpage.php" ?>