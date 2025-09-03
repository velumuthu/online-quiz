<?php
session_start();
$date = date("Y-m-d H:i:s");
$exam_start = isset($_SESSION["exam_start"]) ? $_SESSION["exam_start"] : '';
$exam_time = isset($_SESSION["exam_time"]) ? $_SESSION["exam_time"] : 0;
$end_date = date("Y-m-d H:i:s", strtotime($exam_start . " + " . $exam_time . " minutes"));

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
                                                    <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false">Select Exam</a>
                                                    <ul class="dropdown-menu">
                                                        <?php
                                                        $res = mysqli_query($link, "SELECT * FROM exam_category");
                                                        while ($row = mysqli_fetch_array($res)) {
                                                            echo '<li><input type="button" class="btn btn-success form-control" value="' . $row["category"] . '" onclick="set_exam_type_session(this.value)"></li>';
                                                        }
                                                        ?>
                                                    </ul>
                                                </li>
                                                <li class="nav-item"><a href="#" class="nav-link">Result</a></li>
                                                <li class="nav-item"><a href="login.php" class="nav-link">Logout</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-lg-5 col-md-5 col-sm-12 col-xs-12">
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
            <div class="row" style="margin-left: 18px">
                <div class="col-lg-6 col-lg-push-3">
                    
                </div>
            </div>
        </div>
    </div>
    <div class="footer-copyright-area" style="position: fixed; bottom: 0;width:100%;">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="footer-copy-right">
                        <p>Copyrights &copy; <?php echo date("Y"); ?> MEC. All rights reserved.</p>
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
                    alert("You should logout!");
                }
            };
            xmlhttp.open("GET", "forajax/start_quiz.php?exam_category=" + exam_category, true);
            xmlhttp.send(null);
        }
    </script>
    <script type="text/javascript">
        // Calculate remaining time in seconds from PHP
        <?php
            $now = strtotime(date("Y-m-d H:i:s"));
            $end = strtotime($end_date);
            $remaining = $end - $now;
            if ($remaining < 0) $remaining = 0;
        ?>
        var timeRemaining = <?php echo $remaining; ?>;

        function formatTime(seconds) {
            var h = Math.floor(seconds / 3600);
            var m = Math.floor((seconds % 3600) / 60);
            var s = seconds % 60;
            return (
                (h < 10 ? "0" : "") + h + ":" +
                (m < 10 ? "0" : "") + m + ":" +
                (s < 10 ? "0" : "") + s
            );
        }

        function timer() {
            if (timeRemaining <= 0) {
                document.getElementById("countdown").innerHTML = "Exam is finished!";
                alert("Exam is finished!");
                return;
            }
            document.getElementById("countdown").innerHTML = formatTime(timeRemaining);
            timeRemaining--;
            setTimeout(timer, 1000);
        }
        timer();
    </script>

    <script src="js/vendor/jquery-1.12.4.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
</body>
</html>
