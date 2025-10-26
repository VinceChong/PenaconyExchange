function validateForm() {
    var isValid = true;
    var form = document.getElementById('contactForm');
    
    //Clear previous error messages
    document.querySelectorAll('#contactForm .err').forEach(function(div) {
        div.textContent = '';
    });

    Array.from(form.querySelectorAll('input, textarea')).forEach(function (e){ 
        e.style.borderColor = ""; 
    });

    //Validate Enquiry Type
        var enquiryRadios = document.querySelectorAll('input[name="enquiry"]');
        var anyChecked = Array.from(enquiryRadios).some(rb => rb.checked);
        if (!anyChecked) {
            document.getElementById('enquiryErr').textContent = 'Please select a type of enquiry.';
            isValid = false;
        }
    
    //Validate subject
    if (form['subject'].value.trim() === '') {
        document.getElementById('subject').style.borderColor = "red";
        document.getElementById('subjectErr').textContent = 'Message is required.';
        
        isValid = false;
    }
    
    if (isValid) {
        form.submit();
    }
}