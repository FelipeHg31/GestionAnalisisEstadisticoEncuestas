<?
error_reporting(0);
require("../fpdf");
include("../baseDatos/credenciales.php");

class PDF extends FPDF {
    // Función para insertar imágenes
    function InsertarImagen($archivo, $x, $y, $w, $h) {
        $this->Image($archivo, $x, $y, $w, $h);
    }
}

$conexion = new mysqli($host, $usuario, $psw, "EstadisticasHernandezJF") or die ("No se pudo conectar con la base de datos");
//Busqueda de los datos
$consulta = mysqli_query($conexion, "SELECT familia, grado, curso, p37 FROM completa");

 //Cantidad de veces que se encuentran en la tabla las familias
 $cantAgra = 0;
 $cantInfo = 0;
 $cantElec = 0;
 $cantHost = 0;
 $cantImgSon = 0;
 $cantInsMan = 0;

 //Totales de la sumatoria de los datos de las familias
 $TotAgra = 0;
 $TotInfo = 0;
 $TotElec = 0;
 $TotHost = 0;
 $TotImgSon = 0;
 $TotInsMan = 0;

 //Medias de las familias
 $MedAgra = 0;
 $MedInfo = 0;
 $MedElec = 0;
 $MedHost = 0;
 $MedmgSon = 0;
 $MedInsMan = 0;

  //Cantidad de veces que se encuentran en la tabla los grados
  $cantSup = 0;
  $cantMedio = 0;
  $cantBasico = 0;
  $cantEspec = 0;

  //Totales de la sumatoria de los datos de los grados
  $TotSup = 0;
  $TotMedio = 0;
  $TotBasico = 0;
  $TotEspec = 0;

  //Medias de los grados
  $MedSup = 0;
  $MedMedio = 0;
  $MedBasico = 0;
  $MedEpec = 0;

  //Cantidad de veces que se encuentran en la tabla los cursos
  $cantUno= 0;
  $cantDos = 0;

  //Totales de la sumatoria de los datos de los cursos
  $TotUno = 0;
  $TotDos = 0;

  //Medias de los cursos
  $MedUno = 0;
  $MedDos = 0;

  //Totales
  $puntuaTotal = 0;

while($datos = mysqli_fetch_array($consulta)){
    
    switch($datos[0])
    {
        case "INFORMATICA Y COMUNICACIONES":
            $cantInfo++;
            $TotInfo = $TotInfo + $datos[3];
            $puntuaTotal = $puntuaTotal + $datos[3];
            
        break;

        case "AGRARIA":
            $cantAgra++;
            $TotAgra = $TotAgra + $datos[3];
            $puntuaTotal = $puntuaTotal + $datos[3];
        break;

        case "IMAGEN Y SONIDO":
            $cantImgSon++;
            $TotImgSon = $TotImgSon + $datos[3];
            $puntuaTotal = $puntuaTotal + $datos[3];
        break;

        case "HOSTELERÍA Y TURISMO":
            $cantHost++;
            $TotHost = $TotHost + $datos[3];
            $puntuaTotal = $puntuaTotal + $datos[3];
        break;

        case "HOSTELERIA Y TURISMO":
            $cantHost++;
            $TotHost = $TotHost + $datos[3];
            $puntuaTotal = $puntuaTotal + $datos[3];
        break;
    
        case "ELECTRICIDAD Y ELECTRÓNICA":
            $cantElec++;
            $TotElec = $TotElec + $datos[3];
            $puntuaTotal = $puntuaTotal + $datos[3];
        break;

        case "ELECTRICIDAD Y ELECTRONICA":
            $cantElec++;
            $TotElec = $TotElec + $datos[3];
            $puntuaTotal = $puntuaTotal + $datos[3];
        break;

        case "INSTALACIONES Y MANTENIMIENTO":
            $cantInsMan++;
            $TotInsMan = $TotInsMan + $datos[3];
            $puntuaTotal = $puntuaTotal + $datos[3];
        break; 
    }

    switch($datos[1])
    {
        case "CFGS":
            $cantSup++;
            $TotSup = $TotSup + $datos[3];
        break;

        case "CFGM":
            $cantMedio++;
            $TotMedio = $TotMedio + $datos[3];
        break;

        case "CFGB":
            $cantBasico++;
            $TotBasico = $TotBasico + $datos[3];
        break;
    
        case "CE":
            $cantEspec++;
            $TotEspec = $TotSup + $datos[3];
        break;

    }

    switch($datos[2])
    {
        case "1":
            $cantUno++;
            $TotUno = $TotUno + $datos[3];
        break;

        case "2":
            $cantDos++;
            $TotDos = $TotDos + $datos[3];
        break;

    }

}

