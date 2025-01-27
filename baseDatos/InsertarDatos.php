<?
//
function InsertarCsv($f, $familia, $grado, $ciCur)
{
    include("credenciales.php");
    $conexion = new mysqli($host, $usuario, $psw, "EstadisticasHernandezJF") or die("No se pudo conectar");

    //Se comprueba si es CSV para poder usarlo
    $info = pathinfo($f["name"]);
    $consulta = "";

    if ($info["extension"] == "csv") {
        $url = "./media/FicherosDatos/" . basename($f["name"]);

        if (move_uploaded_file($f["tmp_name"], $url)) {

            $handler = fopen($url, 'r');

            fgetcsv($handler);
            $datos = [];
            //!==false se quita?
            while (($linea = fgetcsv($handler))) {
                array_push($datos, $linea);
            }
            fclose($handler);

            foreach ($datos as $indice => $fila) {
               
                
                if($indice != 0)
                {
                    $respt = explode(";", $fila[0]);
                    $numDat = count($respt);
                    
    
                    $consulta = "INSERT INTO completa (horaInicio, horaFinal, correo, nombre, familia, grado, ciclo, curso, modulo,";
                    for ($x = 1; $x < 38; $x++) {
                        $consulta .= "p" . $x;
                        if ($x < 37) {
                            $consulta .= ", ";
                        }
                    }
                    $consulta .= ") VALUES (";

                    $band = 0;
    
                    for($i=0; $i<43; $i++)
                    {
                        if($i==0)
                        {
    
                        }elseif($i==1)
                        {
                            $hora1 = date('Y-m-d', strtotime($respt[1]));
                            $consulta .= "'".$hora1."'";
                        }elseif($i==2)
                        {
                            $hora2 = date('Y-m-d', strtotime($respt[2]));
                            $consulta .= ",'".$hora2."'";
                        }elseif($i==3)
                        {
                            $consulta .= ",'".$respt[$i]."'";
                        }elseif($i==4)
                        {
                            $consulta .= ",'anonymous'";
                        }elseif($i==5)
                        {
                            $cic = explode("-",$ciCur);
    
                            $consulta .= ",'".$familia."'";
                            $consulta .= ",'".$grado."'";
                            $consulta .= ",'".$cic[0]."'";
                            $consulta .= ",'".$cic[1]."'";
                            $consulta .= ",'moduloEntrada'";
                        }
                        elseif($i==36){
                            $consulta .= ", 'preg27'";
                        }
                        else{
                            $consulta .= ", '".$respt[$i]."'";
                        }
                    }
                    $consulta .= ")";
                  
                    if(!mysqli_query($conexion, $consulta))
                    {
                        echo mysqli_error($conexion)."\n\r";
                        echo "Se produjo un error en el ingreso de los datos";                        
                    }
                
                }

                
                
            
            }
            $cic2 = explode("-",$ciCur);
            $consultaDos = "INSERT INTO formularios(familia, grado, ciclo, curso, direccion) VALUE('$familia', '$grado', '".$cic2[0]."', '".$cic2[1]."', '$url')";
            mysqli_query($conexion,$consultaDos);
        }
    }

    $consulta3 = "SELECT familia, direccion FROM formularios";

    $dat = mysqli_query($conexion, $consulta3);

    ?>
        <h1>Links disponibles</h1>
        <ul>
    <? 

    while($links = mysqli_fetch_array($dat))
    {
        ?>
            <li><?=$links[0]?>: <?=$links[1]?></li>
        <?   
    }

    mysqli_close($conexion);


}