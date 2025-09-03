<?php
session_start();
include "connection.php";
$exam_category = $_GET["exam_category"];
$_SESSION["exam_category"] = $exam_category;
$res = mysqli_query($link, "SELECT * FROM exam_category WHERE category='" . mysqli_real_escape_string($link, $_GET['exam_category']) . "'") or die(mysqli_error($link));
while ($row = mysqli_fetch_array($res)) {
    $_SESSION["exam_time"] = $row["exam_time_in_minutes"];
}
$date = date("Y-m-d H:i:s");
$_SESSION["end_time"] = date("Y-m-d H:i:s", strtotime($date . "+$_SESSION[exam_time] minutes"));
$_SESSION["start_time"] = $date;
?>