if($cantAgra==0)
{
    $cantAgra = 1;
}
if($cantInfo==0)
{
    $cantInfo = 1;
}
if($cantElec==0)
{
    $cantElec = 1;
}
if($cantHost==0)
{
    $cantHost = 1;
}
if($cantImgSon==0)
{
    $cantImgSon = 1;
}
if($cantInsMan==0)
{
    $cantInsMan = 1;
}
if($cantSup==0)
{
    $cantSup = 1;
}
if($cantMedio==0)
{
    $cantMedio = 1;
}
if($cantBasico==0)
{
    $cantBasico = 1;
}
if($cantEspec==0)
{
    $cantEspec = 1;
}
if($cantUno==0)
{
    $cantUno = 1;
}
if($cantDos==0)
{
    $cantDos = 1;
}


$MedAgra = number_format($TotAgra/$cantAgra,2);
$MedInfo = number_format($TotInfo/$cantInfo,2);
$MedElec = number_format($TotElec/$cantElec,2);
$MedHost = number_format($TotHost/$cantHost,2);
$MedImgSon = number_format($TotImgSon/$cantImgSon,2);
$MedInsMan = number_format($TotInsMan/$cantInsMan,2);

$MediaSup = number_format($TotSup/$cantSup,2);
$MediaMed = number_format($TotMedio/$cantMedio,2);
$MediaBasico = number_format($TotBasico/$cantBasico,2);
$MediaEsp = number_format($TotEspec/$cantEspec);
 
$MediaUno = number_format($TotUno/$cantUno,2);
$MediaDos = number_format($TotDos/$cantDos,2);

$cantTotal = $cantAgra + $cantInfo + $cantElec + $cantHost + $cantImgSon + $cantImgSon;

$mediaTotal = number_format($puntuaTotal/$cantTotal,2);

$imgTab = imagecreate(600,600);

imagecolorallocate($imgTab, 250, 250, 250);
$negro = imagecolorallocate($imgTab, 0, 0, 0);
$naranja = imagecolorallocate($imgTab, 243, 156, 18);
$marron = imagecolorallocate($imgTab, 211, 84, 0);
$verde = imagecolorallocate($imgTab, 39, 174, 96);
$azul = imagecolorallocate($imgTab, 84, 153, 199);
$gris = imagecolorallocate($imgTab, 93, 109, 126);
$rojo = imagecolorallocate($imgTab, 250, 0, 0);

//margenes
//bordes
imageline($imgTab, 50, 400, 50, 100, $negro);
imageline($imgTab, 550, 400, 550, 50, $negro);
imageline($imgTab, 50, 100, 550, 100, $negro);
imageline($imgTab, 50, 400, 550, 400, $negro);
imageline($imgTab, 100, 75, 550, 75, $negro);
imageline($imgTab, 100, 75, 550, 75, $negro);
imageline($imgTab, 100, 400, 100, 75, $negro);
imageline($imgTab, 100, 125, 550, 125, $negro);
imageline($imgTab, 100, 150, 550, 150, $negro);
imageline($imgTab, 100, 175, 550, 175, $negro);
imageline($imgTab, 100, 200, 550, 200, $negro);
imageline($imgTab, 100, 225, 550, 225, $negro);
imageline($imgTab, 50, 250, 550, 250, $negro);
imageline($imgTab, 100, 275, 550, 275, $negro);
imageline($imgTab, 100, 300, 550, 300, $negro);
imageline($imgTab, 100, 325, 550, 325, $negro);
imageline($imgTab, 50, 350, 550, 350, $negro);
imageline($imgTab, 100, 375, 550, 375, $negro);
imageline($imgTab, 320, 50, 320, 400, $negro);
imageline($imgTab, 435, 50, 435, 400, $negro);
imageline($imgTab, 320, 50, 550, 50, $negro);

