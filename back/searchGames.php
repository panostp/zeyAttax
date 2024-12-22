<?php
    $dbname = "ataxx";
    include "connect.php";

    $public = 1;
    $stmt = $conn->prepare("SELECT * FROM lobby WHERE public = ? ");
	$stmt->bind_param("i", $public);
	$stmt->execute(); 
	$result = $stmt->get_result();
    //$sqlCHECK = "SELECT * FROM lobby WHERE public = '1' ";
    //$result = mysqli_query($conn, $sqlCHECK);
    if(mysqli_num_rows($result)<1)
    {
        //echo json_encode("yall suck");
        $temp=[];
        echo json_encode($temp);
        exit();
    }
    else
    {
        $temp=array();
        //$temp1=array();

        $userInfo;
        
        while($row = mysqli_fetch_array($result, MYSQLI_ASSOC))
        {
          //$temp$userInfo.row$['player0'];
          $temp[] = [$row['id'] ,$row['player0']] ;
          //$temp1[] = $row['player0'];
        }
        echo json_encode($temp);
        exit();
    }
?>