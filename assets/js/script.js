
const searchInput = document.getElementById("carSearch");
const filterButtons = document.querySelectorAll(".filter-btn");
const vehicleCards = document.querySelectorAll(".vehicle-card");
const noResults = document.getElementById("noResults");

let selectedCategory = "all";

// Admin Vehicle Form
function toggleVehicleForm() {
    const form = document.getElementById("vehicleForm");

    if (form) {
        form.hidden = !form.hidden;
    }
}

function filterVehicles() {
    const searchText = searchInput.value.toLowerCase();
    let visibleCount = 0;

    vehicleCards.forEach(card => {
        const category = card.dataset.category;
        const text = card.textContent.toLowerCase();

        const matchesCategory =
            selectedCategory === "all" || category === selectedCategory;

        const matchesSearch = text.includes(searchText);

        if (matchesCategory && matchesSearch) {
            card.style.display = "";
            visibleCount++;
        } else {
            card.style.display = "none";
        }
    });

    noResults.hidden = visibleCount !== 0;
}

filterButtons.forEach(button => {
    button.addEventListener("click", () => {
        filterButtons.forEach(btn => btn.classList.remove("active"));

        button.classList.add("active");
        selectedCategory = button.dataset.category;

        filterVehicles();
    });
});

searchInput.addEventListener("input", filterVehicles);
