<?php

   include_once 'classes.php';
   global $tablename;
   global $playerName;
   $name = $playerName;
   $serverName= $tablename;
   /*
   $stmt = $conn->prepare("SELECT prepPhase FROM lobby WHERE id = ? ");
	$stmt->bind_param("s", $serverName);
	$stmt->execute(); 
	$result = $stmt->get_result();
   $row = mysqli_fetch_assoc($result);*/

   //=========================================
   
   $stmt = $conn->prepare("SELECT player0 FROM lobby WHERE player0 = ? AND id = ?");
   $stmt->bind_param("ss",$playerName,  $serverName);
   $stmt->execute(); 
   $result = $stmt->get_result();
   //$row = mysqli_fetch_assoc($result);



   //========================================
  // if($row["prepPhase"]=="1")
   if(mysqli_num_rows($result) >0)
   {
      //$player0 = getPlayer0();

      function checkForroom(){

         $dbname = "ataxx";
         include "connect.php";
       //global $room;
         $sqlCHECK = "SELECT id FROM $room";
         $resultCHECK = mysqli_query($conn, $sqlCHECK);
   
       if (mysqli_num_rows($resultCHECK) >= 0) 
       {
               //header("Location: ../front/index.php?errorSignUp=room is full");
            return;
       }
       //$sql = "INSERT INTO $room(id, unit, byWho) VALUES ( $id, '$unit', '$byWHo')";
       //$result = mysqli_query($conn, $sql);
           // if ($conn->query($sql) === TRUE) {
           // echo "New record created successfully";
           // } else {
           // echo "Error: " . $sql . "<br>" . $conn->error;
           // }
   
   
       
      }
      function getPlayer0(){
         $dbname = "ataxx";
         include "connect.php";
   
         $stmt = $conn->prepare("SELECT player0 FROM lobby WHERE id = ? ");
         $stmt->bind_param("s", $serverName);
         $stmt->execute(); 
         $result = $stmt->get_result();
         if (mysqli_num_rows($result) < 1) 
         {
               //header("Location: ../front/index.php?errorSignUp=room is full");
            return;
         }
         $row = mysqli_fetch_assoc($result);
         return $row['player0'];
         $conn->close();
      }
      function createBoard(){
         $dbname = "ataxx";
         include "connect.php";
         global $serverName;


         $temp= array(array());
         $count=1;
         for ($i=0; $i < 10; $i++) 
         { 
            for ($j= 0; $j < 10; $j++) 
            {   
               $temp[$i][$j] =new square;
               if(($i==3 || $i==6)&&($j==2 || $j==3 ||$j==6 || $j==7 ))
               {
                  $temp[$i][$j]->setBlocked();
                  $block = "BLOCK"; //thanks php
                  $tempBywho = $temp[$i][$j]->getByWho(); //php i know your car
                  //boardDatabase($count, "BLOCK", $temp[$i][$j]->getByWho());
                  $stmt = $conn->prepare("INSERT INTO $serverName(id, unit, byWho) VALUES ( ?, ?, ?)");
                  $stmt->bind_param("iss", $count, $block,  $tempBywho);
                  $stmt->execute(); 
               }
               else
               {
                  if(($i==0 && $j==0 ) ||  ($i==9 && $j==9))//blue   
                  {
                     $temp[$i][$j]->setUnit("pawn", "blue");
                  }
                  else if(($i==0 && $j==9 ) ||  ($i==9 && $j==0))//red
                  {
                     $temp[$i][$j]->setUnit("pawn", "red");
                  }
                  //boardDatabase($count, $temp[$i][$j]->getUnit(), $temp[$i][$j]->getByWho());
                  $tempBywho = $temp[$i][$j]->getByWho();
                  $tempUnit = $temp[$i][$j]->getUnit();
                  $stmt = $conn->prepare("INSERT INTO $serverName(id, unit, byWho) VALUES ( ?, ?, ?)");
                  $stmt->bind_param("iss", $count, $tempUnit,  $tempBywho);
                  $stmt->execute(); 
                  
               }
               $count++;

            }
         }
         $conn->close();
         //return $temp;
      }
      function placementRound($board, $red, $blue){
         $count=1;
         for($i=0;$i<10;$i++)
         {
               for($j=0; $j<10; $j++)
               {
                   
                   if($board[$i][$j]->getBlocked())
                   {
                       boardDatabase($count, "BLOCK", $board[$i][$j]->getByWho());
                   }
                   else
                   {
                       boardDatabase($count, $board[$i][$j]->getUnit(), $board[$i][$j]->getByWho());
                   }
                   
                   $count++;
   
               }
         }
      }
   
      function boardDatabase($id, $unit, $byWho){
         $dbname = "ataxx";
         include "connect.php";
         global $serverName;
         //global $room;
         //$sqlCHECK = "SELECT id FROM $room";
         //$resultCHECK = mysqli_query($conn, $sqlCHECK);
         /*$stmt = $conn->prepare("SELECT player0 FROM lobby WHERE id = ? ");
         $stmt->bind_param("s", $serverName);
         $stmt->execute(); 
         $result = $stmt->get_result();
   
         if (mysqli_num_rows($resultCHECK) >= 100) 
         {
             //header("Location: ../front/index.php?errorSignUp=room is full");
             exit();
         }*/
         //$sql = "INSERT INTO $room(id, unit, byWho) VALUES ( $id, '$unit', '$byWHo')";
         //$sql = "INSERT INTO $serverName(id, unit, byWho) VALUES ( $id, '$unit', '$byWho')";
        // $result = mysqli_query($conn, $sql);


         $stmt = $conn->prepare("INSERT INTO $serverName(id, unit, byWho) VALUES ( ?, ?, ?)");
         $stmt->bind_param("iss", $id, $unit,  $byWho);
         $stmt->execute(); 
         // if ($conn->query($sql) === TRUE) {
         // echo "New record created successfully";
         // } else {
         // echo "Error: " . $sql . "<br>" . $conn->error;
         // }
   
         $conn->close();
      }
      createBoard();
      // $red = new player("red");
      // $blue = new player("blue");
   
      // $board[0][0]->setUnit("pawn", "blue");
      // $board[9][9]->setUnit("pawn", "blue");
      // $board[0][9]->setUnit("pawn", "red");
      // $board[9][0]->setUnit("pawn", "red");
      // placementRound($board, $red, $blue);
   
   


     /* $tempo=0;
      $stmt = $conn->prepare("UPDATE  lobby SET prepPhase = ? WHERE id = ? ");
      $stmt->bind_param("is",$tempo, $serverName);
      $stmt->execute();*/
      //$result = $stmt->get_result();
      $conn->close();
   }




?>