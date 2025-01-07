<?php
session_start();
include (__DIR__ . '/../back/validatelogin.php'); include (__DIR__ . '/../back/inactive.php');
if (!isset($_GET['id'])) {
    header("Location: ../front/lobby.php?error=".urlencode("something unexpected happend"));
    exit();
    
}

$dbname = "ataxx";
include "../back/connect.php";
$stmt = $conn->prepare("SELECT player0, player1  FROM lobby WHERE  id = ? ");
$stmt->bind_param("s",  $_GET['id']);
$stmt->execute(); 
$result = $stmt->get_result();
$row = mysqli_fetch_assoc($result);
if(isset($row['player1']) )
{
    if($row['player0']!=$_SESSION['username'] && $row['player1']!=$_SESSION['username'])
    {
        header("Location: https://users.iee.ihu.gr/~iee2019088/ADISE24_zeyAtaxx/back/checkUser.php?id=".urlencode($_GET['id']));
    }
}





//include_once "../back/boardSetUp.php";

//include_once "../back/setUpGame.php";
//include_once "../back/setTurn.php";
?>
<!DOCTYPE html>
<html lang="en">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styleNew.css">
    <title>Ataxx</title>
</head>
<body>
    <div id="top">    
        <a id="uName"><?php echo $_SESSION['username']?></a> 
        <a>vs</a>
        <a id="other">No one<?php
if (isset($_GET['user'])) {
    //$user = $_GET['user'];
    echo htmlspecialchars($_GET['user']);
}
?></a>
    </div>
    <div id="side">
        <div id="d12">
            <a id="turn">Waiting for enemy</a>
            <div id="timerMe"></div>
        </div>
        
        </div>
    </div>
    
        <div id="gameOver" width="600" height="400">
                <a id="gameOverText">You Lost:(</a>
            </div>
    <div id ="container">
        <canvas id="drawing-board"  width="600" height="600"></canvas>
        <canvas id="animation"  width="600" height="600"></canvas>

    </div>
    <div id="sideRight">
        <div id="d12">
            <a id="turnYou">. . .</a>
            <div id="timerYou" style></div>
        </div>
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

    <script>

        let colorMe = `<?php
        $dbname = "ataxx";
        include (__DIR__ . "/../back/connect.php");  
        $stmt = $conn->prepare("SELECT red  FROM lobby WHERE  id = ? ");
        $stmt->bind_param("s",  $_GET['id']);
        $stmt->execute(); 
        $result = $stmt->get_result();
        
        if(mysqli_num_rows($result) > 0)
        {
            $row = mysqli_fetch_assoc($result);
            if($row['red']==  $_SESSION['username'])
	        {
		    $temp = "red";    
                echo $temp;
            }
            else
	        {
		    $temp = "blue";
                echo $temp;
            }
        }
        ?>`;
        colorMe = colorMe.replace(/\s/g, "");
        let colorYou;
	if(colorMe=="red")
	{
		//colorMe="red";
		colorYou="blue";
	}
	else
	{
	    //colorMe = "blue";
	    colorYou = "red";
	}
        const tableID = "<?php echo $_GET['id']; ?>";
        const playerName =  "<?php echo $_SESSION['username']; ?>"
    </script>
    <script src="./logic.js"></script> 
</body>
</html>