//Ingresamos las palabras
// Ingresamos las palabras
//Preguntar lo de las funtes
/*
imagettftext($imgTab, 18, 0, 120, 35, $negro, "Proyecto/media/fuentes/Super Magic.ttf", "Centro");
imagettftext($imgTab, 18, 0, 120, 190, $negro, "../media/fuentes/comic.ttf", "Total de encuesta");
imagettftext($imgTab, 18, 0, 120, 365, $negro, "../media/fuentes/comic.ttf", "Valoracion media");
*/

//Enunciados de arriba
imagestring($imgTab,5,102,75,"Centro",$negro);
imagestring($imgTab,5,322,50,"Total Datos",$negro);
imagestring($imgTab,5,436,50,"Val. Media",$negro);

//Enunciados del costado
imagestringup($imgTab,5,55,240,"Familias",$negro);
imagestringup($imgTab,5,70,240,"Profesionales",$negro);
imagestringup($imgTab,5,60,325,"Grados",$negro);
imagestring($imgTab,5,50,370,"Curso",$negro);

//Nombres de los resultados0
imagestring($imgTab,5,102,100,"AGRA",$negro);
imagestring($imgTab,5,102,125,"ELECT",$negro);
imagestring($imgTab,5,102,150,"HOST",$negro);
imagestring($imgTab,5,102,175,"IMSO",$negro);
imagestring($imgTab,5,102,200,"INC",$negro);
imagestring($imgTab,5,102,225,"IMA",$negro);
imagestring($imgTab,5,102,250,"CFGB",$negro);
imagestring($imgTab,5,102,275,"CFGM",$negro);
imagestring($imgTab,5,102,300,"CFGS",$negro);
imagestring($imgTab,5,102,325,"CE",$negro);
imagestring($imgTab,5,102,350,"Primeros cursos",$negro);
imagestring($imgTab,5,102,375,"Segundos cursos",$negro);

//Ingreso de datos
imagestring($imgTab,5,322,75,$cantTotal,$negro);
imagestring($imgTab,5,436,75,$mediaTotal,$negro);
//Cantidades
imagestring($imgTab,5,325,100,$cantAgra,$negro);
imagestring($imgTab,5,325,125,$cantElec,$negro);
imagestring($imgTab,5,325,150,$cantHost,$negro);
imagestring($imgTab,5,325,175,$cantImgSon,$negro);
imagestring($imgTab,5,325,200,$cantInfo,$negro);
imagestring($imgTab,5,325,225,$cantInsMan,$negro);
imagestring($imgTab,5,325,250,$cantBasico,$negro);
imagestring($imgTab,5,325,275,$cantMedio,$negro);
imagestring($imgTab,5,325,300,$cantSup,$negro);
imagestring($imgTab,5,325,325,$cantEspec,$negro);
imagestring($imgTab,5,325,350,$cantUno,$negro);
imagestring($imgTab,5,325,375,$cantDos,$negro);
//Medias
imagestring($imgTab,5,440,100,$MedAgra,$negro);
imagestring($imgTab,5,440,125,$MedElec,$negro);
imagestring($imgTab,5,440,150,$MedHost,$negro);
imagestring($imgTab,5,440,175,$MedImgSon,$negro);
imagestring($imgTab,5,440,200,$MedInfo,$negro);
imagestring($imgTab,5,440,225,$MedInsMan,$negro);
imagestring($imgTab,5,440,250,$MediaBasico,$negro);
imagestring($imgTab,5,440,275,$MediaMed,$negro);
imagestring($imgTab,5,440,300,$MediaSup,$negro);
imagestring($imgTab,5,440,325,$MedEpec,$negro);
imagestring($imgTab,5,440,350,$MediaUno,$negro);
imagestring($imgTab,5,440,375,$MediaDos,$negro);


