(function(){
    const form = document.getElementById('payForm');
    const payBtn = document.getElementById('payBtn');
    const overlay = document.getElementById('overlay');
    const successView = document.getElementById('successView');
    const cardFields = document.getElementById('cardFields');

    function show(el){ el.classList.remove('hidden'); }
    function hide(el){ el.classList.add('hidden'); }
    function clearErr(){
        document.querySelectorAll('.err').forEach(e=> e.textContent = '');
        document.querySelectorAll('input').forEach(i=> i.style.borderColor = '');
    }

    function setErr(id, msg){
        const box = document.getElementById(id);
        if (box) {
            box.textContent = msg;
            // Highlight the problematic field
            const inputField = document.getElementById(id.replace('Err', ''));
            if (inputField) inputField.style.borderColor = '#ff4c4c';
        }
    }
    function digitsOnly(s){ return (s||'').replace(/\D+/g,''); }

    function toggleFields(){
        const pt = (new FormData(form)).get('paymentType');
        if (pt === 'card') {
            show(cardFields);
            hide(document.getElementById('bankEwalletPassword'));
        } else if (pt === 'bank' || pt === 'ewallet') {
            hide(cardFields);
            show(document.getElementById('bankEwalletPassword'));
        } else {
            hide(cardFields);
            hide(document.getElementById('bankEwalletPassword'));
        }
    }

    document.querySelectorAll('input[name="paymentType"]').forEach(r=> r.addEventListener('change', toggleFields));
    toggleFields();

    function validate(){
        clearErr();
        let ok = true;
        const fd = new FormData(form);
        const paymentType = fd.get('paymentType');
        const payerName = (fd.get('payerName')||'').trim();

        if (!paymentType){ setErr('paymentTypeErr','Choose a payment method.'); ok=false; }
        if (!payerName){ setErr('payerNameErr','Enter your name.'); ok=false; }

        if (paymentType === 'card'){
            const cn = digitsOnly(fd.get('cardNumber'));
            const ex = (fd.get('cardExpiry')||'').trim();
            // Get the real CVC value from the hidden input
            const cvc = document.getElementById('realCardCvc') ? document.getElementById('realCardCvc').value : '';

            if (!/^\d{13,19}$/.test(cn)){ setErr('cardNumberErr','Invalid card number.'); ok=false; }
            
            // Fixed expiry validation - check for empty first
            if (!ex){ 
                setErr('cardExpiryErr','Enter expiry date.'); ok=false; 
            } else {
                // Clean the expiry date to remove any non-digit characters
                const cleanEx = digitsOnly(ex);
                if (cleanEx.length !== 4) {
                    setErr('cardExpiryErr','Use MM/YY format.'); ok=false;
                } else {
                    const month = parseInt(cleanEx.substring(0, 2));
                    const year = parseInt(cleanEx.substring(2));
                    
                    if (month < 1 || month > 12) {
                        setErr('cardExpiryErr','Invalid month.'); ok=false;
                    }
                    
                    // Optional: Check if card is expired
                    const currentYear = new Date().getFullYear() % 100;
                    const currentMonth = new Date().getMonth() + 1;
                    
                    if (year < currentYear || (year === currentYear && month < currentMonth)) {
                        setErr('cardExpiryErr','Card has expired.'); ok=false;
                    }
                }
            }

            // Fixed CVC validation - use the real value from hidden input
            if (!/^\d{3,4}$/.test(cvc)){ 
                setErr('cardCvcErr','3–4 digits required.'); ok=false; 
            }
        }
        return ok;
    }

    if (payBtn){
        payBtn.addEventListener('click', async function(){
            if (!validate()) return;
            show(overlay);

            // Send to same PHP via AJAX
            const fd = new FormData(form);
            try{
                const res = await fetch(location.href, {
                    method: 'POST',
                    body: fd,
                    credentials: 'same-origin'
                });
                const data = await res.json();

                // Keep spinner for ~3s for the effect
                setTimeout(()=>{
                    hide(overlay);
                    if (data && data.success){
                        show(successView);
                        // Optionally clear the form/session selection
                    } else {
                        alert(data?.message || 'Payment failed. Try again.');
                    }
                }, 3000);
            }catch(e){
                setTimeout(()=>{
                    hide(overlay);
                    alert('Network error. Please try again.');
                }, 3000);
            }
        });
    }

    // Card number spacing
    const cardNumber = document.getElementById('cardNumber');

    if (cardNumber){
        cardNumber.addEventListener('input', e=>{
            let v = e.target.value.replace(/\D+/g,'').slice(0,19);
            e.target.value = v.replace(/(\d{4})(?=\d)/g,'$1 ').trim();
        });
    }

    // Card type detection
    const cardType = document.getElementById('cardType');
    if (cardNumber && cardType){
        cardNumber.addEventListener('input', e=>{
            let v = e.target.value.replace(/\D+/g,'').slice(0,19);
            e.target.value = v.replace(/(\d{4})(?=\d)/g,'$1 ').trim();

            // Detect card type
            if (v.startsWith('4')) {
                cardType.innerHTML = `<img src="/PenaconyExchange/assets/images/visa.png" alt="Visa"> VISA`;
            } else if (v.startsWith('5')) {
                cardType.innerHTML = `<img src="/PenaconyExchange/assets/images/mastercard.png" alt="Mastercard"> Mastercard`;
            } else if (v.length === 0) {
                cardType.innerHTML = "";
            } else {
                cardType.innerHTML = `<img src="/PenaconyExchange/assets/images/questionMark.png" alt="Unknown Card Type">Unknown Card Type`;
            }
        });
    }

    // Card CVC masking - fixed implementation
    const cardCvc = document.getElementById('cardCvc');
    if (cardCvc) {
        // Create hidden input for real CVC value if it doesn't exist
        let hiddenInput = document.getElementById('realCardCvc');
        if (!hiddenInput) {
            hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'cardCvc';
            hiddenInput.id = 'realCardCvc';
            form.appendChild(hiddenInput);
        }
        
        let realCvc = hiddenInput.value || "";
        
        cardCvc.addEventListener('input', e => {
            let inputVal = e.target.value;
            
            // Handle backspace
            if (e.inputType === "deleteContentBackward") {
                realCvc = realCvc.slice(0, -1);
            } else {
                // Add new digits
                const newDigits = inputVal.replace(/\*/g, '').replace(/\D/g, '');
                if (newDigits) {
                    realCvc += newDigits;
                    // Keep only up to 4 digits
                    realCvc = realCvc.slice(0, 4);
                }
            }
            
            // Update the display with asterisks
            cardCvc.value = "*".repeat(realCvc.length);
            
            // Update the hidden input with the real value
            hiddenInput.value = realCvc;
            
            // Clear error when user starts typing
            if (realCvc.length > 0) {
                const errElement = document.getElementById('cardCvcErr');
                if (errElement) errElement.textContent = '';
                cardCvc.style.borderColor = '';
            }
        });
        
        // Validate on blur
        cardCvc.addEventListener('blur', e => {
            if (realCvc.length < 3) {
                setErr('cardCvcErr', '3-4 digits required.');
            }
        });
    }

    // Card Expiry auto-format and validation - fixed implementation
    const cardExpiry = document.getElementById('cardExpiry');
    if (cardExpiry){
        cardExpiry.addEventListener('input', e=>{
            let v = digitsOnly(e.target.value).slice(0,4);
            if (v.length > 2) {
                e.target.value = v.slice(0,2) + '/' + v.slice(2,4);
            } else {
                e.target.value = v;
            }
            
            // Clear error when user starts typing
            if (v.length > 0) {
                const errElement = document.getElementById('cardExpiryErr');
                if (errElement) errElement.textContent = '';
                cardExpiry.style.borderColor = '';
            }
        });

        // Validate on blur
        cardExpiry.addEventListener('blur', e=>{
            const value = e.target.value.trim();
            if (!value){
                setErr('cardExpiryErr','Enter expiry date.');
            } else {
                const digits = digitsOnly(value);
                if (digits.length !== 4) {
                    setErr('cardExpiryErr','Use MM/YY format.');
                } else {
                    const month = parseInt(digits.substring(0, 2));
                    if (month < 1 || month > 12) {
                        setErr('cardExpiryErr','Invalid month.');
                    }
                }
            }
        });
    }
})();