import './bootstrap';

console.log("app.js подключен");

document.addEventListener("DOMContentLoaded", function () {
    const slides = document.querySelectorAll(".slide");
    let currentSlide = 0;

    console.log("Количество слайдов:", slides.length);

    setInterval(() => {
        console.log("Переключение", currentSlide);

        slides[currentSlide].classList.remove("active");
        currentSlide = (currentSlide + 1) % slides.length;
        slides[currentSlide].classList.add("active");
    }, 3000);
});