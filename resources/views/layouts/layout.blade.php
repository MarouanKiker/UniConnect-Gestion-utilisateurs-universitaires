<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Index - Uni Connect</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="../../img/logo.png" rel="icon">
  <link href="../../img/apple-touch-icon.png" rel="apple-touch-icon">


  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Inter:wght@100;200;300;400;500;600;700;800;900&family=Nunito:ital,wght@0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="../../vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="../../vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="../../vendor/aos/aos.css" rel="stylesheet">
  <link href="../../vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="../../vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="../../css/main.css" rel="stylesheet">

</head>

<body class="index-page">

  <header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">

      <a href="{{url('/')}}" class="logo d-flex align-items-center me-auto">
        <img src="../../img/logo.png" alt="">
        <h1 class="sitename">Uni Connect</h1>
      </a>

      <nav id="navmenu" class="navmenu">
         <ul>
          <li><a href="{{url('/')}}" class="">Home</a></li>
          <li><a href="{{url('/etudiants/create')}}" >Etudiant</a></li>
          <li><a href="{{url('/certificats/create')}} ">Certificat</a></li>
          <li><a href="{{url('/annonces/create')}} ">Annonce Emploie</a></li>
          <li><a href="{{url('/portfolios/create')}} " >Portfolio</a></li>
          <li><a href="{{url('/professeurs/create')}}">Professeur</a></li>
          <li><a href="{{url('/cours/create')}}">Cours</a></li>
         </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

      <a class="btn-getstarted" href="{{url('/lists')}}">Dashboard</a>

    </div>
  </header>

  <main class="main">

    <!-- Hero Section -->
    <section id="hero" class="hero section">
      <div class="hero-bg">
        <!-- hadi l background-->
        <img src="../../img/umpo.jpg" alt="">
      </div>
      <div class="container text-center">
        <div class="d-flex flex-column justify-content-center align-items-center">
          <h1 data-aos="fade-up" class="">Welcome to <span>Uni Connect</span></h1>
          <p data-aos="fade-up" data-aos-delay="100" class="">Bienvenue dans notre système
             révolutionnaire de gestion des utilisateurs pour le monde académique ! Connectez 
             de manière transparente les étudiants, les administrateurs et  les professeurs grâce à notre plateforme complète. Avec des fonctionnalités telles que 
              les portfolios étudiants, 
            la gestion des certificats, les annonces d'emploi, les listes de cours et
             l'administration des utilisateurs, nous permettons aux universités de prospérer 
             à l'ère numérique. Rejoignez-nous pour façonner l'avenir de l'éducation !<br></p>
          <div class="d-flex" data-aos="fade-up" data-aos-delay="200">
            <a href="{{url('/administrateurs/create')}}" class="btn-get-started">Ajouter un Administrateur</a>
          </div>
        </div>
      </div>
    </section><!-- /Hero Section -->

   <!-- Localisation Section -->
    <section id="localisation" class="localisation section">
      <div class="container">
        <div class="row gy-4">
          <div class="col-lg-12">
            <h2 class="section-title" data-aos="fade-up">Localisation</h2>
            <div class="map-responsive" data-aos="fade-up">
              <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3282.1789972359934!2d-1.9015088253554842!3d34.65018217293766!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xd787ca31c44b0b3%3A0x49a225623fcafd20!2sUniversity%20Mohammed%20Premier!5e0!3m2!1sfr!2sma!4v1715770531396!5m2!1sfr!2sma" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>
          </div>
        </div>
      </div>
    </section><!-- /Localisation Section -->

  </main>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="../../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="../../vendor/php-email-form/validate.js"></script>
  <script src="../../vendor/aos/aos.js"></script>
  <script src="../../vendor/glightbox/js/glightbox.min.js"></script>
  <script src="../../vendor/swiper/swiper-bundle.min.js"></script>

  <!-- Main JS File -->
  <script src="../../js/main.js"></script>

</body>

</html>
