//document.getElementById("join").style.backgroundColor = "#370617";
let joinableGames=[];
let leaderboard=[];






publicButt=document.getElementsByClassName("popUpbutton");
singleButt=document.getElementsByClassName("singleButt");

document.getElementById("redButt").onclick = function(){document.getElementById("color").value = "1";document.getElementById("redButt").style.color="white";document.getElementById("blueButt").style.color="blue";}
document.getElementById("blueButt").onclick = function(){document.getElementById("color").value = "0";document.getElementById("blueButt").style.color="white";document.getElementById("redButt").style.color="red";}

document.getElementById("redButtSingle").onclick = function(){document.getElementById("color").value = "1";document.getElementById("redButtSingle").style.color="white";document.getElementById("blueButtSingle").style.color="blue";}
document.getElementById("blueButtSingle").onclick = function(){document.getElementById("color").value = "0";document.getElementById("blueButtSingle").style.color="white";document.getElementById("redButtSingle").style.color="red";}




publicButt[3].style.backgroundColor ="#433069";
publicButt[2].onclick =function(){document.getElementById("hidden").value = "1";    publicButt[2].style.backgroundColor ="#433069"; publicButt[3].style.backgroundColor = "transparent"; } 
publicButt[3].onclick =function(){document.getElementById("hidden").value = "0";    publicButt[3].style.backgroundColor ="#433069"; publicButt[2].style.backgroundColor = "transparent"; } 



singleButt[0].style.backgroundColor ="#433069";
singleButt[0].onclick =function(){document.getElementById("pub").value = "2";    singleButt[0].style.backgroundColor ="#433069"; singleButt[1].style.backgroundColor = "transparent"; } 
singleButt[1].onclick =function(){document.getElementById("pub").value = "3";    singleButt[1].style.backgroundColor ="#433069"; singleButt[0].style.backgroundColor = "transparent"; } 
function createGame(){
  document.getElementById("join").style.backgroundColor="transparent";
  document.getElementById("createGame").style.backgroundColor = "#370617";
  document.getElementById("createDiv").style.display = "block";
  document.getElementById("joinEvolution").style.display = "none";

}
function joinGame(){
  document.getElementById("join").style.backgroundColor="#370617";
  document.getElementById("createGame").style.backgroundColor = "transparent";
  document.getElementById("createDiv").style.display = "none";
  document.getElementById("joinEvolution").style.display = "block";
  
  getJoinableGames();
}
function openMulti(){
    document.getElementById("popUpMulti").style.visibility="visible";
    document.getElementById("topButtons").style.visibility="visible";
    document.getElementById("popUpTitle").textContent = "Multiplayer";
    document.getElementById("leaderboard").style.display = "none";
    document.getElementById("single").style.display = "none";
}
function openSingle(){
  document.getElementById("popUpMulti").style.visibility="visible";
  document.getElementById("topButtons").style.visibility="hidden";
  document.getElementById("popUpTitle").textContent = "Single Player";
  document.getElementById("leaderboard").style.display = "none";
  document.getElementById("single").style.display = "block";
  document.getElementById("hidden").value = "2";
}
function hideMulti(){
    document.getElementById("popUpMulti").style.visibility="hidden";
    document.getElementById("topButtons").style.visibility="hidden";
}
function openLeader(){
  document.getElementById("popUpMulti").style.visibility="visible";
  document.getElementById("topButtons").style.visibility="hidden";
  document.getElementById("popUpTitle").textContent = "Leaderboard";
  document.getElementById("leaderboard").style.display = "block";
  document.getElementById("createDiv").style.display = "none";
  document.getElementById("joinEvolution").style.display = "none";
  document.getElementById("single").style.display = "none";
  getLeaderBoard("wins");
}
dragElement(document.getElementById("popUpMulti"));
function dragElement(pop) {

  //pop = document.getElementById("popUpMulti");
  let pos1 = 0, pos2 = 0, pos3 = 0, pos4 = 0;
 // if (document.getElementById("popUpdrag")) 
  document.getElementById("popUpdrag").onmousedown = dragMouseDown;
  //else 
    //pop.onmousedown = dragMouseDown;
  function dragMouseDown(e) {
    e.preventDefault();
    pos3 = e.clientX;
    pos4 = e.clientY;
    document.onmouseup = closeDragElement;
    document.onmousemove = elementDrag;
  }
  
    function elementDrag(e) {
      e.preventDefault();
      pos1 = pos3 - e.clientX;
      pos2 = pos4 - e.clientY;
      pos3 = e.clientX;
      pos4 = e.clientY;
      pop.style.top = (pop.offsetTop - pos2) + "px";
      pop.style.left = (pop.offsetLeft - pos1) + "px";
    }
  
    function closeDragElement() {
      document.onmouseup = null;
      document.onmousemove = null;
    }
}





async function getJoinableGames() {
  let receivedArray=[];
  try 
  {
      const response = await fetch('https://users.iee.ihu.gr/~iee2019088/ADISE24_zeyAtaxx/back/searchGames.php');
      if (!response.ok) 
      {
          throw new Error(`HTTP error! Status: ${response.status}`);
      }
      //fixe the empty array
      receivedArray = await response.json();
      //console.log(receivedArray);
    //setPiece(receivedArray);
  } 
  catch (error) 
  {
      console.error('Error fetching data:', error);
  }

  for(let i=0;i<receivedArray.length;i++)
  {
    if(receivedArray.length!=joinableGames.length)
    {
      joinableGames[i]= receivedArray[i];
      const node = document.createElement("p");
      let name = joinableGames[i][0].slice(0, (joinableGames[i][0].length-4));
      node.textContent = "Game Name : " +name + "  - Player : "+joinableGames[i][1];
      //const textnode = document.createTextNode("player : " +joinableGames[i]);
      const butt = document.createElement("button");
      butt.textContent = "JOIN";
      butt.dataset.index = i; 
      //const textnbutt = document.createTextNode("Join");
      //butt.appendChild(textnbutt);
      butt.setAttribute("class", "popUpity");
      butt.addEventListener('click', function () 
      { 
        console.log(butt.dataset.index);
        console.log(joinableGames[i]);
        window.location.href = 'https://users.iee.ihu.gr/~iee2019088/ADISE24_zeyAtaxx//back/checkUser.php?id='+joinableGames[i][0];
      });
      //butt.setAttribute("id", joinableGames[i]);
      //butt.addEventListener("onclick")
      //node.appendChild(textnode);
      node.appendChild(butt);
      node.setAttribute("id", "popUpText");
      document.getElementById("joinEvolution").appendChild(node);
    }
    
  }
  //backGround();
}

async function getLeaderBoard(types) {
  let receivedArray=[];
  let type = "wins";
  var dataSend = JSON.stringify({type:type});
  try 
  {
      const response = await fetch('https://users.iee.ihu.gr/~iee2019088/ADISE24_zeyAtaxx/back/leaderboard.php',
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
          throw new Error(`HTTP error! Status: ${response.status}`);
      }
      receivedArray = await response.json();
  } 
  catch (error) 
  {
      console.error('Error fetching data:', error);
  }

  console.log(receivedArray);
  for(let i=0;i<receivedArray.length;i++)
  {
      if(receivedArray.length!=leaderboard.length)
      {
        leaderboard[i]= receivedArray[i];
        const node = document.createElement("p");
        let d=i+1;
        node.textContent = d+ ".Player : " +leaderboard[i][0]  + "  - Wins : "+leaderboard[i][1] + "  - score : "+leaderboard[i][2];
        node.setAttribute("id", "popUpText");
        document.getElementById("leaderboard").appendChild(node);
      }
      
  }
}