imagejpeg($imgTab, "./../media/estadistica/tabGen.jpg");


//Graficos familias
//Establecemos el color de fondo(" y colores
$imgBFam = imagecreate(600, 600);

//Establecemos el color de fondo(" y colores
imagecolorallocate($imgBFam, 250, 250, 250);
$negro = imagecolorallocate($imgBFam, 0, 0, 0);
$naranja = imagecolorallocate($imgBFam, 243, 156, 18);
$marron = imagecolorallocate($imgBFam, 211, 84, 0);
$verde = imagecolorallocate($imgBFam, 39, 174, 96);
$azul = imagecolorallocate($imgBFam, 84, 153, 199);
$gris = imagecolorallocate($imgBFam, 93, 109, 126);
$rojo = imagecolorallocate($imgBFam, 250, 0, 0);

//Dibujamos los margenes y los nombres
imageline($imgBFam, 100, 10, 100, 400, $negro);
imageline($imgBFam, 100, 400, 550, 400, $negro);

imageline($imgBFam, 145, 400, 145, 405, $negro);
imageline($imgBFam, 205, 400, 205, 405, $negro);
imageline($imgBFam, 265, 400, 265, 405, $negro);
imageline($imgBFam, 325, 400, 325, 405, $negro);
imageline($imgBFam, 385, 400, 385, 405, $negro);
imageline($imgBFam, 445, 400, 445, 405, $negro);
imageline($imgBFam, 505, 400, 505, 405, $negro);

imagestring($imgBFam, 5, 230, 30, "POR FAMILIA PROFESIONAL", $negro);
imagestring($imgBFam, 5, 110, 410, "Centro", $negro);
imagestring($imgBFam, 5, 180, 410, "AGRA", $negro);
imagestring($imgBFam, 5, 250, 410, "ELECT", $negro);
imagestring($imgBFam, 5, 310, 410, "HOST", $negro);
imagestring($imgBFam, 5, 370, 410, "IMSO", $negro);
imagestring($imgBFam, 5, 430, 410, "INC", $negro);
imagestring($imgBFam, 5, 490, 410, "IMA", $negro);

imageline($imgBFam, 95, 100, 100, 100, $negro);
imageline($imgBFam, 95, 130, 100, 130, $negro);
imageline($imgBFam, 95, 160, 100, 160, $negro);
imageline($imgBFam, 95, 190, 100, 190, $negro);
imageline($imgBFam, 95, 220, 100, 220, $negro);
imageline($imgBFam, 95, 250, 100, 250, $negro);
imageline($imgBFam, 95, 280, 100, 280, $negro);
imageline($imgBFam, 95, 310, 100, 310, $negro);
imageline($imgBFam, 95, 340, 100, 340, $negro);
imageline($imgBFam, 95, 370, 100, 370, $negro);

$max = 400;

imagestring($imgBFam, 3, 40, 100, "5", $negro);
imagestring($imgBFam, 3, 40, 130, "4.5", $negro);
imagestring($imgBFam, 3, 40, 160, "4", $negro);
imagestring($imgBFam, 3, 40, 190, "3.5", $negro);
imagestring($imgBFam, 3, 40, 220, "3", $negro);
imagestring($imgBFam, 3, 40, 250, "2.5", $negro);
imagestring($imgBFam, 3, 40, 280, "2", $negro);
imagestring($imgBFam, 3, 40, 310, "1.5", $negro);
imagestring($imgBFam, 3, 40, 340, "1", $negro);
imagestring($imgBFam, 3, 40, 370, "0.5", $negro);


