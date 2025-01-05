<?php
    $dbname = "ataxx";
    include "connect.php";

    function check($data){
        $data = trim($data);
        $data = stripslashes($data);
        //$data = htmlspecialchars($data);
        return $data;
    }


    //check($_POST['username']
    if (isset($_POST['username']))
    {
        $stmt = $conn->prepare("SELECT * FROM lobby WHERE player0 = ? OR player1  = ? ");
        $stmt->bind_param("ss", $_POST['username'], $_POST['username']);
        $stmt->execute(); 
        $result = $stmt->get_result();
        if(mysqli_num_rows($result) > 0)
        {
            header("Location: ../front/lobby.php?error=".urlencode("You are already in a different game"));
            exit();
        }
        if(isset($_POST['servname']) && strlen($_POST['servname'])<10 && strlen($_POST['servname'])>2 && preg_match('/^[a-zA-Z]+$/', $_POST['servname']))
        {
            $tablename=check($_POST['servname']);
            $randomNumber = strval(rand(1000, 9999));
            $tablename = $tablename.$randomNumber;
            $sql = ("CREATE TABLE `".$tablename."` (
                id INT PRIMARY KEY,
                unit VARCHAR(100) NOT NULL,
                byWho VARCHAR(100) NOT NULL
                
            )");
            if ($conn->query($sql) === TRUE) 
            {
                $public = $_POST['public'];
                $red = "NONE";
                if($_POST['color'] == 1)
                {
                    $red = $_POST['username'];
                }
                $temp = 0; 
                $temp2 = 1;
                $stmt = $conn->prepare("INSERT INTO lobby(id, player0, red, turn, prepPhase, public) VALUES(?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("sssiii",$tablename, $_POST['username'], $red,  $temp, $temp2 , $public);
                $stmt->execute(); 
                $result = $stmt->get_result();

                //==============================
                

                //$conn->close();
                if (!$result) 
                {
                    $playerName = $_POST['username'];
                    include_once "./setUpGame.php";
                    //exec("php clearInactiveGame.php $playerName > /dev/null 2>&1 &"); //careful
                    if($public >1)
                    {
                        include_once "../back/setSinglePlayer.php";
                    }
                    header("Location: ../front/game.php?id=".urlencode($tablename));
                    exit();
                }
                
            }
            else 
            {
                header("Location: ../front/lobby.php?error=".urlencode("error creating game"));
                exit();
            }
            //$conn->close();
        }
        else
        {
            header("Location: ../front/lobby.php?error=".urlencode("game name should have between 3 to 10 alphabetic charachters"));
            exit();
        }
    }

?>