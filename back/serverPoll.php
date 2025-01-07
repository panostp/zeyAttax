<?php
//set_time_limit(30);
header('Content-Type: application/json');
function returnBoard($conn, $tableName, $type){
    global $playerName;
    global $tableName;
    $boardInfo = array();
    $emptySquares = 0; //change
    $controlled = 0;
    $enemy = 0;
    $enemyName="";
    $stmt = $conn->prepare("SELECT * FROM $tableName");
    if($stmt->execute())
    {
        $result = $stmt->get_result();
        while($row = mysqli_fetch_array($result, MYSQLI_ASSOC))
        {
            $boardInfo[]= $row;
            if($row['byWho']=="NONE")
                $emptySquares++;
            else if($row['byWho']==$playerName)
                $controlled++;
            else if($row['byWho']!="BLOCKED")
            {
                $enemy++;
                $enemyName = $row['byWho'];
            }
                
        }
    }
    if($type == "endGame")
    {
        $stmt = $conn->prepare("SELECT red FROM lobby WHERE id = ? ");
        $stmt->bind_param("s",$tableName);
        $stmt->execute(); 
        $result = $stmt->get_result();
        $row = mysqli_fetch_assoc($result);
        if($row['red'] == $playerName)
        {
            $type = "gameOver";
        }
        else
        {
          $type = "lost";
        }
        echo json_encode([
            'type' => $type,
            'data' => NULL
        ]);
        include_once "./updateLeaderboard.php";
        exit();
    }
    if($type == "timeLost")
    {
        $playerName = $enemyName; 
           
            echo json_encode([
                'type' => "gameOver",
                'data' => NULL
            ]);
            include_once "./updateLeaderboard.php";
            exit();
    }
    if($emptySquares==0)
    {
        if($controlled>$enemy)//i won 
        {
            $playerName = $enemyName; //change the $type in updateLeaderboard
           
            echo json_encode([
                'type' => "gameOver",
                'data' => $controlled
            ]);
            include_once "./updateLeaderboard.php";
            exit();
        }
        else
        {
            
            echo json_encode([
                'type' => "lost",
                'data' => NULL
            ]);
            include_once "./updateLeaderboard.php";
            exit();
        }
    }
    if(($controlled==0) && $type!="boardState") //check for most squares
    {
        
        echo json_encode([
            'type' => "lost",
            'data' => NULL
        ]);
        include_once "./updateLeaderboard.php";
        exit();
    }
    if($enemy==0) //won
    {
        $playerName = $enemyName; 
        echo json_encode([
            'type' => "gameOver",
            'data' => NULL
        ]);
        include_once "./updateLeaderboard.php";
        exit();
    }
    echo json_encode([
        'type' => $type,
        'data' => $boardInfo
            ]);
    exit();
}

$dbname = "ataxx";
include "connect.php";
$Data = file_get_contents("php://input");
$decodedData = json_decode($Data, true);
$playerName = $decodedData['playerName'];
$tableName = $decodedData['tableID'];
$type;
if(isset($decodedData['type']) && $decodedData['type'] =="giveBoard" )
{
    returnBoard($conn, $tableName, "boardState");
}
$stmt = $conn->prepare("SELECT player0 FROM lobby WHERE player0 = ? AND id = ?");
$stmt->bind_param("ss",$playerName,  $tableName);
$stmt->execute(); 
$result = $stmt->get_result();
$turn = 0;
if(mysqli_num_rows($result) <1)//first player goes when turn =0
{
    $turn =1;
}
while (true) 
{
    clearstatcache();
    $stmt = $conn->prepare("SELECT turn, prepPhase FROM lobby WHERE id = ? ");
    $stmt->bind_param("s",$tableName);
    $stmt->execute(); 
    $result = $stmt->get_result();
    $row = mysqli_fetch_assoc($result);
    if($row['prepPhase']==2)
    {
        returnBoard($conn, $tableName, "endGame");

    }
    if ((time() - $_SERVER['REQUEST_TIME']) >= 30 && $row['prepPhase']==0) 
    {
        returnBoard($conn, $tableName, "timeLost");
    }
    if($row['turn']==$turn && $row['prepPhase']==0)//paikse
    {
        returnBoard($conn, $tableName, "play");

    }
    usleep(500000); 
    
    if ((time() - $_SERVER['REQUEST_TIME']) >= 30) 
    {
        echo json_encode([
            'type' => "timeout",
            'data' => NULL
        ]);
        exit();
    }
}
?>