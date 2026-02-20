<!doctype html>
<html lang="es">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">

    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-59801623-1"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('js', new Date());
        gtag('config', 'UA-59801623-1');
    </script>

    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="IBHunters - Executive Search">

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css"
        integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <link rel="stylesheet" href="js/desliz_suave/deslizadorlinks.js">
    <link href="fontawesome-5.10.1/css/all.css" rel="stylesheet">
    <link href="css/ibcorpstyle.css" rel="stylesheet">
    <title>IBHunters - Executive Search</title>

    <style>
        body { font-family: "Montserrat", sans-serif; }
        .effect { transition: transform 0.4s ease-in-out 0.1s; }
        .transition { transform: scale(1.1); }
    </style>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>

    <script>
        $(document).ready(function () {
            $('.effect').hover(function () { $(this).addClass('transition'); }, function () { $(this).removeClass('transition'); });
            $(".ver-cont-PMBC, .ver-cont-GCC, .ver-cont-BRS, .ver-cont-AC").hide();
            $(".mas-infoPMBC").click(function () { $(".ver-cont-PMBC").toggle(); });
            $(".mas-infoGCC").click(function () { $(".ver-cont-GCC").toggle(); });
            $(".mas-infoBRS").click(function () { $(".ver-cont-BRS").toggle(); });
            $(".mas-infoAC").click(function () { $(".ver-cont-AC").toggle(); });
        });
        function SoloNumeros(evt) {
            var keynum = window.event ? evt.keyCode : evt.which;
            return (keynum > 47 && keynum < 58) || keynum == 8 || keynum == 13 || (alert("Ingresar solo numeros") && false);
        }
    </script>
</head>

<body id="cu">

    <div class="h-16">
        @include('Navegacion')
    </div>

    <div class="carousel slide" data-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active" data-interval="2500"><img src="img/slider2.jpg" class="d-block w-100" alt=""></div>
            <div class="carousel-item" data-interval="2500"><img src="img/slider3.jpg" class="d-block w-100" alt=""></div>
            <div class="carousel-item" data-interval="2500"><img src="img/slider4.jpg" class="d-block w-100" alt=""></div>
        </div>
    </div>

    <section id="nosotros">
        <div class="container">
            <div class="row pt-5 mt-3 justify-content-center">
                <div class="col-lg-10">
                    <h2 align="center" class="mt-5"><span style="color:#071e40">NOSOTROS</span></h2>
                    <hr>
                    <p class="text-justify">IBhunters es una unidad de negocio de IBCorp...</p>
                    <img src="img/procesoExitoso.jpg" class="effect img-fluid mx-auto d-block" alt="Proceso Exitoso - IBHunters">
                </div>
            </div>
        </div>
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
                </div>
            </div>
            </div>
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
                    <div class="col-lg-5">
                        <label for="nombape" class="pt-3">Nombres y Apellidos</label>
                        <input type="text" class="form-control inp" name="nombape" id="nombape" required><br>
                    </div>
                    <div class="col text-center">
                        <button id="submit" type="submit" class="btn btn-warning btn-lg"><strong>Enviar</strong></button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <footer>
        </footer>
</body>
</html>
