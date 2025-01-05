<?php

$dbname = "ataxx";
include "connect.php";

$stmt = $conn->prepare("SELECT * FROM lobby WHERE  id = ?");
$stmt->bind_param("s",  $tableName);
$stmt->execute();
$result = $stmt->get_result(); 
if(mysqli_num_rows($result) >0)
{
    $row = mysqli_fetch_assoc($result);
    
    if($row['prepPhase']==0)
    {
        $gameOver =2;
        $stmt = $conn->prepare("UPDATE lobby SET prepPhase = ? WHERE player0 = ? OR player1 = ?");
        $stmt->bind_param("iss",$gameOver, $playerName, $playerName);
        $stmt->execute();
    }
    else if($row['prepPhase']==2 && $playerName!="CPU")
    {
        $stmt = $conn->prepare("DELETE FROM lobby WHERE id = ?");
        $stmt->bind_param("s", $tableName);
        $stmt->execute();
        $stmt = $conn->prepare("DROP TABLE $tableName");
        $stmt->execute();
        exit();
    }
}
$winner = "";
if($row['player0']==$playerName)
    $winner = $row['player1'];
else
    $winner = $row['player0'];
$conn->close();

$dbname = "accounts";
include "connect.php";

$stmt = $conn->prepare("SELECT player FROM leaderboard WHERE player=?");
$stmt->bind_param("s",$winner);
$stmt->execute(); 
$result = $stmt->get_result();
if(mysqli_num_rows($result) >0)
{
    $stmt = $conn->prepare("UPDATE leaderboard SET wins = wins +1 WHERE player= ? ");
    $stmt->bind_param("s",$winner);
    $stmt->execute();
   // $result = $stmt->get_result();
}
else
{
    $win = 1;
    $none = 0;
    $stmt = $conn->prepare("INSERT INTO leaderboard(player, wins, score) VALUES(?, ?, ?)");
    $stmt->bind_param("sii", $winner, $win, $none);
    $stmt->execute(); 
}

if($playerName == 'CPU')
{
    $stmt = $conn->prepare("DELETE FROM lobby WHERE id = ?");
    $stmt->bind_param("sss", $tableName);
    $stmt->execute();
    $stmt = $conn->prepare("DROP TABLE $tableName");
    $stmt->execute();
    exit();
}

$conn->close();


?>