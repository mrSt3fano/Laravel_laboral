<!doctype html>
<html lang="es">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">

    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-59801623-1"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'UA-59801623-1');
    </script>

    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="IBHunters - Executive Search">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css"
        integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <link rel="stylesheet" href="js/desliz_suave/deslizadorlinks.js">
    <link href="fontawesome-5.10.1/css/all.css" rel="stylesheet">
    <link href="css/ibcorpstyle.css" rel="stylesheet">
    <title>IBHunters - Executive Search</title>
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"
        integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous">
        </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"
        integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous">
        </script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"
        integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous">
        </script>

    <script>
        $(document).ready(function () {
            $("ul#menu").click(function () {
                $("#navbarNavDropdown").hide();
            });
            $("#bn").click(function () {
                $("#navbarNavDropdown").show();
            });

        });
    </script>

    <script>
        $(document).ready(function () {
            $('.effect').hover(function () {
                $(this).addClass('transition');
            }, function () {
                $(this).removeClass('transition');
            });
        });
    </script>

    <script>
        function SoloNumeros(evt) {
            if (window.event) {
                keynum = evt.keyCode;
            } else {
                keynum = evt.which;
            }

            if ((keynum > 47 && keynum < 58) || keynum == 8 || keynum == 13) {
                return true;
            } else {
                alert("Ingresar solo numeros");
                return false;
            }
        }
    </script>

    <script>
        $(document).ready(function () {
            $(".ver-cont-PMBC").hide(); //Potente Modelo de Búsqueda de Candidatos
            $(".ver-cont-GCC").hide(); //Gran Capacidad Consultiva
            $(".ver-cont-BRS").hide(); //Busqueda con reclutadores en simultaneo
            $(".ver-cont-AC").hide(); //Assessment center
            $(".mas-infoPMBC").click(function () {
                $(".ver-cont-PMBC").toggle().attr('href', function (_, currHref) {
                    return currHref === '#verMas' ? '#verMas' : '#verMas';
                });
            });

            $(".mas-infoGCC").click(function () {
                $(".ver-cont-GCC").toggle().attr('href', function (_, currHref) {
                    return currHref === '#verMas-GCC' ? '#verMas-GCC' : '#verMas-GCC';
                });
            });

            $(".mas-infoBRS").click(function () {
                $(".ver-cont-BRS").toggle().attr('href', function (_, currHref) {
                    return currHref === '#verMas-BRS' ? '#verMas-BRS' : '#verMas-BRS';
                });
            });

            $(".mas-infoAC").click(function () {
                $(".ver-cont-AC").toggle().attr('href', function (_, currHref) {
                    return currHref === '#verMas-AC' ? '#verMas-AC' : '#verMas-AC';
                });
            });

        });
    </script>

</head>