imagefilledrectangle($imgBFam, 130, 400, 160, $max - (($mediaTotal / 5) * $max), $azul);
imagefilledrectangle($imgBFam, 190, 400, 220, $max - (($MedAgra / 5) * $max), $naranja);
imagefilledrectangle($imgBFam, 250, 400, 280, $max - (($MedElec / 5) * $max), $marron);
imagefilledrectangle($imgBFam, 310, 400, 340, $max - (($MedHost / 5) * $max), $verde);
imagefilledrectangle($imgBFam, 370, 400, 400, $max - (($MedImgSon / 5) * $max), $negro);
imagefilledrectangle($imgBFam, 430, 400, 460, $max - (($MedInfo / 5) * $max), $gris);
imagefilledrectangle($imgBFam, 490, 400, 520, $max - (($MedInsMan / 5) * $max), $rojo);

imagestring($imgBFam, 5, 110, ($max - (($mediaTotal / 5) * $max))-20, "$mediaTotal", $negro);
imagestring($imgBFam, 5, 180, ($max - (($MedAgra / 5) * $max))-20, "$MedAgra ", $negro);
imagestring($imgBFam, 5, 250, ($max - (($MedElec / 5) * $max))-20, "$MedElec", $negro);
imagestring($imgBFam, 5, 310, ($max - (($MedHost / 5) * $max))-20, "$MedHost", $negro);
imagestring($imgBFam, 5, 370, ($max - (($MedImgSon / 5) * $max))-20, "$MedImgSon", $negro);
imagestring($imgBFam, 5, 430, ($max - (($MedInfo / 5) * $max))-20, "$MedInfo", $negro);
imagestring($imgBFam, 5, 490, ($max - (($MedInsMan / 5) * $max))-20, "$MedInsMan", $negro);

imagejpeg($imgBFam, "./../media/estadistica/generalFam.jpg");

//Barras de grupos
$imgBGrup = imagecreate(600, 600);

//Establecemos el color de fondo(" y colores
imagecolorallocate($imgBGrup, 250, 250, 250);
$negro = imagecolorallocate($imgBGrup, 0, 0, 0);
$naranja = imagecolorallocate($imgBGrup, 243, 156, 18);
$marron = imagecolorallocate($imgBGrup, 211, 84, 0);
$verde = imagecolorallocate($imgBGrup, 39, 174, 96);
$azul = imagecolorallocate($imgBGrup, 84, 153, 199);
$rojo = imagecolorallocate($imgBGrup, 250, 0, 0);

//Dibujamos los margenes y los nombres
imageline($imgBGrup, 100, 10, 100, 400, $negro);
imageline($imgBGrup, 100, 400, 550, 400, $negro);

imageline($imgBGrup, 180, 400, 180, 405, $negro);
imageline($imgBGrup, 260, 400, 260, 405, $negro);
imageline($imgBGrup, 340, 400, 340, 405, $negro);
imageline($imgBGrup, 420, 400, 420, 405, $negro);

imagestring($imgBGrup, 5, 230, 30, "POR NIVEL DE FORMACION", $negro);
imagestring($imgBGrup, 5, 160, 410, "CFGB", $negro);
imagestring($imgBGrup, 5, 240, 410, "CFGM", $negro);
imagestring($imgBGrup, 5, 320, 410, "CFGS", $negro);
imagestring($imgBGrup, 5, 410, 410, "CE", $negro);

imageline($imgBGrup, 95, 100, 100, 100, $negro);
imageline($imgBGrup, 95, 130, 100, 130, $negro);
imageline($imgBGrup, 95, 160, 100, 160, $negro);
imageline($imgBGrup, 95, 190, 100, 190, $negro);
imageline($imgBGrup, 95, 220, 100, 220, $negro);
imageline($imgBGrup, 95, 250, 100, 250, $negro);
imageline($imgBGrup, 95, 280, 100, 280, $negro);
imageline($imgBGrup, 95, 310, 100, 310, $negro);
imageline($imgBGrup, 95, 340, 100, 340, $negro);
imageline($imgBGrup, 95, 370, 100, 370, $negro);


