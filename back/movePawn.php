<?php
// $stmt = $conn->prepare("SELECT * FROM '$tableName' WHERE id=?");
// $stmt->bind_param("i",$from);
// $stmt->execute(); 
// $result = $stmt->get_result();

// echo json_encode([
//     'type' => "test",
//     'data' => $boardInfo[$from]['byWho']
// ]);
// exit();
function validMove($to, $from)
{
    return false;
}
if($boardInfo[$from]['byWho']==$playerName && $boardInfo[$to]['byWho'] == "NONE" && validMove($to, $from))
{
    $poop;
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