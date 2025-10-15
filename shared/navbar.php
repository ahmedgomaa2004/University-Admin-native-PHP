<?php
    if(isset($_POST["logout_btn"])){

        session_unset();
        session_destroy();

        header("location: /test/index.php");

    }


?>

<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container-fluid">
        <a class="navbar-brand" href="/test/index.php">Nti</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <?php if (isset($_SESSION['name'])) { ?>
            <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                Doctors
            </a>
            <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                <li><a class="dropdown-item" href="/test/doctors/list.php">list</a></li>
                <li><a class="dropdown-item" href="/test/doctors/add.php">Add</a></li>
            </ul>
            </li>

            <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                Students
            </a>
            <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                <li><a class="dropdown-item" href="/test/students/list.php">list</a></li>
                <li><a class="dropdown-item" href="/test/students/add.php">Add</a></li>
            </ul>
            </li>

            <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                Employees
            </a>
            <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                <li><a class="dropdown-item" href="/test/employees/list.php">list</a></li>
                <li><a class="dropdown-item" href="/test/employees/add.php">Add</a></li>
            </ul>
            </li>

            <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                Courses
            </a>
            <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                <li><a class="dropdown-item" href="/test/courses/list.php">list</a></li>
                <li><a class="dropdown-item" href="/test/courses/add.php">Add</a></li>
            </ul>
            </li>
            <?php } ?>
        </ul>
        
        <?php if(!isset($_SESSION['name'])){?>
        <form class="d-flex mx-1">
            <a href="/test/auth/login.php" class="btn btn-outline-success" type="submit">login</a>
        </form>
        <?php }else{?>
        <form class="d-flex mx-1" action="" method="post">
            <button name = "logout_btn" class="btn btn-outline-danger" type="submit">logout</button>
        </form>
        <?php }?>
        </div>
    </div>
    </nav>