document.addEventListener("DOMContentLoaded", () => {
    const searchInput = document.getElementById("search-input");
    const searchButton = document.getElementById("search-btn");
    const typeFilter = document.getElementById("type-filter");
    const countryFilter = document.getElementById("country-filter");
    const cardsContainer = document.getElementById("cards-container");
    const cards = Array.from(cardsContainer.getElementsByClassName("box"));
    const formt = Array.from(cardsContainer.getElementsByClassName("formt"));


    // Search functionality
    const searchCards = () => {
        const query = searchInput.value.toLowerCase();
        cards.forEach(card => {
            const name = card.dataset.name.toLowerCase();
            const type = card.dataset.type.toLowerCase();
            const country = card.dataset.country.toLowerCase();
            const time = card.dataset.time.toLowerCase();

            // Match against all searchable fields
            if (name.includes(query) || type.includes(query) || country.includes(query) || time.includes(query)) {
                card.style.display = "block";
                formt.style.display = "block";
            } else {
                card.style.display = "none";
                formt.style.display = "none";

            }
        });
    };

    // Filter functionality
    const filterCards = () => {
        const selectedType = typeFilter.value.toLowerCase();
        const selectedCountry = countryFilter.value.toLowerCase();

        cards.forEach(card => {
            const cardType = card.dataset.type.toLowerCase();
            const cardCountry = card.dataset.country.toLowerCase();

            // Match against filters
            const matchesType = !selectedType || cardType === selectedType;
            const matchesCountry = !selectedCountry || cardCountry === selectedCountry;

            if (matchesType && matchesCountry) {
                card.style.display = "block";
            } else {
                card.style.display = "none";
            }
        });
    };

    // Attach event listeners
    searchInput.addEventListener("input", searchCards);
    searchButton.addEventListener("click", searchCards);
    typeFilter.addEventListener("change", filterCards);
    countryFilter.addEventListener("change", filterCards);
});
