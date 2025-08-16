// Query all slides and navigation buttons
const slides = document.querySelectorAll(".form-slide");
const nextButtons = document.querySelectorAll(".next-btn");
const backButtons = document.querySelectorAll(".back-btn");
let currentSlide = 0;
console.log('Script loaded successfully!');

// Store answers in an object
const answers = {};


// Function to show a specific slide
function showSlide(index) {

    slides.forEach((slide, i) => {
        // Toggle the active class based on the index
        slide.classList.toggle("active", i === index);
    });
}


// Function to collect answers dynamically when a radio button is selected
function collectAnswer(event) {
    const questionId = event.target.name; // e.g., "answers[1]"
    const selectedValue = event.target.value;
    answers[questionId] = selectedValue; // Store the answer in the answers object
}

// Function to check if the current slide has been answered
function isSlideAnswered(slide) {
    const requiredInputs = slide.querySelectorAll("input[required]");

    // Check if all required inputs are filled
    return Array.from(requiredInputs).every(input => {
        // For radio buttons, check if one is selected
        if (input.type === "radio") {
            return slide.querySelector(`input[name="${input.name}"]:checked`);
        }
        // For other types of inputs, check if the value is not empty
        return input.value.trim() !== "";
    });
}


// Add event listeners to radio buttons to store selected answers
document.querySelectorAll('input[type="radio"]').forEach((radio) => {
    radio.addEventListener('change', collectAnswer);
});


nextButtons.forEach((btn, index) => {
    btn.addEventListener("click", () => {
        const currentSlideElement = slides[currentSlide];

        // Validate the current slide before moving to the next one
        if (!isSlideAnswered(currentSlideElement)) {
            alert("Please answer the question before proceeding.");
            return; // Prevent moving to the next slide
        }

        // If validation passes, move to the next slide
        if (currentSlide < slides.length - 1) {
            currentSlide++;
            showSlide(currentSlide);
        }
    });
});


backButtons.forEach((btn) => {
    btn.addEventListener("click", () => {
        if (currentSlide > 0) {
            currentSlide--;
            showSlide(currentSlide);
        }
    });
});

// Initialize the first slide
document.addEventListener("DOMContentLoaded", () => {
    showSlide(currentSlide);
});



