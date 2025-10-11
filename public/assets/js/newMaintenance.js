document.addEventListener("DOMContentLoaded", function () {
    // ---- Helpers ----
    function fetchOwnersAndFill(tower) {
        const ownersSelector = document.querySelector("#selectedOwner");
        if (!ownersSelector) return; // exit if element not present

        fetch("index.php?controller=owner&method=getOwners", {
            method: "POST",
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: new URLSearchParams({ tower: tower })
        })
        .then(response => response.text())
        .then(owners => {
            ownersSelector.innerHTML = owners;
        })
        .catch(err => console.error("Fetch owners failed:", err));
    }

    // ---- Get URL parameters ----
    const params = new URLSearchParams(window.location.search);
    const tower = parseInt(params.get("tower"));

    // ---- Date inputs ----
    const firstDate = document.getElementById("firstDate");
    const secondDate = document.getElementById("secondDate");

    const now = new Date();
    const currentYear = now.getFullYear();
    const currentMonth = String(now.getMonth() + 1).padStart(2, '0');

    firstDate.min = `${currentYear}-${currentMonth}`;
    secondDate.min = `${currentYear}-${currentMonth}`;
    firstDate.value = `${currentYear}-${currentMonth}`;

    // ---- AutoNumeric setup ----
    const money = new AutoNumeric('#totalAmount', {
        currencySymbol: '$',
        currencySymbolPlacement: 'p', // prefix
        digitGroupSeparator: ',',
        decimalCharacter: '.',
        decimalPlaces: 2
    });

    // ---- Owners switch ----
    const allOwnersSwitch = document.querySelector("#ownersSelected");
    allOwnersSwitch.addEventListener("change", function () {
        const allOwnersSelected = this.checked;
        if (allOwnersSelected !== true) {
            // Create the select dynamically
            document.querySelector("#containerSelectorOwners").innerHTML = `
                <div class="col-md-12">
                    <label class="slectedOwner text-white" for="selectedOwner">
                        Seleccione el propietario al que desea aplicar cuota:
                    </label>
                    <select name="selectedOwner" id="selectedOwner" class="form-control"></select>
                </div>
            `;
            // Fetch owners once it's created
            fetchOwnersAndFill(tower);
        } else {
            document.querySelector("#containerSelectorOwners").innerHTML = "";
        }
    });

// ---- Form submit ----
const newTransactionForm = document.querySelector("#newMaintenanceForm");
newTransactionForm.addEventListener("submit", function (e) {
    e.preventDefault();
    
    let ownerId;
    const allOwnersChecked = document.querySelector('#ownersSelected').checked;
    
    if( allOwnersChecked ){
        ownerId = "";
    }
    else{
        ownerId = parseInt(document.querySelector("#selectedOwner").value);
    }
    
    let firstDate = String(document.querySelector("#firstDate").value) + "-01";
    let secondDate = String(document.querySelector("#secondDate").value) + "-01";
    let totalAmount = document.querySelector("#totalAmount").value;
    totalAmount = Math.abs(parseFloat(totalAmount.replace(/[^0-9.-]+/g, "")));

    const params = new URLSearchParams(window.location.search);
    const towerNumber = parseInt(params.get("tower"));

    // USAR GET EN LUGAR DE POST
    const url = `index.php?controller=transaction&method=newMaintenanceTransaction&AMOUNT=${totalAmount}&APPLIED_DATE=${firstDate}&LIMIT_DATE=${secondDate}&TOWER=${towerNumber}&OWNER=${ownerId}`;
    
    fetch(url, {
        method: "GET"  // CAMBIADO A GET
    })
    .then(response => response.json())
    .then(data => {
        if(data.success){
            const form = e.target;
            form.reset();
            showAlertWithRedirect("Cuota de mantenimiento aplicada!", data.message, data.location);
        }
        else{
            showAlert("Hubo un error", data.message);
        }
    });
});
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
