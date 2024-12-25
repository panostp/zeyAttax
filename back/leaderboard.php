<?php
$dbname = "accounts";
include "connect.php";


$Data = file_get_contents("php://input");
$decodedData = json_decode($Data, true);

$order = "wins";
if($decodedData['type']=="score")
    $order="score";  

$stmt = $conn->prepare("SELECT * FROM leaderboard ORDER BY $order DESC");
//$stmt->bind_param("i", $public);
$stmt->execute(); 
$result = $stmt->get_result();
if(mysqli_num_rows($result)<1)
{
    $temp=[];
    echo json_encode($temp);
    exit();
}
$leader=[];
while($row = mysqli_fetch_array($result, MYSQLI_ASSOC))
{
    $leader[]= [$row['player'], $row['wins'], $row['score']];
}
echo json_encode($leader);
exit();
?>