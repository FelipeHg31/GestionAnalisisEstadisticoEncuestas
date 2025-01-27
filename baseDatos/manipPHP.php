<?
error_reporting(0);
function RevisarIngreso($nombre, $cont){

    include("credenciales.php");
    $conexion = new mysqli($host, $usuario, $psw, "EstadisticasHernandezJF") or die ("No se pudo conectar con la base de datos");
    $respuesta = mysqli_query($conexion, "SELECT * FROM usuarios WHERE nombre='$nombre'");

    if(mysqli_num_rows($respuesta) != 0)
    {
        $datos = mysqli_fetch_assoc($respuesta);

        if(password_verify($cont, $datos['contraseña']))
        {
            session_start();
            //Creamos la sesion del usuario ingresado
            $_SESSION["us"] = $nombre;
            if($datos["tipo"] == "administrador")
            {
                $_SESSION["tipo"] = "admin";
                header("Location: admin.php");
            }else
            {
                $_SESSION["tipo"] = "gen";
                header("Location: general.php");
            } 

        }else{
            echo "Contraseña incorrecta";
        }

    }else
    {
        echo "El usuario no se encuentra";
    }
}

function BorrarUsuario($nombre){
    include("credenciales.php");
    $conexion = new mysqli($host, $usuario, $psw, "EstadisticasHernandezJF") or die ("No se pudo conectar con la base de datos");
    $respuesta = mysqli_query($conexion, "DELETE FROM usuarios WHERE nombre='$nombre'");
    
}

function CrearUsuario($nombre, $cont, $tipo)
{
    include("credenciales.php");
    $conexion = new mysqli($host, $usuario, $psw, "EstadisticasHernandezJF") or die ("No se pudo conectar con la base de datos");
    $contraseña = password_hash($cont ,PASSWORD_ARGON2I);
    $respuesta = mysqli_query($conexion, "INSERT INTO usuarios VALUES('$nombre', '$contraseña', '$tipo')");
}

function EditarUsuario($tipo, $valor, $nom)
{
    include("credenciales.php");
    $conexion = new mysqli($host, $usuario, $psw, "EstadisticasHernandezJF") or die ("No se pudo conectar con la base de datos");
    
    switch($tipo)
    {
        case "nombre":
        {
            //Para evitar SQLinyections
            $q = "UPDATE usuarios SET nombre=? WHERE nombre=?";
            $accion = mysqli_prepare($conexion,$q);
            mysqli_stmt_bind_param($accion, "ss", $valor, $nom);
            mysqli_execute($accion);

            if(!$accion){
                echo "Error en la actualizacion";
            }

            break;
        }

        case "contraseña":
            {
                $cont = password_hash($valor, PASSWORD_ARGON2I);
                $q = "UPDATE usuarios SET contraseña=? WHERE nombre=?";
                $accion = mysqli_prepare($conexion,$q);
                mysqli_stmt_bind_param($accion, "ss", $cont, $nom);
                mysqli_execute($accion);
    
                if(!$accion){
                    echo "Error en la actualizacion";
                }
    
                break;
            }
    }
}

