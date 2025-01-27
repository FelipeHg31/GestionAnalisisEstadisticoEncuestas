<?
include("credenciales.php");
    $conexion = new mysqli($host, $usuario, $psw, "EstadisticasHernandezJF") or die("No se pudo conectar");

    $csv = "https://docs.google.com/spreadsheets/d/e/2PACX-1vTKG3ddJ32_mW3zXVCsGJTwinYpCj21TjikANqdyoERjCzYtfrOZzV-Co9CsyK9jvOWY4gMVLwuLlZP/pub?output=csv";

    if($handler = fopen($csv, 'r')){
        $datos = [];
        while(($linea = fgetcsv($handler)) !== false)
        {
            array_push($datos, $linea);
        }
        fclose($handler);

        foreach ($datos as $indice => $fila) {
            //Se omite la primera fila para obtener las preguntas
            if($indice !== 0){
                $consulta = "INSERT INTO completa (horaInicio, horaFinal, correo, nombre, familia, grado, ciclo, curso, modulo, ";
                for($x = 1; $x < 38; $x++) {
                    $consulta .= "p".$x;
                    if ($x < 37) {
                        $consulta .= ", ";
                    }
                }
                $grado = "";
                $ciclo = "";
                $modulo = "";
                $curso = "";
                $resp = "";
                $seg = 0; 
                $fech = $fila[0];
                $hora = date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $fech)));
                $horaAct = date('Y-m-d H:i:s');
                $hora1 = date('Y-m-d H:i:s',  strtotime($horaAct."+ ".$seg." day"));
                $familia = $fila[1];

                $consulta .= ") VALUES ('".$hora."','".$hora1."', 'default', 'defualt','".$familia."'";
                
                foreach ($fila as $indice_columna => $valor) {
                    if ($indice_columna >= 2 && $indice_columna <= 38) {
                        $resp .= ", '".$valor."'";
                    } elseif ($indice_columna > 38) {
                    //Para las familias de imagen y sonifo y instalaciones y mantenimiento solo tienen un tipo de grado por lo que se asignan de una vez
                        if ($grado == "") {
                            $grado = $valor;
                        } elseif ($curso == "") {
                            $curso = substr($valor, -1);
                            $ciclo = substr($valor, 0, -1);
                        } elseif ($modulo == "") {
                            $modulo = $valor;
                        }
                    }
                }

                $consulta .= ", '".$grado."', '".$ciclo."', '".$curso."', '".$modulo."'";
                $consulta .= $resp;
                $consulta .= ")";
                echo $consulta;
                $seg++;

                if(mysqli_query($conexion,$consulta))
                {
                }else{
                    echo mysqli_error($conexion);
                }
            }
        }
    }