imagestring($imgBGrup, 3, 40, 100, "5", $negro);
imagestring($imgBGrup, 3, 40, 130, "4.5", $negro);
imagestring($imgBGrup, 3, 40, 160, "4", $negro);
imagestring($imgBGrup, 3, 40, 190, "3.5", $negro);
imagestring($imgBGrup, 3, 40, 220, "3", $negro);
imagestring($imgBGrup, 3, 40, 250, "2.5", $negro);
imagestring($imgBGrup, 3, 40, 280, "2", $negro);
imagestring($imgBGrup, 3, 40, 310, "1.5", $negro);
imagestring($imgBGrup, 3, 40, 340, "1", $negro);
imagestring($imgBGrup, 3, 40, 370, "0.5", $negro);


imagefilledrectangle($imgBGrup, 160, 400, 200, $max - (($MediaBasico / 5) * $max), $azul);
imagefilledrectangle($imgBGrup, 240, 400, 280, $max - (($MediaMed / 5) * $max), $naranja);
imagefilledrectangle($imgBGrup, 320, 400, 360, $max - (($MediaSup / 5) * $max), $marron);
imagefilledrectangle($imgBGrup, 410, 400, 440, $max - (($MediaEsp / 5) * $max), $verde);

imagestring($imgBGrup, 5, 160, ($max - (($MediaBasico / 5) * $max))-20, "$MediaBasico", $negro);
imagestring($imgBGrup, 5, 240, ($max - (($MediaMed / 5) * $max))-20, "$MediaMed ", $negro);
imagestring($imgBGrup, 5, 320, ($max - (($MediaSup / 5) * $max))-20, "$MediaSup", $negro);
imagestring($imgBGrup, 5, 400, ($max - (($MediaEsp / 5) * $max))-20, "$MediaEsp", $negro);




imagejpeg($imgBGrup, "./../media/estadistica/generalGrad.jpg");

//Barras de cursos
$imgBCur = imagecreate(600, 600);

//Establecemos el color de fondo(" y colores
imagecolorallocate($imgBCur, 250, 250, 250);
$negro = imagecolorallocate($imgBCur, 0, 0, 0);
$naranja = imagecolorallocate($imgBCur, 243, 156, 18);
$marron = imagecolorallocate($imgBCur, 211, 84, 0);
$verde = imagecolorallocate($imgBCur, 39, 174, 96);
$azul = imagecolorallocate($imgBCur, 84, 153, 199);
$rojo = imagecolorallocate($imgBCur, 250, 0, 0);

//Dibujamos los margenes y los nombres
imageline($imgBCur, 100, 10, 100, 400, $negro);
imageline($imgBCur, 100, 400, 550, 400, $negro);

imageline($imgBCur, 200, 400, 200, 405, $negro);
imageline($imgBCur, 300, 400, 300, 405, $negro);
imageline($imgBCur, 400, 400, 400, 405, $negro);

imagestring($imgBCur, 5, 280, 30, "POR CURSOS", $negro);
imagestring($imgBCur, 5, 180, 410, "Centro", $negro);
imagestring($imgBCur, 5, 280, 410, "Primero", $negro);
imagestring($imgBCur, 5, 380, 410, "Segundo", $negro);

imageline($imgBCur, 95, 100, 100, 100, $negro);
imageline($imgBCur, 95, 130, 100, 130, $negro);
imageline($imgBCur, 95, 160, 100, 160, $negro);
imageline($imgBCur, 95, 190, 100, 190, $negro);
imageline($imgBCur, 95, 220, 100, 220, $negro);
imageline($imgBCur, 95, 250, 100, 250, $negro);
imageline($imgBCur, 95, 280, 100, 280, $negro);
imageline($imgBCur, 95, 310, 100, 310, $negro);
imageline($imgBCur, 95, 340, 100, 340, $negro);
imageline($imgBCur, 95, 370, 100, 370, $negro);


