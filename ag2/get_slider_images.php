<?php
include("config.php");
$res = mysqli_query($con, "SELECT name FROM slider_images ORDER BY id DESC LIMIT 10");
$imgs = [];
while($row = mysqli_fetch_assoc($res)){
    $imgs[] = $row['name'];
}
header('Content-Type: application/json');
echo json_encode($imgs);
?>