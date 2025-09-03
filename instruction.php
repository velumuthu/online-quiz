<?php
session_start();
if (!isset($_SESSION["username"])) {
    echo '<script type="text/javascript"> window.location = "login.php"; </script>';
    exit;
}

include "connection.php";
$link = mysqli_connect("localhost", "root", "", "online_quiz") or die(mysqli_error($link));
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Online Quiz System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="mailam-logo.png">
    <link href="https://fonts.googleapis.com/css?family=Play:400,700" rel="stylesheet">
    <link rel="stylesheet" href="css1/bootstrap.min.css">
    <link rel="stylesheet" href="css1/font-awesome.min.css">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="all-content-wrapper">
        <div class="header-advance-area">
            <div class="header-top-area">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="header-top-wraper">
                                <div class="row">
                                    <div class="col-lg-1 col-md-0 col-sm-1 col-xs-12">
                                        <div class="menu-switcher-pro">
                                            <button type="button" id="sidebarCollapse" class="btn bar-button-pro header-drl-controller-btn btn-info navbar-btn">
                                                <i class="educate-icon educate-nav"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-7 col-sm-6 col-xs-12">
                                        <div class="header-top-menu tabl-d-n">
                                            <ul class="nav navbar-nav mai-top-nav">
                                                <li class="nav-item dropdown">
                                                    <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false" >Select Exam</a>
                                                    <ul class="dropdown-menu">
                                                        <?php
                                                        $res = mysqli_query($link, "SELECT * FROM exam_category");
                                                        while ($row = mysqli_fetch_array($res)) {
                                                            echo '<li><input type="button" class="btn btn-success form-control" value="' . $row["category"] . '" onclick="set_exam_type_session(this.value)"></li>';
                                                        }
                                                        ?>
                                                    </ul>
                                                </li>
                                                <li class="nav-item"><a href="#" class="nav-link" >Results</a></li>
                                                <li class="nav-item"><a href="login.php" class="nav-link" >Logout</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-lg-5 col-md-3 col-sm-12 col-xs-12">
                                        <div class="header-right-info">
                                            <ul class="nav navbar-nav mai-top-nav header-right-menu">
                                                <li class="nav-item">
                                                    <a href="#" data-toggle="dropdown" role="button" aria-expanded="false" class="nav-link dropdown-toggle">
                                                        <img src="img/avatar-mini2.jpg" alt="" />
                                                        <span class="admin-name"><?php echo $_SESSION['username']; ?></span>
                                                        <i class="fa fa-angle-down edu-icon edu-down-arrow"></i>
                                                    </a>
                                                    <ul role="menu" class="dropdown-header-top author-log dropdown-menu animated zoomIn">
                                                        <li><a href="login.php"><span class="edu-icon edu-locked author-log-ic"></span>Log Out</a></li>
                                                    </ul>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="breadcome-area">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="breadcome-list">
                                <div class="row">
                                    <div class="col-lg-12 col-md-6 col-sm-6 col-xs-12 text-right">
                                        <ul class="breadcome-menu">
                                            <li>
                                                <div id="countdown" style="font-size: 18px; color: green;"></div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row" style="margin: 0px; padding: 0px; margin-bottom: 50px;">
                <div class="col-lg-8 offset-lg-1" style="min-height: 500px; background-color: white;">
                    <div class="instructions" style="position:relative;left:27%;top:0">
                        <ul>
                            <li class="title" style="font-size:3rem; margin-bottom:9px;font-weight:bold;"><b>INSTRUCTIONS</b></li>
                            <div class="points-pagewrap" style="font-size:1.8rem;">
                            <li>&#x2705; Have a stable internet connection</li>
                            <li>&#x2705; Use a laptop or desktop for a better experience</li>
                            <li>&#x2705; Close all unnecessary tabs and applications to prevent distractions</li>
                            <li>&#x2705; Do not refresh or close the browser tab once the exam starts</li>
                            <li>&#x2705; Make sure your device is fully charged or plugged in</li>
                            </div>
                            <div class="points-pagewrap" style="font-size:1.8rem;margin-top:9px;padding-top:9px;">
                                <li>&#x1F6AB;Avoid mobile devices unless allowed</li>
                                <li>&#x1F6AB;Using External Help</li>
                                <li>&#x1F6AB;Copying or Sharing Exam Content</li>
                                <li>&#x1F6AB;Using Multiple Devices</li>
                                <li>&#x1F6AB;Leaving the Exam Unattended</li>
                            </div>
                            <div class="points-pagewrap" style="font-size:1.8rem;margin-top:9px;padding-top:9px;">
                                <li>&#10068; If your facing issues</li>
                                <li>&#128222; Reach out: Admin</li>
                            </div> 
                            <div class="points-pagewrap" style="font-size:1.8rem;margin-top:9px;padding-top:9px;">
                                <li>&#128994; Click &#10145; Select exam &#10145;(Select your which exam you are going attempt) </li>
                                <li style="margin-left:0.9px;">&#9888; Once timer started can not stop !</li>
                            </div>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-copyright-area">
            <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                <div class="footer-copy-right">
                    <p>Copyrigts &copy; <?php echo date("Y"); ?> MEC. All rights reserved.</p>
                </div>
                </div>
            </div>
            </div>
        </div>
    </div>

    <script type="text/javascript">
        function set_exam_type_session(exam_category) {
            var xmlhttp = new XMLHttpRequest();
            xmlhttp.onreadystatechange = function() {
                if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                    window.location = "client.php";
                }
            };
            xmlhttp.open("GET", "forajax/start_quiz.php?exam_category=" + exam_category, true);
            xmlhttp.send(null);
        }
    </script>
    <script type="text/javascript">
        function timer() {
            var xmlhttp = new XMLHttpRequest();
            xmlhttp.onreadystatechange = function() {
                if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                    var timeRemaining = xmlhttp.responseText;
                    document.getElementById("countdown").innerHTML = timeRemaining;

                    if (timeRemaining === "00:00:01") {
                        alert("Time's up!");
                        window.location = "result.php";
                    }
                }
            };
            xmlhttp.open("GET", "forajax/load_timer.php", true);
            xmlhttp.send(null);
        }

        setInterval(timer, 1000);
    </script>
    
    <script src="js/vendor/jquery-1.12.4.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
</body>
</html>
