<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="./bootstrap/css/bootstrap.min.css"/>
    <link rel="stylesheet" href="./Estilos/diez.css" type="text/css"/>
</head>
<body>
    <?
    include("./baseDatos/CreacionBD.php");
    ?>
    <div class="container-fluid">
        <div class="row mt-4 mb-4">
          <div class="col-7">
            <a href="index.php"><img src="./media/imagenes/logo.png"></a>
          </div>
          <div class="col text-center">
            <a href="https://educamosclm.castillalamancha.es/" target="_blank" title="Educamos">
              <img src="./media/imagenes/educajccm.png" alt="Educamos">
            </a><br>
            <a class="cabecera-link" href="https://educamosclm.castillalamancha.es/" target="_blank">Educamos</a>
          </div>
          <div class="col text-center">
            <a href="http://cifp1cuenca.ddns.net:81/Biblioteca" target="_blank" title="Biblioteca">
              <img src="./media/imagenes/libro.png" alt="Delphos">
            </a><br>
            <a class="cabecera-link" href="http://cifp1cuenca.ddns.net:81/Biblioteca"
              target="_blank">Biblioteca</a>
          </div>
          <div class="col text-center">
            <a href="https://cifpcuenca.es/el-centro/bolsa-empleo" target="_blank" title="Bolsa de empleo">
              <img src="./media/imagenes/bolsa-empleo.png" alt="Bolsa de empleo">
            </a><br>
            <a class="cabecera-link" href="https://cifpcuenca.es/el-centro/bolsa-empleo" target="_blank">Bolsa de Empleo</a>
          </div>
          <div class="col text-center">
            <a href="http://pop.jccm.es/acredita/" target="_blank" title="Acredita">
              <img src="./media/imagenes/acreditaCLM.png" alt="Acredita">
            </a><br>
            <a class="cabecera-link" href="http://pop.jccm.es/acredita/" target="_blank">Acredita</a>
          </div>
        </div>
      </div>
      
      <nav class="navbar navbar-expand-lg bg-primary">
        <div class="container-fluid">
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse justify-content-center">
            <ul class="nav">
              <li class="nav-item">
                <a class="nav-link" aria-current="page" href="index.php">LOGIN</a>
              </li>
            </ul>
          </div>
        </div>
      </nav>

      <form action="index.php" method="post" id="Flog">
        <div class="mb-3 text-center">
            <label for="us" class="form-label">Usuario</label>
            <input type="text" name="usua" class="form-control" id="us" aria-describedby="txtmail">
        </div>
        <div class="mb-3 text-center">
            <label for="contraseña" class="form-label">Password</label>
            <input type="password" name="cont" class="form-control" id="contraseña">
        </div>
        <input type="submit" name="btnusua" value="Login" class="btn btn-primary ingb">
        <input type="reset" class="btn btn-primary ingb" value="limpiar">
    </form>

    
    <?
      if(isset($_POST["btnusua"])){
        include("./baseDatos/manipPHP.php");
        if(isset($_POST["usua"])&& isset($_POST["cont"]))
        {
          $nom = $_POST["usua"];
          $cont = $_POST["cont"];

          RevisarIngreso($nom, $cont);
        }
      }
    ?>
 
    <script src="./bootstrap/popper.min.js"></script>
    <script src="./bootstrap/js/bootstrap.min.js"></script>
  </body>
</html>


