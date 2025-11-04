// --- Search ---
const searchInput = document.getElementById("collectionSearch");
const noResults = document.getElementById("noResults");

function filterCollections() {
  const q = (searchInput.value || "").trim().toLowerCase();
  const cards = document.querySelectorAll(".collections .ex-card");
  let visible = 0;

  cards.forEach((card) => {
    const bodyText = card.innerText.toLowerCase();
    const tags = (card.getAttribute("data-tags") || "").toLowerCase();
    const match = !q || bodyText.includes(q) || tags.includes(q);
    card.style.display = match ? "" : "none";
    if (match) visible++;
  });

  noResults.style.display = visible ? "none" : "block";
}

searchInput.addEventListener("input", filterCollections);

// jalankan sekali di awal
filterCollections();
