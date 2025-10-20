<!-- Partners receipts modal -->
<!-- The Modal -->
<div class="modal fade" id="newPaymentModal">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <!-- Modal Header -->
      <div class="modal-header">
        <h4 class="modal-title w-100 text-center text-uppercase" id="newPaymentModalTitle">Realizar abono</h4>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <!-- Modal body -->
      <div class="modal-body" id="newPaymentModalBody">
      <!--Form content -->
        <form id="newPaymentForm">
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="owner" class="form-label">Abona</label>
                    <input type="text" class="form-control" id="owner" disabled >
                </div>
                <div class="col-md-6">
                    <label for="concept" class="form-label">Concepto</label>
                    <input type="text" class="form-control" id="concept">
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="amount" class="form-label">Cantidad</label>
                    <input type="number" class="form-control" id="amount" min="0" step="0.1">
                </div>
                <div class="col-md-6">
                    <label for="bankAccount" class="form-label">Cuenta bancaria</label>
                    <select class="form-select" id="bankAccount">
                        <option selected disabled>Seleccionar...</option>
                        <option value="cuenta_a">Cuenta A</option>
                        <option value="cuenta_b">Cuenta B</option>
                        </select>
                </div>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="observations" class="form-label">Observaciones adicionales</label>
                    <textarea class="form-control" id="observations" rows="3"></textarea>
                </div>
                <div class="col-md-6">
                    <label for="paymentMethod" class="form-label">Método de pago</label>
                    <select class="form-select" id="paymentMethod">
                        <option selected disabled>Seleccionar...</option>
                        <option value="tarjeta">Tarjeta</option>
                        <option value="transferencia">Transferencia</option>
                        </select>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-6">
                    <label for="documentType" class="form-label">Tipo de documento</label>
                    <select class="form-select" id="documentType">
                        <option selected disabled>Seleccionar...</option>
                        <option value="factura">Factura</option>
                        <option value="recibo">Recibo</option>
                        </select>
                </div>
                <div class="col-md-6">
                    <label for="installmentsNumber" class="form-label">Número de partidas</label>
                    <select class="form-select" id="installmentsNumber">
                        <option value="1" selected>1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                        <option value="6">6</option>
                        <option value="7">7</option>
                        <option value="8">8</option>
                        <option value="9">9</option>
                        <option value="10">10</option>  
                        </select>
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary">Realizar Pago</button>
        </form>

      <!-- End of the form -->










      </div>

      <!-- Modal footer -->
      <div class="modal-footer" id="newPaymentModalFooter">
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cerrar</button>
      </div>

    </div>
  </div>
</div>

<!--
TYPE => 1
OWNER => OWNER ID
CONCEPT => TAKEN FROM INPUT
DATE => CURRENT_DATE
TIME => CURRENT_TIME
AMOUNT => TAKEN FROM INPUT
BANK ACCOUNT => TAKEN FROM SELECTOR
OBSERVATIONS => (OPTIONAL) TAKEN FROM INPUT
PAYMENT_METHOD => TAKEN FROM SELECTOR
CHARGE => ( OPTIONAL ) 0 BY DEFAULT
DISCOUNT => NULL
DOCUMENT_TYPE => TAKEN FROM SELECTOR
INSTALLMENTS => TAKEN FROM INPUT ( NUMBER )

-->