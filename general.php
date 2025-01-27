<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ver estadistica</title>
  <link rel="stylesheet" href="./bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="./Estilos/diez.css">
  <script type="text/javascript" src="./jss.js"></script>
</head>

<body>
  <?
  session_start();
  if (($_SESSION["tipo"] != "admin") && ($_SESSION["tipo"] != "gen")) {
    header("Location: index.php");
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
        <ul class="nav ">
          <li class="nav-item">
            <a class="nav-link" aria-current="page" href="index.php">CONSULTAR</a>
          </li>
          <?
          if ($_SESSION["tipo"] == "admin") {
            ?>
            <li class="nav-item">
              <a class="nav-link" href="admin.php">ADMINISTRACIÓN</a>
            </li>
          <?
          }
          ?>
          <li class="nav-item">
            <form action="" method="get">
              <input name="btnSesion" type="submit" class="btn btn-primary nav-item" id="sesionC" value="Cerrar Sesion">
            </form>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container botones" id="btnsC2">
    <form action="" method="get">
      <input type="submit" id="btnind" name="btnInd" class="btn btn-primary" value="Estadisticas individuales">
      <input type="submit" id="btncomp" name="btnComp" class="btn btn-primary" value="Estadisticas comparadas">
      <input type="submit" name="btnGen" id="btngen" class="btn btn-primary" value="Estadisticas generales">
    </form>
  </div>

  <? if (isset($_GET["btnInd"])) { ?>
    <div id="csv" class="manejoCSV container">
      <h1>Estadisticas Individuales</h1>
      <form action="general.php" method="get" id="UsGene">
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
          <option value="CE">Especialización</option>
        </select>

        <select class="form-select fver" style="margin:25px;" id="selecCiclo" name="selCic">
          <option value="" selected disabled>Ciclo</option>
        </select>

        <select class="form-select fver" style="margin:25px;" id="selecModulo" name="selMod">
          <option value="" selected disabled>Modulo</option>
        </select>

      </form>

      <form action="" method="get" id="PedirEst">
        <input type="hidden" name="famSub" id="famSubido">
        <input type="hidden" name="gradSub" id="gradSubido">
        <input type="hidden" name="cicSub" id="cicloSubido">
        <input type="hidden" name="modSub" id="modSubido">
        <input type="submit" id="envInfo" name="btnEstI" class="btn btnAdm  btn-primary" style="margin:25px;" value="Crear estadistica">
      </form>
    </div>
  <? } ?>


  <?
  if (isset($_GET["btnComp"])) {
    ?>
    <h1 class="estCompTit">Estadisticas comparativas</h1>
    <form action="" method="get" id="formEst">
      <input type="submit" class="btn btn-primary" name="estGrFam" value="Estadisticas por familia">
      <input type="submit" class="btn btn-primary" name="estGrCic" value="Estadisticas por ciclo">
      <input type="submit" class="btn btn-primary" name="estGrMod" value="Estadisticas por modulo">
    </form>
  <?
  }

  if (isset($_GET["estGrCic"])) {
    ?>
    <div>
      <h1 class="estCompTit">Estadisticas comparativas</h1>
      <form action="" method="get">
        <select multiple name="eleg1[]" id="eleg1" class="formEst1">
          <option value="Ciclos" selected disabled>Ciclos</option>
          <option value="AFOR-1">AFOR1</option>
          <option value="AFOR-2">AFOR2</option>
          <option value="ACMN-1">ACMN1</option>
          <option value="ACMN-2">ACMN2</option>
          <option value="PAGRO-1">PAGRO1</option>
          <option value="PAGRO-2">PAGRO2</option>
          <option value="GFMN-1">GFMN1</option>
          <option value="GFMN-2">GFMN2</option>
          <option value="ELE-1">ELE1</option>
          <option value="ELE-2">ELE2</option>
          <option value="IEA-1">IEA1</option>
          <option value="IEA-2">IEA2</option>
          <option value="ELME-1">ELME1</option>
          <option value="ELME-2">ELME2</option>
          <option value="SEA-1">SEA1</option>
          <option value="SEA-2">SEA2</option>
          <option value="CORE-1">CORE1</option>
          <option value="CORE-2">CORE2</option>
          <option value="COG-1">COG1</option>
          <option value="COG-2">COG2</option>
          <option value="SREST-1">SREST1</option>
          <option value="SREST-2">SREST2</option>
          <option value="DICO-1">DICO1</option>
          <option value="DICO-2">DICO2</option>
          <option value="GATUR-1">GATUR1</option>
          <option value="GATUR-2">GATUR2</option>
          <option value="A3D-1">A3D1</option>
          <option value="A3D-2">A3D2</option>
          <option value="SMR-1">SMR1</option>
          <option value="SMR-2">SMR2</option>
          <option value="DAM-1">DAM1</option>
          <option value="DAM-2">DAM2</option>
          <option value="DAW-1">DAW1</option>
          <option value="DAW-2">DAW2</option>
          <option value="CIBER">CIBER</option>
          <option value="MAEL-1">MAEL1</option>
          <option value="MAEL-2">MAEL2</option>
        </select>
        <input type="submit" name="btnCompCic" class="btn btn-primary justify-content-center" value="Comparar">
      </form>
      <p class="infoSel">Para seleccionar multiples opciones presionar control y elegir</p>
    </div>
  <?
  }

  if (isset($_GET["estGrFam"])) {
    ?>
    <div>
      <h1 class="estCompTit">Estadisticas comparativas</h1>
      <form action="" multiple method="get">
        <select multiple name="eleg1[]" id="eleg1" class="formEst2">
          <option value="Familia" selected disabled>Familia profesional</option>
          <option value="INFORMÁTICA Y COMUNICACIONES">Informatica y Comunicaciones</option>
          <option value="AGRARIA">Agraria</option>
          <option value="IMAGEN Y SONIDO">Imagen y Sonido</option>
          <option value="HOSTELERÍA Y TURISMO">Hosteleria y Turismo</option>
          <option value="ELECTRICIDAD Y ELECTRÓNICA">Electricidad</option>
          <option value="INSTALACIONES Y MANTENIMIENTO">Instalaciones y mantenimiento</option>
        </select>
        <input type="submit" name="btnCompFam" class="btn btn-primary justify-content-center" value="Comparar">
      </form>
      <p class="infoSel">Para seleccionar multiples opciones presionar control y elegir</p>
    </div>
  <?
  }

  if (isset($_GET["estGrMod"])) {
    ?>
    <div>
      <h1 class="estCompTit">Estadisticas comparativas</h1>
      <form action="" method="get">
        <select multiple name="eleg1[]" id="eleg1" class="formEst3">
          <option value="" selected disabled>Modulos</option>
          <option value="" disabled>AFOR1</option>
          <option value="AFOR-Operaciones básicas de producción y mantenimiento de plantas">Operaciones básicas de
            producción y mantenimiento de plantas</option>
          <option value="AFOR-Trabajos de aprovechamientos forestales">Trabajos de aprovechamientos forestales.</option>
          <option value="AFOR-Recolección de productos forestales">Recolección de productos forestales</option>
          <option value="AFOR-Ciencias aplicadas I">Ciencias aplicadas I</option>
          <option value="AFOR-Comunicación y sociedad I">Comunicación y sociedad I</option>
          <option value="" disabled>AFOR2</option>
          <option value="AFOR-Operaciones básicas para el mantenimiento de jardines">Operaciones básicas para el
            mantenimiento de jardines</option>
          <option value="AFOR-Repoblación e infraestructura forestal">Repoblación e infraestructura forestal</option>
          <option value="AFOR-Silvicultura y plagas">Silvicultura y plagas</option>
          <option value="AFOR-Iniciación a la Actividad Emprendedora y Empresarial.">Iniciación a la Actividad
            Emprendedora y Empresarial.</option>
          <option value="AFOR-Ciencias aplicadas II">Ciencias aplicadas II</option>
          <option value="AFOR-Comunicación y sociedad II">Comunicación y sociedad II</option>
          <option value="AFOR-Formación en Centros de Trabajo">Formación en Centros de Trabajo</option>
          <option value="" disabled>ACMN1</option>
          <option value="ACMN-Fundamentos Agronómicos">Fundamentos Agronómicos</option>
          <option value="ACMN-Principios de sanidad vegetal">Principios de sanidad vegetal</option>
          <option value="ACMN-Repoblaciones forestales y tratamientos selvícolas">Repoblaciones forestales y tratamientos
            selvícolas</option>
          <option value="ACMN-Producción de planta forestal en vivero">Producción de planta forestal en vivero</option>
          <option value="ACMN-Maquinaria e instalaciones forestales">Maquinaria e instalaciones forestales</option>
          <option value="ACMN-Ingles">Ingles</option>
          <option value="" disabled>ACMN2</option>
          <option value="ACMN-Control fitosanitario">Control fitosanitario</option>
          <option value="ACMN-Aprovechamiento del medio natural">Aprovechamiento del medio natural</option>
          <option value="ACMN-Conservación de las especies cinegéticas y piscícolas">Conservación de las especies
            cinegéticas y piscícolas</option>
          <option value="ACMN-Prevención de incendios forestales">Prevención de incendios forestales</option>
          <option value="ACMN-Uso público en espacios naturales">Uso público en espacios naturales</option>
          <option value="ACMN-Empresa e Iniciativa Emprendedora">Empresa e Iniciativa Emprendedora</option>
          <option value="ACMN-Formación en Centros de Trabajo">Formación en Centros de Trabajo</option>
          <option value="" disabled>PAGRO1</option>
          <option value="PAGRO-Fundamentos agronómicos">Fundamentos agronómicos</option>
          <option value="PAGRO-Fundamentos zootécnicos">Fundamentos zootécnicos</option>
          <option value="PAGRO-Taller y equipos de tracción">Taller y equipos de tracción</option>
          <option value="PAGRO-Infraestructuras e instalaciones agrícolas">Infraestructuras e instalaciones agrícolas
          </option>
          <option value="PAGRO-Principios de sanidad vegetal">Principios de sanidad vegetal</option>
          <option value="PAGRO-Formación y Orientación Laboral">Formación y Orientación Laboral</option>
          <option value="PAGRO-Ingles">Ingles</option>
          <option value="" disabled>PAGRO2</option>
          <option value="PAGRO-Implantación de cultivos">Implantación de cultivos</option>
          <option value="PAGRO-Producción agrícola">Producción agrícola</option>
          <option value="PAGRO-Producción de leche, huevos y animales para la vida">Producción de leche, huevos y animales
            para la vida</option>
          <option value="PAGRO-Producción de carne y otras producciones ganaderas">Producción de carne y otras
            producciones ganaderas</option>
          <option value="PAGRO-Control fitosanitario">Control fitosanitario</option>
          <option value="PAGRO-Empresa e Iniciativa Emprendedora">Empresa e Iniciativa Emprendedora</option>
          <option value="PAGRO-Formación en Centros de Trabajo">Formación en Centros de Trabajo</option>
          <option value="" disabled>GFMN1</option>
          <option value="GFMN-Botánica agronómica">Botánica agronómica</option>
          <option value="GFMN-Fitopatología">Fitopatología</option>
          <option value="GFMN-Maquinaria e instalaciones agroforestales">Maquinaria e instalaciones agroforestales
          </option>
          <option value="GFMN-Técnicas de educación ambiental">Técnicas de educación ambiental</option>
          <option value="GFMN-Gestión y organización del vivero forestal">Gestión y organización del vivero forestal
          </option>
          <option value="GFMN-Gestión de montes">Gestión de montes</option>
          <option value="GFMN-Formación y Orientación Laboral">Formación y Orientación Laboral</option>
          <option value="GFMN-Ingles">Ingles</option>
          <option value="" disabled>GFMN2</option>
          <option value="GFMN-Topografía agraria">Topografía agraria</option>
          <option value="GFMN-Gestión de los aprovechamientos del medio forestal">Gestión de los aprovechamientos del
            medio forestal</option>
          <option value="GFMN-Gestión cinegética">Gestión cinegética</option>
          <option value="GFMN-Gestión de la pesca continental">Gestión de la pesca continental</option>
          <option value="GFMN-Gestión de la conservación del medio natural">Gestión de la conservación del medio natural
          </option>
          <option value="GFMN-Gestión de la conservación del medio natural">Gestión de la conservación del medio natural
          </option>
          <option value="GFMN-Defensa contra incendios forestales">Defensa contra incendios forestales</option>
          <option value="GFMN-Empresa e Iniciativa Emprendedora">Empresa e Iniciativa Emprendedora</option>
          <option value="GFMN-Proyecto">Proyecto</option>
          <option value="GFMN-Formación en Centros de Trabajo">Formación en Centros de Trabajo</option>
          <option value="" disabled>ELE1</option>
          <option value="ELE-Instalaciones eléctricas y domóticas">Instalaciones eléctricas y domóticas</option>
          <option value="ELE-Equipos eléctricos y electrónicos">Equipos eléctricos y electrónicos</option>
          <option value="ELE-Ciencias aplicadas I">Ciencias aplicadas I</option>
          <option value="ELE-Comunicación y sociedad I">Comunicación y sociedad I</option>
          <option value="ELE-Formación y Orientación Laboral">Formación y Orientación Laboral</option>
          <option value="ELE-Ingles">Ingles</option>
          <option value="" disabled>ELE2</option>
          <option value="ELE-Instalaciones de telecomunicaciones">Instalaciones de telecomunicaciones</option>
          <option value="ELE-Instalación y mantenimiento de redes para transmisión de datos">Instalación y mantenimiento
            de redes para transmisión de datos</option>
          <option value="ELE-Iniciación a la actividad emprendedora y empresarial">Iniciación a la actividad emprendedora
            y empresarial</option>
          <option value="ELE-Ciencias aplicadas II">Ciencias aplicadas II</option>
          <option value="ELE-Comunicación y sociedad II">Comunicación y sociedad II</option>
          <option value="ELE-Formación en Centros de Trabajo">Formación en Centros de Trabajo</option>
          <option value="" disabled>IEA1</option>
          <option value="IEA-Automatismos industriales">Automatismos industriales</option>
          <option value="IEA-Electrónica">Electrónica</option>
          <option value="IEA-Electrotecnica">Electrotecnica</option>
          <option value="IEA-Instalaciones eléctricas interiores">Instalaciones eléctricas interiores</option>
          <option value="IEA-Formación y Orientación Laboral">Formación y Orientación Laboral</option>
          <option value="IEA-Ingles">Ingles</option>
          <option value="" disabled>IEA2</option>
          <option value="IEA-Instalaciones de distribución">Instalaciones de distribución</option>
          <option value="IEA-Infraestructuras comunes de telecomunicación en viviendas y edificios">Infraestructuras
            comunes de telecomunicación en viviendas y edificios</option>
          <option value="IEA-Instalaciones domóticas">Instalaciones domóticas</option>
          <option value="IEA-Instalaciones solares fotovoltaicas">Instalaciones solares fotovoltaicas</option>
          <option value="IEA-Máquinas eléctricas">Máquinas eléctricas</option>
          <option value="IEA-Empresa e Iniciativa Emprendedora">Empresa e Iniciativa Emprendedora</option>
          <option value="IEA-Formación en Centros de Trabajo">Formación en Centros de Trabajo</option>
          <option value="" disabled>ELME1</option>
          <option value="ELME-Instalaciones eléctricas">Instalaciones eléctricas</option>
          <option value="ELME-Sistemas electromecánicos de fluidos">Sistemas electromecánicos de fluidos</option>
          <option value="ELME-Sistemas electrónicos y fotónicos">Sistemas electrónicos y fotónicos</option>
          <option value="ELME-Sistemas de radiodiagnósticos, radioterapia e imagen médica">Sistemas de radiodiagnósticos,
            radioterapia e imagen médica</option>
          <option value="ELME-Sistemas de monitorización, registro y cuidados críticos">Sistemas de monitorización,
            registro y cuidados críticos</option>
          <option value="ELME-Sistemas de rehabilitación y pruebas funcionales">Sistemas de rehabilitación y pruebas
            funcionales</option>
          <option value="ELME-Tecnología sanitaria en el ámbito clínico">Tecnología sanitaria en el ámbito clínico
          </option>
          <option value="ELME-Ingles">Ingles</option>
          <option value="" disabled>ELME2</option>
          <option value="ELME-Sistemas de laboratorio y hemodiálisis">Sistemas de laboratorio y hemodiálisis</option>
          <option value="ELME-Planificación de la adquisición de sistemas de electromedicina">Planificación de la
            adquisición de sistemas de electromedicina</option>
          <option value="ELME-Gestión del montaje y mantenimiento de sistemas de electromedicina">Gestión del montaje y
            mantenimiento de sistemas de electromedicina</option>
          <option value="ELME-Empresa e Iniciativa Emprendedora">Empresa e Iniciativa Emprendedora</option>
          <option value="ELME-Formación en Centros de Trabajo">Formación en Centros de Trabajo</option>
          <option value="ELME-Proyecto">Proyecto</option>
          <option value="" disabled>SEA1</option>
          <option value="SEA-Técnicas y procesos en instalaciones eléctricas">Técnicas y procesos en instalaciones
            eléctricas</option>
          <option value="SEA-Sistemas y circuitos eléctricos">Sistemas y circuitos eléctricos</option>
          <option value="SEA-Técnicas y procesos en instalaciones domóticas y automáticas">Técnicas y procesos en
            instalaciones domóticas y automáticas</option>
          <option value="SEA-Gestión del montaje y del mantenimiento de instalaciones eléctricas">Gestión del montaje y
            del mantenimiento de instalaciones eléctricas</option>
          <option value="SEA-Formación y Orientación Laboral">Formación y Orientación Laboral</option>
          <option value="SEA-Ingles">Ingles</option>
          <option value="" disabled>SEA2</option>
          <option value="SEA-Procesos en instalaciones de infraestructuras comunes de telecomunicaciones">Procesos en
            instalaciones de infraestructuras comunes de telecomunicaciones</option>
          <option value="SEA-Documentación técnica en instalaciones eléctricas">Documentación técnica en instalaciones
            eléctricas</option>
          <option value="SEA-Desarrollo de redes eléctricas y centros de transformación">Desarrollo de redes eléctricas y
            centros de transformación</option>
          <option value="SEA-Configuración de instalaciones domóticas y automáticas">Configuración de instalaciones
            domóticas y automáticas</option>
          <option value="SEA-Configuración de instalaciones eléctricas">Configuración de instalaciones eléctricas</option>
          <option value="SEA-Empresa e Iniciativa Emprendedora">Empresa e Iniciativa Emprendedora</option>
          <option value="SEA-Formación en Centros de Trabajo">Formación en Centros de Trabajo</option>
          <option value="SEA-Proyecto">Proyecto</option>
          <option value="" disabled>CORE1</option>
          <option value="CORE-Atención al cliente">Atención al cliente</option>
          <option value="CORE-Técnicas elementales de preelaboración">Técnicas elementales de preelaboración</option>
          <option value="CORE-Procesos básicos de producción culinaria">Procesos básicos de producción culinaria</option>
          <option value="CORE-Aprovisionamiento y conservación de materias primas e higiene en la manipulación">
            Aprovisionamiento y conservación de materias primas e higiene en la manipulación</option>
          <option value="CORE-Ciencias Aplicadas I"></option>
          <option value="CORE-Comunicación y sociedad I">Comunicación y sociedad I</option>
          <option value="" disabled>CORE2</option>
          <option value="CORE-Técnicas elementales de servicio">Técnicas elementales de servicio</option>
          <option value="CORE-Procesos básicos de preparación de alimentos y bebidas">Procesos básicos de preparación de
            alimentos y bebidas</option>
          <option value="CORE-Preparación y montaje de materiales para colectividades y catering">Preparación y montaje de
            materiales para colectividades y catering</option>
          <option value="CORE-Ciencias Aplicadas II">Ciencias Aplicadas II</option>
          <option value="CORE-Comunicación y sociedad II">Comunicación y sociedad II</option>
          <option value="CORE-Iniciación a la Actividad Emprendedora y Empresarial">Iniciación a la Actividad Emprendedora
            y Empresarial</option>
          <option value="CORE-Formación en Centros de Trabajo">Formación en Centros de Trabajo</option>
          <option value="" disabled>COG1</option>
          <option value="COG-Procesos básicos de pastelería y repostería">Procesos básicos de pastelería y repostería
          </option>
          <option value="COG-Seguridad e higiene en la manipulación de alimentos">Seguridad e higiene en la manipulación
            de alimentos</option>
          <option value="COG-Ofertas gastronómicas">Ofertas gastronómicas</option>
          <option value="COG-Preelaboración y conservación de alimentos">Preelaboración y conservación de alimentos
          </option>
          <option value="COG-Técnicas culinarias">Técnicas culinarias</option>
          <option value="" disabled>COG2</option>
          <option value="COG-Postres en restauración">Postres en restauración</option>
          <option value="COG-Productos culinarios">Productos culinarios</option>
          <option value="COG-Formación y orientación laboral">Formación y orientación laboral</option>
          <option value="COG-Ciencias Aplicadas II">Ciencias Aplicadas II</option>
          <option value="COG-Empresa e iniciativa emprendedora">Empresa e iniciativa emprendedora</option>
          <option value="COG-Inglés">Inglés</option>
          <option value="COG-Formación en Centros de Trabajo">Formación en Centros de Trabajo</option>
          <option value="" disabled>SREST1</option>
          <option value="SREST-Seguridad e higiene en la manipulación de alimentos">Seguridad e higiene en la manipulación
            de alimentos</option>
          <option value="SREST-Ofertas gastronómicas">Ofertas gastronómicas</option>
          <option value="SREST-Ofertas gastronómicas">Ofertas gastronómicas</option>
          <option value="SREST-Operaciones básicas en barcafetería">Operaciones básicas en barcafetería</option>
          <option value="SREST-Operaciones básicas en restaurante">Operaciones básicas en restaurante</option>
          <option value="SREST-Técnicas de comunicación en restauración">Técnicas de comunicación en restauración</option>
          <option value="SREST-Inglés">Inglés</option>
          <option value="" disabled>SREST2</option>
          <option value="SREST-Servicios en bar-cafetería">Postres en restauración</option>
          <option value="SREST-Servicios en restaurantes y eventos especiales">Productos culinarios</option>
          <option value="SREST-Formación y orientación laboral">Formación y orientación laboral</option>
          <option value="SREST-El vino y su servicio">Ciencias Aplicadas II</option>
          <option value="SREST-Formación y orientación laboral">Formación y orientación laboral</option>
          <option value="SREST-Empresa e iniciativa emprendedora">Empresa e iniciativa emprendedora</option>
          <option value="SREST-Formación en Centros de Trabajo">Formación en Centros de Trabajo</option>
          <option value="" disabled>DICO1</option>
          <option value="DICO-Control del aprovisionamiento de materias primas">Control del aprovisionamiento de materias
            primas</option>
          <option value="DICO-Procesos de preelaboración y conservación en cocina">Procesos de preelaboración y
            conservación en cocina</option>
          <option value="DICO-Procesos de elaboración culinaria">Procesos de elaboración culinaria</option>
          <option value="DICO-Gestión de la calidad y de la seguridad e higiene alimentarias">Gestión de la calidad y de
            la seguridad e higiene alimentarias</option>
          <option value="DICO-Formación y orientación laboral">Formación y orientación laboral</option>
          <option value="DICO-Inglés">Inglés</option>
          <option value="" disabled>DICO2</option>
          <option value="DICO-Elaboraciones de pastelería y repostería en cocina">Elaboraciones de pastelería y repostería
            en cocina</option>
          <option value="DICO-Gestión de la producción en cocina">Gestión de la producción en cocina</option>
          <option value="DICO-Formación y orientación laboral">Formación y orientación laboral</option>
          <option value="DICO-Gastronomía y nutrición">Gastronomía y nutrición</option>
          <option value="DICO-Gestión administrativa y comercial en restauración">Gestión administrativa y comercial en
            restauración</option>
          <option value="DICO-Recursos humanos y dirección de equipos en restauración">Recursos humanos y dirección de
            equipos en restauración</option>
          <option value="DICO-Empresa e iniciativa emprendedora">Empresa e iniciativa emprendedora</option>
          <option value="DICO-Proyecto">Proyecto</option>
          <option value="DICO-Formación en Centros de Trabajo">Formación en Centros de Trabajo</option>
          <option value="" disabled>GATUR1</option>
          <option value="GATUR-Estructura del mercado turístico">Estructura del mercado turístico</option>
          <option value="GATUR-Protocolo y relaciones públicas">Protocolo y relaciones públicas</option>
          <option value="GATUR-Marketing turístico">Marketing turístico</option>
          <option value="GATUR-Marketing turístico, (Bilingüe)">Marketing turístico, (Bilingüe)</option>
          <option value="GATUR-Dirección de alojamientos turísticos">Dirección de alojamientos turísticos</option>
          <option value="GATUR-Gestión del departamento de pisos">Gestión del departamento de pisos</option>
          <option value="GATUR-Segunda lengua extranjera">Segunda lengua extranjera</option>
          <option value="" disabled>GATUR2</option>
          <option value="GATUR-Recepción y reservas">Recepción y reservas</option>
          <option value="GATUR-Recepción y reservas, (Bilingüe)">Recepción y reservas, (Bilingüe)</option>
          <option value="GATUR-Recursos humanos en el alojamiento">Recursos humanos en el alojamiento</option>
          <option value="GATUR-Comercialización de eventos">Comercialización de eventos</option>
          <option value="GATUR-Formación y orientación laboral">Formación y orientación laboral</option>
          <option value="GATUR-Inglés">Inglés</option>
          <option value="GATUR-Empresa e iniciativa emprendedora">Empresa e iniciativa emprendedora</option>
          <option value="GATUR-Proyecto">Proyecto</option>
          <option value="GATUR-Formación en Centros de Trabajo">Formación en Centros de Trabajo</option>
          <option value="" disabled>A3D1</option>
          <option value="A3D-Diseño, dibujo y modelado para animación">Diseño, dibujo y modelado para animación</option>
          <option value="A3D-Animación de elementos 2D y 3D">Animación de elementos 2D y 3D</option>
          <option value="A3D-Color, iluminación y acabados 2D y 3D">Color, iluminación y acabados 2D y 3D</option>
          <option value="A3D-Realización de proyectos multimedia interactivos">Realización de proyectos multimedia
            interactivos</option>
          <option value="A3D-Formación y Orientación Laboral">Formación y Orientación Laboral</option>
          <option value="A3D-Inglés">Inglés</option>
          <option value="" disabled>A3D2</option>
          <option value="A3D-Realización del montaje y postproducción de audiovisuales">Realización del montaje y
            postproducción de audiovisuales</option>
          <option value="A3D-Proyectos de animación audiovisual 2D y 3D">Proyectos de animación audiovisual 2D y 3D
          </option>
          <option value="A3D-Proyectos de juegos y entornos interactivos">Proyectos de juegos y entornos interactivos
          </option>
          <option value="A3D-Desarrollo de entornos interactivos multidispositivo">Desarrollo de entornos interactivos
            multidispositivo</option>
          <option value="A3D-Empresa e iniciativa emprendedora">Empresa e iniciativa emprendedora</option>
          <option value="A3D-Proyecto">Proyecto</option>
          <option value="A3D-Formación en Centros de Trabajo">Formación en Centros de Trabajo</option>
          <option value="" disabled>SMR1</option>
          <option value="SMR-Montaje y mantenimiento de equipos">Montaje y mantenimiento de equipos</option>
          <option value="SMR-Sistemas operativos monopuesto">Sistemas operativos monopuesto</option>
          <option value="SMR-Redes locales">Redes locales</option>
          <option value="SMR-Aplicaciones web">Aplicaciones web</option>
          <option value="SMR-Formación y Orientación Laboral">Formación y Orientación Laboral</option>
          <option value="SMR-Inglés">Inglés</option>
          <option value="" disabled>SMR2</option>
          <option value="SMR-Aplicaciones ofimáticas">Aplicaciones ofimáticas</option>
          <option value="SMR-Sistemas operativos en red">Sistemas operativos en red</option>
          <option value="SMR-Proyectos de juegos y entornos interactivos">Proyectos de juegos y entornos interactivos
          </option>
          <option value="SMR-Seguridad informática">Seguridad informática</option>
          <option value="SMR-Servicios en red">Servicios en red</option>
          <option value="SMR-Empresa e iniciativa emprendedora">Empresa e iniciativa emprendedora</option>
          <option value="SMR-Formación en Centros de Trabajo">Formación en Centros de Trabajo</option>
          <option value="" disabled>ASIR1</option>
          <option value="ASIR-Implantación de sistemas operativos">Implantación de sistemas operativos</option>
          <option value="ASIR-Fundamentos de hardware">Fundamentos de hardware</option>
          <option value="ASIR-Planificación y administración de redes">Planificación y administración de redes</option>
          <option value="ASIR-Lenguajes de marcas y sistemas de gestión de información">Lenguajes de marcas y sistemas de
            gestión de información</option>
          <option value="ASIR-Gestión de bases de datos">Gestión de bases de datos</option>
          <option value="ASIR-Formación y Orientación Laboral">Formación y Orientación Laboral</option>
          <option value="ASIR-Inglés">Inglés</option>
          <option value="" disabled>ASIR2</option>
          <option value="ASIR-Administración de sistemas operativos">Administración de sistemas operativos</option>
          <option value="ASIR-Servicios de red e internet">Servicios de red e internet</option>
          <option value="ASIR-Implantación de aplicaciones web">Implantación de aplicaciones web</option>
          <option value="ASIR-Administración de sistemas gestores de bases de datos">Administración de sistemas gestores
            de bases de datos</option>
          <option value="ASIR-Seguridad y alta disponibilidad">Seguridad y alta disponibilidad</option>
          <option value="ASIR-Empresa e iniciativa emprendedora">Empresa e iniciativa emprendedora</option>
          <option value="ASIR-Formación en Centros de Trabajo">Formación en Centros de Trabajo</option>
          <option value="ASIR-Proyecto">Proyecto</option>
          <option value="" disabled>DAM1</option>
          <option value="DAM-Sistemas informáticos">Sistemas informáticos</option>
          <option value="DAM-Bases de datos">Bases de datos</option>
          <option value="DAM-Programación">Programación</option>
          <option value="DAM-Lenguajes de marcas y sistemas de gestión de información">Lenguajes de marcas y sistemas de
            gestión de información</option>
          <option value="DAM-Entornos de desarrollo">Entornos de desarrollo</option>
          <option value="DAM-Formación y Orientación Laboral">Formación y Orientación Laboral</option>
          <option value="DAM-Inglés">Inglés</option>
          <option value="" disabled>DAM2</option>
          <option value="DAM-Acceso a datos">Acceso a datos</option>
          <option value="DAM-Desarrollo de interfaces">Desarrollo de interfaces</option>
          <option value="DAM-Implantación de aplicaciones web">Implantación de aplicaciones web</option>
          <option value="DAM-Programación multimedia y dispositivos móviles">Programación multimedia y dispositivos
            móviles</option>
          <option value="DAM-Programación de servicios y procesos">Programación de servicios y procesos</option>
          <option value="DAM-Sistemas de gestión empresarial">Sistemas de gestión empresarial</option>
          <option value="DAM-Empresa e iniciativa emprendedora">Empresa e iniciativa emprendedora</option>
          <option value="DAM-Formación en Centros de Trabajo">Formación en Centros de Trabajo</option>
          <option value="DAM-Proyecto">Proyecto</option>
          <option value="" disabled>DAW1</option>
          <option value="DAW-Sistemas informáticos">Sistemas informáticos</option>
          <option value="DAW-Bases de datos">Bases de datos</option>
          <option value="DAW-Programación">Programación</option>
          <option value="DAW-Lenguajes de marcas y sistemas de gestión de información">Lenguajes de marcas y sistemas de
            gestión de información</option>
          <option value="DAW-Lenguajes de marcas y sistemas de gestión de información, (Bilingüe)">Lenguajes de marcas y
            sistemas de gestión de información, (Bilingüe)</option>
          <option value="DAM-Entornos de desarrollo">Entornos de desarrollo</option>
          <option value="DAW-Formación y Orientación Laboral">Formación y Orientación Laboral</option>
          <option value="DAW-Inglés">Inglés</option>
          <option value="" disabled>DAW2</option>
          <option value="DAW-Desarrollo web en entorno cliente">Desarrollo web en entorno cliente</option>
          <option value="DAW-Desarrollo web en entorno servidor">Desarrollo web en entorno servidor</option>
          <option value="DAW-Despliegue de aplicaciones web">Despliegue de aplicaciones web</option>
          <option value="DAW-Despliegue de aplicaciones web, (Bilingüe)">Despliegue de aplicaciones web, (Bilingüe)
          </option>
          <option value="DAW-Diseño de interfaces web">Diseño de interfaces web</option>
          <option value="DAW-Empresa e iniciativa emprendedora">Empresa e iniciativa emprendedora</option>
          <option value="DAW-Formación en Centros de Trabajo">Formación en Centros de Trabajo</option>
          <option value="DAW-Proyecto">Proyecto</option>
          <option value="" disabled>CIBER</option>
          <option value="CIBER-Incidentes de ciberseguridad">Incidentes de ciberseguridad</option>
          <option value="CIBER-Bastionado de redes y sistemas">Bastionado de redes y sistemas</option>
          <option value="CIBER-Puesta en producción segura">Puesta en producción segura</option>
          <option value="CIBER-Análisis forense informático">Análisis forense informático</option>
          <option value="CIBER-Hacking ético">Hacking ético</option>
          <option value="CIBER-Normativa de ciberseguridad">Normativa de ciberseguridad</option>
          <option value="" disabled>VIDEOJUEGOS</option>
          <option value="VIDEOJUEGOS-Programación y motores de videojuegos">Programación y motores de videojuegos</option>
          <option value="VIDEOJUEGOS-Diseño gráfico 2D y 3D">Diseño gráfico 2D y 3D</option>
          <option value="VIDEOJUEGOS-Programación en red e inteligencia artificial">Programación en red e inteligencia
            artificial</option>
          <option value="VIDEOJUEGOS-Despliegue de aplicaciones web, (Bilingüe)">Despliegue de aplicaciones web,
            (Bilingüe)</option>
          <option value="VIDEOJUEGOS-Realidad virtual y realidad aumentada">Realidad virtual y realidad aumentada</option>
          <option value="VIDEOJUEGOS-Diseño, Gestión, publicación y producción">Diseño, Gestión, publicación y producción
          </option>
          <option value="" disabled>MAEL1</option>
          <option value="MAEL-Técnicas de fabricación">Técnicas de fabricación</option>
          <option value="MAEL-Técnicas de unión y montaje">Técnicas de unión y montaje</option>
          <option value="MAEL-Electricidad y automatismos eléctricos">Electricidad y automatismos eléctricos</option>
          <option value="MAEL-Automatismos neumáticos e hidráulicos">Automatismos neumáticos e hidráulicos</option>
          <option value="MAEL-Formación y Orientación Laboral">Formación y Orientación Laboral</option>
          <option value="MAEL-Inglés">Inglés</option>
          <option value="" disabled>MAEL2</option>
          <option value="MAEL-Montaje y mantenimiento mecánico">Montaje y mantenimiento mecánico</option>
          <option value="MAEL-Montaje y mantenimiento eléctrico-electrónico">Montaje y mantenimiento eléctrico-electrónico
          </option>
          <option value="MAEL-Montaje y mantenimiento de líneas automatizadas">Montaje y mantenimiento de líneas
            automatizadas</option>
          <option value="MAEL-Empresa e iniciativa emprendedora">Empresa e iniciativa emprendedora</option>
          <option value="MAEL-Formación en Centros de Trabajo">Formación en Centros de Trabajo</option>
        </select>
        <input type="submit" name="btnCompMod" class="btn btn-primary justify-content-center" value="Comparar">
      </form>
      <p class="infoSel">Para seleccionar multiples opciones cuando se vaya a elegir presionar control,<br> para moverse por las opciones soltar control</p>
    </div>
  <?
  }

  if (isset($_GET["btnEstI"])) {

    $nom = "";

    if ((!isset($_GET["famSub"])) || ($_GET["famSub"] == "")) {
      $fami = "n";
    } else {
      $fami = $_GET["famSub"];

    }

    if ((!isset($_GET["cicSub"])) || ($_GET["cicSub"] == "")) {
      $cicl = "n";
    } else {
      $cicl = $_GET["cicSub"];
    }

    if ((!isset($_GET["modSub"])) || ($_GET["modSub"] == "")) {
      $modu = "n";
    } else {
      $modu = $_GET["modSub"];
    }


    include("./baseDatos/manipPHP.php");
    calcularIndividual($fami, $cicl, $modu);
    ?>
    <div class="Esta">
      <h1>Estadisticas individual</h1>
      <img id="imgInd" src="./media/estadistica/individual.jpg" alt="">
    </div>
  <?


  }

  if (isset($_GET["btnCompFam"])) {
    include("./baseDatos/manipPHP.php");
    $val = $_GET["eleg1"];
    compFam($val);

    ?>
    <div class="Esta2">
      <h1>Estadisticas por Familias</h1>
      <img class="imgr" src="./media/estadistica/grupal.jpg" alt="">
    </div>
  <?
  }

  if (isset($_GET["btnCompCic"])) {
    include("./baseDatos/manipPHP.php");
    $val = $_GET["eleg1"];
    compCic($val);

    ?>
    <div class="Esta2">
      <h1>Estadisticas por Ciclos</h1>
      <img class="imgr" src="./media/estadistica/grupal.jpg" alt="">
    </div>
  <?
  }

  if (isset($_GET["btnCompMod"])) {
    include("./baseDatos/manipPHP.php");
    $val = $_GET["eleg1"];
    compMod($val);

    ?>
    <div class="Esta2">
      <h1>Estadisticas por Modulos</h1>
      <img class="imgr" src="./media/estadistica/grupal.jpg" alt="">
    </div>
  <?
  }

  if (isset($_GET["subMedia"])) {
    ?>
    <div class="Esta">
      <h1>Estadisticas individual</h1>
      <h2>Media:
        <?= $_GET["media"] ?>
      </h2>
      <img src="./media/estadistica/individual.jpg" alt="">
    </div>
  <?
  }

  if (isset($_GET["btnGen"])) {
    header("location:./SalidaInfo/pdfGeneral.php");
  }
  ?>

  <script src="../bootstrap/popper.min.js"></script>
  <script src="../bootstrap/js/bootstrap.min.js"></script>
</body>

</html>