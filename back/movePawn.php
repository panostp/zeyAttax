<?php
// $stmt = $conn->prepare("SELECT * FROM '$tableName' WHERE id=?");
// $stmt->bind_param("i",$from);
// $stmt->execute(); 
// $result = $stmt->get_result();

// echo json_encode([
//     'type' => "lligal",
//     'data' => $boardInfo[]
// ]);
// exit();
function validMove($to, $from)
{
    if(abs($from-$to)<10  )
    {
        return true;
    }
    else
    {
        return false;
    }
}
if($boardInfo[$from]['byWho']==$playerName && $boardInfo[$to]['byWho'] == "NONE"  && validMove($to, $from))
{
    $temp = $boardInfo[$from];
    $boardInfo[$from] = $boardInfo[$to];
    $boardInfo[$to] = $temp;
    $stmt = $conn->prepare("UPDATE $tableName SET unit = ?, byWho = ? WHERE id = ? ");
    $stmt->bind_param("ss",$boardInfo[$from]['unit'], $boardInfo[$from]['byWho']);
    $stmt->execute();
    $stmt = $conn->prepare("UPDATE $tableName SET unit = ?, byWho = ? WHERE id = ? ");
    $stmt->bind_param("ss",$boardInfo[$to]['unit'], $boardInfo[$to]['byWho']);
    $stmt->execute();
    //$result = $stmt->get_result();
    echo json_encode([
        'type' => "lligal",
        'data' => $boardInfo
    ]);
    exit();
}
else //Not valid move
{
    echo json_encode([
        'type' => "illigal",
        'data' => $boardInfo
    ]);
    exit();
}









?>