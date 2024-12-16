<?php
$dbname = "ataxx";
include_once "connect.php";
$inactivity_time =3*60;

if (isset($_SESSION['last_timestamp']) && (time() - $_SESSION['last_timestamp']) > $inactivity_time) 
{
    $temp = $_SESSION['username'];
    $sql = "SELECT * FROM lobby where player0='$temp' OR player1='$temp' ";
    $clearThis = mysqli_query($conn, $sql);
    if(mysqli_num_rows($clearThis) >0)
    {
        $row = mysqli_fetch_assoc($clearThis);
        $sql = "DELETE FROM lobby Where player0='$temp' OR player1='$temp'";
        $clear = mysqli_query($conn, $sql);
        $skase = $row['id'];
        $sql = "DROP TABLE $skase";
        $result = mysqli_query($conn, $sql);
    }
    /*while ($row = mysqli_fetch_array($clearThis)) 
    {
        $skase = $row['room'];
        $sql = "DELETE FROM arena Where room='$skase'";
        $clear = mysqli_query($conn, $sql);
        $sql = "DELETE FROM lobby Where room='$skase' AND playersID='$temp'";
        $clear = mysqli_query($conn, $sql);
        $sql = "TRUNCATE TABLE $skase";
        $result = mysqli_query($conn, $sql);
    }*/
    session_unset();
    session_destroy();
    header("Location: ../front/index.php?error=".urlencode("inactive for too long"));
    exit();
}
else
{
    session_regenerate_id(true);

    $_SESSION['last_timestamp'] = time();
  
}

?>