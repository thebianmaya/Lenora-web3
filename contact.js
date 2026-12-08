document.addEventListener("DOMContentLoaded", function () {

    const contactForm = document.getElementById("contactForm");

    const formMessage = document.getElementById("formMessage");

    contactForm.addEventListener("submit", function () {

        formMessage.textContent = "Sending your message...";
        formMessage.style.color = "#580017";

    });

});