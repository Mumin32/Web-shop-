<?php

function component($comp){
    $file = 'src/components/'.$comp.'.php';
    if(file_exists($file)){
        include $file;
    }
}

function is_loggedin(){
    if(isset($_SESSION) && isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true){
        return true;
    }
    return false;
}

function is_admin(){
    if(isset($_SESSION) && isset($_SESSION['loggedin']) && $_SESSION['role'] == 7){
        return true;
    }
    return false;
}

function dd($data){
    echo "<pre>";
    print_r($data);
    echo "</pre>";
    die();
}