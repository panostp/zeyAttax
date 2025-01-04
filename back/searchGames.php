<?php
    $dbname = "ataxx";
    include "connect.php";

    $public = 1;
    $stmt = $conn->prepare("SELECT * FROM lobby WHERE public = ? ");
	$stmt->bind_param("i", $public);
	$stmt->execute(); 
	$result = $stmt->get_result();
    if(mysqli_num_rows($result)<1)
    {
        $temp=[];
        echo json_encode($temp);
        exit();
    }
    else
    {
        $temp=array();
        //$userInfo; ayto
        
        while($row = mysqli_fetch_array($result, MYSQLI_ASSOC))
        {
          $temp[] = [$row['id'] ,$row['player0']] ;
        }
        echo json_encode($temp);
        exit();
    }
?>