<body id="cu">

    <header>
        <div class="mb-5">
            <nav class="navbar fixed-top navbar-expand-lg navbar-dark scrolling-navbar"
                style="background-color:#071e40;">
                <div class="container">

                    <a class="navbar-brand" href="#"><img src="img/executivesearch.png" width="185" height="50"
                            class="d-inline-block align-top" alt=""></a>
                    <button class="navbar-toggler" type="button" data-toggle="" data-target="#navbarNavDropdown" id="bn"
                        aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon" id="buttonnav"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarNavDropdown">
                        <ul class="navbar-nav mr-auto" id="menu">
                            <li class="nav-item"><a class="nav-link" href="#">INICIO</a></li>
                            <li class="nav-item"><a class="nav-link" href="#nosotros">NOSOTROS</a></li>
                            <li class="nav-item"><a class="nav-link" href="#metodologia">METODOLOGÍA</a></li>
                            <li class="nav-item"><a class="nav-link" href="#diferencia">¿QUÉ NOS DIFERENCIA?</a></li>
                            <li class="nav-item"><a class="nav-link" href="#contacto">CONTACTO</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('jobs.index') }}">TRABAJOS</a></li>
                            <li class="nav-item px-5"></li>
                            <li class="nav-item px-5"></li>

                            <li class="nav-item pt-1 text-center"><a href="https://www.facebook.com/ibgcorpoficial/"
                                    title="Síguenos en Facebook"><span
                                        class="fab fa-facebook nav-link text-center"></span></a>&nbsp;&nbsp;&nbsp;&nbsp;<a
                                    href="https://www.linkedin.com/company/corporacion-ibgroup/"
                                    title="Síguenos en LinkedIn"><span id="link"
                                        class="fab fa-linkedin-in nav-link"></span></a>&nbsp;&nbsp;&nbsp;&nbsp;<a
                                    href="https://twitter.com/IBGroupConsulto" title="Síguenos en Twitter"><span
                                        class="fab fa-twitter nav-link"></span></a></li>
                        </ul>
                    </div>

                </div><!-- /div container -->
            </nav>
        </div>
    </header>


    <div class="carousel slide" data-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active" data-interval="2500"><img src="img/slider2.jpg" class="d-block w-100"
                    alt=""></div>
            <div class="carousel-item" data-interval="2500"><img src="img/slider3.jpg" class="d-block w-100" alt="">
            </div>
            <div class="carousel-item" data-interval="2500"><img src="img/slider4.jpg" class="d-block w-100" alt="">
            </div>
        </div>
    </div>

    <section id="nosotros">
        <div class="container">
            <div class="row pt-5 mt-3 justify-content-center">
                <div class="col-lg-10">
                    <h2 align="center" class="mt-5"><span style="color:#071e40">NOSOTROS</span></h2>
                    <hr>
                    <p class="text-justify">IBhunters es una unidad de negocio de IBCorp que cuenta con más de 10 años
                        de experiencia gestionando procesos de Reclutamiento de Profesionales Altamente Especializados y
                        Headhunting Ejecutivo. Nuestra experiencia nos permite realizar con éxito búsquedas de
                        Ejecutivos de diversos niveles directivos, Profesionales Sénior, Posiciones de diversas
                        especialidades de la Ingeniería y posiciones de profesionales altamente calificados de diversas
                        profesiones. Tenemos gran experiencia buscando regionalmente con éxito posiciones para los
                        sectores de construcción e infraestructura, energía, minería, hidrocarburos, tecnologías de
                        información, y en general búsquedas de candidatos para empresas que requieren posiciones
                        difíciles de encontrar por su nivel de calificación y competencias, por su escasez, por la
                        rigidez en el perfil (licitaciones), por gran experiencia laboral y académica requerida.</p>

                    <img src="img/procesoExitoso.jpg" class="effect img-fluid mx-auto d-block"
                        alt="Proceso Exitoso - IBHunters">
                    <!--
  <h2 align="center" class="mt-5"><span style="color:#071e40">¿En qué consiste el trabajo de IBHunters?</span></h2>
        <hr>
        <p class="text-justify">En nuestro servicio de Hunting Ejecutivo, conocemos las distintas disciplinas en los más importantes sectores, las diversas especialidades de la ingeniería, las particulares culturas organizacionales y las habilidades necesarias en cada una de ellas. Contamos con gran experiencia en la búsqueda y selección de posiciones como:
<li>Gerentes de División.</li>
<li>Sub-Gerentes.</li>
<li>Jefes.</li>
</p>-->

                </div>

            </div>
        </div><!-- /div container -->
    </section>


    <section id="metodologia">
        <div class="container pt-5">
            <h2 align="center" class="mt-5"><span style="color:#071e40">¿CÓMO LO HACEMOS?</span></h2>
            <hr>
            <div class="row pt-5 mt-auto">
                <div class="col-lg-6">
                    <p align="center"><span class="tit-p">Evaluación del contexto y atractivo del puesto</span></p>
                    <img src="img/paso1.jpg" class="effect img-fluid mx-auto d-block" alt="">
                </div>

                <div class="col-lg-6">
                    <p align="center"><span class="tit-p">Perfil del Puesto</span></p>
                    <img src="img/paso2.jpg" class="effect img-fluid mx-auto d-block" alt="">
                </div><!-- /div columna -->
            </div><!-- /row 1 -->
            <div class="row pt-5 mt-auto">
                <div class="col-lg-6">
                    <p align="center"><span class="tit-p">Metodologías</span></p>
                    <img src="img/paso3.jpg" class="effect img-fluid mx-auto d-block" alt="">
                </div>

                <div class="col-lg-6">
                    <p align="center"><span class="tit-p">Estrategias de búsqueda</span></p>
                    <img src="img/paso4.jpg" class="effect img-fluid mx-auto d-block" alt="">
                </div><!-- /div columna -->
            </div><!-- /row 2-->
            <div class="row pt-5 mt-auto">
                <div class="col-lg-6">
                    <p align="center"><span class="tit-p">Contacto inicial y elaboración de short list de
                            candidatos</span></p>
                    <img src="img/paso5.jpg" class="effect img-fluid mx-auto d-block" alt="">
                </div>

                <div class="col-lg-6">
                    <p align="center"><span class="tit-p">Cierre con el candidato seleccionado</span></p>
                    <img src="img/paso6.jpg" class="effect img-fluid mx-auto d-block" alt="">
                </div><!-- /div columna -->
            </div><!-- /row 3 -->

        </div><!-- /div container -->
    </section>


    <section id="diferencia">
        <div class="container pt-5">
            <h2 align="center" class="mt-5"><span style="color:#071e40">¿QUÉ NOS DIFERENCIA?</span></h2>
            <hr>
            <div class="row pt-5 mt-auto justify-content-center">
                <div class="col-lg-5">
                    <p align="center"><span class="tit-p">Potente Modelo de Búsqueda de Candidatos</span></p>
                    <img src="img/dif1.jpg" class="img-fluid mx-auto d-block" alt="">
                    <p align="center" class="vermas-p"><a href="#verMas" style="color:#FFFFFF;"
                            class="mas-infoPMBC"><span class="fas fa-angle-double-right"></span> VER MÁS <span
                                class="fas fa-angle-double-left"></span></a></p>
                    <div class="ver-cont-PMBC">
                        <p class="cont-p">Para la efectividad en nuestra búsqueda, utilizamos las mejores herramientas
                            de búsqueda para que nos faciliten hallar los perfiles que nos piden. Gracias a los años que
                            tenemos en el mercado tenemos experiencia en procesos de búsqueda de perfiles muy complejos
                            y difíciles para empresas del sector Construcción, Energía, Minería, Industrial, Tecnologías
                            de Información y entre otros. IB Hunters busca brindar a nuestros clientes el mejor talento
                            dentro del mercado y en el menor tiempo posible. Buscamos y encontramos candidatos que
                            agreguen valor a la organización y que tengan la capacidad de lograr resultados mayores al
                            de la competencia.</p>
                    </div>
                </div>
                <div class="col-lg-5">
                    <p align="center"><span class="tit-p">Gran capacidad consultiva</span></p>
                    <img src="img/dif2.jpg" class="img-fluid mx-auto d-block" alt="">
                    <p align="center" class="vermas-p"><a href="#verMas-GCC" style="color:#FFFFFF;"
                            class="mas-infoGCC"><span class="fas fa-angle-double-right"></span> VER MÁS <span
                                class="fas fa-angle-double-left"></span></a></p>
                    <div class="ver-cont-GCC">
                        <p class="cont-p">Nuestros objetivos son definidos, por ello diseñamos el perfil del candidato
                            ideal, en conjunto con nuestro cliente, recaudando toda la información. Desde ese momento,
                            gestionamos las posibles brechas que se puedan presentar entre el perfil deseado y los
                            candidatos disponibles en el mercado laboral. Encontramos no solo profesionales que poseen
                            la experiencia y el conocimiento que se requiere, sino también encontramos candidatos que
                            encajan con la cultura de la organización.</p>
                    </div>
                </div><!-- /div columna -->
            </div><!-- /row -->

            <div class="row pt-5 mt-auto justify-content-center">
                <div class="col-lg-5">
                    <p align="center"><span class="tit-p">Búsqueda con reclutadores en simultáneo</span></p>
                    <img src="img/dif3.jpg" class="img-fluid mx-auto d-block" alt="">
                    <p align="center" class="vermas-p"><a href="#verMas-BRS" style="color:#FFFFFF;"
                            class="mas-infoBRS"><span class="fas fa-angle-double-right"></span> VER MÁS <span
                                class="fas fa-angle-double-left"></span></a></p>
                    <div class="ver-cont-BRS">
                        <p class="cont-p">Tenemos la capacidad para asumir las difíciles búsquedas de ejecutivos de
                            alto nivel, sin perder la calidad en nuestros procesos de selección; contamos con una
                            estructura altamente organizada, que nos diferencia de otros. Dicha estructura está dirigida
                            por Consultores experimentados que se encargan de entender el perfil y liderar la búsqueda.
                            Esta búsqueda es ejecutada de manera simultánea por diversos reclutadores que tienen como
                            objetivo una misma búsqueda. Esto nos permite presentar candidatos con alta capacidad de
                            respuesta y calidad en los perfiles presentados en tiempo récord.</p>
                    </div>
                </div> <!-- /div col -->

                <div class="col-lg-5">
                    <p align="center"><span class="tit-p">Assessment center</span></p>
                    <img src="img/dif5.jpg" class="img-fluid mx-auto d-block" alt="">
                    <p align="center" class="vermas-p"><a href="#verMas-AC" style="color:#FFFFFF;"
                            class="mas-infoAC"><span class="fas fa-angle-double-right"></span> VER MÁS <span
                                class="fas fa-angle-double-left"></span></a></p>
                    <div class="ver-cont-AC">
                        <p class="cont-p">En este proceso brindamos acompañamiento en dónde el candidato seleccionado
                            podrá potenciar aún más las habilidades que tiene y ponerlas en práctica en su nuevo campo
                            de trabajo. Se le facilitará la transición a sus nuevos roles y se le guiará cuando exista
                            alguna crisis o dificultad con su equipo. Buscamos fortalecer sus habilidades visibles para
                            su entorno laboral y ejercitar el liderazgo ante los desafíos que se presenten.</p>
                    </div>
                </div><!-- /div columna -->
            </div><!-- /row 2 -->

            <div class="row pt-5 mt-auto">
                <div class="col-lg-6">

                </div>

                <div class="col-lg-6">

                </div><!-- /div columna -->
            </div><!-- /row 3 -->

        </div><!-- /div container -->
    </section>




    <div id="contacto">
        <div class="container">
            <form method="POST" action="{{ route('contact') }}">
                @csrf
                <div class="row pt-5 mt-3 justify-content-center">
                    <div class="col-lg-12">
                        <h2 align="center" class="mt-5"><span style="color:#071e40">CONTACTO</span></h2>
                        <hr>
                    </div>

                    <!-- 1era fila -->
                    <div class="col-lg-5">
                        <label for="nombape" class="pt-3">Nombres y Apellidos</label>
                        <input type="text" class="form-control inp" name="nombape"
                            pattern="[A-Za-z][a-zA-ZàáâäãåąčćęèéêëėįìíîïłńòóôöõøùúûüųūÿýżźñçčšžÀÁÂÄÃÅĄĆČĖĘÈÉÊËÌÍÎÏĮŁŃÒÓÔÖÕØÙÚÛÜŲŪŸÝŻŹÑßÇŒÆČŠŽ∂ð ,.'-]{2,48}"
                            title="Ingrese su Nombre y APellido" id="nombape"
                            placeholder="Ingrese sus Nombres y Apellidos" required><br>
                    </div>

                    <div class="col-lg-5">
                        <label for="tlfFijo" class="pt-3">Teléfono Fijo</label>
                        <input type="text" class="form-control inp" id="tlfFijo" name="tlfFijo" pattern="[0-9]{7,10}"
                            title="Ingrese solo números del teléfono fijo" maxlength="10" minlength="7"
                            placeholder="Ingrese su teléfono fijo" required><br>
                    </div>
                    <!-- /1era fila -->

                    <!-- 2da fila -->
                    <div class="col-lg-5">
                        <label for="telefono" class="pt-3">Celular</label>
                        <input type="text" class="form-control inp" id="telefono" name="telefono" minlength="9"
                            maxlength="9" placeholder="Ingrese su Teléfono" onkeypress="return SoloNumeros(event);"
                            pattern="[9][0-9][0-9][0-9][0-9][0-9][0-9][0-9][0-9]"
                            title="El formato debe ser similar a 946696666" required><br>
                    </div>

                    <div class="col-lg-5">
                        <label for="email" class="pt-3">Email</label>
                        <input type="email" class="form-control inp" id="email" name="email"
                            placeholder="nombre@ejemplo.com" required><br>
                    </div>
                    <!-- /2da fila -->

                    <!-- 3era fila -->
                    <div class="col-lg-5">
                        <label for="empresa" class="pt-3">Empresa</label>
                        <input type="empresa" class="form-control inp" id="empresa" name="empresa"
                            placeholder="Ingrese el nombre de su empresa" required><br>
                    </div>


                    <div class="col-lg-5">
                        <label for="rubro" class="pt-3">Rubro de Empresa</label>
                        <select class="form-control inp" name="rubro" required>
                            <option value="" class="opt0">Elija una opci&oacute;n</option>
                            <option value="Construccion" class="opt1">Construcción</option>
                            <option value="Electricidad" class="opt2">Electricidad</option>
                            <option value="Hidrocarburos" class="opt3">Hidrocarburos</option>
                            <option value="Industrial" class="opt4">Industrial</option>
                            <option value="Ingenieria" class="opt5">Ingeniería</option>
                            <option value="Mineria" class="opt6">Minería</option>
                            <option value="Otros" class="opt7">Otros</option>
                        </select><br>
                    </div>

                    <!-- 4ta fila -->
                    <div class="col-lg-5">
                        <label for="ruc" class="pt-3">RUC</label>
                        <input type="text" class="form-control inp" id="ruc" name="ruc" maxlength="11" minlength="11"
                            pattern="[0-9]{11}" title="Ingrese un RUC válido de 11 dígitos"
                            placeholder="Ingrese el número RUC de su empresa" onkeypress="return SoloNumeros(event);"
                            required><br>
                    </div>


                    <div class="col-lg-5">
                        <label for="cargo" class="pt-3">Cargo</label>
                        <input type="text" class="form-control inp" id="cargo" name="cargo" minlength="3"
                            placeholder="Ingrese su cargo" required><br>
                    </div>

                    <!-- 5ta fila -->
                    <div class="col-lg-5">
                        <label for="cntPuestos" class="pt-3">Cantidad de puestos a buscar</label>
                        <input type="number" class="form-control inp" id="cntPuestos" minlength="1" name="cntPuestos"
                            placeholder="Ingrese la cantidad de puestos a buscar" required><br>
                    </div>


                    <div class="col-lg-5">
                        <label for="tipoPuesto" class="pt-3">Tipo de puesto a buscar</label>
                        <select class="form-control inp" name="tipoPuesto" required>
                            <option value="" class="opt0">Elija una opci&oacute;n</option>
                            <option value="Personal de base" class="opt1">Personal de base</option>
                            <option value="Mando medios" class="opt2">Mando medios</option>
                            <option value="Gerentes o Directivos" class="opt3">Gerentes o Directivos</option>
                            <option value="Profesional altamente especializado" class="opt4">Profesional altamente
                                especializado</option>
                            <option value="Otros" class="opt5">Otros</option>
                        </select><br>
                    </div>

                    <!-- 6ta fila -->
                    <div class="col-lg-10">
                        <label class="pt-4">Mensaje:</label>
                        <textarea class="form-control" rows="5" id="mensaje" minlength="2" name="mensaje"
                            placeholder="Ingrese su mensaje aquí..." required></textarea>
                        <br>

                        <div class="col text-center">
                            <span class="help-block"><button id="submit" type="submit" name="submit" value="Enviar"
                                    class="btn btn-warning btn-lg marginlastmin justify-content-center"> <span
                                        class="glyphicon icon-envelope"></span> <strong>
                                        Enviar</strong></button></span>
                        </div>
                        <p class="pt-3">Al Hacer clic en enviar, Usted manifiesta su consentimiento para que IBCORP
                            realice el tratamiento de sus datos personales, conforme a las <a href="terminos.html"
                                target="blank"> Condiciones y T&eacute;rminos detallados en la sección Pol&iacute;tica
                                de Tratamiento de Datos Personales.</a></p>
                    </div> <!-- /div comentario -->
                </div> <!-- /row -->
            </form>
            @if (session('alert'))
                <script>
                    alert("{{ session('alert') }}");
                </script>
            @endif
        </div><!-- /div container -->
    </div> <!-- /div contacto-->


    <footer>
        <div class="container">
            <div class="row pt-5 mt-3 justify-content-center">
                <div class="col-lg-5 justify-content-center">
                    <h6 align="center" class="mt-5" style="color:#FFFFFF;">NUESTRAS REDES SOCIALES</h6>
                    <hr class="parafooter">
                    <div class="text-center"><br>
                        <a href="https://www.facebook.com/ibgcorpoficial/"><span class="fab fa-facebook"
                                style="color:#FFFFFF;"></span></a>&nbsp;&nbsp;&nbsp;
                        <a href="https://www.linkedin.com/company/corporacion-ibgroup/"><span class="fab fa-linkedin-in"
                                style="color:#FFFFFF;"></span></a>&nbsp;&nbsp;&nbsp;
                        <a href="https://twitter.com/IBGroupConsulto"><span class="fab fa-twitter"
                                style="color:#FFFFFF;"></span></a>
                        <!--<a href="https://fab.com"><span class="fab fa-youtube"></span></a>-->
                    </div>
                </div> <!-- /div siguenos en: -->
                <div class="col-lg-5 mb-5 justify-content-center">
                    <h6 align="center" class="mt-5" style="color:#FFFFFF;">CONTACTO</h6>
                    <hr color="#FFFFFF">
                    <div class="text-center">
                        <p>
                            <span class="fas fa-envelope" style="color:#FFFFFF;"></span>
                            <a href="mailto:gestion@corporacionibgroup.pe"
                                style="color:#FFFFFF;">contacto@ibmaximiza.com</a>
                        </p>
                        <p><!--
      <span class="fas fa-phone" style="color:#FFFFFF;"></span>
      <span class="p-executive-coaching">(511) 748-5112</span></p> -->
                        <p>
                            <span class="fas fa-location-arrow" style="color:#FFFFFF;"></span>
                            <span class="p-executive-coaching">Av. Circunvalación Golf Los Incas , Nro 208, Torre 3
                                oficina 602B Santiago de Surco</span>
                        </p>
                    </div>
                </div> <!-- /div contacto -->
            </div>
        </div>
    </footer>
</body>

</html>
