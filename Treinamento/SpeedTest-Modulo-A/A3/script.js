const button = document.querySelector("button");
const figureteste = document.querySelectorAll("figure");
const figcaptions = document.querySelectorAll("figcaption");
const h1 = document.querySelector("h1");
const body = document.body;

button.addEventListener("click", () => {
    body.classList.toggle("darkmode")
})