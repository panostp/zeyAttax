const canvas = document.getElementById('drawing-board');
const ctx = canvas.getContext('2d');
let squareArray=[];
let board=[];
let piecesArray=[]; //id, owner, unit
// let dead=[];
// let placeRound=true;
let from, to, move=false;
let doAgain = true;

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
                movePiece(from, to, true); 
               // movePiecePlacementRound(from, to, true);
                ////////////////////
                //giveBoardState(piecesArray[from].id, piecesArray[to].id);
                pollServer(piecesArray[from].id, piecesArray[to].id);
                ///////////////////
                //movePiecePlacementRound(from, to);
            }
            else
            {
                move =true;
                //from={position:{x:squareArray[i].x, y:squareArray[i].y}, player:piecesArray.player[i]};
                //if(start)
                    //showLegalMoves(i);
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
    if(color=="red")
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
    
   
    for(let i=0; i<count/2; i++)
    {
        placePieces(i, "red");
        piecesArray[i].id = i;
        piecesArray[i].owner = "player";
        piecesArray[i].unit = "PAWN";
        //console.log(piecesArray[i].owner)
        //placePieceBoard("10", "red", i);
        
    }
    pollServer("NONE", "NONE");
}
async function pollServer(from, to) {
    var dataSend = JSON.stringify({ tableID: tableID, playerName:playerName , from:from, to:to });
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
        console.log(dataRespond['data']);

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
    }
    else if(dataRespond['type']=="test")
    {
        console.log(dataRespond['data']);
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
    }
    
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



    // ctx.font = "30px Open Sans";
    // ctx.textBaseline ="middle";
    // ctx.fillStyle = player1;
    // ctx.beginPath();
    // ctx.roundRect(board[i].x +10, board[i].y+10 , 40, 40, [10,10,0,0]);
    // ctx.fill();
    // ctx.stroke();
    // ctx.fillStyle = "white";
    // let offset=ctx.measureText(piece).width;
    // ctx.fillText(piece, squareArray[i].x-offset/2, squareArray[i].y);
    // ctx.globalCompositeOperation='source-over';
    // ctx.stroke();
}
async function getBoardState() {
    let receivedArray=[];
    try 
    {
        const response = await fetch('../back/giveBoardState.php');
        if (!response.ok) 
        {
            throw new Error(`HTTP error! Status: ${response.status}`);
        }
        receivedArray = await response.json();
        //console.log(receivedArray);
      //setPiece(receivedArray);
    } 
    catch (error) 
    {
        console.error('Error fetching data:', error);
    }

    piecesArray = receivedArray;
   
    for(let i=0;i<100;i++)
    {
        clearPieceBoard(i); 
        setPiece(i);
        if(piecesArray[i].byWho!='NONE' && piecesArray[i].byWho!=ours.textContent)
        {
            document.getElementById("other").textContent=piecesArray[i].byWho;
        }
    }
    backGround();
}
/*async function giveBoardState(fromPiece, toPiece){
    turn=true;
    var board = JSON.stringify({ from: fromPiece, to:toPiece });
    const response= await fetch('../back/movePiece.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: board,
        });
        if (!response.ok) 
        {
            throw new Error(`HTTP error! Status: ${response.status}`);
        }
        let data = await response.json();
        if(data.type=="OK")
        {
            turn = false;
            
            getBoardState();
            pollServer();
        }
        else if(data.type=="fight")
        {
            document.getElementById("turn").textContent = "Enemy's Turn";
            getBoardState();
            showFight(data.attck, data.deff);
            if(data.won=='attck')
                deadpool(data.deff);
            setTimeout(pollServer, 4000);
        }
        else if(data.type=="iligal")
        {
            getBoardState();
            console.log("try again");
        }
        else if(data.type=="over")
        {
            //console.log("we won!");
            endGame("You Won!");
            movePiecePlacementRound(from, to, false);
            
        }
}*/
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
    if(piecesArray[i].owner=="player")
    {
        startColor = [255, 0, 0];
        endColor = [150, 0 ,0];
    }
    else
    {
        startColor = [0, 0, 255];
        endColor = [0, 0 ,100];
    }
    let duration = 2000; 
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
    
        
    //=============================
//     ctx.beginPath();
//    // let pos = {x:board[i].x+board[i+1].x/2, y:board[i].y};
//     ctx.arc(squareArray[i].x, squareArray[i].y, 25, 0, 2 * Math.PI);
//     ctx.fillStyle = color;
//     ctx.fill();
//     ctx.lineWidth = 3;
//     ctx.strokeStyle = color;
//     ctx.stroke();
}
function setPiece(i){
    //let units = piecesArray[i];
    //let controller = piecesArray.player;
    let piece = piecesArray[i].unit;
    let controller = piecesArray[i].owner;
    let temp;
    if(controller = "player")
        color = "red";
    else
        color = "blue";
    switch(piece)
    {
        case "mystery":
            placePieceBoard("?" ,enemyColor, i);
            break;
        case "BLOCK":
            blocked(i);
            break;
        case "pawn":
            placePieces(i,color);
            break;
        default:
            //placePieceBoard("ERROR" ,true, i);
            //clearPieceBoard(i); 
            break;
    }

}
function movePiece(from, to, isLegal){
    if(piecesArray[from].owner==piecesArray[to].owner)
    {
        console.log("oxi");
    }
    if(isLegal)
    {
        clearPieceBoard(to);
        clearPieceBoard(from);
        let temp=piecesArray[from];
        piecesArray[from] = piecesArray[to];
        piecesArray[to] = temp;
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
function movePiecePlacementRound(from, to, bool){
    //if(piecesArray[from].byWho==piecesArray[to].byWho)
    // if((start &&  (piecesArray[to].byWho == piecesArray[from].byWho)))
    // {
    //     clearPieceBoard(to);
    //     clearPieceBoard(from);
    //     setPiece(to);
    //     setPiece(from);
    // }
    if(bool)
    {
        clearPieceBoard(to);
        clearPieceBoard(from);
        //let temp=piecesArray[from].unit;
        //piecesArray[from].unit = piecesArray[to].unit;
        //piecesArray[to].unit = temp;
        //setPiece(to);
        setPiece(from);
        placePieces(i, "red");
    }
    else
    {
        clearPieceBoard(to);
        clearPieceBoard(from);
        setPiece(to);
        setPiece(from);
    }
}
