<?php


$dbname = "ataxx";
include "connect.php";

$tempoura = 0;
$player1 = 'CPU';
$stmt = $conn->prepare("UPDATE  lobby SET player1 = ? , public = ?, prepPhase = ? WHERE id = ? ");
$stmt->bind_param("siis",$player1, $public, $tempoura, $tablename);
$stmt->execute(); 
        
if($red == "NONE") //player1 einai kokkinos
{
    //=========
    $stmt = $conn->prepare("UPDATE lobby SET red = ? WHERE id = ? ");
    $stmt->bind_param("ss",$player1, $tablename);
    $stmt->execute(); 
    $stmt = $conn->prepare("UPDATE $tablename SET byWho = ? WHERE byWho = 'red' ");
    $stmt->bind_param("s",$player1);
    $stmt->execute(); 
    $stmt = $conn->prepare("UPDATE $tablename SET byWho = ? WHERE byWho = 'blue' ");
    $stmt->bind_param("s",$playerName);
    $stmt->execute(); 

}
else
{
    $stmt = $conn->prepare("UPDATE $tablename SET byWho = ? WHERE byWho = 'blue' ");
    $stmt->bind_param("s",$player1);
    $stmt->execute(); 
    $stmt = $conn->prepare("UPDATE $tablename SET byWho = ? WHERE byWho = 'red' ");
    $stmt->bind_param("s",$playerName);
    $stmt->execute(); 

}
header("Location: ../front/game.php?id=".urlencode($tablename));
exit();

  
?>