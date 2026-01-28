document.addEventListener('DOMContentLoaded', function() {
    // Toggle credit card form based on payment method
    const paymentMethods = document.querySelectorAll('.payment-method input');
    const creditCardForm = document.getElementById('creditCardForm');
    
    function toggleCreditCardForm() {
        const selectedMethod = document.querySelector('.payment-method input:checked').value;
        creditCardForm.classList.toggle('active', selectedMethod === 'credit_card');
    }
    
    // Highlight selected payment method
    function highlightSelectedMethod() {
        paymentMethods.forEach(method => {
            const parent = method.closest('.payment-method');
            if (method.checked) {
                parent.classList.add('active');
            } else {
                parent.classList.remove('active');
            }
        });
    }
    
    // Initialize payment method styles and credit card form
    paymentMethods.forEach(method => {
        method.addEventListener('change', function() {
            toggleCreditCardForm();
            highlightSelectedMethod();
        });
    });
    
    // Initialize on page load
    toggleCreditCardForm();
    highlightSelectedMethod();
    
    // Format card number input (add spaces every 4 digits)
    const cardNumberInput = document.getElementById('card_number');
    if (cardNumberInput) {
        cardNumberInput.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            value = value.substring(0, 16).replace(/(\d{4})(?=\d)/g, '$1 ');
            e.target.value = value.trim();
        });
    }
    
    // Format expiry date input (MM/YY)
    const expiryInput = document.getElementById('card_expiry');
    if (expiryInput) {
        expiryInput.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 2) {
                value = value.substring(0, 2) + '/' + value.substring(2, 4);
            }
            e.target.value = value;
        });
    }
    
    // Restrict CVV input to digits only
    const cvvInput = document.getElementById('card_cvv');
    if (cvvInput) {
        cvvInput.addEventListener('input', function(e) {
            e.target.value = e.target.value.replace(/\D/g, '');
        });
    }
    
    // Form validation before submission
    const checkoutForm = document.getElementById('checkoutForm');
    if (checkoutForm) {
        checkoutForm.addEventListener('submit', function(e) {
            const selectedMethod = document.querySelector('.payment-method input:checked').value;
            
            if (selectedMethod === 'credit_card') {
                const cardNumber = document.getElementById('card_number').value.replace(/\s/g, '');
                const cardName = document.getElementById('card_name').value.trim();
                const cardExpiry = document.getElementById('card_expiry').value.trim();
                const cardCvv = document.getElementById('card_cvv').value.trim();
                
                if (cardNumber.length !== 16) {
                    alert('Please enter a valid 16-digit card number');
                    e.preventDefault();
                    return;
                }
                
                if (!cardName) {
                    alert('Please enter the name on card');
                    e.preventDefault();
                    return;
                }
                
                if (!/^\d{2}\/\d{2}$/.test(cardExpiry)) {
                    alert('Please enter a valid expiry date in MM/YY format');
                    e.preventDefault();
                    return;
                }
                
                if (!/^\d{3,4}$/.test(cardCvv)) {
                    alert('Please enter a valid CVV (3 or 4 digits)');
                    e.preventDefault();
                    return;
                }
            }
        });
    }
});