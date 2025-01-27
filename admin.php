<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adminstrar</title>
    <link rel="stylesheet" href="./bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="./Estilos/diez.css" type="text/css">
    <script type="text/javascript" src="./jss.js"></script>
</head>

<body>

    <?
    session_start();
    if ($_SESSION["tipo"] != "admin") {
        if ($_SESSION["tipo"] == "gen") {
            header("Location: ./general.php");
        } else {
            header("Location: ./index.php");
        }
    }

    if (isset($_GET["btnSesion"])) {
        header("Location: index.php");
        session_unset();
    }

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
                <a class="cabecera-link" href="https://cifpcuenca.es/el-centro/bolsa-empleo" target="_blank">Bolsa de
                    Empleo</a>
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
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-center">
                <ul class="nav ">
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="general.php">CONSULTAR</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin.php">ADMINISTRACIÓN</a>
                    </li>
                </ul>
                <form action="" method="get">
                    <input name="btnSesion" type="submit" class="btn btn-primary nav-item"
                    id="sesionC" value="Cerrar Sesion">
                </form>
            </div>
        </div>
    </nav>
    <? if ((!isset($_GET["btnUS"])) && (!isset($_GET["btnCSV"]))) { ?>
        <div class="container botones" id="btnsC">
            <form action="admin.php?btnUS=Usuarios" method="get">
                <div class="row">
                <input type="submit" id="btnAdminUS" name="btnUS" class="btn btn-primary col" value="Usuarios">
                <input type="submit" id="btnAdminCSV" name="btnCSVCrear" class="btn btn-primary col" value="Crear CSV">
                </div>
                <input type="submit" id="btnAdminCSV2" name="btnCSVSubir" class="btn btn-primary" value="Subir CSV">
            </form>
        </div>
    <? } ?>

    <? if (isset($_GET["btnUS"])) { ?>
        <div id="camUs">
            <h2 id="titUS">Usuarios del sistema</h2>
            <a href="admin.php" id="linkVolver" class="btn btn-primary">Volver</a>
            <button type="button" class="btn btn-primary" id="btnCrearUS" data-bs-toggle="modal" data-bs-target="#CrearUS">
                Crear usuario
            </button>
            <div id="LisUsua">
                <table class="table table-hover table-striped-columns align-middle">
                    <thead>
                        <tr>
                            <th scope="col">Nombre</th>
                            <th scope="col">Tipo</th>
                            <th scope="col">Editar</th>
                            <th scope="col">Eliminar</th>
                        </tr>
                    </thead>
                    <?
                    include("./baseDatos/credenciales.php");

                    $conexion = new mysqli($host, $usuario, $psw, "EstadisticasHernandezJF") or die("No se pudo conectar con la base de datos");
                    $accion = mysqli_query($conexion, "SELECT * FROM usuarios");

                    while ($datos = mysqli_fetch_assoc($accion)) {
                        ?>
                        <tr>
                            <form action="admin.php?btnUS=Usuarios" method="get">
                                <input type="hidden" name="nomUs" value=<?= $datos["nombre"] ?>>
                                <td>
                                    <?= $datos["nombre"] ?>
                                </td>
                                <td>
                                    <?= $datos["tipo"] ?>
                                </td>
                                <?
                                if ($datos["tipo"] == "general") {
                                    ?>
                                    <td>
                                        <select name="tipoCambiar" class="qEd form-select w-50 m-1">
                                            <option value="nombre">nombre</option>
                                            <option value="contraseña">contraseña</option>
                                        </select>
                                        <input type="text" class="form-control w-50 m-1" style="display:inline" name="cambio"
                                            id="Cedit" placeholder="Ingresar dato de cambio">
                                        <input type="submit" name="EditUS" class="btnE btn btn-primary" value="Editar">
                                    </td>
                                <? } else { ?>
                                    <td></td>
                                <? } ?>
                                <td>
                                    <input type="submit" name="borrUS" class="btnE btn btn-primary" value="Borrar">
                                </td>
                            </form>
                        </tr>
                    <?
                    } ?>
                </table>
            </div>
        </div>

        

    <?
    }

    if (isset($_GET["borrUS"])) {
        include("./baseDatos/manipPHP.php");
        BorrarUsuario($_GET["nomUs"]);
        ?>
        <meta http-equiv="refresh" content="0;url=admin.php?btnUS=Usuarios">
        <?
        
    }

    if (isset($_GET["EditUS"])) {
        include("./baseDatos/manipPHP.php");
        $t = $_GET["tipoCambiar"];
        $v = $_GET["cambio"];
        if ($v != " ") {
            EditarUsuario($t, $v, $_GET["nomUs"]);
            ?>
            <meta http-equiv="refresh" content="0;url=admin.php?btnUS=Usuarios">
            <?
        }
    }
    ?>


    <? if (isset($_GET["btnCSVCrear"]) || isset($_GET["btnCSVSubir"]))   { ?>
        <div id="csv" class="manejoCSV container">
           
           <?if(isset($_GET["btnCSVCrear"])){
               ?> <h1>Crear CSV</h1> <?
            }else{
                ?> <h1>Subir CSV</h1> <?
            }
            ?>
            
            <form action="admin.php" method="get" id="UsGene">
                <select class="form-select" style="margin:25px;" name="FamProf" id="fam">
                    <option value="Familia" selected disabled>Familia profesional</option>
                    <option value="INFORMÁTICA Y COMUNICACIONES">Informatica y Comunicaciones</option>
                    <option value="AGRARIA">Agraria</option>
                    <option value="IMAGEN Y SONIDO">Imagen y Sonido</option>
                    <option value="HOSTELERÍA Y TURISMO">Hosteleria y Turismo</option>
                    <option value="ELECTRICIDAD Y ELECTRÓNICA">Electricidad</option>
                    <option value="INSTALACIONES Y MANTENIMIENTO">Instalaciones y mantenimiento</option>
                </select>

                <select class="form-select" style="margin:25px;" name="TipoGrado" id="grad">
                    <option value="" selected disabled>Grado</option>
                    <option value="CFGS">Grado superior</option>
                    <option value="CFGM">Grado medio</option>
                    <option value="CFGB">Grado basico</option>
                    <option value="CE">Especialización o Grado basico</option>
                </select>

                <select class="form-select fver" style="margin:25px;" id="selecCiclo" name="selCic">
                    <option value="" selected disabled>Ciclo</option>
                </select>
            </form>

            <form action="admin.php" enctype="multipart/form-data" method="post" id="PedirEst">
                <input type="hidden" name="famSub" id="famSubido">
                <input type="hidden" name="gradSub" id="gradSubido">
                <input type="hidden" name="cicSub" id="cicloSubido">
                <?if(isset($_GET["btnCSVCrear"]))
                {?>
                <input type="submit" id="envInfo" name="CrearCsv" class="btn btnAdm  btn-primary" style="margin:25px;" value="Crear CSV">
                <?}else{?>
                <input type="file" name="CSVscript" class="form-control" id="ficheroSub">
                <input type="submit" id="envInfo" name="GuarCsv" class="btn btnAdm  btn-primary" style="margin:25px;" value="Guardar CSV">
                <?}?>
            </form>

        </div>
    <? }

    ?>

    <!-- Modal crear usuario-->
    <div class="modal fade" id="CrearUS" tabindex="-1" aria-labelledby="CrearUSLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="CrearUSLabel">Modal title</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="admin.php" method="get">

                        <input type="text" name="nomCrear" class="crearUs form-control" placeholder="Nombre de usuario">
                        <input type="text" name="contCrear" class="crearUs form-control"
                            placeholder="Contraseña de usuario">
                        <input type="text" name="contCrear2" class="crearUs form-control"
                            placeholder="Repetir Contraseña">

                        <select name="tipoCrear" class="crearUs form-select">
                            <option value="administrador">administrador</option>
                            <option value="general">general</option>
                        </select>

                        <input type="submit" name="CrearUsuario" class="btn btn-primary crearUSbtn" value="Crear">
                        <input type="reset" class="btn btn-primary crearUSbtn" value="Limpiar">
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <?
    if (isset($_GET["CrearUsuario"])) {
        include("./baseDatos/manipPHP.php");
        $nom = $_GET["nomCrear"];
        $cont1 = $_GET["contCrear"];
        $cont2 = $_GET["contCrear2"];
        $tipo = $_GET["tipoCrear"];

        if ($cont1 == $cont2) {
            CrearUsuario($nom, $cont1, $tipo);
        } else {
            ?>
            <h3>No se creo error en las contraseñas</h3>
        <?
        }
    }

    if (isset($_POST["GuarCsv"])) {

        if (isset($_FILES["CSVscript"]) && $_FILES['CSVscript']['error'] === UPLOAD_ERR_OK) {
            include("./baseDatos/InsertarDatos.php");
            $url = $_FILES["CSVscript"];
            $fam = $_POST["famSub"];
            $grad = $_POST["gradSub"];
            $cic = $_POST["cicSub"];
            
            InsertarCsv($url,$fam,$grad,$cic);


        } else {
            echo "no se hizo la subida";
        }

    }

    if(isset($_POST["CrearCsv"])){
        if ((!isset($_POST["famSub"])) || ($_POST["famSub"] == "")) {
            $fami = "n";
          } else {
            $fami = $_POST["famSub"];
      
          }
      
          if ((!isset($_POST["cicSub"])) || ($_POST["cicSub"] == "")) {
            $cicl = "n";
          } else {
            $cicl = $_POST["cicSub"];
          }
      
          if ((!isset($_POST["gradSub"])) || ($_POST["gradSub"] == "")) {
            $grad = "n";
          } else {
            $grad = $_POST["gradSub"];
          }

          include("./SalidaInfo/crearCSV.php");
          crear($fami,$grad,$cicl);
    }
    ?>

    <script src="./bootstrap/popper.min.js"></script>
    <script src="./bootstrap/js/bootstrap.min.js"></script>
</body>

</html>