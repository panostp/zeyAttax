<?php
    session_start();
    $dbname = "ataxx";
    include "connect.php";

    if (isset($_GET['id']) /*&& isset($_GET['user'])*/)  
    {
        $id = $_GET['id'];
        $user = $_GET['user'];
       
        if (empty($_SESSION['username']))
        {
            header("Location: ../front/index.php?error=".urlencode("please log in first")."&id=".urlencode($id));
            exit();
        }
        $player1=$_SESSION['username'];
        $temp0 = 0;

        $stmt = $conn->prepare("SELECT * FROM lobby WHERE player0 = ? OR player1  = ? ");
        $stmt->bind_param("ss",$player1, $player1);
        $stmt->execute(); 
        $result = $stmt->get_result();
        if(mysqli_num_rows($result) > 0)
        {
            header("Location: ../front/lobby.php?error=".urlencode("hey get outa here"));
            $row = mysqli_fetch_assoc($result);
            $sql = "DELETE FROM lobby Where player0='$player1' OR player1='$player1'";
            $clear = mysqli_query($conn, $sql);
            $skase = $row['id'];
            $sql = "DROP TABLE $skase";
            $result = mysqli_query($conn, $sql);
            exit();
        }


        $stmt = $conn->prepare("UPDATE  lobby SET player1 = ? , public = ? WHERE id = ? ");
        $stmt->bind_param("sis",$player1, $public, $id);
        $stmt->execute(); 




        header("Location: ../front/game.php?id=".urlencode($id)."&user=".urlencode($player1));
        //echo htmlspecialchars($user);
    }
    else
    {
        exit();
    }



?>