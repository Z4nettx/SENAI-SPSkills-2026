let numerosSorteados = [];
function randomNumber() {
    return Math.floor(Math.random() * 25) + 1;
} 
while (numerosSorteados.length < 25) {
    let numeroSorteado = randomNumber();
    if (numerosSorteados.includes(numeroSorteado)) {
        
    } else {
        numerosSorteados.push(numeroSorteado);
    }
}
console.log(numerosSorteados);