function calcularIndividual($familia, $ciclo, $mod)
{
    include("credenciales.php");
    $conexion = new mysqli($host, $usuario, $psw, "EstadisticasHernandezJF") or die ("No se pudo conectar con la base de datos");
    $nom = "";

    if($mod != "n")
    {
        $cic = explode("-",$ciclo);
        $nom = $mod;
        $accion = mysqli_query($conexion,"SELECT p37 FROM completa WHERE(modulo = '$mod' AND ciclo='".$cic[0]."')");
    }elseif($ciclo!="n"){
        $cic = explode("-",$ciclo);
        $nom = $ciclo;
        $accion = mysqli_query($conexion,"SELECT p37 FROM completa WHERE(curso = '".$cic[1]."' AND ciclo='".$cic[0]."')");
    }elseif($familia!="n"){
        $nom = $familia;
        $accion = mysqli_query($conexion,"SELECT p37 FROM completa WHERE familia = '$familia'");
    }
 
    $sum = 0;
    $cant = 0;
    $uno = 0;
    $dos = 0;
    $tres = 0;
    $cuatro = 0;
    $cinco = 0;

    while($datos = mysqli_fetch_array($accion)){
        switch($datos["p37"])
        {
            case 1:
                $uno++;
                $sum = $sum+1;
                $cant++;
            break;

            case 2:
                $cant++;
                $dos++;
                $sum = $sum+2;
            break;

            case 3:
                $cant++;
                $tres++;
                $sum = $sum+3;
            break;

            case 4:
                $cuatro++;
                $sum = $sum+4;
                $cant++;
            break;

            case 5:
                $cinco++;
                $sum = $sum+5;
                $cant++;
                
            break;
        }  
    }

    /*formulario que pida nacimientos para cada uno de los dias de la semana y que genere con esos datos un grafico de barras atendiendo a las escalas de los datos introducidos*/
    $img = imagecreate(600, 450);

    //Establecemos el color de fondo(" y colores
    imagecolorallocate($img, 250, 250, 250);
    $negro = imagecolorallocate($img, 0, 0, 0);
    $naranja = imagecolorallocate($img, 243, 156, 18);
    $marron = imagecolorallocate($img, 211, 84, 0);
    $verde = imagecolorallocate($img, 39, 174, 96);
    $azul = imagecolorallocate($img, 84, 153, 199);
    $gris = imagecolorallocate($img, 93, 109, 126);

    //Dibujamos los margenes y los nombres
    imageline($img, 100, 10, 100, 400, $negro);
    imageline($img, 100, 400, 550, 400, $negro);

    imageline($img, 180, 400, 180, 405, $negro);
    imageline($img, 260, 400, 260, 405, $negro);
    imageline($img, 340, 400, 340, 405, $negro);
    imageline($img, 420, 400, 420, 405, $negro);
    imageline($img, 500, 400, 500, 405, $negro);

    imagestring($img, 3, 180, 410, "1", $negro);
    imagestring($img, 3, 260, 410, "2", $negro);
    imagestring($img, 3, 340, 410, "3", $negro);
    imagestring($img, 3, 420, 410, "4", $negro);
    imagestring($img, 3, 500, 410, "5", $negro);

    imageline($img, 95, 10, 100, 10, $negro);
    imageline($img, 95, 90, 100, 90, $negro);
    imageline($img, 95, 170, 100, 170, $negro);
    imageline($img, 95, 250, 100, 250, $negro);
    imageline($img, 95, 330, 100, 330, $negro);

   
    $maximo = max($uno, $dos, $tres, $cuatro, $cinco);
    if($maximo !=0)
    {
        $seps = array($maximo, $maximo / 2, $maximo / 3, $maximo / 4, $maximo / 5);
    }else{
        $maximo = 1;
        $nom = $nom." No se encontraron datos";
        $seps = array($maximo, $maximo / 2, $maximo / 3, $maximo / 4, $maximo / 5);
    }
    $max = 400;


    imagestring($img, 3, 40, 10, (string) number_format($seps[0],2), $negro);
    imagestring($img, 3, 40, 90, (string) number_format($seps[1],2), $negro);
    imagestring($img, 3, 40, 170, (string) number_format($seps[2],2), $negro);
    imagestring($img, 3, 40, 250, (string) number_format($seps[3],2), $negro);
    imagestring($img, 3, 40, 330, (string) number_format($seps[4],2), $negro);

    
    imagefilledrectangle($img, 150, 400, 210, $max - (($uno / $maximo) * $max), $azul);
    imagefilledrectangle($img, 230, 400, 290, $max - (($dos / $maximo) * $max), $naranja);
    imagefilledrectangle($img, 310, 400, 370, $max - (($tres / $maximo) * $max), $marron);
    imagefilledrectangle($img, 390, 400, 450, $max - (($cuatro / $maximo) * $max), $verde);
    imagefilledrectangle($img, 470, 400, 530, $max - (($cinco / $maximo) * $max), $naranja);

    imagestring($img, 5, 175, $max - (($uno / $maximo) * $max),$uno, $negro);
    imagestring($img, 5, 255, $max - (($dos / $maximo) * $max),$dos, $negro);
    imagestring($img, 5, 335, $max - (($tres / $maximo) * $max),$tres, $negro);
    imagestring($img, 5, 415, $max - (($cuatro / $maximo) * $max),$cuatro, $negro);
    imagestring($img, 5, 495, $max - (($cinco / $maximo) * $max),$cinco, $negro);

    imagestring($img, 5, 150, 20, $nom, $negro);

    imagejpeg($img, "./media/estadistica/individual.jpg");

    $media = $sum/$cant;

    $med = number_format($media,2);

    devMedia($med);

}

