<?
include("credenciales.php");

$conexion = new mysqli($host, $usuario, $psw) or die ("No se pudo conectar con la base de datos");


$conexion -> query("CREATE DATABASE IF NOT EXISTS EstadisticasHernandezJF");

       
$conexion -> select_db("EstadisticasHernandezJF");

$conexion -> query(TablaCompleta());
$conexion -> multi_query("CREATE TABLE IF NOT EXISTS preguntas(
    id VARCHAR(10) NOT NULL,
    contenido VARCHAR(200),
    PRIMARY KEY (id));

CREATE TABLE IF NOT EXISTS usuarios(
    nombre VARCHAR(30) NOT NULL,
    contraseña VARCHAR(220) NOT NULL,
    tipo VARCHAR(30),
    PRIMARY KEY (nombre));
    
/*SYSDATE() Para guardar los datos o */
CREATE TABLE IF NOT EXISTS formularios(
    id INT AUTO_INCREMENT PRIMARY KEY,
    familia VARCHAR(200),
    grado VARCHAR(50),
    ciclo VARCHAR(200),
    curso VARCHAR(250),
    direccion VARCHAR(250)
);");


//echo $conexion -> error; Para verificar errores
mysqli_close($conexion);

$conexion = new mysqli($host, $usuario, $psw, "EstadisticasHernandezJF") or die ("No se pudo conectar con la base de datos");

$conexion -> query("INSERT INTO usuarios (nombre, contraseña, tipo) VALUES('usuario1', '$pswAdmin', 'general');");
$conexion -> query("INSERT INTO usuarios (nombre, contraseña, tipo) VALUES('admin', '$pswAdmin', 'administrador');");

mysqli_close($conexion);


$conexion = new mysqli($host, $usuario, $psw, "EstadisticasHernandezJF") or die ("No se pudo conectar con la base de datos");

$conexion -> query("INSERT INTO usuarios (nombre, contraseña, tipo) VALUES('usuario1', '$pswAdmin', 'general');");

mysqli_close($conexion);


include("suidaPreg.php");


function TablaCompleta(){
    $consulta = "CREATE TABLE IF NOT EXISTS completa(
        id INT AUTO_INCREMENT PRIMARY KEY, 
        horaInicio DATE,
        horaFinal DATE,
        correo VARCHAR(150) DEFAULT 'anonimo',
        nombre VARCHAR(30) DEFAULT 'anonimo', 
        familia VARCHAR(50),
        grado VARCHAR(100),
        ciclo VARCHAR(100),
        curso VARCHAR(150),
        modulo VARCHAR(150)";

    for($i=1; $i<38; $i++){
        
        $consulta .= ", p".$i." VARCHAR(250)";
    }

    $consulta .= ");";

    return $consulta;
}





