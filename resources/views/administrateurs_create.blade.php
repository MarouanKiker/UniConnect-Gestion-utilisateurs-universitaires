<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Uni Connect</title>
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
    <br><br>
    <section id="administrateur" class="administrateurs section">
      <div class="container" data-aos="fade-up" data-aos-delay="100">
          <div class="row gy-4">
              <div class="col-md-6">
                  <form action="{{ route('administrateurs.store') }}" method="post">
                      @csrf
                      
                      <div class="card">
                          <div class="card-header">Créer l'administrateur</div>
                          <div class="card-body">
                              <div class="mb-3">
                                  <label for="nom" class="form-label">Nom:</label>
                                  <input type="text" name="nom" class="form-control custom-input" placeholder="Votre nom" required>
                              </div>
      
                              <div class="mb-3">
                                  <label for="prenom" class="form-label">Prénom:</label>
                                  <input type="text" name="prenom" class="form-control custom-input" placeholder="Votre prénom" required>
                              </div>
      
                              <div class="mb-3">
                                  <label for="email" class="form-label">Email:</label>
                                  <input type="email" name="email" class="form-control custom-input" placeholder="Votre Email" required>
                              </div>
      
                              <div class="mb-3">
                                  <label for="motdepasse" class="form-label">Mot de passe:</label>
                                  <input type="password" name="motdepasse" class="form-control custom-input" placeholder="Votre mot de passe" required>
                              </div>
      
                              <button type="button" class="btn btn-success">Ajouter administrateur </button>
                          </div>
                      </div>
                  </form>
              </div>
              <div class="col-md-6">
                  <br><img src="../../img/admin.jpg" class="img-fluid" alt="Image">
              </div>
          </div>
      </div>
  </section>
  
  


 <section id="features-details" class="features-details section">


</section><!-- /Features Details Section -->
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