<?php
$stmt = $conn->prepare("SELECT * FROM '$tableName' WHERE id=?");
$stmt->bind_param("i",$from);
$stmt->execute(); 
$result = $stmt->get_result();


function valid($to, $from)
{
    return true;
}

if(mysqli_num_rows($result) >0)
{
    $fromRow = mysqli_fetch_assoc($result);
    $stmt = $conn->prepare("SELECT * FROM '$tableName' WHERE id=?");
    $stmt->bind_param("i",$to);
    $stmt->execute(); 
    $result = $stmt->get_result();
    $toRow = mysqli_fetch_assoc($result);
    if($fromRow['byWHo']!=$toRow['byWho'] && valid($toRow['id'], $fromRow['id']))
    {

    }


}










?>