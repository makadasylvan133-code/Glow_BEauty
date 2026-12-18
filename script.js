// Glow Beauty Studio - Contact Form Validation

document.addEventListener("DOMContentLoaded", function () {

    const form = document.getElementById("contactForm");

    if (!form) return;

    form.addEventListener("submit", function (event) {

        const fullname = form.elements["fullname"].value.trim();
        const email = form.elements["email"].value.trim();
        const service = form.elements["service"].value;
        const message = form.elements["message"].value.trim();

        if (!fullname || !email || !service || !message) {
            event.preventDefault();
            alert("Please complete all fields.");
            return;
        }

    });

});