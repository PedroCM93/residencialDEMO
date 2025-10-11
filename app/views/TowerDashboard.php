<!DOCTYPE html>
<html lang="es-MX">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="../public/assets/img/CVR_BALL_Trannp.ico" type="image/x-icon">
    <link rel="stylesheet" href="../public/assets/css/styles<?= $towerNumber ?>.css">
    <link href='../public/assets/css/boxicons-master/css/boxicons.min.css' rel='stylesheet'>
    <title>CVR - T<?= $towerNumber ?></title>
    </head>
    <body>
        <div class="main-con">
        <?php
        include_once( __DIR__ . "/../views/partials/header.php" );
        ?>           
      <main class="costa-main">
        <div class="costa-con">
          <div class="costa-box">
            <div class="box">
              <h3 class="costa-title">CONFIGURACIÓN</h3>
              <i class='bx bx-cog bx-lg' style='color:#3c3c3c' ></i>
              <a href="#" class="box-link">ENTRAR</a>
            </div>
            <div class="box">
              <h3 class="costa-title">TABLERO GENERAL</h3>
              <i class='bx bx-grid-alt bx-lg' style='color:#3c3c3c' ></i>
              <a href="?controller=transaction&method=index&tower=<?= $towerNumber ?>" class="box-link">ENTRAR</a>
            </div>
            <div class="box">
              <h3 class="costa-title">USUARIOS</h3>
              <i class='bx bx-user bx-lg' style='color:#3c3c3c'></i>
              <a href="#" class="box-link">ENTRAR</a>
            </div>
            <div class="box">
              <h3 class="costa-title">CONDOMINIO</h3>
              <i class='bx bx-buildings bx-lg' style='color:#3c3c3c'></i>
              <a href="#" class="box-link">ENTRAR</a>
            </div>            
            <div class="box">
              <h3 class="costa-title">EMPLEADOS</h3>
              <i class='bx bx-male-female bx-lg' style='color:#3c3c3c'></i>
              <a href="#" class="box-link">ENTRAR</a>
            </div>
            <div class="box">
              <h3 class="costa-title">CATÁLOGOS T<?= $towerNumber ?></h3>
              <i class='bx bx-file bx-lg' style='color:#3c3c3c'></i>
              <a href="#" class="box-link">ENTRAR</a>
            </div>
            <div class="box">
              <h3 class="costa-title">CAMBIAR DE TORRE</h3>
              <i class='bx bx-refresh bx-lg' style='color:#3c3c3c'></i>
              <a href="?method=index" class="box-link">ENTRAR</a>
            </div>
            <div class="box">
              <h3 class="costa-title">VOLVER A LOGIN</h3>
              <i class='bx bx-exit bx-lg' style='color:#3c3c3c'></i>
              <a href="?method=logOut" class="box-link">SALIR</a>
            </div>
          </div>
        </div>
      </main>
      <footer class="costa-footer">
        <div class="footer-con">
          <div class="footer-box">
            <h3 class="costa-title">CONDOMINIO COSTA VICTORIA</h3>
            <p class="costa-dir">Av. Costera Miguel Alemán 3347, Colonia Icacos-Base Naval, Acapulco, Gro.
            C.P. 39860 
            <p class="costa-tel">Tel. 7444698966</p>            
            <p class="costa-email"><a href="mailto:sistemas@costavicresort.com" class="costa-link"> sistemas@costavicresort.com</a></p>
          </div>
        </div>
      </footer>    
    </div>    
  </body>
</html>