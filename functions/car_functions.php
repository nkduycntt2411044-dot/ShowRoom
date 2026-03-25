<?php

function getAllCars($conn){

    $sql = "SELECT * FROM cars";
    $result = mysqli_query($conn,$sql);
    return $result;
}

function filterCars($conn,$year,$seats,$price){

    $sql = "SELECT * FROM cars WHERE 1";
    if($year != ""){
        $sql .= " AND year = '$year'";
    }
    if($seats != ""){
        $sql .= " AND seats = '$seats'";
    }
    if($price != ""){
        $sql .= " AND price <= '$price'";
    }
    $result = mysqli_query($conn,$sql);
    return $result;
}

function getYears($conn){
    $sql = "SELECT DISTINCT year FROM cars ORDER BY year DESC";
    return mysqli_query($conn,$sql);
}

function getSeats($conn){
    $sql = "SELECT DISTINCT seats FROM cars";
    return mysqli_query($conn,$sql);
}

?>