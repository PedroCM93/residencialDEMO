document.addEventListener("DOMContentLoaded", function(){
    new DataTable('#partnersReceiptsTable',{ // Initialise the partners receipts datatable, with text in spanish
        language: {
            url: "https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json"
        }
    }); 
    let ownerReceiptsDataTable; // Declare the tyable for the owners receippts in order to handle the creation or destruction of the object
    const partnersReceiptModal = document.getElementById('partnerReceiptsModal');
    
    partnersReceiptModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const ownerId = button.getAttribute('data-partnerid'); // Get the owner id
        // Gwet the owner data
        fetch("index.php?controller=owner&method=getOwnerData", {
            method: "POST",
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: new URLSearchParams({ ownerId })
        })
        .then(response => response.json())
        .then(owner => {
            // Set the modal title 
            const ownerName = String(owner.NAME).toLocaleUpperCase();
            document.getElementById("partnerReceiptsModalTitle").innerHTML = `CUENTA DE ${ownerName}`;
            // Get the content of the modal, with tabs ( List of receipts, bank statements and another additional option )}
            fetch("?controller=owner&method=getOwnerTabsContent", {
                method: "POST",
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                }
            })
            .then(response => response.text())
            .then( tabsContent => {
                document.getElementById("partnerReceiptsModalBody").innerHTML = tabsContent;
            });
            //Get the receipts table 
            fetch( "?controller=owner&method=getOwnerTableContent", {
                method: "POST",
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams({ ownerId }) // Store the owner ID in order to fill the table with the receipts
            })
            .then( response => response.text() )
            .then( ownerReceiptsTable => {
                // Here we fill the table with the receipts
                document.getElementById("nav-receiptsList").innerHTML = ownerReceiptsTable;
                //Destroy the old instance if exists
                if (ownerReceiptsDataTable) {
                    ownerReceiptsDataTable.destroy();
                }
                // And then initiallises a new one
                ownerReceiptsDataTable = new DataTable("#ownerReceiptsTable", {
                    language: {
                        url: "https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json"
                    }
                });
            })    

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




});