async function animateIntro(){
    await sleep();
    let duration = 1000; 
    let startTime;
    let size =10;
    let text = document.getElementById("intro");
    text.style.visibility = "visible";
    function animate(timestamp) {
        if (!startTime) 
            startTime = timestamp;
        const elapsed = timestamp - startTime;
        const progress = Math.min(elapsed / duration, 1);
        size = size +(200-size)*progress;
       // const color = interpolateColor(startColor, endColor, progress);
       text.style.fontSize = size+"px";
        if (progress < 1) 
        {
            requestAnimationFrame(animate);
            
        }
        else
        {
            text.style.display="none";
            
        }
    }

    requestAnimationFrame(animate);
}


function sleep() {
    return new Promise(resolve => setTimeout(resolve, 500));
}

animateIntro();