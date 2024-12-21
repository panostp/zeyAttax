<?php 

if (!isset($_GET['id'])) {
    header("Location: ../front/lobby.php?error=".urlencode("something unexpected happend"));
    exit();
    
}

include_once "../back/validateLogin.php";
include_once '../back/inactive.php';
//include_once "../back/boardSetUp.php";

//include_once "../back/setUpGame.php";
//include_once "../back/setTurn.php";
?>
<!DOCTYPE html>
<html lang="en">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600&display=swap" rel="stylesheet">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Ataxx</title>
</head>
<body>
    <div id="top">    
        <a id="uName"><?php echo $_SESSION['username']?></a> 
        <a>vs</a>
        <a id="other"><?php
if (isset($_GET['user'])) {
    $user = $_GET['user'];
    echo htmlspecialchars($user);
}
?></a>
    </div>
    <div id="side">
        <h1 id="color" style="visibility: hidden"><?php echo $_SESSION['color'] ?></h1>
        <div id="d12">
        <h1 id="turn">prep phase</h1>
        </div>
    </div>
    
        <div id="war" width="600" height="400">
                <a id="attacer"></a>
                <a id="vs" style="font-size: 50px";>VS</a>
                <a id="deff"></a>
            </div>
    <div id ="container">
        <canvas id="drawing-board"  width="600" height="600"></canvas>
    </div>
    <script>
        let start=false;
        async function hideThis(){
            
            try 
            {
                const response = await fetch('../back/ready.php');
                    
                let serverSays = await response.json();
                document.getElementById("ready").style.display="none";
                start=true;
                //pollServer();
            } 
            catch (error) 
            {
                console.error('Error fetching data:', error);
            }
            
        }
    </script> 
    <div id="ready">
        <button id="start" onclick="hideThis()"> READY </button>
    </div>
    <script>

        const colorMe = "<?php
        include "../back/connect.php";
        $dbname = "ataxx";
        $stmt = $conn->prepare("SELECT red  FROM lobby WHERE  id = ? ");
        $stmt->bind_param("s",  $_GET['id']);
        $stmt->execute(); 
        $result = $stmt->get_result();
        
        if(mysqli_num_rows($result) > 0)
        {
            $row = mysqli_fetch_assoc($result);
            if($row['red']==  $_SESSION['username'])
            {
                echo 'red';
            }
            else
            {
                echo 'blue';
            }
        }
        ?>" ;
        let colorYou;
        if(colorMe=="red")
            colorYou="blue";
        else
            colorYou="red";
        const tableID = "<?php echo $_GET['id']; ?>";
        const playerName =  "<?php echo $_SESSION['username']; ?>"
    </script>
    <script src="./logic.js"></script> 
</body>
</html>