<?php 
session_start(); 
$dbname = "accounts";
include_once "connect.php";
function check($data){
    $data = trim($data);
    $data = stripslashes($data);
    //$data = htmlspecialchars($data);
    return $data;
}
function decrypt($username,$pass){
	$salt=str_split($username);
	$length = strlen($username);
	$name="";
	//$len = strlen($username);
	$temp = [];
	for($i = 0; $i<5; $i++)
	{
		if($length>=0)
		{
			$temp[$i]=ord($salt[$i]) + ord($salt[$length])+100;
			$length--;
		}
		$name = $name.$temp[$i];
	}
	$pass = $name.$pass;
	return $pass ;
	
}
if (isset($_POST['username']) && isset($_POST['password'])) 
{
	$username = check($_POST['username']);
	$pass = check($_POST['password']);

	if (empty($username))
    {
		header("Location: ../front/index.php?error=".urlencode("User Name is required"));
	    exit();
	}
    else if(empty($pass))
    {
        header("Location: ../front/index.php?error=".urlencode("Password is required"));
	    exit();
	}
    else
    {
        //$pass = md5($pass);//TODO:change
		//$sql = "SELECT * FROM users WHERE username='$username' /*AND password='$pass'*/";

		//$result = mysqli_query($conn, $sql);
		$stmt = $conn->prepare("SELECT * FROM users WHERE username = ? ");
		$stmt->bind_param("s", $username);
		$stmt->execute(); 
		$result = $stmt->get_result();
		if (mysqli_num_rows($result) === 1) 
        {
			$row = mysqli_fetch_assoc($result);
			$pass=decrypt($row['username'] ,$pass);
            if ($row['username'] === $username && password_verify($pass, $row['password'])) {
            	$_SESSION['username'] = $row['username'];
            	//$_SESSION['id'] = $row['id'];
				$_SESSION['last_activity'] = time();
				if(!empty($_SESSION['gameId'])) 
				{
					$iddd= $_SESSION['gameId'];
					header("Location: ../back/checkUser.php?id=".urlencode($iddd));
					exit();
				}
            	header("Location: ../front/lobby.php");
		        exit();
            }
            else
            {
				header("Location: ../front/index.php?error=".urlencode("Incorect User name or password"));
		        exit();
			}
		}
        else
        {
			header("Location: ../front/index.php?error=".urlencode("Incorect User name or password"));
	        exit();
		}
	}
	
}
else
{
	header("Location: ../front/index.php");
	exit();
}
?>