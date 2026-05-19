<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "db_generator_script"
);

if(!$conn){
    die("Koneksi gagal");
}

?>