<?php

//include_once "movePawn.php";
function validMove($to, $from)
{
    if(abs($from-$to)<3 || abs($from-$to)%10==0)
    {
        return true;
    }
    else
    {
        return false;
    }
}
$dbname = "ataxx";
include "connect.php";
$Data = file_get_contents("php://input");
$decodedData = json_decode($Data, true);
//$playerName = $_GET['playerName'];
$playerName = $decodedData['playerName'];
$tableName = $decodedData['tableID'];
$from = 0;
$to = 0;
if(isset($decodedData['from']) && isset($decodedData['to']) /*&& $decodedData['from']!="NONE"&& $decodedData['to']!="NONE"*/)
{
    $from = $decodedData['from'];
    $to = $decodedData['to'];
}
//TODO: add a prepPhase check 
$stmt = $conn->prepare("SELECT player0 FROM lobby WHERE player0 = ? AND id = ?");
$stmt->bind_param("ss",$playerName,  $tableName);
$stmt->execute(); 
$result = $stmt->get_result();
//$row = mysqli_fetch_assoc($result);
$turn = 0;
if(mysqli_num_rows($result) <1)//first player goes when turn =0
{
    $turn =1;
}
if($row['turn']==$turn)//paikse
{
    //returnBoard($conn, $tableName);
    if($boardInfo[$from]['byWho']==$playerName && $boardInfo[$to]['byWho'] == "NONE"  && validMove($to, $from))
    {
        $temp = $boardInfo[$from];
        $boardInfo[$from] = $boardInfo[$to];
        $boardInfo[$to] = $temp;
        $stmt = $conn->prepare("UPDATE $tableName SET unit = ?, byWho = ? WHERE id = ? ");
        $stmt->bind_param("ss",$boardInfo[$from]['unit'], $boardInfo[$from]['byWho']);
        $stmt->execute();
        $stmt = $conn->prepare("UPDATE $tableName SET unit = ?, byWho = ? WHERE id = ? ");
        $stmt->bind_param("ss",$boardInfo[$to]['unit'], $boardInfo[$to]['byWho']);
        $stmt->execute();
        //$result = $stmt->get_result();
        echo json_encode([
            'type' => "lligal",
            'data' => $boardInfo
        ]);
        exit();
    }
    else //Not valid move
    {
        echo json_encode([
            'type' => "illigal",
            'data' => $boardInfo
        ]);
        exit();
    }





}


?>

