<?php

$dbname = "ataxx";
include "connect.php";
$Data = file_get_contents("php://input");
$decodedData = json_decode($Data, true);

$playerName = $decodedData['playerName'];
$tableName = $decodedData['tableID'];
$stmt = $conn->prepare("SELECT player0, player1 FROM lobby WHERE id = ?");
$stmt->bind_param("s",  $tableName);
$stmt->execute(); 
$result = $stmt->get_result();
$row = mysqli_fetch_assoc($result);

if($row['player0']==$playerName)
{
    echo json_encode($row['player1']);
    exit();
}
else
{
    echo json_encode($row['player0']);
    exit();
}



?>