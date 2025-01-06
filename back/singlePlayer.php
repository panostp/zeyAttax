<?php

function checkAdje($to, $from, $boardInfo, &$points){
    $index = $to-11;
    $booly = false;
    for($j=0;$j<3;$j++)
    {
        //$tens = intdiv($index+1, 10);
        for($i=0;$i<3;$i++)
        {
            if($index>=0 && $index<100 /*&& $tens == intdiv($index, 10)*/)
            {
                
                if($boardInfo[$index]['byWho']!="CPU" && $boardInfo[$index]['byWho']!="BLOCKED" && $boardInfo[$index]['byWho']!="NONE" && !(($index)%9==0 && ($index+1)%10==0))
                {
                    $points+=1;
                }
                
            }
            $index++;
            
        }
        $index+=7;
    }
}
function checkForEnemies($myPawns, $boardInfo, &$points){ 
    $from = $myPawns-1;
    $index = $from - 22;
    for($j=0;$j<5;$j++)
    {
        for($i=0;$i<5;$i++)
        {
            if($index>=0 && $index<100 )
            {
                
                if($boardInfo[$index]['byWho']!="NONE" &&  $boardInfo[$index]['byWho']!="BLOCKED" && $boardInfo[$index]['byWho']!="CPU"  && !(($index)%9==0 && ($index+1)%10==0))
                {

                    $points--;
                }
                
            }
            $index++;
            
        }
        $index+=10 -2;
    }
}

function playCPU($conn, $boardInfo, &$type, $diffi){
    global $playerName;
    global $tableName;
    global $public;
    $myPawns = [];
    foreach($boardInfo as $board)
    {
       // $boardInfo[]= $row;
        if($board['byWho']=='CPU')//CPU
        {
            $myPawns[] = $board['id'];
        }
    }
    $points = 0;
    $maxId = null;
    $maxPoint = 0;    
    foreach($myPawns as $pawns)
    {
        $from = $pawns-1;
        $to = $from - 22;
        for($k=0;$k<25;$k++)
        {
            if($to>=0 && $to<100 && $boardInfo[$to]['byWho'] == "NONE"   && validMove($to, $from))
            {
                //checkAdjacent($from, $to, $boardInfo ,$conn, $tableName);
                $points=1;
                if(abs($from-$to)<2 || abs($from-$to)==10 ||  abs($from-$to +10)<2 ||   abs($from-$to -10)<2)
                {
                    $points=2;
                   
                }
                checkAdje($to, $from, $boardInfo, $points);
                //checkForEnemies($pawns, $boardInfo,$points);
                $tempBool = false;
                if($points>2)
                    $tempBool=true;
                $randomNumber = strval(rand(0, 100));
                if($public==3)
                {
                    $randomNumber= $randomNumber*2;
                    checkForEnemies($pawns, $boardInfo,$points);
                }
                if(($points>$maxPoint && ($randomNumber>50  )) ||  $tempBool || $maxPoint==0)
                {
                    $maxPoint = $points;
                    $maxId = [$from,$to];
                }
            }
            
            $to++;
            if($k%4==0)
            {
                $to=$to-2 +10;
            }
        }


    }
    //sleep(1);
    if( $maxPoint ==0)
    {
        $playerName = 'CPU';
        echo json_encode([
            'type' => "gameover",
            'data' => sizeof($myPawns)
        ]);
        include_once "./updateLeaderboard.php";
        exit();
    }
    else
        moveIt($maxId[1], $maxId[0], $conn, 'CPU');
    //return $maxId;
    
}
playCPU($conn, $boardInfo, $turn, "EASY");


?>