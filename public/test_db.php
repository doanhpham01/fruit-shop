<?php

header('Content-Type: text/html; charset=utf-8');

$con = mysqli_connect("localhost","root","","quanlicuahang");

mysqli_set_charset($con, "utf8mb4");

$sql = "SELECT * FROM sanpham";

$result = mysqli_query($con, $sql);

while($row = mysqli_fetch_assoc($result)){
    echo $row['name'];
    echo "<br>";
}