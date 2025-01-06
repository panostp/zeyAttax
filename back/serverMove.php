<?php
function checkAdjacent($from, $to, &$boardInfo , $conn, $tableName){
    $index = $to-11;
    $bool = false;
    for($j=0;$j<3;$j++)
    {
        $tens = intdiv($index+1, 10);
        for($i=0;$i<3;$i++)
        {
            if($index>=0 && $index<100 && $tens == intdiv($index, 10))
            {
                
                if($boardInfo[$index]['byWho']!=$boardInfo[$from]['byWho'] && $boardInfo[$index]['byWho']!="BLOCKED" && $boardInfo[$index]['byWho']!="NONE" && !(($index)%9==0 && ($index+1)%10==0))
                {
                    $boardInfo[$index]['byWho'] = $boardInfo[$from]['byWho'];
                    $stmt = $conn->prepare("UPDATE $tableName SET byWho = ? WHERE id = ? ");
                    $stmt->bind_param("si", $boardInfo[$index]['byWho'], $boardInfo[$index]['id']);
                    $stmt->execute();
                    $bool =true;
                }
                
            }
            $index++;
            
        }
        $index+=7;
    }
    return $bool;
    
}
function checkAvailableMoves($myPawns, $boardInfo){ //work it bro
    $booly = false;
    foreach($myPawns as $pawns)
    {
        $from = $pawns-1;
        $index = $from - 22;
       // $booly = false;
        for($j=0;$j<5;$j++)
        {
            //$tens = intdiv($index+1, 10);
            for($i=0;$i<5;$i++)
            {
                if($index>=0 && $index<100 )
                {
                    
                    if($boardInfo[$index]['byWho']=="NONE" && !(($index)%9==0 && ($index+1)%10==0))
                    {

                        $booly =true;
                    }
                    
                }
                $index++;
                
            }
            $index+=10 -2;
        }
    }
    return $booly;
}
function validMove($to, $from)
{


    //$tens = intdiv($index+1, 10);
    //    if((abs($from-$to)<3 &&  intdiv($from, 10) == intdiv($to, 10) )|| (abs($from-$to)%10==0 && abs($from-$to)<=20 ) ||  abs($from-$to +10)<2 ||   abs($from-$to -10)<2  ||  abs($from-$to +20)==2 ||   abs($from-$to -20)==2)     
    //if((abs($from-$to)<3 &&  intdiv($from, 10) == intdiv($to, 10) )|| (abs($from-$to)<3 &&  intdiv($from, 10) == (intdiv($to, 10) +1) ) || (abs($from-$to)<3 &&  intdiv($from, 10) == (intdiv($to, 10) -1) ))
    /* abs($from-$to +10)<2 ||   abs($from-$to -10)<2  || */ 

    //if((abs($from-$to)<3 &&  intdiv($from, 10) == intdiv($to, 10) )|| (abs($from-$to)%10==0 && abs($from-$to)<=20 ) || /* abs($from-$to +10)<2 ||   abs($from-$to -10)<2  || */ abs($from-$to +20)==2 ||   abs($from-$to -20)==2)
    /*$from -= 10;
    for($i=0;$i<3;$i++)
    {
        if((abs($from-$to)<3 &&  intdiv($from, 10) == intdiv($to, 10) ) )
        {
    
            return true;
        }
        $from +=10;
    }*/
    if((abs($from-$to)<3 &&  intdiv($from, 10) == intdiv($to, 10) ) )
    {
        return true;
    }
    if((abs($from-$to)%10==0 && abs($from-$to)<=20 ) ||  abs($from-$to +20)==2 ||   abs($from-$to -20)==2)
    {
        return true;
    }
    $from +=10;
    if((abs($from-$to)<2 &&  intdiv($from, 10) == intdiv($to, 10) ) )
    {
        return true;
    }
    $from -=20;
    if((abs($from-$to)<2 &&  intdiv($from, 10) == intdiv($to, 10) ) )
    {
        return true;
    }
    return false;
    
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
//===================================================================
/*$sql = "SELECT COUNT(*) 
        FROM INFORMATION_SCHEMA.TABLES 
        WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ?";

$stmt = $conn->prepare($sql);
if ($stmt) 
{
    $databaseName = $conn->query("SELECT DATABASE()")->fetch_row()[0];
    $stmt->bind_param("ss", $dbname, $tableName);
    if ($stmt->execute()) 
    {
        $stmt->bind_result($count);
        $stmt->fetch();
        if ($count < 1) 
        {
            echo json_encode([
                'type' => "opa",
                'data' => NULL
            ]);
            exit();
        }
    }
}*/
$stmt  = $conn->prepare("SHOW TABLES LIKE '$tableName'");
$stmt->execute(); 
$result = $stmt->get_result();
if (mysqli_num_rows($result) <1) 
{
    echo json_encode([
        'type' => "opa",
        'data' => NULL
    ]);
    exit();   
} 

//====================================================================
$stmt = $conn->prepare("SELECT * FROM $tableName");
$stmt->execute(); 
$result = $stmt->get_result();
$boardInfo = array();
$myPawns=[];
while($row = mysqli_fetch_array($result, MYSQLI_ASSOC))
{
    $boardInfo[]= $row;
    if($row['byWho']==$playerName)//CPU
    {
        $myPawns[] = $row['id'];
    }
}
$stmt = $conn->prepare("SELECT turn, public  FROM lobby WHERE id = ? ");
$stmt->bind_param("s",$tableName);
$stmt->execute(); 
$result = $stmt->get_result();
$row = mysqli_fetch_assoc($result);
$public = $row['public'];
$type = "illegal";

function moveIt($to, $from, $conn, $playerName){
    global $boardInfo, $tableName, $turn, $public, $type;

    if($boardInfo[$from]['byWho']==$playerName && $boardInfo[$to]['byWho'] == "NONE"  && validMove($to, $from))
    {
        if(checkAdjacent($from, $to, $boardInfo ,$conn, $tableName))
            $type = "spawn";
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
            if($type!="spawn")
                $type = "legal";
        }
        // if(checkAdjacent($from, $to, $boardInfo ,$conn, $tableName))
        //     $type="spawn";
        if($turn==1)
            $turn=0;
        else
            $turn=1;
       
    }
    else //Not valid move
    {
        echo json_encode([
            'type' => "illegal",
            'data' => NULL
        ]);
        exit();
    }


    
}




if($row['turn']==$turn)//paikse
{


   
    //edo to moveit
    moveIt($to, $from, $conn, $playerName);

    if($public==2)
        include "singlePlayer.php";

    $stmt = $conn->prepare("UPDATE lobby SET turn = ? WHERE id = ? ");
    $stmt->bind_param("ss",$turn, $tableName);
    $stmt->execute();
    //$result = $stmt->get_result();
    if(!checkAvailableMoves($myPawns, $boardInfo))
    {
        $type = "lost";
        include_once "./updateLeaderboard.php";
    }
        
    //edo
    if($type=="legal")
        $boardInfo = NULL;
    echo json_encode([
        'type' => $type,
        'data' => $boardInfo //edo boardInfo
    ]);
    exit();
}
else
{
    echo json_encode([
        'type' => "illegal",
        'data' => $boardInfo
    ]);
    exit();
}


?>
