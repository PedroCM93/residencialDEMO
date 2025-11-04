document.addEventListener("DOMContentLoaded", function(){

    // Initialise the partners receipts datatable
    new DataTable('#partnersReceiptsTable',{ 
        language: {
            url: "https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json" // For spanish text 
        },
        columnDefs: [
            {
                target: 0, // Target the first column ( the owner's name )
                type: 'string',
                render: function(data, type, row) {
                    // For display, show the original data
                    if (type === 'display') {
                        return data;
                    }
                    
                    // For sorting and filtering, extract only the name part after "||"
                    if (type === 'sort' || type === 'filter') {
                        // Split by "||" and take the second part, then trim whitespace
                        const parts = data.split('||');
                        return parts.length > 1 ? parts[1].trim() : data;
                    }
                    
                    return data;
                }
            }
        ]
    }); 
    
    // Declare the table for the owners receipts in order to handle the creation or destruction of the object
    let ownerReceiptsDataTable = null; // Initialized to null for better control
    const partnersReceiptModal = document.getElementById('partnerReceiptsModal');

    /* MOdal */
    // Start fetching all necessary data
    partnersReceiptModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const ownerId = button.getAttribute('data-partnerid'); // Get the owner id
        
        // Get the owner data 
        fetch("index.php?controller=owner&method=getOwnerData", {
            method: "POST",
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: new URLSearchParams({ ownerId })
        })
        .then(response => {
            if (!response.ok) throw new Error(`Server error getting owner data: ${response.status}`);
            return response.json();
        })
        .then(owner => { 
            // Set the modal title 
            const ownerName = String(owner.NAME).toLocaleUpperCase();
            document.getElementById("partnerReceiptsModalTitle").innerHTML = `CUENTA DE ${ownerName}`;
            
            // Get the modal tabs content (This creates the DOM element #nav-receiptsList)
            // The next promise is chained to this one to ensure the layout is painted first.
            return fetch("?controller=owner&method=getOwnerTabsContent", {
                method: "POST",
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                }
            });
        })
        .then(response => {
            if (!response.ok) throw new Error(`Server error getting tabs content: ${response.status}`);
            return response.text();
        })
        .then( tabsContent => {
            // Insert the tabs layout into the modal body.
            // This ensures that the target element ( #nav-receiptsList ) now exists in the DOM.
            document.getElementById("partnerReceiptsModalBody").innerHTML = tabsContent;

            // Now that the target element exists, get the receiptps table
            return fetch( "?controller=owner&method=getOwnerTableContent", {
                method: "POST",
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams({ ownerId }) // Store the owner ID in order to fill the table with the receipts
            });
        })
        .then( response => {
            if (!response.ok) throw new Error(`Server error getting receipts table: ${response.status}`);
            return response.text();
        })
        .then( ownerReceiptsTable => {
            // This promise will only run after all previous content is loaded and painted.
            const receiptsListElement = document.getElementById("nav-receiptsList");

            // We check for null again, in case the modal was closed during the long fetch process.
            if( receiptsListElement ){
                // Here we fill the table with the receipts
                receiptsListElement.innerHTML = ownerReceiptsTable;
                
                // Destroy the old instance if exists
                if (ownerReceiptsDataTable) {
                    ownerReceiptsDataTable.destroy();
                }
                
                // And then initiallises a new one
                ownerReceiptsDataTable = new DataTable("#ownerReceiptsTable", {
                    language: {
                        url: "https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json"
                    }
                });
            }
        })
        .catch(error => {
            console.error("Failed to load modal content sequence:", error);
            
            // Display an error message to the user and stop the spinner's visual effect
            const modalBody = document.getElementById("partnerReceiptsModalBody");
            if (modalBody) {
                 // Replace the current content (spinner by default ) with the error message
                 modalBody.innerHTML = `<div class="alert alert-danger" role="alert">
                    Failed to load data. Please try again. (${error.message})
                 </div>`;
            }
        });
    });
    
    // When the modal is closed, we destroy the datatable and clear the content( Tabs and tables )
    partnersReceiptModal.addEventListener('hide.bs.modal', function () {
        // Destroy the datatable when the modal is closed
        if (ownerReceiptsDataTable) {
            ownerReceiptsDataTable.destroy();
            ownerReceiptsDataTable = null; // Reset the variable to null
        }
        // Clear the modal content
        document.getElementById("partnerReceiptsModalTitle").innerHTML = "";
        document.getElementById("partnerReceiptsModalBody").innerHTML = "";
    });




    // For editing receipts
    document.addEventListener("click", function(event) {
    // Get the closest button(  editReceipt button )
        const button = event.target.closest(".editReceipt");
        // Check if the clicked element is indeed a button within the modal
        if (button && partnersReceiptModal.contains(button)) {
            // Get the receipt ID from the data attribute
            const receiptId = button.getAttribute("data-receiptid"); 
            // Get the receipt data 
            fetch("index.php?controller=transaction&method=getReceiptData", {
                method: "POST",
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams({ receiptId: receiptId })
            })
            .then(response => {
                if (!response.ok) throw new Error(`Server error getting receipt data: ${response.status}`);
                return response.json();
            })
            .then( receiptData => {
                // Now we can fill the edit receipt modal with the data
                const editReceiptModal = document.getElementById("editReceiptModal");
                editReceiptModal.querySelector("#editReceiptFolio").value = receiptData.ID;
                editReceiptModal.querySelector("#editReceiptAmount").value = receiptData.AMOUNT;
                editReceiptModal.querySelector("#editReceiptObservations").value = receiptData.OBSERVATIONS;
                // Show the edit receipt modal
                const editReceiptModalInstance = new bootstrap.Modal(editReceiptModal);
                editReceiptModalInstance.show();

            })
            .catch(error => {
                console.error("Failed to fetch receipt data:", error);
                showAlert("Error", "Ocurrió un error al obtener los datos del recibo.", "error");
            });
        }
    });

    // For deleting receipts
    document.addEventListener("click", function(event) {
        // Get the closest button(  deleteReceipt button )
        const button = event.target.closest(".deleteReceipt");
        // Check if the clicked element is indeed a button within the modal
        if (button && partnersReceiptModal.contains(button)) {
            // Get the receipt ID from the data attribute
            const receiptId = button.getAttribute("data-receiptid"); 
            Swal.fire({
                title: "Seguro que quieres eliminar este recibo?",
                text: "Al hacerlo no podrás revertir esta acción.",
                icon: "warning",
                showCancelButton: true,
                cancelButtonText: "Cancelar",
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Sí,borrar"
            }).then((result) => {
                if (result.isConfirmed) {
                    // Proceed to delete the receipt
                    fetch("index.php?controller=transaction&method=drop", {
                        method: "POST",
                        body: new URLSearchParams({ receiptId: receiptId })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            showAlertWithRedirect("Éxito", data.message, window.location.href);
                        } else {
                            showAlert("Error", data.message, "error");
                        }   
                    })
                    .catch(error => {
                        console.error("Error:", error);
                        showAlert("Error", "Ocurrió un error al procesar la solicitud.", "error");
                    });
                }
            });
        }
    });

    // For all the "btnReceiptExcel" buttons
    document.addEventListener("click", function(event) {
        const button = event.target.closest(".btnReceiptExcel");
        if (button && partnersReceiptModal.contains(button)) {
            const receiptId = button.getAttribute("data-receiptid");
            // Get the tower number from the URL parameters ( tower )
            /*const urlParams = new URLSearchParams(window.location.search);
            const towerNumber = urlParams.get('tower');*/
            
            // Fetch request with the poa controller and the respective method to build the xlsx document 
            fetch("?controller=transaction&method=getReceipt",{
                method: "POST",
                body: new URLSearchParams({ receiptId: receiptId }) // Send the poa id as parameter 
            })
            .then( response => {
                if( !response.ok ){
                    throw new Error("Error en la descarga del archivo");
                }
                return response.blob(); // Return the file in case there's no error 
            })
            .then( blob => { // If all good, then creates the object url, the a element and then download the file with the POA's name and it extension
                const url = window.URL.createObjectURL( blob );
                const a = document.createElement('a');
                a.href = url;
                a.download = `ReciboFolio${receiptId}.xlsx`;
                document.body.appendChild( a );
                a.click();
                a.remove();
                window.CryptoKey.revokeObjectURL(url); // Remove the element 
            })
            .catch( error => {
                console.error("Error:", error )
            });
        }
    });


        // For all the "btnReceiptPdf" buttons
    document.addEventListener("click", function(event) {
        const button = event.target.closest(".btnReceiptPdf");
        if (button && partnersReceiptModal.contains(button)) {
            const receiptId = button.getAttribute("data-receiptid");
            // Get the tower number from the URL parameters ( tower )
            /*const urlParams = new URLSearchParams(window.location.search);
            const towerNumber = urlParams.get('tower');*/
            
            // Fetch request with the poa controller and the respective method to build the xlsx document 
            fetch("?controller=transaction&method=getPDFReceipt",{
                method: "POST",
                body: new URLSearchParams({ receiptId: receiptId }) // Send the poa id as parameter 
            })
            .then( response => {
                if( !response.ok ){
                    throw new Error("Error en la descarga del archivo");
                }
                return response.blob(); // Return the file in case there's no error 
            })
            .then( blob => { // If all good, then creates the object url, the a element and then download the file with the POA's name and it extension
                const url = window.URL.createObjectURL( blob );
                const a = document.createElement('a');
                a.href = url;
                a.download = `ReciboFolio${receiptId}.pdf`;
                document.body.appendChild( a );
                a.click();
                a.remove();
                window.CryptoKey.revokeObjectURL(url); // Remove the element 
            })
            .catch( error => {
                console.error("Error:", error )
            });
        }
    });

    


    // When the editReceiptForm is submitted
    const editReceiptForm = document.getElementById("editReceiptForm");
    editReceiptForm.addEventListener("submit", function(event){
        event.preventDefault(); // Prevent the default form submission 
        const receiptId =  document.getElementById("editReceiptFolio").value;
        let amount = document.getElementById("editReceiptAmount").value;
        amount = Math.abs( parseFloat( amount.replace(/[^0-9.-]+/g, "") ) );
        const observations = document.getElementById("editReceiptObservations").value; 

        fetch("index.php?controller=transaction&method=update", {  
            method: "POST",
            body: new URLSearchParams({
                receiptId: receiptId,
                amount: amount,
                observations: observations
            })
        })  
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlertWithRedirect("Éxito", data.message, window.location.href);
            } else {
                showAlert("Error", data.message, "error");
            }
        })
        .catch(error => {
            console.error("Error:", error);
            showAlert("Error", "Ocurrió un error al procesar la solicitud.", "error");
        });
    });







});