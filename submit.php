<?php
// user(first), password, database name
$conn=new mysqli("localhost", "heywhybam", "@Ayobami582", "bam_db");

if(mysqli_connect_errno()){
    printf("connect failed: %s\n", mysqli_connect_error());
    exit();
}

?>