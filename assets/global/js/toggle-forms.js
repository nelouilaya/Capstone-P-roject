document.getElementById("showRegisterForm").addEventListener("click", function(e) {
    e.preventDefault();

    document.getElementById("loginForm").style.display = "none";
    document.getElementById("registerForm").style.display = "block";
    document.getElementById("forgotPasswordForm").style.display = "none";

    // Uncheck all password checkboxes
    document.querySelectorAll("input[type='checkbox'][id^='toggle-passwords']").forEach(cb => cb.checked = false);

    // Reset all password fields to type="password"
    document.querySelectorAll(".password-input-field").forEach(input => input.type = "password");

})

document.getElementById("showLoginForm").addEventListener("click", function(e) {
    e.preventDefault();

    document.getElementById("loginForm").style.display = "block";
    document.getElementById("registerForm").style.display = "none";
    document.getElementById("forgotPasswordForm").style.display = "none";

    // Uncheck all password checkboxes
    document.querySelectorAll("input[type='checkbox'][id^='toggle-passwords']").forEach(cb => cb.checked = false);

    // Reset all password fields to type="password"
    document.querySelectorAll(".password-input-field").forEach(input => input.type = "password");

});

document.getElementById("showLoginFormFromRegister").addEventListener("click", function(e) {
    e.preventDefault();

    document.getElementById("loginForm").style.display = "block";
    document.getElementById("registerForm").style.display = "none";
    document.getElementById("forgotPasswordForm").style.display = "none";

    // Uncheck all password checkboxes
    document.querySelectorAll("input[type='checkbox'][id^='toggle-passwords']").forEach(cb => cb.checked = false);

    // Reset all password fields to type="password"
    document.querySelectorAll(".password-input-field").forEach(input => input.type = "password");

});

document.getElementById("showForgotPasswordForm").addEventListener("click", function(e) {
    e.preventDefault();

    document.getElementById("loginForm").style.display = "none";
    document.getElementById("registerForm").style.display = "none";
    document.getElementById("forgotPasswordForm").style.display = "block";

    // Uncheck all password checkboxes
    document.querySelectorAll("input[type='checkbox'][id^='toggle-passwords']").forEach(cb => cb.checked = false);

    // Reset all password fields to type="password"
    document.querySelectorAll(".password-input-field").forEach(input => input.type = "password");

});