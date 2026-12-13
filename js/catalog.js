function filterAndSortCatalog() {
  const searchInput = document.getElementById("catalogSearchInput");
  const categorySelect = document.getElementById("catalogCategoryFilter");
  const brandSelect = document.getElementById("catalogBrandFilter");
  const sortSelect = document.getElementById("catalogSortSelect");
  const grid = document.getElementById("catalogGrid");
  const noResults = document.getElementById("noCatalogResults");

  if (!grid) {
    return;
  }

  let searchValue = "";
  if (searchInput) {
    searchValue = searchInput.value.trim().toLowerCase();
  }

  let categoryValue = "all";
  if (categorySelect) {
    categoryValue = categorySelect.value;
  }

  let brandValue = "all";
  if (brandSelect) {
    brandValue = brandSelect.value.trim().toLowerCase();
  }

  let sortValue = "default";
  if (sortSelect) {
    sortValue = sortSelect.value;
  }

  const cards = Array.from(grid.getElementsByClassName("product-card"));

  cards.sort(function (a, b) {
    if (sortValue === "price-asc") {
      return Number(a.getAttribute("data-price")) - Number(b.getAttribute("data-price"));
    }
    if (sortValue === "price-desc") {
      return Number(b.getAttribute("data-price")) - Number(a.getAttribute("data-price"));
    }
    if (sortValue === "name-asc") {
      const nameA = a.getAttribute("data-name") || "";
      const nameB = b.getAttribute("data-name") || "";
      return nameA.localeCompare(nameB, "uk", { sensitivity: "base" });
    }
    return Number(a.getAttribute("data-id")) - Number(b.getAttribute("data-id"));
  });

  let visibleCount = 0;

  for (let i = 0; i < cards.length; i++) {
    const card = cards[i];
    grid.appendChild(card);

    const name = (card.getAttribute("data-name") || "").toLowerCase();
    const brand = (card.getAttribute("data-brand") || "").trim().toLowerCase();
    const categoryId = card.getAttribute("data-category-id") || "";

    const matchesSearch = searchValue === "" || name.includes(searchValue);
    const matchesCategory = categoryValue === "all" || categoryId === categoryValue;
    const matchesBrand = brandValue === "all" || brand === brandValue;

    if (matchesSearch && matchesCategory && matchesBrand) {
      card.style.display = "";
      visibleCount++;
    } else {
      card.style.display = "none";
    }
  }

  if (noResults) {
    if (visibleCount === 0) {
      noResults.style.display = "";
    } else {
      noResults.style.display = "none";
    }
  }
}

function resetCatalogFilters() {
  const searchInput = document.getElementById("catalogSearchInput");
  const categorySelect = document.getElementById("catalogCategoryFilter");
  const brandSelect = document.getElementById("catalogBrandFilter");
  const sortSelect = document.getElementById("catalogSortSelect");

  if (searchInput) {
    searchInput.value = "";
  }
  if (categorySelect) {
    categorySelect.value = "all";
  }
  if (brandSelect) {
    brandSelect.value = "all";
  }
  if (sortSelect) {
    sortSelect.value = "default";
  }

  if (window.history && window.history.replaceState && window.location.search !== "") {
    window.history.replaceState(null, "", window.location.pathname);
  }

  filterAndSortCatalog();
}

function initCatalogEvents() {
  const searchInput = document.getElementById("catalogSearchInput");
  const searchBtn = document.getElementById("catalogSearchBtn");
  const categorySelect = document.getElementById("catalogCategoryFilter");
  const brandSelect = document.getElementById("catalogBrandFilter");
  const sortSelect = document.getElementById("catalogSortSelect");
  const filterBtn = document.getElementById("catalogFilterBtn");
  const resetBtn = document.getElementById("resetCatalogBtn");

  if (searchInput) {
    searchInput.addEventListener("input", filterAndSortCatalog);
  }
  if (searchBtn) {
    searchBtn.addEventListener("click", filterAndSortCatalog);
  }
  if (categorySelect) {
    categorySelect.addEventListener("change", filterAndSortCatalog);
  }
  if (brandSelect) {
    brandSelect.addEventListener("change", filterAndSortCatalog);
  }
  if (sortSelect) {
    sortSelect.addEventListener("change", filterAndSortCatalog);
  }
  if (filterBtn) {
    filterBtn.addEventListener("click", filterAndSortCatalog);
  }
  if (resetBtn) {
    resetBtn.addEventListener("click", resetCatalogFilters);
  }
}

document.addEventListener("DOMContentLoaded", function () {
  initCatalogEvents();
  filterAndSortCatalog();
});