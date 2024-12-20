<?php
set_time_limit(30);
header('Content-Type: application/json');

// Simulate a data source (in production, use a database or file storage)
//$dataSourceFile = 'data.txt'; // File containing the data (e.g., messages)

// Get the timestamp of the last known update (sent by the client)
//$lastKnownUpdate = isset($_GET['timestamp']) ? intval($_GET['timestamp']) : 0;

$dbname = "ataxx";
include "connect.php";
$Data = file_get_contents("php://input");
$decodedData = json_decode($Data, true);
//$playerName = $_GET['playerName'];
$playerName = $decodedData['playerName'];
$tableName = $decodedData['tableID'];
$from = "NONE";
$to = "NONE";
if(isset($decodedData['from']) && isset($decodedData['to']))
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
while (true) 
{
    clearstatcache();
    $stmt = $conn->prepare("SELECT turn  FROM lobby WHERE id = ? ");
    $stmt->bind_param("s",$tableName);
    $stmt->execute(); 
    $result = $stmt->get_result();
    $row = mysqli_fetch_assoc($result);
    if($row['turn']==$turn)//paikse
    {
        $stmt = $conn->prepare("SELECT * FROM $tableName");
       // $stmt->bind_param("s",$tableName);
        $stmt->execute(); 
        $result = $stmt->get_result();
        //$row = mysqli_fetch_assoc($result);
        
        //=====================================
        $boardInfo = array();
        while($row = mysqli_fetch_array($result, MYSQLI_ASSOC))
        {
            $boardInfo[]= $row;
        }


        //==================================== 
        $data = "ok egine afentiko"; 
        echo json_encode([
                    'type' => "boardState",
                    'data' => $boardInfo
                ]);
        //echo json_encode($data);
        exit();
    }
    // $currentUpdateTime = filemtime($dataSourceFile); // Get last modified time of the file

    // // If there's new data (based on file modification time), return it
    // if ($currentUpdateTime > $lastKnownUpdate)
    // {
    //     $data = file_get_contents($dataSourceFile); // Fetch new data
    //     echo json_encode([
    //         'timestamp' => $currentUpdateTime,
    //         'data' => $data
    //     ]);
    //     exit();
    // }
    usleep(500000); 

    if ((time() - $_SERVER['REQUEST_TIME']) >= 30) 
    {
        $data = "timeout"; 
        echo json_encode($data);
        exit();
    }
}
?>