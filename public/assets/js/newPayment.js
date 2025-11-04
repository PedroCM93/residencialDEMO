document.addEventListener("DOMContentLoaded", function() {
        // ---- Get URL parameters ----
    const params = new URLSearchParams(window.location.search);
    const tower = parseInt(params.get("tower"));
    const newPaymentModal = document.getElementById('newPaymentModal');

        // ---- AutoNumeric setup ----
        const money = new AutoNumeric('#depositAmount', {
            currencySymbol: '$',
            currencySymbolPlacement: 'p', // prefix
            digitGroupSeparator: ',',
            decimalCharacter: '.',
            decimalPlaces: 2
        });



    // When the modal is shown ( charge the data before shows the entire modal ) fetch and populate the data
    newPaymentModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const partnerId = button.getAttribute('data-partnerid'); // Get the partner id*/
        // Gwet the owner data
        fetch("index.php?controller=owner&method=getOwnerData", {
            method: "POST",
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: new URLSearchParams({ ownerId: partnerId })
        })
        .then(response => response.json())
        .then(owner => {
            const ownerName = owner.NAME;
            const ownerInput = document.querySelector('#newPaymentModal #owner');
            ownerInput.value = ownerName;
            // adds new attribute to the input with the owner id
            ownerInput.setAttribute('data-ownerId', owner.ID);
        });
        // Get the concept options
        fetch("index.php?controller=transaction&method=getDebtConceptsByOwner", {
            method: "POST",
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: new URLSearchParams({ ownerId: partnerId })
        })
        .then(response => response.json())
        .then(debtConcepts => {
            const conceptSelect = document.querySelector('#newPaymentModal #concept');
            conceptSelect.innerHTML = '';
            debtConcepts.forEach(concept => {
                const option = document.createElement('option');
                option.value = concept.ID;
                // Get the dates values
                const firstDate = concept.APPLIED_DATE;
                const secondDate = concept.LIMIT_DATE;
                // Now, use moment to format the dates and get the text of the month of the dates
                const firstDateTextFormat = moment(firstDate, 'YYYY-MM-DD').format('MMMM YYYY');
                const secondDateTextFormat = moment(secondDate, 'YYYY-MM-DD').format('MMMM YYYY');
                // Now get the amount of the debt concept with the $ format
                const amount = parseFloat(concept.AMOUNT).toLocaleString('en-US', { style: 'currency', currency: 'USD' });
                const dateText = `${firstDateTextFormat} - ${secondDateTextFormat}`;
                option.textContent = `${amount} || ${concept.CONCEPT} (${dateText})`;
                conceptSelect.appendChild(option);
            });
        });

        // Fill the payment method select
        fetch("index.php?controller=paymentMethod&method=getPaymentMethods", {
            method: "POST",
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            }
        })
        .then(response => response.json())
        .then(paymentMethods => {
            const paymentMethodSelect = document.querySelector('#newPaymentModal #paymentMethod');
            paymentMethodSelect.innerHTML = ''; // Clear previous options
            paymentMethods.forEach(method => {
                const option = document.createElement('option');
                option.value = method.ID;
                option.textContent = method.METHOD;
                paymentMethodSelect.appendChild(option);
            });
        });

        // Fill the bank account select
        fetch("index.php?controller=bankAccount&method=getBankAccounts", {
            method: "POST",
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            }
        })
        .then(response => response.json())
        .then(bankAccounts => {
            const bankAccountSelect = document.querySelector('#newPaymentModal #bankAccount');
            bankAccountSelect.innerHTML = ''; // Clear previous options
            bankAccounts.forEach(account => {
                const option = document.createElement('option');
                option.value = account.ID;
                option.textContent = `${account.NAME}`;
                bankAccountSelect.appendChild(option);
            });
        
        });

        // Fill the document type select
        fetch("index.php?controller=document&method=getDocuments", {
            method: "POST",
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            }
        })
        .then(response => response.json())
        .then(documents => {
            const documentTypeSelect = document.querySelector('#newPaymentModal #documentType');
            documentTypeSelect.innerHTML = ''; // Clear previous options
            documents.forEach(doc => {
                const option = document.createElement('option');
                option.value = doc.ID;
                option.textContent = `${doc.ABBREVIATION}-${doc.DOCUMENT}`;
                documentTypeSelect.appendChild(option);
            });
        });

        // Set the installments number and adjust the amount based on the debt concept selected
        

    

    });


    const newPaymentForm = document.getElementById('newPaymentForm');
    newPaymentForm.addEventListener('submit', function(event) {
        event.preventDefault(); // Prevent the default form submission
        const ownerInput = document.querySelector('#newPaymentModal #owner');
        const ownerId = ownerInput.getAttribute('data-ownerId');
        const concept = document.querySelector('#newPaymentModal #concept').value;
        let amount = document.querySelector('#newPaymentModal #depositAmount').value;
        amount = Math.abs(parseFloat(amount.replace(/[^0-9.-]+/g, "")));
        const bankAccount = document.querySelector('#newPaymentModal #bankAccount').value;
        const observations = document.querySelector('#newPaymentModal #observations').value;
        const paymentMethod = document.querySelector('#newPaymentModal #paymentMethod').value;
        const documentType = document.querySelector('#newPaymentModal #documentType').value;
        const installments = document.querySelector('#newPaymentModal #installmentsNumber').value;

        const data = new FormData();
        data.append('OWNER', ownerId );
        data.append('CONCEPT', concept );
        data.append('AMOUNT', amount );
        data.append('BANK_ACCOUNT', bankAccount );
        data.append('OBSERVATIONS', observations );
        data.append('PAYMENT_METHOD', paymentMethod );
        data.append('DOCUMENT_TYPE', documentType );
        data.append('INSTALLMENTS', installments );
        fetch("index.php?controller=transaction&method=newPaymentTransaction", {
            method: "POST",
            body: data
        })
        .then(response => response.json())
        .then(result => {
            if( result.success ){
                showAlertWithRedirect("Éxito", data.message, `index.php?controller=transaction&method=index&tower=${tower}`);
                // Close the modal
                const modal = bootstrap.Modal.getInstance(newPaymentModal);
                modal.hide();
                // Reset the form
                newPaymentForm.reset();
            }   
            else{
                showAlert("Error", data.message, "error");
            }   
        })
        .catch(error => {
            showAlert("Error", "Ocurrió un error al procesar el abono.", "error");
        });

        
    });

            
   // return $stmt->execute( [ 1, $data['OWNER'], $data['CONCEPT'], date('Y-m-d'), date('H:s'), $data['AMOUNT'], $data['BANK_ACCOUNT'], $data['OBSERVATIONS'], $data['PAYMENT_METHOD'], 0, null, $data['DOCUMENT_TYPE'], $data['INSTALLMENTS'] ] );           

    
});


// Shows a sweet alert modal instead of the ordinary alert 
function showAlert( modalTitle, message, type = "error" ){
    Swal.fire({
        icon: type,
        title: modalTitle,
        text: message,
        background: "#e5e7eb",
        confirmButtonColor: "#2563eb",
        allowOutsideClick: false
    });
}


function showAlertWithRedirect( alertTitle, alertMessage, locationRoute ){
    Swal.fire({
        title: alertTitle,
        text: alertMessage,
        icon: "success",
        timer: 2000,
        showConfirmButton: true,
        confirmButtonText: "Aceptar",
        allowOutsideClick: false,
        willClose: () => {
            location.href = locationRoute;
        }
    });
}