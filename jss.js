let FamSel = "";
let GradSel = "";
let CicSel = "";
let ModSel = "";

window.addEventListener("load", () => {
  let Familia = document.getElementById("fam");
  let grado = document.getElementById("grad");
  let formulario = document.getElementById("UsGene");
  let ciclo = document.getElementById("selecCiclo");
  let formEnv = document.getElementById("envInfo");
  let modulo = document.getElementById("selecModulo");
  
  if (formulario !== null){
    formulario.addEventListener("submit", NoEnvioDatos);
  } 

  if(Familia !== null){
    Familia.addEventListener("change", (ev) => {
        FamSel = Familia.value;
    })
  }

  if (grado !== null){
    grado.addEventListener("change", (ev) => {
    FamSel = Familia.value;
    GradSel = grado.value;
    document.getElementById("famSubido").value = Familia.value;

    if (FamSel == "INFORMÁTICA Y COMUNICACIONES" && GradSel == "CFGS") {
      CrearOpcionCic("ASIR-1,DAM-1,DAM-2,DAW-1,DAW-2");
    } else if (FamSel == "INFORMÁTICA Y COMUNICACIONES" && GradSel == "CFGM") {
      CrearOpcionCic("SMR-1,SMR-2");
    } else if (FamSel == "INFORMÁTICA Y COMUNICACIONES" && (GradSel == "CFGB" || GradSel == "CE" )) {
      CrearOpcionCic("CIBER,VIDEOJUEGOS");
    } else if (FamSel == "AGRARIA" && GradSel == "CFGS") {
      CrearOpcionCic("GFMN-1,GFMN-2");
    } else if (FamSel == "AGRARIA" && GradSel == "CFGM") {
      CrearOpcionCic("ACMN-1,ACMN-2,PAGRO-1,PAGRO-2");
    } else if (FamSel == "AGRARIA" && (GradSel == "CFGB" || GradSel == "CE" )) {
      CrearOpcionCic("AFOR-1,AFOR-2");
    } else if (FamSel == "IMAGEN Y SONIDO" && GradSel == "CFGS") {
      CrearOpcionCic("A3D-1,A3D-2");
    } else if (FamSel == "HOSTELERÍA Y TURISMO" && GradSel == "CFGS") {
      CrearOpcionCic("DICO-1,DICO-2,GATUR-1,GATUR-2");
    } else if (FamSel == "HOSTELERÍA Y TURISMO" && GradSel == "CFGM") {
      CrearOpcionCic("SREST-1,SREST-2,COG-1,COG-2");
    } else if (FamSel == "host" && (GradSel == "CFGB" || GradSel == "CE" )) {
      CrearOpcionCic("CORE-1,CORE-2");
    } else if (FamSel == "ELECTRICIDAD Y ELECTRÓNICA" && GradSel == "CFGS") {
      CrearOpcionCic("ELME-1,ELME-2,SEA-1,SEA-2");
    } else if (FamSel == "ELECTRICIDAD Y ELECTRÓNICA" && GradSel == "CFGM") {
      CrearOpcionCic("IEA-1,IEA-2");
    } else if (FamSel == "ELECTRICIDAD Y ELECTRÓNICA" && (GradSel == "CFGB" || GradSel == "CE" )) {
      CrearOpcionCic("ELE-1,ELE-2");
    }

    ev.target.removeEventListener("submit",NoEnvioDatos);
  }); 

  ciclo.addEventListener("change", () => {
    CicSel = ciclo.value;
    document.getElementById("famSubido").value = Familia.value;
    document.getElementById("cicloSubido").value = ciclo.value;

    switch (CicSel) {
      case "ASIR-1": {
        CrearOpcionMod("Implantación de sistemas operativos,Planificación y administración de redes,Fundamentos de hardware,Gestión de bases de datos,Lenguajes de marcas y sistemas de gestión de información,Formación y orientación laboral,Inglés");
        break;
      }
      case "ASIR-2": {
        CrearOpcionMod("Administración de sistemas operativos,Servicios de red e internet,Implantación de aplicaciones web,Administración de sistemas gestores de bases de datos,Seguridad y alta disponibilidad,Empresa e iniciativa emprendedora,Proyecto,Formación en Centros de Trabajo");
        break;
      }
      case "DAM-1": {
        CrearOpcionMod("Sistemas informáticos,Bases de datos,Programación,Lenguajes de marcas y sistemas de gestión de información,Entornos de desarrollo,Formación y orientación laboral,Inglés");
        break;
      }
      case "DAM-2": {
        CrearOpcionMod("Acceso a datos,Desarrollo de interfaces,Programación multimedia y dispositivos móviles,Programación de servicios y procesos,Sistemas de gestión empresarial,Empresa e iniciativa emprendedora,Proyecto,Formación en Centros de Trabajo");
        break;
      }
      case "DAW-1": {
        CrearOpcionMod("Lenguajes de marcas y sistemas de gestión de información,Lenguajes de marcas y sistemas de gestión de información (Bilingüe),Sistemas informáticos,Bases de datos,Programación,Entornos de desarrollo,Formación y orientación laboral,Inglés");
        break;
      }
      case "DAW-2": {
        CrearOpcionMod("Desarrollo web en entorno cliente,Desarrollo web en entorno servidor,Despliegue de aplicaciones web,Despliegue de aplicaciones web (Bilingüe),Diseño de interfaces web,Empresa e iniciativa emprendedora,Proyecto,Formación en Centros de Trabajo");
        break;
      }
      case "SMR-1": {
        CrearOpcionMod("Montaje y mantenimiento de equipos,Sistemas operativos monopuesto,Redes locales,Aplicaciones web,Formación y Orientación Laboral,Inglés");
        break;
      }
      case "SMR-2": {
        CrearOpcionMod("Aplicaciones ofimáticas,Sistemas operativos en red,Seguridad informática,Servicios en red,Empresa e iniciativa emprendedora,Formación en Centros de Trabajo");
        break;
      }
      case "CIBER": {
        CrearOpcionMod("Incidentes de ciberseguridad,Bastionado de redes y sistemas,Puesta en producción segura,Análisis forense informático,Hacking ético,Normativa de ciberseguridad");
        break;
      }
      case "VIDEOJUEGOS": {
        CrearOpcionMod("Programación y motores de videojuegos,Diseño gráfico 2D y 3D,Programación en red e inteligencia artificial,Realidad virtual y realidad aumentada,Diseño, Gestión, publicación y producción");
        break;
      }
      case "GFMN-1": {
        CrearOpcionMod("Botánica agronómica,Fitopatología,Maquinaria e instalaciones agroforestales,Técnicas de educación ambiental,Gestión y organización del vivero forestal,Gestión de montes,Formación y Orientación Laboral,Inglés");
        break;
      }
      case "GFMN-2": {
        CrearOpcionMod("Topografía agraria,Gestión de los aprovechamientos del medio forestal,Gestión cinegética,Gestión de la pesca continental,Gestión de la conservación del medio natural,Defensa contra incendios forestales,Empresa e Iniciativa Emprendedora,Proyecto,Formación en Centros de Trabajo");
        break;
      }
      case "ACMN-1": {
        CrearOpcionMod("Fundamentos Agronómicos,Principios de sanidad vegetal,Repoblaciones forestales y tratamientos selvícolas,Producción de planta forestal en vivero,Maquinaria e instalaciones forestales,Formación y Orientación Laboral,Inglés");
        break;
      }
      case "ACMN-2": {
        CrearOpcionMod("Control fitosanitario,Aprovechamiento del medio natural,Conservación de las especies cinegéticas y piscícolas,Prevención de incendios forestales,Uso público en espacios naturales,Empresa e Iniciativa Emprendedora,Formación en Centros de Trabajo");
        break;
      }
      case "PAGRO-1": {
        CrearOpcionMod("Fundamentos agronómicos,Fundamentos zootécnicos,Taller y equipos de tracción,Infraestructuras e instalaciones agrícolas,Principios de sanidad vegetal,Formación y Orientación Laboral,Inglés");
        break;
      }
      case "PAGRO-2": {
        CrearOpcionMod("Implantación de cultivos,Producción agrícola,Producción de leche huevos y animales para la vida,Producción de carne y otras producciones ganaderas,Control fitosanitario,Empresa e Iniciativa Emprendedora,Formación en Centros de Trabajo");
        break;
      }
      case "AFOR-1": {
        CrearOpcionMod("Operaciones básicas de producción y mantenimiento de plantas en viveros y centros de jardinería,Trabajos de aprovechamientos forestales,Recolección de productos forestales,Ciencias aplicadas I,Comunicación y sociedad I");
        break;
      }

      case "AFOR-2": {
        CrearOpcionMod("Operaciones básicas para el mantenimiento de jardines, parques y zonas verdes,Repoblación e infraestructura forestal,Silvicultura y plagas,Iniciación a la Actividad Emprendedora y Empresarial,Ciencias aplicadas II,Comunicación y sociedad II,Formación en Centros de Trabajo");
        break;
      }
      case "A3D-1": {
        CrearOpcionMod("Diseño dibujo y modelado para animación,Animación de elementos 2D y 3D,Color iluminación y acabados 2D y 3D,Realización de proyectos multimedia interactivos,Formación y Orientación Laboral,Inglés");
        break;
      }
      case "A3D-2": {
        CrearOpcionMod("Realización del montaje y postproducción de audiovisuales,Proyectos de animación audiovisual 2D y 3D,Proyectos de juegos y entornos interactivos,Desarrollo de entornos interactivos multidispositivo,Empresa e iniciativa emprendedora,Proyecto,Formación en Centros de Trabajo");
        break;
      }
      case "DICO-1": {
        CrearOpcionMod("Control del aprovisionamiento de materias primas,Procesos de preelaboración y conservación en cocina,Procesos de elaboración culinaria,Gestión de la calidad y de la seguridad e higiene alimentarias,Formación y orientación laboral,Inglés");
        break;
      }
      case "DICO-2": {
        CrearOpcionMod("Elaboraciones de pastelería y repostería en cocina,Gestión de la producción en cocina,Gastronomía y nutrición,Gestión administrativa y comercial en restauración,Recursos humanos y dirección de equipos en restauración,Empresa e iniciativa emprendedora,Proyecto,Formación en Centros de Trabajo");
        break;
      }case "GATUR-1": {
        CrearOpcionMod("Estructura del mercado turístico,Protocolo y relaciones públicas,Marketing turístico,Marketing turístico (Bilingüe),Dirección de alojamientos turísticos,Gestión del departamento de pisos,Segunda lengua extranjera");
        break;
      }
      case "GATUR-2": {
        CrearOpcionMod("Recepción y reservas,Recepción y reservas (Bilingüe),Recursos humanos en el alojamiento,Comercialización de eventos,Formación y orientación laboral,Empresa e iniciativa emprendedora,Inglés,Proyecto,Formación en Centros de Trabajo");
        break;
      }
      case "SREST-1": {
        CrearOpcionMod("Seguridad e higiene en la manipulación de alimentos,Ofertas gastronómicas,Operaciones básicas en barcafetería,Operaciones básicas en restaurante,Técnicas de comunicación en restauración,Inglés");
        break;
      }
      case "SREST-2": {
        CrearOpcionMod("Servicios en bar-cafetería,Servicios en restaurantes y eventos especiales,El vino y su servicio,Formación y orientación laboral,Empresa e iniciativa emprendedora,Formación en Centros de Trabajo");
        break;
      }
      case "COG-1": {
        CrearOpcionMod("Procesos básicos de pastelería y repostería,Seguridad e higiene en la manipulación de alimentos,Ofertas gastronómicas,Preelaboración y conservación de alimentos,Técnicas culinarias");
        break;
      }
      case "COG-2": {
        CrearOpcionMod("Postres en restauración,Productos culinarios,Formación y orientación laboral,Empresa e iniciativa emprendedora,Inglés,Formación en Centros de Trabajo");
        break;
      }
      case "CORE-1": {
        CrearOpcionMod("Atención al cliente,Técnicas elementales de preelaboración,Procesos básicos de producción culinaria,Aprovisionamiento y conservación de materias primas e higiene en la manipulación,Ciencias Aplicadas I,Comunicación y sociedad I");
        break;
      }
      case "CORE-2": {
        CrearOpcionMod("Técnicas elementales de servicio,Procesos básicos de preparación de alimentos y bebidas,Preparación y montaje de materiales para colectividades y catering,Ciencias Aplicadas II,Comunicación y sociedad II,Iniciación a la Actividad Emprendedora y Empresarial,Formación en Centros de Trabajo");
        break;
      }
      case "ELME-1": {
        CrearOpcionMod("Instalaciones eléctricas,Sistemas electromecánicos de fluidos,Sistemas electrónicos y fotónicos,Sistemas de radiodiagnósticos radioterapia e imagen médica,Sistemas de monitorización registro y cuidados críticos,Sistemas de rehabilitación y pruebas funcionales,Tecnología sanitaria en el ámbito clínico,Inglés");
        break;
      }case "ELME-2": {
        CrearOpcionMod("Sistemas de laboratorio y hemodiálisis,Planificación de la adquisición de sistemas de electromedicina,Gestión del montaje y mantenimiento de sistemas de electromedicina,Formación y orientación laboral,Empresa e iniciativa emprendedora,Proyecto,Formación en Centros de Trabajo");
        break;
      }
      case "SEA-1": {
        CrearOpcionMod("Técnicas y procesos en instalaciones eléctricas,Sistemas y circuitos eléctricos,Técnicas y procesos en instalaciones domóticas y automáticas,Gestión del montaje y del mantenimiento de instalaciones eléctricas,Formación y orientación laboral,Inglés");
        break;
      }
      case "SEA-2": {
        CrearOpcionMod("Procesos en instalaciones de infraestructuras comunes de telecomunicaciones,Documentación técnica en instalaciones eléctricas,Desarrollo de redes eléctricas y centros de transformación,Configuración de instalaciones domóticas y automáticas,Configuración de instalaciones eléctricas,Empresa e iniciativa emprendedora");
        break;
      }
      case "IEA-1": {
        CrearOpcionMod("Automatismos industriales,Electrónica,Electrotecnica,Instalaciones eléctricas interiores,Formación y orientación laboral,Inglés");
        break;
      }
      case "IEA-2": {
        CrearOpcionMod("Instalaciones de distribución,Infraestructuras comunes de telecomunicación en viviendas y edificios,Instalaciones domóticas,Instalaciones solares fotovoltaicas,Máquinas eléctricas,Empresa e iniciativa emprendedora,Formación en Centros de Trabajo");
        break;
      }
      case "ELE-1": {
        CrearOpcionMod("Instalaciones eléctricas y domóticas,Equipos eléctricos y electrónicos,Ciencias aplicadas I,Comunicación y sociedad I");
        break;
      }
      case "ELE-2": {
        CrearOpcionMod("Instalaciones de telecomunicaciones,Instalación y mantenimiento de redes para transmisión de datos,Iniciación a la actividad emprendedora y empresarial,Ciencias aplicadas II,Comunicación y sociedad II,Formación en Centros de Trabajo");
        break;
      }

    }
  });
  }

if(formEnv != null)
{
    formEnv.addEventListener("click", () =>{
        document.getElementById("famSubido").value = Familia.value;
        document.getElementById("gradSubido").value = grado.value;
        document.getElementById("cicloSubido").value = ciclo.value;
        document.getElementById("modSubido").value = modulo.value;
    });
}


//cierra el windows
});