function devMedia($media)
{
    ?>
    <form action="" method="get" id="medbtn">
        <input type="submit" name="subMedia" id="" value="Obtener media" class="btn btn-primary">
        <input type="hidden" name="media" id="med" value="<?=$media?>">
    </form>
    <?
}

function compFam($data)
{
    include("credenciales.php");
    $conexion = new mysqli($host, $usuario, $psw, "EstadisticasHernandezJF") or die ("No se pudo conectar con la base de datos");
    $nom = "";
    $unoArr = [];
    $dosArr = [];
    $tresArr = [];
    $cuatArr = [];
    $cincArr = [];

    for($i=0; $i<count($data); $i++)
    {
        $accion = mysqli_query($conexion,"SELECT p37 FROM completa WHERE familia = '".$data[$i]."'");
    
        $uno = 0;
        $dos = 0;
        $tres = 0;
        $cuatro = 0;
        $cinco = 0;

        while($datos = mysqli_fetch_array($accion)){
            switch($datos["p37"])
            {
                case 1:
                    $uno++;
                break;

                case 2:
                    $dos++;
                break;

                case 3:
                    $tres++;
                break;

                case 4:
                    $cuatro++;
                break;

                case 5:
                    $cinco++;
                break;
            }  
        }   
        
        array_push($unoArr,$uno);
        array_push($dosArr,$dos);
        array_push($tresArr,$tres);
        array_push($cuatArr,$cuatro);
        array_push($cincArr,$cinco);
    }

    calcularGrupal($unoArr,$dosArr,$tresArr,$cuatArr,$cincArr,$data);
}


function compCic($data)
{
    include("credenciales.php");
    $conexion = new mysqli($host, $usuario, $psw, "EstadisticasHernandezJF") or die ("No se pudo conectar con la base de datos");
    $nom = "";
    $unoArr = [];
    $dosArr = [];
    $tresArr = [];
    $cuatArr = [];
    $cincArr = [];

    for($i=0; $i<count($data); $i++)
    {
        $cic = explode("-",$data[$i]);
        $accion = mysqli_query($conexion,"SELECT p37 FROM completa WHERE(curso = '".$cic[1]."' AND ciclo='".$cic[0]."')");
    
        $uno = 0;
        $dos = 0;
        $tres = 0;
        $cuatro = 0;
        $cinco = 0;

        while($datos = mysqli_fetch_array($accion)){
            switch($datos["p37"])
            {
                case 1:
                    $uno++;
                break;

                case 2:
                    $dos++;
                break;

                case 3:
                    $tres++;
                break;

                case 4:
                    $cuatro++;
                break;

                case 5:
                    $cinco++;
                break;
            }  
        }   
        
        array_push($unoArr,$uno);
        array_push($dosArr,$dos);
        array_push($tresArr,$tres);
        array_push($cuatArr,$cuatro);
        array_push($cincArr,$cinco);
    }

    calcularGrupal($unoArr,$dosArr,$tresArr,$cuatArr,$cincArr,$data);
}

