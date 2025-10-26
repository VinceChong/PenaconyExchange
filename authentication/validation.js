const loginTab = document.getElementById("loginTab");
const signUpTab = document.getElementById("signUpTab");
const loginForm = document.getElementById("loginForm");
const signUpForm = document.getElementById("signUpForm");

loginTab.addEventListener("click", () => {
    loginTab.classList.add("active");
    signUpTab.classList.remove("active");
    loginForm.classList.add("active");
    signUpForm.classList.remove("active");

    const flashErr = document.querySelector('.error.msg');
    const flashOk  = document.querySelector('.success.msg');
    if (flashErr) flashErr.classList.add('hide');
    if (flashOk)  flashOk.classList.add('hide');

    document.querySelectorAll('#signUpForm .err').forEach(div => div.textContent = '');
    signUpForm.querySelectorAll('input').forEach(i => i.style.borderColor = "");
});

signUpTab.addEventListener("click", () => {
    loginTab.classList.remove("active");
    signUpTab.classList.add("active");
    loginForm.classList.remove("active");
    signUpForm.classList.add("active");

    const flashErr = document.querySelector('.error.msg');
    const flashOk  = document.querySelector('.success.msg');
    if (flashErr) flashErr.classList.add('hide');
    if (flashOk)  flashOk.classList.add('hide');

    document.querySelectorAll('#loginForm .err').forEach(div => div.textContent = '');
    loginForm.querySelectorAll('input').forEach(i => i.style.borderColor = "");
});

function validateLoginForm() {
    var isValid = true;
    var form = document.getElementById("loginForm");

    var emailInput = form.elements['email'];
    var passwordInput  = form.elements['password'];
    var emailErr   = form.querySelector('[data-err-for="email"]');
    var passwordErr    = form.querySelector('[data-err-for="password"]');

    // Clear previous errors
    document.querySelectorAll('#loginForm .err').forEach(function (div) {
        div.textContent = '';
    });

    Array.from(form.querySelectorAll('input')).forEach(function (e){ 
        e.style.borderColor = ""; 
    });

    // Validate Email
    var emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    if (emailInput.value.trim() === '') {
        emailInput.style.borderColor = "red";
        emailErr.textContent = 'Email is required.';
        isValid = false;
    } else if (!emailPattern.test(form['email'].value)) {
        emailInput.style.borderColor = "red";
        emailErr.textContent = 'Invalid email format.';
        isValid = false;
    }

    // Validate Password
    if (passwordInput.value.trim() === '') {
        passwordInput.style.borderColor = "red";
        passwordErr.textContent = 'Password is required.';
        isValid = false;
    }

    if (isValid) {
        form.submit();
    }
}

function validateSignUpForm() {
    var isValid = true;
    var form = document.getElementById("signUpForm");

    // Clear previous errors
    document.querySelectorAll('#signUpForm .err').forEach(function (div) {
        div.textContent = '';
    });
    
    Array.from(form.querySelectorAll('input')).forEach(function (e){ 
        e.style.borderColor = ""; 
    });

    var username = form.elements['username'];
    var email = form.elements['email'];
    var password   = form.elements['password'];
    var confirmPassword  = form.elements['confirmPassword'];

    var usernameErr = form.querySelector('[data-err-for="username"]');
    var emailErr = form.querySelector('[data-err-for="email"]');
    var passwordErr = form.querySelector('[data-err-for="password"]');
    var confirmPasswordErr = form.querySelector('[data-err-for="confirmPassword"]');

    //Validate Username
    if (username.value.trim() === ''){
        username.style.borderColor = "red";
        usernameErr.textContent='Username is required.';
        isValid = false;
    }

    // Validate Email
    var emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    if (email.value.trim() === '') {
        email.style.borderColor = "red";
        emailErr.textContent = 'Email is required.';
        isValid = false;
    } else if (!emailPattern.test(email.value)) {
        email.style.borderColor = "red";
        emailErr.textContent = 'Invalid email format.';
        isValid = false;
    }

    // Validate Password
    if (password.value.trim() === '') {
        password.style.borderColor = "red";
        passwordErr.textContent = 'Password is required.';
        isValid = false;
    } else if ((password.value.trim()).length < 8) {
        password.style.borderColor = "red";
        passwordErr.textContent = 'Password must be more than 8 digits.';
        isValid = false;
    }

    // Validate Confirm Password
    if (confirmPassword.value.trim() === '') {
        confirmPassword.style.borderColor = "red";
        confirmPasswordErr.textContent = 'Password is required.';
        isValid = false;
    } else if (confirmPassword.value.trim() !== form['password'].value.trim()) {
        confirmPassword.style.borderColor = "red";
        confirmPasswordErr.textContent = 'Password and Confirm Password not match.';
        isValid = false;
    } 

    if (isValid) {
        form.submit();
    }
}
