const canvas = document.getElementById('drawing-board');
const canvasAnimation = document.getElementById('animation');


const ctx = canvas.getContext('2d');

const ctb = canvasAnimation.getContext('2d');

let squareArray=[];
let board=[];
let piecesArray=[]; //id, owner, unit
// let dead=[];
// let placeRound=true;
let from, to, move=false;
let doAgain = true;
let getNameOnce = true;
let enemyName;

// let turn=true;
// let color, enemyColor;
// let ours=document.getElementById("uName");
// var img = new Image();
// img.src = "gfx/board.png";
setCanvasSize(600,600); //in case you need to change it
// window.addEventListener('beforeunload', (event) => {
//     event.preventDefault();
//     event.returnValue = '';
//     try 
//         {
//             const response = fetch('../back/clean.php');
//             if (!response.ok) 
//             {
//                 throw new Error(`HTTP error! Status: ${response.status}`);
//             }
//             let data = response.json();
//            // console.log(data);
//           //setPiece(receivedArray);
//         } 
//         catch (error) 
//         {
//             console.error('Error fetching data:', error);
//         }
//   });
document.getElementById("uName").style.color = colorMe;
document.getElementById("other").style.color = colorYou;
document.getElementById("turn").style.color = "red";
canvas.addEventListener('click', function(event){
    
    let mouseX = event.clientX - canvas.getBoundingClientRect().left;
    let mouseY = event.clientY - canvas.getBoundingClientRect().top;
    for(let i=0;i<squareArray.length;i++)
    {
        if (mouseX >= board[i].x && mouseX <= board[i].x + 60 && mouseY>= board[i].y  &&mouseY <= squareArray[i].y + 30)
        {
            // ctx.beginPath();
            // ctx.fillStyle='red';
            // ctx.fillRect(board[i].x, board[i].y , 60, 60);
            // ctx.stroke();
            //clearPieceBoard(i);
            //////////////////////////setPiece(i);
            //placePieces(i, "red");

            colorGrid(i);
            doAgain = true;
            animatePieceIdle(i, doAgain);
            if(move)
            {
                move =false;
                to=i;
                doAgain = false;
                
               // movePiecePlacementRound(from, to, true);
                ////////////////////
                //giveBoardState(piecesArray[from].id, piecesArray[to].id);



                //pollServer();
                
                makeMove(from,to);
                //canvasAnimation.style.display="none";


                //movePiece(from, to, true); 



                ///////////////////
                //movePiecePlacementRound(from, to);
            }
            else
            {
                move =true;
                //from={position:{x:squareArray[i].x, y:squareArray[i].y}, player:piecesArray.player[i]};
                //if(start)
                showLegalMoves(i);
                from=i;
            }
        }
    }
    
});
//---------------------importand-------------------------------
// backGround();
// getColor();
drawBoard();
// getBoardState();
//pollServer("kati", "allo");
//--------------------importand--------------------------------
// let intervalID;
// if(!start)
// {
//     intervalID= setInterval(pollServer, 2000);
// }
// if(document.getElementById("turn")=="the other guy")
// {
//     intervalID = setInterval(pollServer, 2000);
// }




