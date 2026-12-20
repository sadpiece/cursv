// Перемикання вкладок
function openAdminTab(tabId, clickedButton) {
  const targetPanel = document.getElementById(tabId);
  if (!targetPanel) {
    return;
  }

  const panels = document.getElementsByClassName("admin-panel");
  const buttons = document.getElementsByClassName("tab-btn");

  for (let i = 0; i < panels.length; i++) {
    panels[i].classList.remove("active");
  }

  for (let i = 0; i < buttons.length; i++) {
    buttons[i].classList.remove("active");
  }

  targetPanel.classList.add("active");

  let activeBtn = clickedButton;
  if (!activeBtn) {
    activeBtn = document.querySelector('.tab-btn[data-tab="' + tabId + '"]');
  }
  if (activeBtn) {
    activeBtn.classList.add("active");
  }

  if (window.history && window.history.replaceState) {
    window.history.replaceState(null, "", "#" + tabId);
  }
}

// Початкова вкладка
function activateInitialAdminTab() {
  let tabId = window.location.hash.replace("#", "").trim();
  if (!tabId) {
    return;
  }

  if (!tabId.startsWith("tab-")) {
    tabId = "tab-" + tabId;
  }

  openAdminTab(tabId);
}

// Валідація категорії
function validateCategoryForm() {
  const categoryNameInput = document.getElementById("categoryName");
  const categoryNameError = document.getElementById("categoryNameError");

  if (!categoryNameInput || !categoryNameError) {
    return true;
  }

  categoryNameError.textContent = "";

  const trimmedName = categoryNameInput.value.trim();

  if (trimmedName.length < 2 || trimmedName.length > 60) {
    categoryNameError.textContent = "Назва категорії має містити від 2 до 60 символів.";
    return false;
  }

  return true;
}

// Валідація товару
function validateProductForm(isEdit = false) {
  // Скидання помилок
  const errorIds = [
    "productNameError",
    "productBrandError",
    "productCategoryIdError",
    "productPriceError",
    "productOldPriceError",
    "productDescError",
    "productImageError"
  ];

  for (let i = 0; i < errorIds.length; i++) {
    const errorEl = document.getElementById(errorIds[i]);
    if (errorEl) {
      errorEl.textContent = "";
    }
  }

  // Дані форми
  const name = document.getElementById("productName").value.trim();
  const brand = document.getElementById("productBrand").value.trim();
  const categoryId = document.getElementById("productCategoryId").value;
  const priceText = document.getElementById("productPrice").value.trim();
  const priceNum = Number(priceText);
  const oldPriceInput = document.getElementById("productOldPrice");
  const desc = document.getElementById("productDesc").value.trim();
  const imageInput = document.getElementById("productImage");

  let isValid = true;

  // Перевірка полів
  if (name.length < 2 || name.length > 100) {
    document.getElementById("productNameError").textContent = "Назва товару має містити від 2 до 100 символів.";
    isValid = false;
  }

  if (brand.length < 2 || brand.length > 60) {
    document.getElementById("productBrandError").textContent = "Назва виробника має містити від 2 до 60 символів.";
    isValid = false;
  }

  if (categoryId === "") {
    document.getElementById("productCategoryIdError").textContent = "Оберіть категорію зі списку.";
    isValid = false;
  }

  if (priceText === "" || Number.isNaN(priceNum) || priceNum <= 0 || priceNum > 10000000) {
    document.getElementById("productPriceError").textContent = "Ціна має бути в межах від 0.01 до 10 000 000 грн.";
    isValid = false;
  }

  if (oldPriceInput && oldPriceInput.value.trim() !== "") {
    const oldPriceNum = Number(oldPriceInput.value.trim());
    if (Number.isNaN(oldPriceNum) || oldPriceNum <= priceNum || oldPriceNum > 10000000) {
      document.getElementById("productOldPriceError").textContent = "Стара ціна має бути більшою за поточну ціну.";
      isValid = false;
    }
  }

  if (desc.length < 5 || desc.length > 2000) {
    document.getElementById("productDescError").textContent = "Опис має містити від 5 до 2000 символів.";
    isValid = false;
  }

  // Перевірка фото
  if (imageInput) {
    const maxBytes = 5 * 1024 * 1024;
    const allowedMimeTypes = ["image/jpeg", "image/png", "image/webp", "image/gif"];

    if (!isEdit && imageInput.files.length === 0) {
      document.getElementById("productImageError").textContent = "Оберіть фото товару.";
      isValid = false;
    } else if (imageInput.files.length > 0) {
      const file = imageInput.files[0];

      if (!allowedMimeTypes.includes(file.type)) {
        document.getElementById("productImageError").textContent = "Дозволено завантажувати лише зображення формату JPG, PNG, WEBP або GIF.";
        isValid = false;
      } else if (file.size > maxBytes) {
        document.getElementById("productImageError").textContent = "Розмір зображення не повинен перевищувати 5 Мбайт.";
        isValid = false;
      }
    }
  }

  return isValid;
}

