const cars = [
"assets/images/carprimary1.png",
"assets/images/carprimary2.png",
"assets/images/carprimary3.png"
];

let index = 0;
const img = document.getElementById("carImage");

setInterval(function(){
    img.style.opacity = 0;
    img.style.transform = "scale(0.95)";
    setTimeout(function(){
        index = (index + 1) % cars.length;
        img.src = cars[index];
        img.style.opacity = 1;
        img.style.transform = "scale(1)";
    },600);

},3000);