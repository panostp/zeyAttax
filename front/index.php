<?php session_start();
if(isset($_GET['id']))
{
	$_SESSION['gameId'] = $_GET['id'];
}

if (!empty($_SESSION['username']))
{
    header("Location: lobby.php");
}
?>
<!DOCTYPE html>
<html lang="en">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link rel="preload" href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap"  as="style">
	<link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
<!-- <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600&display=swap" rel="stylesheet"> -->
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="preload" href="styleNew.css" as="style" />
    <link rel="stylesheet" href="styleNew.css">
	<title>LOGIN</title>
</head>
<body>
	<div id="intro"><a>ATAXX</a></div>
	<div id="containerLog">
		<form id="signIN" action="../back/login.php" method="post">
			<h2>LOGIN</h2>
			<?php if (isset($_GET['error'])) {?>
				<p class="error"><?php echo $_GET['error']; ?></p>
			<?php } ?>
			<?php if (isset($_GET['success'])) { ?>
               <p class="success"><?php echo $_GET['success']; ?></p>
          <?php } ?>
			<label class="labels">User Name</label>
			<input type="text" name="username" placeholder="User Name"><br>

			<label class="labels">Password</label>
			<input type="password" name="password" placeholder="Password"><br>
			<br>
			<br>
			<a id="sign" onclick="signUpForm()" >Create an account</a>
			<button id="subButton" type="submit">Login</button>
		</form>
		<form id="signUP" action="../back/signUp.php" method="post">
     	<h2>SIGN UP</h2>
     	<?php if (isset($_GET['errorSignUp'])) { ?>
     		<p class="error"><?php echo $_GET['errorSignUp']; ?></p>
			<script>
				document.getElementById("signIN").style.display="none";
				document.getElementById("signUP").style.display="block";
			</script>
     	<?php } ?>
          <label class="labels">User Name</label>
          <?php if (isset($_GET['username'])) { ?>
               <input type="text" name="username" placeholder="User Name" value="<?php echo $_GET['uname']; ?>"><br>
          <?php }else{ ?>
               <input type="text" name="username" placeholder="User Name"><br>
          <?php }?>


     	<label class="labels">Password</label>
     	<input type="password" name="password" placeholder="Password">
				 <br>
				 <br>
     	<button type="submit" id="subButton">Sign Up</button>
          <a onclick="signINForm()" id="sign">Sign In</a>
     </form>
	 </div>
	<script>
		function signUpForm(){
			document.getElementById("signIN").style.display="none";
			document.getElementById("signUP").style.display="block";
		}
		function signINForm(){
			document.getElementById("signIN").style.display="block";
			document.getElementById("signUP").style.display="none";
		}
	</script> 
	<script src="./index.js"></script> 
</body>
</html>