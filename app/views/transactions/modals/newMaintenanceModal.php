<!-- Modal: New Maintenance Quota -->
<div class="modal fade" id="newMaintanceQuotaModal" tabindex="-1" aria-labelledby="newMaintanceQuotaModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg draggable-modal-dialog">
    <div class="modal-content" id="newTransactionModalContent">
      <div class="modal-header py-3 draggable-handle">
        <h6 class="modal-title text-primary text-uppercase" id="newMaintanceModalLabel"><strong>Nueva cuota de mantenimiento</strong></h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>

      <form id="newMaintenanceForm">
                    <div class="modal-body">
                        <div class="container mt-3">
                            <!-- First empty row -->
                            <div class="row mb-3">
                                <div class="form-check form-switch col-md-12">
                                    <input class="form-check-input" type="checkbox" role="switch" id="ownersSelected" checked>
                                    <label class="form-check-label text-body font-weight-bold" for="switchCheckChecked">Aplicar a todos los propietarios de la torre </label>
                                </div>
                            </div>
                            <!-- Second empty row -->
                            <div class="row mb-3" id="containerSelectorOwners">
                            </div>


                            <div class="input-group mb-3 col-md-12">
                                <div class="col-md-6 monthInput">
                                    <label for="firstDate" class="form-label text-body">Desde:</label>
                                    <input type="month" class="form-control" id="firstDate" >
                                </div>
                                <div class="col-md-6">
                                    <label for="firstDate" class="form-label text-body">Hasta:</label>
                                    <input type="month" class="form-control" id="secondDate" >
                                </div>
                            </div>


                            <!-- 

                              const money = new AutoNumeric('#moneyInput', {
    currencySymbol: '$',
    currencySymbolPlacement: 'p', // prefix
    digitGroupSeparator: ',',
    decimalCharacter: '.',
    decimalPlaces: 2
  });

-->


                            </div>
                            <!-- Third row with input -->
                            <div class="row mb-3">
                                <div class="col-md-12">
                                <label for="totalInput" class="form-label text-body">Total</label>
                                <input type="text" class="form-control" id="totalAmount" value=0 min="0" step=0.1 placeholder="Ingresa el total de la cuota de mantenimiento">
                                </div>
                            </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary">Realizar</button>
                    </div>
      </form>
    </div>
  </div>
</div>
