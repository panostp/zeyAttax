<?php

//include_once "movePawn.php";


function checkAdjacent($from, $to, &$boardInfo , $conn, $tableName){
    $index = $to-11;
    for($j=0;$j<3;$j++)
    {
        $tens = intdiv($index+1, 10);
        for($i=0;$i<3;$i++)
        {
            if($index>0 && $index<100 && $tens == intdiv($index, 10))
            {
                
                if($boardInfo[$index]['byWho']!=$boardInfo[$from]['byWho'] && $boardInfo[$index]['byWho']!="BLOCKED" && $boardInfo[$index]['byWho']!="NONE" && !(($index)%9==0 && ($index+1)%10==0))
                {
                    $boardInfo[$index]['byWho'] = $boardInfo[$from]['byWho'];
                    $stmt = $conn->prepare("UPDATE $tableName SET byWho = ? WHERE id = ? ");
                    $stmt->bind_param("si", $boardInfo[$index]['byWho'], $boardInfo[$index]['id']);
                    $stmt->execute();
                }
                
            }
            $index++;
            
        }
        $index+=7;
    }
    //return false;
    
}
function validMove($to, $from)
{


    //$tens = intdiv($index+1, 10);
    if((abs($from-$to)<3 &&  intdiv($from, 10) == intdiv($to, 10) )|| (abs($from-$to)%10==0 && abs($from-$to)<=20 ) ||  abs($from-$to +10)<2 ||   abs($from-$to -10)<2  ||  abs($from-$to +20)==2 ||   abs($from-$to -20)==2)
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
$stmt = $conn->prepare("SELECT * FROM $tableName");
$stmt->execute(); 
$result = $stmt->get_result();
$boardInfo = array();
while($row = mysqli_fetch_array($result, MYSQLI_ASSOC))
{
    $boardInfo[]= $row;
}
$stmt = $conn->prepare("SELECT turn  FROM lobby WHERE id = ? ");
$stmt->bind_param("s",$tableName);
$stmt->execute(); 
$result = $stmt->get_result();
$row = mysqli_fetch_assoc($result);
if($row['turn']==$turn)//paikse
{
    // echo json_encode([
    //     'type' => "lligal",
    //     'data' => $boardInfo[$from]
    // ]);
    // exit();
    //returnBoard($conn, $tableName);
    if($boardInfo[$from]['byWho']==$playerName && $boardInfo[$to]['byWho'] == "NONE"  && validMove($to, $from))
    {
        checkAdjacent($from, $to, $boardInfo ,$conn, $tableName);
        $type="";
        if(abs($from-$to)<2 || abs($from-$to)==10 ||  abs($from-$to +10)<2 ||   abs($from-$to -10)<2)
        {
            $stmt = $conn->prepare("UPDATE $tableName SET unit = ?, byWho = ? WHERE id = ? ");
            $stmt->bind_param("ssi",$boardInfo[$from]['unit'], $boardInfo[$from]['byWho'], $boardInfo[$to]['id']);
            $stmt->execute();
            $boardInfo[$to]['unit'] = $tempUnit = $boardInfo[$from]['unit'] ;
            $boardInfo[$to]['byWho'] = $tempWho =$boardInfo[$from]['byWho'];
            $type = "spawn";

        }
        else
        {
            $stmt = $conn->prepare("UPDATE $tableName SET unit = ?, byWho = ? WHERE id = ? ");
            $stmt->bind_param("ssi",$boardInfo[$from]['unit'], $boardInfo[$from]['byWho'], $boardInfo[$to]['id']);
            $stmt->execute();
            $stmt = $conn->prepare("UPDATE $tableName SET unit = ?, byWho = ? WHERE id = ? ");
            $stmt->bind_param("ssi",$boardInfo[$to]['unit'], $boardInfo[$to]['byWho'],$boardInfo[$from]['id']);
            $stmt->execute();
            $tempUnit = $boardInfo[$from]['unit'];
            $tempWho = $boardInfo[$from]['byWho'];
    
            $boardInfo[$from]['unit'] = $boardInfo[$to]['unit'];
            $boardInfo[$from]['byWho'] = $boardInfo[$to]['byWho'];
    
            $boardInfo[$to]['unit'] = $tempUnit;
            $boardInfo[$to]['byWho'] = $tempWho;
            $type = "lligal";
        }
        if($turn==1)
            $turn=0;
        else
            $turn=1;
        //check adjacent 
        //checkAdjacent($from, $to, $boardInfo ,$conn, $tableName);
        $stmt = $conn->prepare("UPDATE Lobby SET turn = ? WHERE id = ? ");
        $stmt->bind_param("ss",$turn, $tableName);
        $stmt->execute();
        //$result = $stmt->get_result();
        echo json_encode([
            'type' => $type,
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
else
{
    echo json_encode([
        'type' => "illigal",
        'data' => $boardInfo
    ]);
    exit();
}


?>
