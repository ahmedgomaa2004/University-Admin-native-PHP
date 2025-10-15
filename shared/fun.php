<?php

    function auth() {

        if (!(isset($_SESSION["name"]) && $_SESSION["role"] == "admin" || $_SESSION["role"] == "subadmin")) {

            header("location:/test/auth/login.php");

        }else{}
    }

?>