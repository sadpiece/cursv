const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
const nameRegex = /^[a-zA-Zа-яА-ЯіІїЇєЄґҐ'\s-]+$/;

function validateRegister() {
  document.getElementById("regNameError").textContent = "";
  document.getElementById("regEmailError").textContent = "";
  document.getElementById("regPassError").textContent = "";
  document.getElementById("regPass2Error").textContent = "";

  let isValid = true;

  const name = document.getElementById("regName").value.trim();
  const email = document.getElementById("regEmail").value.trim();
  const pass1 = document.getElementById("regPass").value;
  const pass2 = document.getElementById("regPass2").value;

  if (name === "") {
    document.getElementById("regNameError").textContent = "*поле Ім'я обов'язкове для заповнення";
    isValid = false;
  } else if (name.length < 2 || name.length > 50) {
    document.getElementById("regNameError").textContent = "*ім'я має містити від 2 до 50 символів";
    isValid = false;
  } else if (!nameRegex.test(name)) {
    document.getElementById("regNameError").textContent = "*ім'я може містити лише літери, пробіли, дефіс або апостроф";
    isValid = false;
  }

  if (email === "") {
    document.getElementById("regEmailError").textContent = "*поле Email обов'язкове для заповнення";
    isValid = false;
  } else if (email.length > 100) {
    document.getElementById("regEmailError").textContent = "*email не може перевищувати 100 символів";
    isValid = false;
  } else if (!emailRegex.test(email)) {
    document.getElementById("regEmailError").textContent = "*введіть коректну email адресу";
    isValid = false;
  }

  if (pass1.trim() === "") {
    document.getElementById("regPassError").textContent = "*поле Пароль обов'язкове для заповнення";
    isValid = false;
  } else if (pass1.length < 6 || pass1.length > 100) {
    document.getElementById("regPassError").textContent = "*пароль має містити від 6 до 100 символів";
    isValid = false;
  }

  if (pass2 === "") {
    document.getElementById("regPass2Error").textContent = "*підтвердіть пароль";
    isValid = false;
  } else if (pass1 !== pass2) {
    document.getElementById("regPass2Error").textContent = "*паролі не співпадають";
    isValid = false;
  }

  return isValid;
}

function validateLogin() {
  document.getElementById("loginEmailError").textContent = "";
  document.getElementById("loginPassError").textContent = "";

  let isValid = true;

  const email = document.getElementById("email").value.trim();
  const password = document.getElementById("password").value;

  if (email === "") {
    document.getElementById("loginEmailError").textContent = "*поле Email обов'язкове для заповнення";
    isValid = false;
  } else if (email.length > 100) {
    document.getElementById("loginEmailError").textContent = "*email не може перевищувати 100 символів";
    isValid = false;
  } else if (!emailRegex.test(email)) {
    document.getElementById("loginEmailError").textContent = "*введіть коректну email адресу";
    isValid = false;
  }

  if (password.trim() === "") {
    document.getElementById("loginPassError").textContent = "*поле Пароль обов'язкове для заповнення";
    isValid = false;
  } else if (password.length < 6 || password.length > 100) {
    document.getElementById("loginPassError").textContent = "*пароль має містити від 6 до 100 символів";
    isValid = false;
  }

  return isValid;
}

function initAuthValidation() {
  const regForm = document.getElementById("regForm");
  if (regForm) {
    regForm.addEventListener("submit", function (event) {
      if (!validateRegister()) {
        event.preventDefault();
      }
    });
  }

  const loginForm = document.getElementById("loginForm");
  if (loginForm) {
    loginForm.addEventListener("submit", function (event) {
      if (!validateLogin()) {
        event.preventDefault();
      }
    });
  }
}

document.addEventListener("DOMContentLoaded", initAuthValidation);