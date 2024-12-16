<?php 
session_start(); 
$dbname = "accounts";
include "connect.php";
//$testVal="";
function check($data){
    $data = trim($data);
    $data = stripslashes($data);
   // $data = htmlspecialchars($data);
    return $data;
}
function addSomeSalt($username, $pass ){
	$salt=str_split($username);
	$length = strlen($username);
	//$len = strlen($username);
	$name="";
	$temp = [];
	for($i = 0; $i<5; $i++)
	{
		if($length>=0)
		{
			$temp[$i]=ord($salt[$i]) + ord($salt[$length])+100;
			$length--;
		}
		else
		{
			header("Location: ../front/index.php?errorSignUp=username needs to be 5 to 10 characters long");
	    	exit();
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
		header("Location: ../front/index.php?errorSignUp=User name is required");
	    exit();
	}
    else if(empty($pass))
    {
        header("Location: ../front/index.php?errorSignUp=Password is required");
	    exit();
	}
	else if(strlen($pass)<5 || strlen($pass)>16 )
	{
		header("Location: ../front/index.php?errorSignUp=Password needs to be 5 to 16 characters long");
	    exit();
	}
	else if(strlen($username)<5 || strlen($username)>10 )
	{
		header("Location: ../front/index.php?errorSignUp=username needs to be 5 to 10 characters long");
	    exit();
	}
	else
    {
		//==================
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
		$stmt->bind_param("s", $username);
		$stmt->execute(); 
		$resultCHECK = $stmt->get_result();
		//==================
	    //$sqlCHECK = "SELECT * FROM users WHERE username='$username' ";
		//$resultCHECK = mysqli_query($conn, $sqlCHECK);

		if (mysqli_num_rows($resultCHECK) > 0) 
        {
			header("Location: ../front/index.php?errorSignUp=The username is already taken");
	        exit();
		}
        else 
        {
			$pass =addSomeSalt($username,$pass );
			$pass = password_hash($pass, PASSWORD_DEFAULT);  //md5($pass);
			
        	//$sql = "INSERT INTO users(username, password) VALUES('$username', '$pass')";//edo

			$stmt = $conn->prepare("INSERT INTO users(username, password) VALUES(?, ?)");
			$stmt->bind_param("ss", $username, $pass);
			$stmt->execute(); 
			$result = $stmt->get_result();
           	//$result = mysqli_query($conn, $sql);
           	if (!$result) 
           	{
           		header("Location: ../front/index.php?errorSignUp=".urlencode("user was created successfully").$_SESSION['gameID']);
	         	exit();
           	}
           	else 
           	{
	           	header("Location: ../front/index.php?errorSignUp=unknown error occurred");
		        exit();
           	}
		}
	}
	
}
else
{
	header("Location: ../front/index.php");
	exit();
}