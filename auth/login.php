
<?php
include "../database/db.php";

if(isset($_POST["btn"])){
    $user_name = $_POST["name"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM ADMINS WHERE username = '$user_name' AND password = '$password'";
    $result = mysqli_query($conn ,$sql);

    $count = mysqli_num_rows($result);

    if($count > 0){
        $user = mysqli_fetch_assoc($result);

        $_SESSION['id'] = $user['id'];
        $_SESSION['name'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        header('Location:/test/index.php');
    }
}
?>




<?php include "../shared/openpage.php" ?>

<div class="row w-100">
<div class="center-box col-3">
    <h2>Login</h2>
    <form action="login.php" method="POST">
        <div class="mb-3">
            <label for="name" class="form-label">User name</label>
            <input name="name" type="text" class="form-control" id="name" placeholder="Enter user name">
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">password</label>
            <input name="password" type="password" class="form-control" id="age" placeholder="Enter password">
        </div>
        <button name="btn" class="btn btn-primary">Login</button>
    </form>
</div>
</div>

<?php include "../shared/closedpage.php" ?>