imagestring($imgBCur, 3, 40, 100, "5", $negro);
imagestring($imgBCur, 3, 40, 130, "4.5", $negro);
imagestring($imgBCur, 3, 40, 160, "4", $negro);
imagestring($imgBCur, 3, 40, 190, "3.5", $negro);
imagestring($imgBCur, 3, 40, 220, "3", $negro);
imagestring($imgBCur, 3, 40, 250, "2.5", $negro);
imagestring($imgBCur, 3, 40, 280, "2", $negro);
imagestring($imgBCur, 3, 40, 310, "1.5", $negro);
imagestring($imgBCur, 3, 40, 340, "1", $negro);
imagestring($imgBCur, 3, 40, 370, "0.5", $negro);


imagefilledrectangle($imgBCur, 180, 400, 220, $max - (($mediaTotal / 5) * $max), $azul);
imagefilledrectangle($imgBCur, 280, 400, 320, $max - (($MediaUno / 5) * $max), $naranja);
imagefilledrectangle($imgBCur, 380, 400, 420, $max - (($MediaDos / 5) * $max), $verde);

imagestring($imgBCur, 5, 190, ($max - (($mediaTotal / 5) * $max))-20, "$mediaTotal ", $negro);
imagestring($imgBCur, 5, 290, ($max - (($MediaUno / 5) * $max))-20, "$MediaUno", $negro);
imagestring($imgBCur, 5, 390, ($max - (($MediaDos / 5) * $max))-20, "$MediaDos", $negro);



imagejpeg($imgBCur, "./../media/estadistica/generalCur.jpg");

//Pastel participacion familias
$imgPFam = imagecreate(500, 650);

//Establecemos el color de fondo(" y colores
imagecolorallocate($imgPFam, 250, 250, 250);
$negro = imagecolorallocate($imgPFam, 0, 0, 0);
$naranja = imagecolorallocate($imgPFam, 243, 156, 18);
$marron = imagecolorallocate($imgPFam, 211, 84, 0);
$verde = imagecolorallocate($imgPFam, 39, 174, 96);
$azul = imagecolorallocate($imgPFam, 84, 153, 199);
$gris = imagecolorallocate($imgPFam, 93, 109, 126);
$rojo = imagecolorallocate($imgPFam, 250, 0, 0);

$ini = 0;

//Grados de cada seccion
$gradAgra = (360 * $cantAgra)/$cantTotal;
$gradInfo = (360 * $cantInfo)/$cantTotal;
$gradElec = (360 * $cantElec)/$cantTotal;
$gradHost = (360 * $cantHost)/$cantTotal;
$gradImgSon = (360 * $cantImgSon)/$cantTotal;
$gradInsMan = (360 * $cantInsMan)/$cantTotal;

$porAgra = number_format((($cantAgra*100)/$cantTotal),2);
$porInfo = number_format((($cantInfo*100)/$cantTotal),2);
$porElec = number_format((($cantElec*100)/$cantTotal),2);
$porHost = number_format((($cantHost*100)/$cantTotal),2);
$porImgSon = number_format((($cantImgSon*100)/$cantTotal),2);
$porInsMan = number_format((($cantInsMan*100)/$cantTotal),2);

imagestring($imgPFam, 5, 150, 20, "PORCENTAJE PART. FAMILIAS", $negro);

imagefilledarc($imgPFam, 250,250,350,350,$ini,$ini+$gradAgra,$naranja,IMG_ARC_PIE);
$ini = $ini+$gradAgra;
imagefilledarc($imgPFam, 250,250,350,350,$ini,$ini+$gradInfo,$negro,IMG_ARC_PIE);
$ini = $ini+$gradInfo;
imagefilledarc($imgPFam, 250,250,350,350,$ini,$ini+$gradElec,$verde,IMG_ARC_PIE);
$ini = $ini+$gradElec;
imagefilledarc($imgPFam, 250,250,350,350,$ini,$ini+$gradHost,$marron,IMG_ARC_PIE);
$ini = $ini+$gradHost;
imagefilledarc($imgPFam, 250,250,350,350,$ini,$ini+$gradImgSon,$rojo,IMG_ARC_PIE);
$ini = $ini+$gradImgSon;
imagefilledarc($imgPFam, 250,250,350,350,$ini,$ini+$gradInsMan,$gris,IMG_ARC_PIE);

