<?php
    session_start();
    include "validatelogin.php";
    include "inactive.php";
    $dbname = "ataxx";
    include "connect.php";
    if (isset($_GET['id']) /*&& isset($_GET['user'])*/)  
    {
        $id = $_GET['id'];
        //$user = $_GET['user'];
       
        if (empty($_SESSION['username']))
        {
            header("Location: https://users.iee.ihu.gr/~iee2019088/ADISE24_zeyAtaxx/front/index.php?error=".urlencode("please log in first")."&id=".urlencode($id));
            exit();
        }
        $player1=$_SESSION['username'];
        $temp0 = 0;

        $stmt = $conn->prepare("SELECT * FROM lobby WHERE player0 = ? OR player1  = ?");
        $stmt->bind_param("ss",$player1, $player1);
        $stmt->execute(); 
        $result = $stmt->get_result();
        if(mysqli_num_rows($result) > 0)
        {
            header("Location: https://users.iee.ihu.gr/~iee2019088/ADISE24_zeyAtaxx/front/lobby.php?error=".urlencode("hey get outa here"));
            $row = mysqli_fetch_assoc($result);
            $sql = "DELETE FROM lobby Where player0='$player1' OR player1='$player1'";
            $clear = mysqli_query($conn, $sql);
            $skase = $row['id'];
            $sql = "DROP TABLE $skase";
            $result = mysqli_query($conn, $sql);
            exit();
        }

        $tempoura = 0;
        $public = 0;
        $stmt = $conn->prepare("UPDATE  lobby SET player1 = ? , public = ?, prepPhase = ? WHERE id = ? ");
        $stmt->bind_param("siis",$player1, $public, $tempoura, $id);
        $stmt->execute(); 
        
        $stmt = $conn->prepare("SELECT red FROM  lobby WHERE id = ? ");
        $stmt->bind_param("s", $id);
        $stmt->execute(); 
        $result = $stmt->get_result();
        $row = mysqli_fetch_assoc($result);

        $stmt = $conn->prepare("SELECT player0 FROM lobby WHERE id = ? ");
        $stmt->bind_param("s",$id);
        $stmt->execute(); 
        $result = $stmt->get_result();
        $temp = mysqli_fetch_assoc($result);
        $player0 = $temp['player0'];
        //
        if($row['red'] == "NONE") //player1 einai kokkinos
        {
            //=========
            $stmt = $conn->prepare("UPDATE lobby SET red = ? WHERE id = ? ");
            $stmt->bind_param("ss",$player1, $id);
            $stmt->execute(); 
            $stmt = $conn->prepare("UPDATE $id SET byWho = ? WHERE byWho = 'red' ");
            $stmt->bind_param("s",$player1);
            $stmt->execute(); 
            $stmt = $conn->prepare("UPDATE $id SET byWho = ? WHERE byWho = 'blue' ");
            $stmt->bind_param("s",$player0);
            $stmt->execute(); 

        }
        else
        {
            $stmt = $conn->prepare("UPDATE $id SET byWho = ? WHERE byWho = 'blue' ");
            $stmt->bind_param("s",$player1);
            $stmt->execute(); 
            $stmt = $conn->prepare("UPDATE $id SET byWho = ? WHERE byWho = 'red' ");
            $stmt->bind_param("s",$player0);
            $stmt->execute(); 

        }

        header("Location: https://users.iee.ihu.gr/~iee2019088/ADISE24_zeyAtaxx/front/game.php?id=".urlencode($id)."&user=");
        exit();
        //echo htmlspecialchars($user);
    }
    else
    {
        exit();
    }



?>