function setCanvasSize(height, width){
    canvas.height = height;
    canvas.width = width;
    canvas.style.height = height+"px";
    canvas.style.width = width+"px";
}
function drawBoard(){
    ctx.lineWidth = 1;
    ctx.strokeStyle = "black";
    let canWidth = canvas.width;
    let canHeight = canvas.height;
    let rectHeight = canHeight/10;
    let rectWidth = canWidth/10;
    let count=0;
    ctx.beginPath();
    if(true)
    {
        for(let i=0; i<canHeight; i+=rectHeight)
        {
            for(let j=0; j<canWidth; j+=rectWidth)
            {
                ctx.rect(j, i, rectWidth, canWidth);
                squareArray.push({x:(j+rectWidth/2) , y:(i+rectHeight/2)});
                board.push({x:j, y:i});
                ctx.stroke();
                piecesArray.push({id:(count),owner:("NONE"),unit:("NONE")});//////
                count++;
            }
        } 
    }
    else
    {

        for(let i=canHeight-60; i>-60; i-=rectHeight)
        {
            for(let j=canWidth-60; j>-60; j-=rectWidth)
            {
                ctx.rect(j, i, rectWidth, canWidth);
                squareArray.push({x:(j+rectWidth/2) , y:(i+rectHeight/2)});
                board.push({x:j, y:i});
                ctx.stroke();
                piecesArray.push({id:(count),owner:("NONE"),unit:("NONE")});//////
                //console.log(piecesArray[count].owner)
                count++;
            }
        } 
    }
    
   
    /*for(let i=0; i<count/2; i++)
    {
        placePieces(i, colorMe);
        piecesArray[i].id = i;
        piecesArray[i].owner = "player";
        piecesArray[i].unit = "PAWN";
        //console.log(piecesArray[i].owner)
        //placePieceBoard("10", "red", i);
        
    }*/
    pollServer("giveBoard");
    
}
async function makeMove(from, to) {
    console.log("apo "+from+ " sto "+to);
    var dataSend = JSON.stringify({ tableID: tableID, playerName:playerName , from:from, to:to});
    const response= await fetch('../back/serverMove.php', 
    {
        method: 'POST',
        headers: 
        {
            'Content-Type': 'application/json',
        },
    body: dataSend,
    });
    if (!response.ok) 
    {
        throw new Error(`HTTP error? OH NOOOO Status: ${response.status}`);
    }
    let dataRespond = await response.json();
    if(dataRespond['type']=="lligal")
    {
        //console.log(dataRespond['type']);
        document.getElementById("turn").style.color =colorYou;
        document.getElementById("turn").textContent = "opponents turn"; 
        //console.log(dataRespond['data']);
        piecesArray = dataRespond['data'];
        await animateMove(from,to);
        movePiece(from, to, true); 
        
        for(let i=0;i<100;i++)
        {
            clearPieceBoard(i); 
            setPiece(i);
        }
        
        pollServer();
    }
    else if(dataRespond['type']=="spawn")
    {
        piecesArray = dataRespond['data'];
        //movePiece(from, to, true); 
        document.getElementById("turn").style.color =colorYou;
        document.getElementById("turn").textContent = "opponents turn";
        animateMove(from,to);
        for(let i=0;i<100;i++)
        {
            clearPieceBoard(i); 
            setPiece(i);
        }
        
        pollServer();
    }
    else if(dataRespond['type']=="illigal")
    {
        piecesArray = dataRespond['data'];
   
        for(let i=0;i<100;i++)
        {
            clearPieceBoard(i); 
            setPiece(i);
            // if(piecesArray[i].byWho!='NONE' && piecesArray[i].byWho!=ours.textContent)
            // {
            //     document.getElementById("other").textContent=piecesArray[i].byWho;
            // }
        }
        //makeMove(from, to);
        //return false;
    }
    else if(dataRespond['type']=="opa")
    {
        piecesArray = dataRespond['data'];
        console.log("OPAAA");
        for(let i=0;i<100;i++)
        {
            clearPieceBoard(i); 
            setPiece(i);
                // if(piecesArray[i].byWho!='NONE' && piecesArray[i].byWho!=ours.textContent)
                // {
                //     document.getElementById("other").textContent=piecesArray[i].byWho;
                // }
        }
            //makeMove(from, to);
            //return false;
    }
    
}
async function pollServer(type) {
    type = type || "NULL";
    var dataSend = JSON.stringify({ tableID: tableID, playerName:playerName , type:type});
    const response= await fetch('../back/serverPoll.php', 
    {
        method: 'POST',
        headers: 
        {
            'Content-Type': 'application/json',
        },
    body: dataSend,
    });
    if (!response.ok) 
    {
        throw new Error(`HTTP error? OH NOOOO Status: ${response.status}`);
    }
    let dataRespond = await response.json();
    if(dataRespond['type']=="boardState")
    {
       // console.log(dataRespond['data']);

        //======================
        piecesArray = dataRespond['data'];
   
        for(let i=0;i<100;i++)
        {
            clearPieceBoard(i); 
            setPiece(i);
            // if(piecesArray[i].byWho!='NONE' && piecesArray[i].byWho!=ours.textContent)
            // {
            //     document.getElementById("other").textContent=piecesArray[i].byWho;
            // }
        }
        pollServer();
    }
    else if(dataRespond['type']=="play")
    {
        document.getElementById("turn").style.color = "red";
        document.getElementById("turn").textContent = "your turn";
       
        piecesArray = dataRespond['data'];
        if(getNameOnce)
            getName();
        for(let i=0;i<100;i++)
        {
            clearPieceBoard(i); 
            setPiece(i);
            // if(piecesArray[i].byWho!='NONE' && piecesArray[i].byWho!=ours.textContent)
            // {
            //     document.getElementById("other").textContent=piecesArray[i].byWho;
            // }
        }
        //pollServer();
    }
    else if(dataRespond['type']=="lost")
    {
        document.getElementById("gameOver").style.display='inline-flex';
        document.getElementById("gameOver").style.zIndex = '102';
        console.log("exasa");

    }
    else if(dataRespond['type']=="gameOver")
    {
        document.getElementById("gameOver").style.display='inline-flex';
        document.getElementById("gameOver").style.zIndex = '102';
        document.getElementById("gameOverText").textContent= "YOU WON!";
        console.log("kerdisa");
    
    }
    else if(dataRespond['type']=="timeout")
    {
        console.log("EXASE APO XRONO");
    }
    
}
//=============
async function getName() {
    var dataSend = JSON.stringify({ tableID: tableID, playerName:playerName });
    const response= await fetch('../back/getMeTheName.php', 
    {
        method: 'POST',
        headers: 
        {
            'Content-Type': 'application/json',
        },
    body: dataSend,
    });
    if (!response.ok) 
    {
        throw new Error(`HTTP error? OH NOOOO Status: ${response.status}`);
    }
    let dataRespond = await response.json();
    enemyName = dataRespond;
    document.getElementById("other").textContent = enemyName;
    getNameOnce = false;
}
function placePieces(i, color){
    ctx.beginPath();
   // let pos = {x:board[i].x+board[i+1].x/2, y:board[i].y};
    ctx.arc(squareArray[i].x, squareArray[i].y, 25, 0, 2 * Math.PI);
    ctx.fillStyle = color;
    ctx.fill();
    ctx.lineWidth = 3;
    ctx.strokeStyle = color;
    ctx.stroke();
}
function placePieceBoard(piece ,player1, i){
    ctx.font = "30px Open Sans";
    ctx.textBaseline ="middle";
    ctx.fillStyle = player1;
    ctx.beginPath();
    ctx.roundRect(board[i].x +10, board[i].y+10 , 40, 40, [10,10,0,0]);
    ctx.fill();
    ctx.stroke();
    ctx.fillStyle = "white";
    let offset=ctx.measureText(piece).width;
    ctx.fillText(piece, squareArray[i].x-offset/2, squareArray[i].y);
    ctx.globalCompositeOperation='source-over';
    ctx.stroke();

}
function blocked(i){
    ctx.fillStyle="#2c9bbd";
    ctx.fillRect(board[i].x, board[i].y , 60, 60);
    ctx.stroke();
}
function clearPieceBoard(i){
        ctx.clearRect(board[i].x, board[i].y , 60, 60);
        ctx.fillStyle = "#C0C0C0";
        ctx.lineWidth = 1;
        ctx.beginPath();
        ctx.rect(board[i].x, board[i].y , 60, 60);
        ctx.strokeStyle  = "black";
        ctx.stroke();
        // ctx.fillStyle="#7fd06f";
        // ctx.fillRect(board[i].x, board[i].y , 60, 60);
        // ctx.stroke();
}
function colorGrid(i){
    ctx.lineWidth = 1;
    ctx.strokeStyle  = "#449ef2";
    ctx.fillStyle = "#C0C0C0";
    ctx.beginPath();
    ctx.rect(board[i].x, board[i].y , 60, 60);
    ctx.stroke();
}
function animatePieceIdle(i){
    let startColor;
    let endColor ; 
    if(piecesArray[i].byWho!=playerName)
        return;
    if(colorMe=="red")
    {
        startColor = [255, 0, 0];
        endColor = [150, 0 ,0];
    }
    else
    {
        startColor = [0, 0, 255];
        endColor = [0, 0 ,100];
    }
    let duration = 1000; 
    let startTime;

    function lerp(start, end, t) {
      return start + (end - start) * t;
    }
  
    function interpolateColor(startColor, endColor, t) {
      const r = Math.round(lerp(startColor[0], endColor[0], t));
      const g = Math.round(lerp(startColor[1], endColor[1], t));
      const b = Math.round(lerp(startColor[2], endColor[2], t));
      return `rgb(${r},${g},${b})`;
    }

    function animate(timestamp) {
        if(!doAgain)
            return;
        if (!startTime) 
            startTime = timestamp;
        const elapsed = timestamp - startTime;
        const progress = Math.min(elapsed / duration, 1);
        const color = interpolateColor(startColor, endColor, progress);

        ctx.beginPath();
        ctx.arc(squareArray[i].x, squareArray[i].y, 25, 0, 2 * Math.PI);
        ctx.fillStyle = color;
        ctx.lineWidth = 3;
        ctx.strokeStyle = color;
        ctx.fill();
        ctx.stroke();
        if (progress < 1) 
        {
            requestAnimationFrame(animate);
            
        }
        else if(doAgain)
        {
            animatePieceIdle(i);
        }
    }
    requestAnimationFrame(animate);
}
function animateMove(from, to){
    return new Promise((resolve) => {

    let duration = 200; 
    let startTime;
    let pos0 = squareArray[from];
    let pos1 = squareArray[to];
    let currentX = pos0.x;
    let currentY = pos0.y;
    let size =5;
    canvasAnimation.style.zIndex = "101";
    canvasAnimation.style.display = "block";
    function animate(timestamp) {
        if (!startTime) 
            startTime = timestamp;
        const elapsed = timestamp - startTime;
        const progress = Math.min(elapsed / duration, 1);
        currentX = pos0.x + (pos1.x - pos0.x) * progress;
        currentY = pos0.y + (pos1.y - pos0.y) * progress;
        size = size +(30-size)*progress;
       // const color = interpolateColor(startColor, endColor, progress);
       
       ctb.clearRect(0, 0, canvasAnimation.width, canvasAnimation.height);
       ctb.beginPath();
       ctb.arc(currentX, currentY, size, 0, 2 * Math.PI);
       ctb.fillStyle = colorMe;
       ctb.lineWidth = 3;
       ctb.strokeStyle = colorMe;
       ctb.fill();
       ctb.stroke();
        if (progress < 1) 
        {
            requestAnimationFrame(animate);
            
        }
        else
        {
            canvasAnimation.style.zIndex = "-1";
            canvasAnimation.style.display = "none";
            resolve();
            
        }
    }

    requestAnimationFrame(animate);
    });
}
function setPiece(i){
    //let units = piecesArray[i];
    //let controller = piecesArray.player;
    let piece = piecesArray[i].unit;
    let tempColo ;
    if(piecesArray[i].byWho==playerName || piecesArray[i].byWho == colorMe)
        tempColo =colorMe;
    else
        tempColo=colorYou;
    switch(piece)
    {
        case "mystery":
            placePieceBoard("?" ,enemyColor, i);
            break;
        case "BLOCK":
            blocked(i);
            break;
        case "pawn":
            placePieces(i,tempColo);
            break;
        default:
            //placePieceBoard("ERROR" ,true, i);
            //clearPieceBoard(i); 
            break;
    }

}
function movePiece(from, to, isLegal){
    if(piecesArray[from].byWho==piecesArray[to].byWho)
    {
        console.log("oxi");
    }
    if(isLegal)
    {
        clearPieceBoard(to);
        clearPieceBoard(from);
        // let temp=piecesArray[from];
        // piecesArray[from] = piecesArray[to];
        // piecesArray[to] = temp;
        //piecesArray[from].owner = piecesArray[to].owner;
        setPiece(to);
        setPiece(from);
        //placePieces(i, "red");
    }
    else
    {
        clearPieceBoard(to);
        clearPieceBoard(from);
        setPiece(to);
        setPiece(from);
    }

}
function placeLegal(i){
    if(piecesArray[i].byWho!="NONE")
    {
        return;
    }
    ctx.beginPath();
    ctx.arc(squareArray[i].x, squareArray[i].y, 10, 0, 2 * Math.PI);
    ctx.fillStyle = "black";
    ctx.lineWidth = 3;
    ctx.strokeStyle = "black";
    ctx.fill();
    ctx.stroke();
}

function showLegalMoves(i){
    if(piecesArray[i].byWho!=playerName)
        return;
    let index =i-2;
    let tens = Math.floor(i/10);
    console.log("tens 1 = "+ tens)
    for(let x=0;x<5;x++)
    {
        if(Math.floor(index/10)== tens && index>=0 && index<100)
        {
            console.log("tens 2 = "+ Math.floor(index/10));
            placeLegal(index);
        }
        index++;
        
    }
    index = i-11;
    let temp = i-10;
    for(let j=0;j<2;j++)
    {
        tens = Math.floor(temp/10);
        for(let x=0;x<3;x++)
        {
                
            if(Math.floor(index/10)== tens && index>=0 && index<100)
            {
                placeLegal(index);
            }
            index++;
                    
        }
        index = i+9;
        temp = i+10;
    }
    index = i-22;
    temp = i-20;
    for(let j=0;j<2;j++)
    {
        tens = Math.floor(temp/10);
        for(let x=0;x<3;x++)
        {
                    
            if(Math.floor(index/10)== tens && index>=0 && index<100 )
            {
                placeLegal(index);
            }
            index+=2;
                        
        }
        index = i+18;
        temp = i+20;
    }
}