const circle1 = document.querySelector(".container1");
const circle2 = document.querySelector(".container2");

circle1.animate(
    [
        { transform: "rotate(0deg) scale(1)" },
        { transform: "rotate(360deg) scale(1.2)" }
    ],
    {
        duration: 1000,
        iterations: Infinity,
        direction: "alternate",
        easing: "linear"
    }
);
circle2.animate(
    [
        { transform: "rotate(360deg) scale(1)" },
        { transform: "rotate(0deg) scale (1.2)" }
    ],
    {
        duration: 1000,
        iterations: Infinity,
        direction: "alternate",
        easing: "linear"
    }
);