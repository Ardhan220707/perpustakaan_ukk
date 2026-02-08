<?php

function query($sql) {
    global $conn;

    $result = mysqli_query($conn, $sql);

    if(!$result) {
        die ("Query error: " . mysqli_error($conn));
    }

    return $result;
}

function getAll($sql){
    $result = query($sql);
    $rows = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }

    return $rows;
}

function getOne($sql) {
    $result = query($sql);
    return mysqli_fetch_assoc($result);
}
