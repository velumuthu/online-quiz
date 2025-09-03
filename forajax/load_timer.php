<?php
session_start();

if (isset($_SESSION['end_time'])) {
    $end_time = $_SESSION['end_time'];
    $current_time = time();
    $remaining_time = $end_time - $current_time;

    if ($remaining_time <= 0) {
        echo "00:00:00";
    } else {
        $hours = floor($remaining_time / 3600);
        $minutes = floor(($remaining_time % 3600) / 60);
        $seconds = $remaining_time % 60;

        
        echo sprintf("%02d:%02d:%02d", $hours, $minutes, $seconds);
    }
} else {
    echo "00:00:00";
}
?>