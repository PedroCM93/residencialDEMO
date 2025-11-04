<!-- Contains the tabs  for the owner's receipts, bank statement, and other information -->
<nav>
    <div class="nav nav-tabs" id="nav-tab" role="tablist">
        <button class="nav-link active" id="receiptsList" data-bs-toggle="tab" data-bs-target="#nav-receiptsList" type="button" role="tab" aria-controls="nav-receiptsList" aria-selected="true">Recibos</button>
        <button class="nav-link" id="bankStatement" data-bs-toggle="tab" data-bs-target="#nav-bankStatement" type="button" role="tab" aria-controls="nav-bankStatement" aria-selected="false">Estado de cuenta</button>
        <button class="nav-link" id="other" data-bs-toggle="tab" data-bs-target="#nav-other" type="button" role="tab" aria-controls="nav-contact" aria-selected="false">Etc</button>
    </div>
</nav>
<div class="tab-content" id="nav-tabContent">
    <div class="tab-pane fade show active" id="nav-receiptsList" role="tabpanel" aria-labelledby="receiptsList">
        <!-- Centered spinner loader while the data is being fetched -->
        <div class="text-center">
            <img src="assets/img/spinner.gif" alt="Loading..." class="img-fluid" style="width: 100px; height: 100px;">
        </div>
    </div>
    <div class="tab-pane fade" id="nav-bankStatement" role="tabpanel" aria-labelledby="bankStatement"></div>
    <div class="tab-pane fade" id="nav-other" role="tabpanel" aria-labelledby="nav-other">Otras cosas...</div>
</div>