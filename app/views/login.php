<!DOCTYPE html>
<html lang="es-MX">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../public/assets/css/styles.css">
  <link rel="stylesheet" href="../public/assets/css/loginForm.css">
  <link rel="stylesheet" href="../public/assets/css/bootstrap.min.css">
  <title>DEMO RESIDENCIAL</title>
</head>
  <body>    
      <header class="topbar">
        <div class="container">
          <div class="nav">
            <div class="logo-wrapper">
              <img src="../public/assets/img/LOGODEMOTRANSPARENTE.png" alt="" width="85" height="85" class="logo">
            </div>            
            <div class="client">
              <p class="clientname">DEMO RESIDENCIAL</p>
            </div>
          </div>
        </div>
      </header>
      <main class="costa-main">
        <div class="costa-con">
            <?php if( isset( $_GET['errorMessage'] ) ): ?>
                <div class="alert alert-danger" role="alert" style="opacity: 0.8;">
                <h3 class="text-center"><?= $_GET['errorMessage']; ?></h3>
            <?php endif;?>
            </div>
          <div class="costa-box">
            <div class="login-card animated-fadein" >
              <h2 class="login-title">Inicio de Sesión</h2>
              <form method="POST" action="?controller=app&method=login" class="login-form">
                <input type="text" name="userName" placeholder="Usuario" required>
                <input type="password" name="password" placeholder="Contraseña" required>
                <button type="submit">Ingresar</button>
              </form>
            </div> 
          </div>
        </div>
      </main>
      <footer class="costa-footer">
        <div class="footer-con">
          <div class="footer-box">
            <h3 class="costa-title">DEMO RESIDENCIAL</h3>
            <p class="costa-dir">Dirección Ficticia Demo 
            <p class="costa-tel">Tel. 123456789 | pedrocm93@outlook.com</p>           
          </div>
        </div>
      </footer>    
    <!-- <script src="../public/assets/js/three.min.js"></script>
    <script src="../public/assets/js/vanta.clouds.min.js"></script>
    <script>
      VANTA.CLOUDS({
        el: ".costa-main",
        mouseControls: true,
        touchControls: true,
        gyroControls: false,
        minHeight: 100.00,
        minWidth: 100.00,
        speed: 0.65
      })
    </script> -->
  </body>
</html>