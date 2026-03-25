const form = document.getElementById("loginForm");

const username = document.getElementById("username");
const password = document.getElementById("password");
const terms = document.getElementById("terms");

const userError = document.getElementById("userError");
const passError = document.getElementById("passError");
const termsError = document.getElementById("termsError");

form.addEventListener("submit", function (e) {
    let isValid = true;

    // reset lỗi
    clearError(userError);
    clearError(passError);
    clearError(termsError);

    // USERNAME
    const userValue = username.value.trim();
    if (userValue === "") {
        showError(userError, "Không được để trống");
        isValid = false;
    } else if (userValue.length < 4) {
        showError(userError, "Ít nhất 4 ký tự");
        isValid = false;
    }

    // PASSWORD
    const passValue = password.value.trim();
    if (passValue === "") {
        showError(passError, "Không được để trống");
        isValid = false;
    } else if (passValue.length >6) {
        showError(passError, "Ít nhất 6 ký tự");
        isValid = false;
    }

    // TERMS
    if (!terms.checked) {
        showError(termsError, "Bạn phải đồng ý điều khoản");
        isValid = false;
    }

    // chặn submit nếu lỗi
    if (!isValid) {
        e.preventDefault();
    }
});

// hiển thị lỗi
function showError(element, message) {
    element.innerText = message;
    element.style.opacity = "1";
    element.style.height = "20px";
}

// xoá lỗi
function clearError(element) {
    element.innerText = "";
    element.style.opacity = "0";
    element.style.height = "0";
}