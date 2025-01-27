<?
include("credenciales.php");

$conexion = new mysqli($host, $usuario, $psw, "EstadisticasHernandezJF");
if ($conexion->connect_errno) {
    echo "Fallo al conectar a MySQL: " . $conexion->connect_error;
    exit();
}

$conteo = mysqli_query($conexion,"SELECT COUNT(*) AS total FROM preguntas");

if($conteo === false){
    echo "No se realizo la consulta ".$conexion;
}else{

//Resultado del conteo, para obtener el dato obtenido asociandolo en un array con los datos en las keys guardadas  
$resultado = $conteo->fetch_assoc();
$cant = $resultado["total"];

if($cant == 0)
{
$csv = "https://docs.google.com/spreadsheets/d/e/2PACX-1vRqf3fp8dLgbd9eIFbqpzS8LXk-8y-RNtarfcKBU9uVnML2MwRSGVNKDlIvjN0ym3kkBkiFJz3SRap_/pub?output=csv";

if ($handler = fopen($csv, 'r')) {
    $datos = [];
    while (($linea = fgetcsv($handler)) !== false) {
        $datos[] = $linea;
    }
    fclose($handler);

    $id = 1;
    foreach ($datos[0] as $contenido) {
        // Se busca la primera fila para obtener las preguntas
        if ($id >= 2 && $id <= 38) {
            $accion = $conexion->prepare("INSERT INTO preguntas (id, contenido) VALUES (?, ?)");
            $num = "p".$id;
            $accion->bind_param("ss", $num, $contenido);
            if (!$accion->execute()) {
                echo "Error en el ingreso de las preguntas: " . $accion->error;
            }
            $accion->close();
        }
        $id++;
    }
} else {
    echo "Error al abrir el archivo CSV";
}

$conexion->close();
}

}