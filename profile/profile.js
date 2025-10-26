function previewImage(event) {
    const input = event.target;
    const preview = document.getElementById("profilePicturePreview");

    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function (e) {
            preview.src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);

        const formData = new FormData();
        formData.append('profilePicture', input.files[0]);

        fetch("updateProfilePicture.php", {
            method: "POST",
            body: formData,
        })
        .then(response => response.text()) 
        .then(text => {
            console.log("Raw response:", text);
            try {
                const json = JSON.parse(text);
                if (json.success) {
                    console.log("Success");
                } else {
                    console.error("Server error:", json.message);
                }
            } catch (e) {
                console.error("JSON parse failed", e);
            }
        })
        .catch(err => {
            console.error("Upload failed", err);
        });
    }
}

function openModal(containerId) {
  // hide all first
  document.querySelectorAll(".formContainer").forEach(c => c.classList.add("hidden"));
  // show this one + its overlay
  const container = document.getElementById(containerId);
  if (container) {
    container.classList.remove("hidden");
    const overlay = container.querySelector(".modal-overlay");
    if (overlay) overlay.classList.remove("hidden");
  }
}

function closeAllModals() {
  document.querySelectorAll(".formContainer").forEach(container => {
    container.classList.add("hidden");
    const overlay = container.querySelector(".modal-overlay");
    if (overlay) overlay.classList.add("hidden");
  });
}

/* Keep your existing buttons that call toggleSection('...') */
function toggleSection(id) {
  if (!id) { closeAllModals(); return; }
  openModal(id);
}

/* ---------- One-time setup for overlays + boxes ---------- */
document.addEventListener("DOMContentLoaded", () => {
  // Clicking an overlay closes its modal
  document.querySelectorAll(".modal-overlay").forEach(overlay => {
    overlay.addEventListener("click", () => closeAllModals());
  });
  // Clicking inside modal-box should not close
  document.querySelectorAll(".modal-box").forEach(box => {
    box.addEventListener("click", (e) => e.stopPropagation());
  });
});

function validateUsernameForm() {
    var isValid = true;
    var form = document.getElementById('form_username');
    
    //Clear previous error messages
    document.querySelectorAll('#form_username .err').forEach(function(div) {
        div.textContent = '';
    });

    Array.from(form.querySelectorAll('input')).forEach(function (e){ 
        e.style.borderColor = ""; 
    });

    if (form['username'].value.trim() === '') {
        document.getElementById('username').style.borderColor = "red";
        document.getElementById('usernameErr').textContent = 'Username is required.';
        
        isValid = false;
    }
    
    if (isValid) {
        form.submit();
    }
}

function validateEmailForm() {
  var isValid = true;
  var form = document.getElementById('form_email');
  
  //Clear previous error messages
  document.querySelectorAll('#form_email .err').forEach(function(div) {
      div.textContent = '';
  });

  Array.from(form.querySelectorAll('input')).forEach(function (e){ 
      e.style.borderColor = ""; 
  });

  var emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
  if (form['email'].value.trim() === '') {
      document.getElementById("email").style.borderColor = "red";
      document.getElementById('emailErr').textContent = 'Email is required.';
      isValid = false;
  } else if (!emailPattern.test(form['email'].value)) {
      document.getElementById("email").style.borderColor = "red";
      document.getElementById('emailErr').textContent = 'Invalid email format.';
      isValid = false;
  }
  
  if (isValid) {
    form.submit();
  }
}

function validatePasswordForm() {
  var isValid = true;
  var form = document.getElementById('form_password');
  
  //Clear previous error messages
  document.querySelectorAll('#form_password .err').forEach(function(div) {
    div.textContent = '';
  });

  Array.from(form.querySelectorAll('input')).forEach(function (e){ 
    e.style.borderColor = ""; 
  });

  // Validate Current Password
  if (form['currentPassword'].value.trim() === '') {
    document.getElementById("currentPassword").style.borderColor = "red";
    document.getElementById('currentPasswordErr').textContent = 'Password is required.';
    isValid = false;
  } else if ((form['currentPassword'].value.trim()).length < 8) {
    document.getElementById("currentPassword").style.borderColor = "red";
    document.getElementById('currentPasswordErr').textContent = 'Password must be more than 8 digits.';
    isValid = false;
  }

  // Validate New Password
  if (form['newPassword'].value.trim() === '') {
    document.getElementById("newPassword").style.borderColor = "red";
    document.getElementById('newPasswordErr').textContent = 'New password is required.';
    isValid = false;
  } else if ((form['newPassword'].value.trim()).length < 8) {
    document.getElementById("newPassword").style.borderColor = "red";
    document.getElementById('newPasswordErr').textContent = 'New password must be more than 8 digits.';
    isValid = false;
  }

  // Validate Confirm New Password Password
  if (form['confirmNewPassword'].value.trim() === '') {
    document.getElementById("confirmNewPassword").style.borderColor = "red";
    document.getElementById('confirmNewPasswordErr').textContent = 'Confirm new password is required.';
    isValid = false;
  } else if ((form['confirmNewPassword'].value.trim()).length < 8) {
    document.getElementById("confirmNewPassword").style.borderColor = "red";
    document.getElementById('confirmNewPasswordErr').textContent = 'Confirm new password must be more than 8 digits.';
    isValid = false;
  } else if (form['confirmNewPassword'].value.trim() !== form['newPassword'].value.trim()) {
    document.getElementById("confirmNewPassword").style.borderColor = "red";
    document.getElementById('confirmNewPasswordErr').textContent = 'New password and confirm new password not match.';
    isValid = false;
  } 
    
  if (isValid) {
      form.submit();
  }
}