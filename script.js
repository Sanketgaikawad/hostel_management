let images = [

"images/hostel1.jpg",

"images/hostel2.jpg",

"images/hostel3.jpg",

"images/hostel4.jpg"

];

let i = 0;

function slider(){

document.getElementById("slide").src = images[i];

i++;

if(i==images.length){

i=0;

}

}

setInterval(slider,3000);