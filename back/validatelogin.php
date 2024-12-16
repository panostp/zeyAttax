<?php 
session_start();

if (empty($_SESSION['username']))
{
    if(isset($_GET['id']))
    {
        $_SESSION['gameId'] = $_GET['id'];
        header("Location: ../front/index.php?error=".urlencode("please log in first"));
        exit();
    }
    else
    {
        header("Location: ../front/index.php?error=".urlencode("please log in first"));
        exit();
    }
    
    
}

?>