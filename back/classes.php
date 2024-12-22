<?php
enum Piece : int
{
    case flag = 0;
    case spy =1;
    case scout=2;
    case miner = 3;
    case sergeant = 4;
    case lieutenant=5;
    case captain=6;
    case major = 7;
    case colonel =8;
    case general = 9;
    case marshal = 10;
    case bomb =11;

}
class player{
    private string $id;
    private array $allUnits;

    function __construct($id){
        $this->id=$id;
        $this->allUnits = [
            "pawn"=>2
        ];
    }
    function unitKilled($unit){
        if(count($this->allUnits) != 0 && $this->allUnits[$unit]!=0)
        {
            $temp = $this->allUnits[$unit];
            $this->allUnits[$unit] = $temp-1;
        }
    }
    function setUnits(array $units){
        $this->allUnits = $units;
    }
    function getUnits(){    
        return $this->allUnits;
    }
    function getID(){
        return $this->id;
    }
}
class square{
    private $blocked =false;
    private $occupied=false;
    private string $byWho="NONE";
    private string $whatUnit="NONE";
    function setBlocked(){
        $this->blocked = true;
        $this->byWho = "BLOCKED";
    }
    function setOccupied($occupied){
        $this->occupied = $occupied;
    }
    function getBlocked(){
        return $this->blocked;
    }
    function getOccupied(){
        return $this->occupied;
    }
    function setUnit($unit, $player){
        $this->whatUnit = $unit;    
        $this->occupied = true;
        $this->byWho = $player;
    }
    function getByWho(){
        return $this->byWho;
    }
    function getUnit(){
        return $this->whatUnit;
    }
} 



























?>