function compMod($data)
{
    include("credenciales.php");
    $conexion = new mysqli($host, $usuario, $psw, "EstadisticasHernandezJF") or die ("No se pudo conectar con la base de datos");
    $nom = "";
    $unoArr = [];
    $dosArr = [];
    $tresArr = [];
    $cuatArr = [];
    $cincArr = [];

    for($i=0; $i<count($data); $i++)
    {
        $modu = explode("-",$data[$i]);
        $accion = mysqli_query($conexion,"SELECT p37 FROM completa WHERE (modulo = '".$modu[1]."' AND ciclo = '".$modu[0]."')");

        if($accion)
        {
            
        $uno = 0;
        $dos = 0;
        $tres = 0;
        $cuatro = 0;
        $cinco = 0;

        while($datos = mysqli_fetch_array($accion)){
            switch($datos["p37"])
            {
                case 1:
                    $uno++;
                break;

                case 2:
                    $dos++;
                break;

                case 3:
                    $tres++;
                break;

                case 4:
                    $cuatro++;
                break;

                case 5:
                    $cinco++;
                break;
            }  
        }   
        
        array_push($unoArr,$uno);
        array_push($dosArr,$dos);
        array_push($tresArr,$tres);
        array_push($cuatArr,$cuatro);
        array_push($cincArr,$cinco);
    
    calcularGrupal($unoArr,$dosArr,$tresArr,$cuatArr,$cincArr,$data);
    }else{
        echo "Uno de los datos no se encontro en la tabla";
    }
}
}


