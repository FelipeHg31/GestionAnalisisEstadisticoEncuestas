<?
error_reporting(0);
function crear($familia, $grado, $ciclo)
{
    
    include("./baseDatos/credenciales.php");
    $conexion = new mysqli($host, $usuario, $psw, "EstadisticasHernandezJF") or die ("No se pudo conectar");
    
    if($ciclo != "n")
    {
        $cic = explode("-",$ciclo);
          $nom = $cic[0];
        $accion = mysqli_query($conexion,"SELECT * FROM completa WHERE ciclo='".$cic[0]."'");
    }elseif($grado!="n"){
        $nom = $grado;
        $accion = mysqli_query($conexion,"SELECT * FROM completa WHERE '$grado'");
    }elseif($familia!="n"){
        $nom = $familia;
        $accion = mysqli_query($conexion,"SELECT * FROM completa WHERE familia = '$familia'");
    }

    $url = "./media/FicherosDatos/$nom.csv";
    

    $fichero = fopen($url, "w");

    while($datos = mysqli_fetch_array($accion))
    {
        fputcsv($fichero,$datos);
    }

    mysqli_close($conexion);
    fclose($fichero);

    ?>
    <meta http-equiv="refresh" content="0;url=./SalidaInfo/descCSV.php/?url=<?=$nom?>.csv">
    <?
}
