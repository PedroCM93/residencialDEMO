<!-- Modal for editing a receipt -->
<div class="modal fade" id="editReceiptModal" tabindex="-1" aria-labelledby="editReceiptModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editReceiptModalLabel">Editar Recibo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editReceiptForm">
                    <input type="hidden" id="editReceiptFolio" name="receiptFolio">
                    <div class="mb-3">
                        <label for="editReceiptAmount" class="form-label">Monto</label>
                        <input type="number" step="0.01" class="form-control" id="editReceiptAmount" name="amount" required>
                    </div>  
                    <div class="mb-3">
                        <label for="editReceiptObservations" class="form-label">Observaciones</label>
                        <input type="text" class="form-control" id="editReceiptObservations" name
                            required>
                    </div>
                    <button type="submit" class="btn btn-primary">Guardar Cambios</button>      
                </form>
            </div>
        </div>
    </div>
</div>