function calcularGrupal($uno, $dos, $tres, $cuatro, $cinco, $noms)
{

    //formulario que pida nacimientos para cada uno de los dias de la semana y que genere con esos datos un grafico de barras atendiendo a las escalas de los datos introducidos
    $img = imagecreate(900, 600);

    //Establecemos el color de fondo(" y colores
    imagecolorallocate($img, 250, 250, 250);
    $negro = imagecolorallocate($img, 0, 0, 0);
    $naranja = imagecolorallocate($img, 243, 156, 18);
    $marron = imagecolorallocate($img, 211, 84, 0);
    $verde = imagecolorallocate($img, 39, 174, 96);
    $azul = imagecolorallocate($img, 84, 153, 199);
    $gris = imagecolorallocate($img, 93, 109, 126);

    //Dibujamos los margenes
    imageline($img, 100, 10, 100, 500, $negro);
    imageline($img, 100, 400, 750, 400, $negro);

  

    imageline($img, 95, 10, 100, 10, $negro);
    imageline($img, 95, 90, 100, 90, $negro);
    imageline($img, 95, 170, 100, 170, $negro);
    imageline($img, 95, 250, 100, 250, $negro);
    imageline($img, 95, 330, 100, 330, $negro);

    
    $maxUno = max($uno);
    $maxDos = max($dos);
    $maxTres = max($tres);
    $maxCua = max($cuatro);
    $maxCinc = max($cinco);

    $maximo = max($maxUno, $maxDos, $maxTres, $maxCua, $maxCinc);

    if($maximo !=0)
    {
        $seps = array($maximo, $maximo / 2, $maximo / 3, $maximo / 4, $maximo / 5);
    }else{
        $maximo = 1;
        echo "De uno de los datos no se encontraron resultados";
        $seps = array($maximo, $maximo / 2, $maximo / 3, $maximo / 4, $maximo / 5);
    }
   
    $max = 380;
    $tam = count($uno);
    
    switch($tam)
    {
        case 2:
         
            imagestring($img, 3, 140, 410, "1", $negro);
            imagestring($img, 3, 220, 410, "2", $negro);
            imagestring($img, 3, 300, 410, "3", $negro);
            imagestring($img, 3, 380, 410, "4", $negro);
            imagestring($img, 3, 460, 410, "5", $negro);
            $base = 0;
        break;

        case 3:
            
            imagestring($img, 3, 160, 410, "1", $negro);
            imagestring($img, 3, 240, 410, "2", $negro);
            imagestring($img, 3, 320, 410, "3", $negro);
            imagestring($img, 3, 400, 410, "4", $negro);
            imagestring($img, 3, 480, 410, "5", $negro);
            $base = 40;
        break;

        case 4:
            
            imagestring($img, 3, 140, 410, "1", $negro);
            imagestring($img, 3, 300, 410, "2", $negro);
            imagestring($img, 3, 460, 410, "3", $negro);
            imagestring($img, 3, 620, 410, "4", $negro);
            imagestring($img, 3, 780, 410, "5", $negro);
            $base = 80;
        break;
        
        case 5:
            
            imagestring($img, 3, 140, 410, "1", $negro);
            imagestring($img, 3, 320, 410, "2", $negro);
            imagestring($img, 3, 500, 410, "3", $negro);
            imagestring($img, 3, 680, 410, "4", $negro);
            imagestring($img, 3, 860, 410, "5", $negro);
            $base = 120;
        break;

        case 6:
            
            imagestring($img, 3, 140, 410, "1", $negro);
            imagestring($img, 3, 340, 410, "2", $negro);
            imagestring($img, 3, 540, 410, "3", $negro);
            imagestring($img, 3, 740, 410, "4", $negro);
            imagestring($img, 3, 940, 410, "5", $negro);
            $base = 160;
        break;
    }
    
    imagestring($img, 3, 40, 10, (string) number_format($seps[0],2), $negro);
    imagestring($img, 3, 40, 90, (string) number_format($seps[1],2), $negro);
    imagestring($img, 3, 40, 170, (string) number_format($seps[2],2), $negro);
    imagestring($img, 3, 40, 250, (string) number_format($seps[3],2), $negro);
    imagestring($img, 3, 40, 330, (string) number_format($seps[4],2), $negro);

    for($i=0; $i<count($uno); $i++)
    {
        switch($i)
        {
            case 0:
                $color = $naranja;
                imagestring($img, 33, 150, 450, $noms[$i], $color);
            break;

            case 1:
                $color = $marron;
                imagestring($img, 33, 150, 470, $noms[$i], $color);
            break;

            case 2:
                $color = $verde;
                imagestring($img, 33, 150, 490, $noms[$i], $color);
            break;

            case 3:
                $color = $azul;
                imagestring($img, 33, 150, 510, $noms[$i], $color);
            break;

            case 4:
                $color = $gris;
                imagestring($img, 3, 150, 530, $noms[$i], $color);
            break;

        }

        if((count($uno)==2)||(count($uno)==3))
        {
            imagefilledrectangle($img, (120+$base)+($i*20), 400, 140+($i*20), $max - (($uno[$i] / $maximo) * $max), $color);
            imagefilledrectangle($img, (200+$base)+($i*20), 400, 220+($i*20), $max - (($dos[$i] / $maximo) * $max), $color);
            imagefilledrectangle($img, (280+$base)+($i*20), 400, 300+($i*20), $max - (($tres[$i] / $maximo) * $max), $color);
            imagefilledrectangle($img, (360+$base)+($i*20), 400, 380+($i*20), $max - (($cuatro[$i] / $maximo) * $max), $color);
            imagefilledrectangle($img, (440+$base)+($i*20), 400, 460+($i*20), $max - (($cinco[$i] / $maximo) * $max), $color);    
        }else
        {
            imagefilledrectangle($img, (120)+($i*20), 400, 140+($i*20), $max - (($uno[$i] / $maximo) * $max), $color);
            imagefilledrectangle($img, (260)+($i*20), 400, 280+($i*20), $max - (($dos[$i] / $maximo) * $max), $color);
            imagefilledrectangle($img, (420)+($i*20), 400, 440+($i*20), $max - (($tres[$i] / $maximo) * $max), $color);
            imagefilledrectangle($img, (580)+($i*20), 400, 600+($i*20), $max - (($cuatro[$i] / $maximo) * $max), $color);
            imagefilledrectangle($img, (720)+($i*20), 400, 740+($i*20), $max - (($cinco[$i] / $maximo) * $max), $color);    
          
        }

       }
    imagejpeg($img, "./media/estadistica/grupal.jpg");
}







