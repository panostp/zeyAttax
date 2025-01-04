<?php
set_time_limit(360);


$tableName="";
if (isset($argv[1])) 
{
    $tableName = $argv[1];
} 
else 
{
    exit(0);
}
function monitor($tableName){
    $dbname = "ataxx";
    include "connect.php";

    while(true)
    {
        $currentTime = time();
        $stmt = $conn->prepare("SELECT timeSt FROM lobby WHERE id = ? ");
        $stmt->bind_param("s",$tableName);
        $stmt->execute(); 
        $result = $stmt->get_result();
        $row = mysqli_fetch_assoc($result);
        if(isset($row['timeSt']))
        {
            $lastTime = strtotime($row['timeSt']);
            if($currentTime - $lastTime >120)
            {
                $stmt = $conn->prepare("DELETE FROM lobby WHERE AND id = ?");
                $stmt->bind_param("s",  $tableName);
                $stmt->execute();
                $stmt = $conn->prepare("DROP TABLE $tableName");
                $stmt->execute();
                exit(0); 
            }
        }
        else
        {
            exit(0);
        }
        sleep(60);
        if ((time() - $_SERVER['REQUEST_TIME']) >= 360) //just incase
        {
            exit(0);
        }
    }
}
monitor($tableName);



?>