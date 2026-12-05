const button = document.querySelector("button");
const blue = document.getElementById("blue");
const red = document.getElementById("red");
const green = document.getElementById("green");


const resultado = document.getElementById("resultado");

button.addEventListener("click", () => {
    
    const blueCheck = blue.checked;
    const redCheck = red.checked;
    const greenCheck = green.checked;
    
    if (blueCheck == true && redCheck == true && greenCheck == true) {
        alert("White");
    } else if (redCheck == true && greenCheck == true) {
        alert("Yellow");
    } else if (redCheck == true && blueCheck == true) {
        alert("Purple");
    } else if (greenCheck == true && blueCheck == true) {
        alert("Cyan");
    } else if (redCheck == true) {
        alert("Red");
    } else if (greenCheck == true) {
        alert("Green");
    } else if (blueCheck == true) {
        alert("Blue");
    } else if (blueCheck == false && greenCheck == false && redCheck == false) {
        alert("Black");
    }
})