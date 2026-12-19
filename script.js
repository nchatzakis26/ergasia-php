//Εμφάνιση/απόκρυψη password
function togglePassword(inputId, button) {
    const input = document.getElementById(inputId);
    if (!input) return;

    if (input.type === "password") {
        input.type = "text";
        button.textContent = "Απόκρυψη";
    } else {
        input.type = "password";
        button.textContent = "Εμφάνιση";
    }
}

//Έλεγχος password length
function validateSignup() {
    const passwordInput = document.getElementById("signupPassword");
    if (passwordInput && passwordInput.value.length < 4) {
        alert("Ο κωδικός πρέπει να αποτελείται από τουλάχιστον 4 χαρακτήρες!");
        return false;
    }
    return true;
}
