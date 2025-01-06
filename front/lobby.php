i<?php session_start();  include (__DIR__ . '/../back/validatelogin.php'); include (__DIR__ . '/../back/inactive.php');?>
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
	<title>Lobby</title>
</head>
<body>
    <a id="logoutBut" href="../back/logout.php">Logout</a>
    <h1 id="welcome">Welcome, <?php echo $_SESSION['username']; ?></h1>
    <div id="popUpMulti">
            <div id="popUpdrag"><a id="popUpTitle">Multiplayer</a> <button id="closeleader" onclick="hideMulti();">X</button></div>
            <div id="topButtons">
                <button id="join" class="popUpbutton" onclick="joinGame();">Join a game</button>
                <button id="createGame" class="popUpbutton" onclick="createGame();">Create a game</button>
            </div>
            <div id="cont">
                <div id="joinEvolution"></div>
                <form id="createDiv" action="https://users.iee.ihu.gr/~iee2019088/ADISE24_zeyAtaxx/back/createGame.php" method="post">
                    <label class="labels">Game name</label>
                    <input type="text" name="servname" placeholder="Name"  value="test">
                    <br>
                    <br>
                    <label class="labels">Pick color:</label>
                    <button id="redButt" type="button">RED</button>
                    <button id="blueButt" type="button">BLUE</button>
                    <br>
                    <br>
                    <label class="labels">Public game:</label>
                    
                    <button class="popUpbutton" type="button">Yes</button>
                    <button class="popUpbutton" type="button">No</button>
                    <input type="hidden" name="username" value= "<?php echo htmlspecialchars($_SESSION['username']); ?>">
                    <input type="hidden" id="hidden" name="public" value= "0">
                    <input type="hidden" id="color" name="color" value= "1">
                    <button id="subButton" type="submit">Create</button>
                </form>

            <div id="leaderboard"></div>
            <div id="single">
            <form id="singleGame" action="https://users.iee.ihu.gr/~iee2019088/ADISE24_zeyAtaxx/back/createGame.php" method="post">
                    <label class="labels">Game name</label>
                    <input type="text" name="servname" placeholder="Name"  value="test">
                    <br>
                    <br>
                    <label class="labels">Pick color:</label>
                    <button id="redButtSingle" type="button">RED</button>
                    <button id="blueButtSingle" type="button">BLUE</button>
                    <br>
                    <br>
                    <label class="labels">Select difficulty :</label>
                    
                    <button class="singleButt" type="button">easy</button>
                    <button class="singleButt" type="button">medium</button>
                    <input type="hidden" name="username" value= "<?php echo htmlspecialchars($_SESSION['username']); ?>">
                    <input type="hidden" id="pub" name="public" value= "2">
                    <input type="hidden" id="color" name="color" value= "1">
                    <button id="subButton" type="submit">Create</button>
                </form>
            </div>
            </div>
    </div>
    <form id="lob" action="game.php" method="post">
        <?php if (isset($_GET['error'])) {?>
				<p class="error"><?php echo $_GET['error']; ?></p>
			<?php } ?>
        <br>
        <button class="room" type="button" name="single" onclick="openSingle()"> Singleplayer </button><br>
        <br>
        <button class="room" type="button" name="multiplayer" onclick="openMulti()"> multiplayer </button><br>
        <br>
        <button class="room" type="button" name="rankings" onclick="openLeader()"> rankings </button><br>
    </form>
    <script src="./lobby.js"></script> 
</body>
</html>
