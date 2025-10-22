<!-- New Transaction modal  -->
<!-- The Modal -->
<div class="modal fade" id="newTransactionModal">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title w-100 text-center" id="partnerReceiptsModalTitle">Realizar Movimiento</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <!-- Modal body -->
            <div class="modal-body" id="newTransactionModalBody">
                <!-- Form Content -->
                <div class="form-content">
                    <form action="#" method="post" id="transactionForm">
                        <!-- Row for Owner and Type -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="owner" class="form-label">Titular</label>
                                <select class="form-select" id="owner" required>
                                    <option selected disabled value="">Seleccionar...</option>
                                    <option>John Doe</option>
                                    <option>Jane Smith</option>
                                    <option>Company Inc.</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="type" class="form-label">Tipo de Transacción</label>
                                <select class="form-select" id="type" required>
                                    <option selected disabled value="">Seleccionar...</option>
                                    <option>Ingreso</option>
                                    <option>Egreso</option>
                                    <option>Transferencia</option>
                                </select>
                            </div>
                        </div>

                        <!-- Row for Concept and Amount -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="concept" class="form-label">Concepto</label>
                                <select name="concept" id="concept"></select>
                                <!--<input type="text" class="form-control" id="concept" placeholder="Ej. Pago de factura" required> -->
                            </div>
                            <div class="col-md-6">
                                <label for="amount" class="form-label">Monto</label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" class="form-control" id="amount" min="1" placeholder="Ej. 1000.00" required>
                                </div>
                            </div>
                        </div>

                        <!-- Row for Bank Account and Folio -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="bank_account" class="form-label">Cuenta Bancaria</label>
                                <select class="form-select" id="bank_account" required>
                                    <option selected disabled value="">Seleccionar...</option>
                                    <option>Cuenta Corriente (**** 1234)</option>
                                    <option>Cuenta de Ahorros (**** 5678)</option>
                                    <option>Tarjeta de Crédito (**** 9012)</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="receipt_folio" class="form-label">Folio de Recibo</label>
                                <input type="number" class="form-control" id="receipt_folio" placeholder="Ej. 123456" required>
                            </div>
                        </div>
                        
                        <!-- Observations -->
                        <div class="mb-3">
                            <label for="observations" class="form-label">Observaciones</label>
                            <textarea class="form-control" id="observations" rows="3" placeholder="Detalles adicionales sobre la transacción..."></textarea>
                        </div>

                        <!-- Payment Method -->
                        <div class="mb-4">
                            <label for="payment_method" class="form-label">Método de Pago</label>
                            <select class="form-select" id="payment_method" required>
                                <option selected disabled value="">Seleccionar...</option>
                                <option>Transferencia Electrónica</option>
                                <option>Cheque</option>
                                <option>Efectivo</option>
                            </select>
                        </div>

                        <!-- Submit Button -->
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Realizar Transacción</button>
                        </div>

                    </form>
                </div>
            </div>
            <!-- Modal footer -->
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>