function CrearOpcionCic(nom) {
  let ciclo = document.getElementById("selecCiclo");

  while (ciclo.firstChild) {
    ciclo.removeChild(ciclo.firstChild);
  }

  let elem = document.createElement("option");
  elem.value = "";
  elem.textContent = "Ciclos";
  elem.disabled = true;
  elem.selected = true;
  ciclo.appendChild(elem);

  let noms = nom.split(",");

  for (let j = 0; j < noms.length; j++) {
    let el = document.createElement("option");
    el.value = noms[j];
    el.textContent = noms[j];
    ciclo.appendChild(el);
  }

  ciclo.style.display = "block";
}

function CrearOpcionMod(nom) {
  
    let modulo = document.getElementById("selecModulo");

  while (modulo.firstChild) {
    modulo.removeChild(modulo.firstChild);
  }

  let palS = nom.split(",");

  let elem = document.createElement("option");
  elem.value = "";
  elem.disabled = true;
  elem.selected = true;
  elem.textContent = "Modulos";
  modulo.appendChild(elem);

 

  for (let j = 0; j < palS.length; j++) {
    let el = document.createElement("option");
    el.value = palS[j];
    el.textContent = palS[j];
    modulo.appendChild(el);
  }

  modulo.style.display = "block";
}

function NoEnvioDatos(ev){
  ev.preventDefault();
}