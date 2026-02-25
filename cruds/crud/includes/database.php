<?php
    $db = mysqli_connect('localhost', 'root', '', 'crud', 3307);

    if(!$db) {
        echo "Hubo un error";
        exit;
    }