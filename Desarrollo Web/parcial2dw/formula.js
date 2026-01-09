let form = document.getElementById("formTemp");

form.onsubmit = function (e) {
  if (!form.checkValidity()) {
    e.preventDefault(); 
    alert("Por favor, escribe un numero en Celsius antes de convertir.");
  }
};
let input = document.getElementById("celsius");
let prev = document.getElementById("preview");
let prevC = document.getElementById("prevC");
let prevF = document.getElementById("prevF");
let prevK = document.getElementById("prevK");

input.oninput = function () {
  let c = parseFloat(input.value);
  if (!isNaN(c)) {
    let f = (c * 9) / 5 + 32;
    let k = c + 273.15;
    prev.classList.remove("d-none");
    prevC.textContent = c.toFixed(2);
    prevF.textContent = f.toFixed(2);
    prevK.textContent = k.toFixed(2);
  } else {
    prev.classList.add("d-none");
  }
};
