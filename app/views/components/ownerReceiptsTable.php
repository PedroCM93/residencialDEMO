<!-- Table for displaying owner receipts -->
<div class="table-responsive">
    <table id="ownerReceiptsTable" class="table table-hover">
    <thead>
        <tr>
            <th>Folio</th>
            <th>Tipo</th>
            <th>Monto</th>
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
            echo "  
                    <tr>
                        <td>$folio</td>
                        <td>$documentType</td>
                        <td>$" . number_format( $receipt['AMOUNT'], 2 ) . "</td>
                        <td>$paymentDate</td>
                        <td>
                            <button class='btn btn-success btn-sm btnReceiptExcel' data-receiptid='$folio' >
                                <i class='fas fa-file-excel'></i> Descargar
                            </button>


                            <button class='btn btn-success btn-sm btnReceiptPdf' data-receiptid='$folio' >
                                <i class='fas fa-file-pdf'></i> Descargar
                            </button>
                        </td>
                        <td>
                            <button class='btn btn-info btn-sm text-white editReceipt' data-receiptid='$folio'>
                                <i class='fa-solid fa-pencil'></i> Editar
                            </button>
                            <button class='btn btn-danger btn-sm deleteReceipt' data-receiptid='$folio'>
                                <i class='fa-solid fa-eraser'></i> Eliminar
                            </button>
                        </td>
                    </tr>";
        endforeach;
        ?>
    </tbody>
</table>
</div>
