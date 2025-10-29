<!DOCTYPE html>
<html lang="es-MX">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="../public/assets/img/CVR_BALL_Trannp.ico" type="image/x-icon">
    <link rel="stylesheet" href="../public/assets/css/styles<?= $towerNumber ?>.css">
    <link rel="stylesheet" href="../public/assets/css/newTransaction.css">
    <link href='../public/assets/css/boxicons-master/css/boxicons.min.css' rel='stylesheet'>
    <!-- Bootstrap 5 stuff -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Datatables stuff-->
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <!-- jQuery (required by DataTables) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <!-- AutoNumeric JS for the currency inputs ( $ format ) -->
    <script src="https://cdn.jsdelivr.net/npm/autonumeric@4.10.5/dist/autoNumeric.min.js"></script>
    <!-- Moment.js for date handling -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>
    <!-- Font awesome icons (v5) -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css">
    <!-- Font awesome icons (v6) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap" rel="stylesheet">
    <!-- Custon css -->
     <link rel="stylesheet" href="../public/assets/css/newMaintenance.css">
    <!-- CUSTOM JS -->
    <script src="../public/assets/js/partnersReceipts.js"></script>
    <script src="../public/assets/js/newMaintenance.js"></script>
    <script src="../public/assets/js/newPayment.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    


    <title>CVR - T<?= $towerNumber ?></title>
</head>
    <body>
        <div class="main-con">
            <?php
            include_once( __DIR__ . "/../partials/header.php" );
            ?>
            <main class="costa-main">
                <?php
                    include_once("modals/partnersReceiptsModal.php");
                    //include_once("modals/newTransactionModal.php");
                    include_once("modals/newMaintenanceModal.php");
                    include_once("modals/newPaymentModal.php");
                    include_once("modals/editReceiptModal.php");
                ?>
                <h3 class="text-center">PROPIETARIOS TORRE <?= $towerNumber ?></h3>

                <div class="text-left mb-3">
                    <!--<button class="btn btn-success text-white"  data-bs-toggle="modal" data-bs-target="#newTransactionModal">  
                        <i class="fas fa-plus"></i> Realizar movimiento
                    </button>-->
                    <button class="btn btn-warning"  data-bs-toggle="modal" data-bs-target="#newMaintanceQuotaModal">  
                        <i class="fas fa-cog"></i> Aplicar cuota de mantenimiento
                    </button>
                </div>
                <?php
                    $partnersNumber = count( $partners );
                    if( $partnersNumber > 0 ): 
                ?>
                <div class="table-responsive">
                    <table id="partnersReceiptsTable" class="table table-hover">
                        <thead class="table-primary">
                            <th class="text-center">Nombre del socio</th>
                            <th class="text-center">Detalle</th>
                        </thead>
                        <tbody>
                    <?php
                        foreach( $partners as $partner ):
                            $partnerId = $partner['OWNERID'];
                            $partnerName = $partner['OWNERNAME'];
                            $partnerCondominium = $partner['CONDOMINUMNUMBER'];
                            echo "<tr>
                                        <td>$partnerCondominium || $partnerName</td>
                                        <td class='text-center'>
                                            <button type='button' data-partnerid='$partnerId' class='btn btn-default btn-sm' data-bs-toggle='modal' data-bs-target='#partnerReceiptsModal'>
                                                <i class='far fa-eye'></i> Ver
                                            </button>
                                            <button type='button' data-partnerid='$partnerId' class='btn btn-success btn-sm newPaymentButton' data-bs-toggle='modal' data-bs-target='#newPaymentModal'>
                                                <i class='fas fa-dollar-sign' ></i> Abonar pago
                                            </button>
                                        </td>
                                    </tr>";
                        
                        endforeach;
                    ?>
                        </tbody>
                    </table>
                </div>             
                    <?php
                    else:
                        echo "<h2>No existen socios registrados aún.</h2>";
                    endif;
                    ?>
            </main>
            <footer class="costa-footer">
                <div class="footer-con">
                    <div class="footer-box">
                        <h3 class="costa-title">CONDOMINIO COSTA VICTORIA</h3>
                        <p class="costa-dir">Av. Costera Miguel Alemán 3347, Colonia Icacos-Base Naval, Acapulco, Gro.
                        C.P. 39860 
                        <p class="costa-tel">Tel. 7444698966 | sistemas@costavicresort.com</p>                        
                    </div>
                </div>
            </footer>    
        </div>    
    </body>
</html>