<!-- Table for displaying owner receipts -->
<div class="table-responsive">
    <table id="ownerReceiptsTable" class="table table-hover">
    <thead>
        <tr>
            <th>Folio</th>
            <th>Tipo de documento</th>
            <th>Fecha</th>
            <th>Documento</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody id="ownerReceiptsTableBody">
        <?php
        // For every owner receipt, we will create a row in the table
        foreach( $ownerReceipts as $receipt ):
            $folio = $receipt['FOLIO'];
            $documentType = $receipt['DOCUMENTTYPE'];   
            $paymentDate = $receipt['PAYMENTDATE'];
            $document = $receipt['DOCUMENT'];
            echo "  <td>$folio</td>
                    <td>$documentType</td>
                    <td>$paymentDate</td>
                    <td>
                        <button class='btn btn-success btn-sm btnReceiptExcel' data-receiptid='$folio' >
                            <i class='fas fa-file-excel'></i> Descargar
                        </button>
                    </td>
                    <td>
                        <button class='btn btn-primary btn-sm'>
                            <i class='fas fa-pencil'></i> Editar
                        </button>
                    </td>";
        endforeach;
        ?>
    </tbody>
</table>
</div>
