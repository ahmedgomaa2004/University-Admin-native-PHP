
<?php include "./database/db.php" ?>
<?php include "./shared/openpage.php" ?>
<?php include "./shared/navbar.php" ?>

<style>
    body {
        background: url('./img/55.jpg') center center/cover no-repeat fixed;
        min-height: 100vh;
    }

    .home-section {
        min-height: 80vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .home-card {
        background: rgba(255, 255, 255, 0.92);
        border-radius: 24px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.18);
        padding: 48px 32px;
        width: 100%;
        max-width: 900px;
    }

    <style>body {
        min-height: 100vh;
    }

    .home-section {
        min-height: 80vh;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        text-align: center;
    }

    .home-title {
        color: #fff;
        font-size: 3rem;
        font-weight: bold;
        text-shadow: 0 2px 16px #000, 0 1px 0 #222;
        margin-bottom: 24px;
        padding-top: 60px
    }

    .home-lead {
        color: #e0e0e0;
        font-size: 1.5rem;
        text-shadow: 0 1px 8px #000;
        margin-bottom: 48px;
    }

    .home-btns .btn {
        font-size: 1.3rem;
        padding: 18px 0;
        margin-bottom: 18px;
        font-weight: 500;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.18);
    }
</style>

<section class="home-section">
    <h1 class="home-title">Welcome to NTI Summer Training System </h1>
    <h2 class="home-title pt-0">with Eng: Islam Ramdan</h2>
    <p class="home-lead">Manage doctors, students, employees, and courses easily from one place.</p>
    <?php if(isset($_SESSION['name'])){?>
    <div class="row justify-content-center g-4 home-btns w-100" style="max-width:900px; padding-top: 15px;">
        <div class="col-md-3 col-6">
            <a href="./doctors/list.php" class="btn btn-outline-primary btn-lg w-100">Doctors</a>
        </div>
        <div class="col-md-3 col-6">
            <a href="./students/list.php" class="btn btn-outline-success btn-lg w-100">Students</a>
        </div>
        <div class="col-md-3 col-6">
            <a href="./employees/list.php" class="btn btn-outline-warning btn-lg w-100">Employees</a>
        </div>
        <div class="col-md-3 col-6">
            <a href="./courses/list.php" class="btn btn-outline-info btn-lg w-100">Courses</a>
        </div>
    </div>
    <?php }?>
</section>

<?php include "./shared/closedpage.php" ?>