imagestring($imgPFam, 5, 50, 450, "AGRA: ".$porAgra."%", $naranja);
imagestring($imgPFam, 5, 50, 480, "INC: ".$porInfo."%", $azul);
imagestring($imgPFam, 5, 50, 510, "ELECT: ".$porElec."%", $verde);
imagestring($imgPFam, 5, 50, 540, "HOST: ".$porHost."%", $marron);
imagestring($imgPFam, 5, 50, 570, "IMSO: ".$porImgSon."%", $rojo);
imagestring($imgPFam, 5, 50, 600, "IMA: ".$porImgSon."%", $gris);

imagejpeg($imgPFam, "./../media/estadistica/pastelFam.jpg");

//Pastel participacion niveles
$imgPNiv = imagecreate(500, 600);

//Establecemos el color de fondo(" y colores
imagecolorallocate($imgPNiv, 250, 250, 250);
$negro = imagecolorallocate($imgPNiv, 0, 0, 0);
$naranja = imagecolorallocate($imgPNiv, 243, 156, 18);
$marron = imagecolorallocate($imgPNiv, 211, 84, 0);
$verde = imagecolorallocate($imgPNiv, 39, 174, 96);
$azul = imagecolorallocate($imgPNiv, 84, 153, 199);
$gris = imagecolorallocate($imgPNiv, 93, 109, 126);
$rojo = imagecolorallocate($imgPNiv, 250, 0, 0);

$ini = 0;

imagestring($imgPNiv, 5, 150, 20, "PORCENTAJE PART. NIVELES", $negro);

//Grados de cada seccion
$gradSup = (360 * $cantSup)/$cantTotal;
$gradBasico = (360 * $cantBasico)/$cantTotal;
$gradMed = (360 * $cantMedio)/$cantTotal;
$gradEsp = (360 * $cantEspec)/$cantTotal;

$porSup = number_format((($cantSup*100)/$cantTotal),2);
$porMed = number_format((($cantMedio*100)/$cantTotal),2);
$porBas = number_format((($cantBasico*100)/$cantTotal),2);
$porEsp = number_format((($cantEspec*100)/$cantTotal),2);

imagefilledarc($imgPNiv, 250,250,350,350,$ini,$ini+$gradSup,$naranja,IMG_ARC_PIE);
$ini = $ini+$gradSup;
imagefilledarc($imgPNiv, 250,250,350,350,$ini,$ini+$gradBasico,$azul,IMG_ARC_PIE);
$ini = $ini+$gradBasico;
imagefilledarc($imgPNiv, 250,250,350,350,$ini,$ini+$gradMed,$verde,IMG_ARC_PIE);
$ini = $ini+$gradMed;
imagefilledarc($imgPNiv, 250,250,350,350,$ini,$ini+$gradEsp,$marron,IMG_ARC_PIE);

imagestring($imgPNiv, 5, 50, 450, "CFGS: ".$porSup."%", $naranja);
imagestring($imgPNiv, 5, 50, 480, "CFGM: ".$porMed."%", $verde);
imagestring($imgPNiv, 5, 50, 510, "CFGB: ".$porBas."%", $azul);
imagestring($imgPNiv, 5, 50, 540, "CE: ".$porEsp."%", $marron);



imagejpeg($imgPNiv, "./../media/estadistica/pastelNiv.jpg");


$pdf = new PDF();
$pdf->AddPage();
$pdf->InsertarImagen("./../media/estadistica/tabGen.jpg",0,-10,200,150);
$pdf->InsertarImagen("./../media/estadistica/generalFam.jpg",30,95,120,120);
$pdf->InsertarImagen("./../media/estadistica/generalCur.jpg",30,180,120,120);
$pdf->AddPage();
$pdf->InsertarImagen("./../media/estadistica/generalGrad.jpg",30,10,120,120);
$pdf->InsertarImagen("./../media/estadistica/pastelFam.jpg",0,130,100,100);
$pdf->InsertarImagen("./../media/estadistica/pastelNiv.jpg",110,130,100,100);
$pdf->Output();