// Фільтрація товарів
function filterProductsTable() {
  const searchInput = document.getElementById("productsSearchInput");
  const brandSelect = document.getElementById("productsBrandFilter");
  const categorySelect = document.getElementById("productsCategoryFilter");
  const table = document.getElementById("productsTable");

  if (!searchInput || !brandSelect || !categorySelect || !table) {
    return;
  }

  const searchValue = searchInput.value.trim().toLowerCase();
  const brandValue = brandSelect.value.trim().toLowerCase();
  const categoryValue = categorySelect.value;
  const tbody = table.getElementsByTagName("tbody")[0];
  const rows = tbody.getElementsByTagName("tr");
  const noResults = document.getElementById("noProductsResults");

  let visibleCount = 0;

  for (let i = 0; i < rows.length; i++) {
    if (rows[i].id === "noProductsResults") {
      continue;
    }

    const name = rows[i].getAttribute("data-name");
    const brand = rows[i].getAttribute("data-brand");
    const categoryId = rows[i].getAttribute("data-category-id");

    if (name !== null) {
      const matchesSearch = searchValue === "" || name.toLowerCase().includes(searchValue);
      const matchesBrand = brandValue === "all" || (brand !== null && brand.trim().toLowerCase() === brandValue);
      const matchesCategory = categoryValue === "all" || categoryId === categoryValue;

      if (matchesSearch && matchesBrand && matchesCategory) {
        rows[i].style.display = "";
        visibleCount++;
      } else {
        rows[i].style.display = "none";
      }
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

// Скидання фільтрів
function resetProductsTable() {
  const searchInput = document.getElementById("productsSearchInput");
  const brandSelect = document.getElementById("productsBrandFilter");
  const categorySelect = document.getElementById("productsCategoryFilter");

  if (searchInput) {
    searchInput.value = "";
  }
  if (brandSelect) {
    brandSelect.value = "all";
  }
  if (categorySelect) {
    categorySelect.value = "all";
  }

  filterProductsTable();
}

// Події адмінки
function initAdminEvents() {
  // Кнопки вкладок
  const tabButtons = document.getElementsByClassName("tab-btn");
  for (let i = 0; i < tabButtons.length; i++) {
    tabButtons[i].addEventListener("click", function () {
      const tabId = this.getAttribute("data-tab");
      if (tabId) {
        openAdminTab(tabId, this);
      }
    });
  }

  // Форма категорії
  const categoryForm = document.getElementById("categoryForm");
  if (categoryForm) {
    categoryForm.addEventListener("submit", function (event) {
      if (!validateCategoryForm()) {
        event.preventDefault();
      }
    });
  }

  // Форма товару
  const productForm = document.getElementById("productForm");
  if (productForm) {
    productForm.addEventListener("submit", function (event) {
      const isEdit = productForm.getAttribute("data-edit") === "true";
      if (!validateProductForm(isEdit)) {
        event.preventDefault();
      }
    });
  }

  // Підтвердження видалення
  const deleteForms = document.getElementsByClassName("confirm-delete-form");
  for (let i = 0; i < deleteForms.length; i++) {
    deleteForms[i].addEventListener("submit", function (event) {
      let confirmMessage = deleteForms[i].getAttribute("data-confirm");
      if (!confirmMessage) {
        confirmMessage = "Ви впевнені?";
      }
      if (!window.confirm(confirmMessage)) {
        event.preventDefault();
      }
    });
  }

  // Фільтри таблиці
  const searchInput = document.getElementById("productsSearchInput");
  const brandSelect = document.getElementById("productsBrandFilter");
  const categorySelect = document.getElementById("productsCategoryFilter");
  const resetBtn = document.getElementById("resetProductsBtn");

  if (searchInput) {
    searchInput.addEventListener("input", filterProductsTable);
  }
  if (brandSelect) {
    brandSelect.addEventListener("change", filterProductsTable);
  }
  if (categorySelect) {
    categorySelect.addEventListener("change", filterProductsTable);
  }
  if (resetBtn) {
    resetBtn.addEventListener("click", resetProductsTable);
  }
}



// Ініціалізація
document.addEventListener("DOMContentLoaded", function () {
  activateInitialAdminTab();
  initAdminEvents();
});
window.addEventListener("hashchange", activateInitialAdminTab);