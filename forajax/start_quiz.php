<?php
session_start();
include "../connection.php"; 

if (isset($_GET["exam_category"])) {
    $exam_category = mysqli_real_escape_string($link, $_GET["exam_category"]);

    $query = "SELECT COUNT(*) AS total FROM questions WHERE category='$exam_category'";
    $result = mysqli_query($link, $query);
    $row = mysqli_fetch_assoc($result);

    if ($row['total'] > 0) {
        $_SESSION["exam_category"] = $exam_category;
        $_SESSION["start_time"] = time();
        $query_time = "SELECT exam_time_in_minutes FROM exam_category WHERE category='$exam_category'";
        $result_time = mysqli_query($link, $query_time);
        $row_time = mysqli_fetch_assoc($result_time);
        $_SESSION["exam_time"] = $row_time['exam_time_in_minutes'];
        $end_time = $_SESSION["start_time"] + ($_SESSION["exam_time"] * 60);
        $_SESSION["end_time"] = $end_time;

        echo "start";
    } else {
        echo "instructions";
    }
}
?>