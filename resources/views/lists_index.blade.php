<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>UniConnect </title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="../../img/logo.png" rel="icon">
  <link href="../dashboard/assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="../dashboard/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="../dashboard/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="../dashboard/assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="../dashboard/assets/vendor/quill/quill.snow.css" rel="stylesheet">
  <link href="../dashboard/assets/vendor/quill/quill.bubble.css" rel="stylesheet">
  <link href="../dashboard/assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="../dashboard/assets/vendor/simple-datatables/style.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="../dashboard/assets/css/style.css" rel="stylesheet">


</head>

<body>

  <!-- ======= Header ======= -->
  <header id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center justify-content-between">
      <a href="{{url('/')}}" class="logo d-flex align-items-center">
        <img src="../dashboard/assets/img/logo.png" alt="">
        <span class="d-none d-lg-block">UniConnect</span>
      </a>
      <i class="bi bi-list toggle-sidebar-btn"></i>
    </div><!-- End Logo -->

    
  

  </header><!-- End Header -->

  <!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">
      <li class="nav-item">
        <a class="nav-link " data-bs-target="#tables-nav" data-bs-toggle="collapse" href="tables-general.html" class="active">
          <i class="bi bi-layout-text-window-reverse"></i><span>General Tables</span><i class="bi bi-chevron ms-auto"></i>
            </a>
          </li>
          <li>
           
          </li>
        </ul>
      </li><!-- End Tables Nav -->

     

    
    </ul>

  </aside><!-- End Sidebar-->

  <main id="main" class="main">

    <div class="pagetitle">
      <h1>General Tables</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{url('/')}}">Home</a></li>
          <li class="breadcrumb-item">Tables</li>
          <li class="breadcrumb-item active">General</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
        <div class="col-lg-6">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Table Etudiants</h5>

              <!-- Default Table -->
              <table class="table">
                <thead>
                    <tr>
                         <th>Nom</th>
                        <th>Prenom</th>
                        <th>Email</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($etudiants as $etudiant)
                        <tr>
                            <td>{{ $etudiant->nom }}</td>
                            <td>{{ $etudiant->prenom }}</td>
                            <td>{{ $etudiant->email }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
              <!-- End Default Table Example -->
            </div>
          </div>

          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Liste d'annonce</h5>

              <!-- Dark Table -->
              <table class="table">
                <thead>
                    <tr>
                         <th>Titre</th>
                        <th>Description</th>
                        <th>Filiere</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($annonces as $annonce)
                        <tr>
                            <td>{{ $annonce->titre }}</td>
                            <td>{{ $annonce->description }}</td>
                            <td>{{ $annonce->filiere }}</td>
                 
                        </tr>
                    @endforeach
                </tbody>
            </table>
              <!-- End Dark Table -->

            </div>
          </div>

          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Table Admin</h5>
              <!-- Active Table -->
              <table class="table">
                <thead>
                    <tr>
                       
                        <th>Email</th>
                        <th>Nom</th>
                        <th>Prénom</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($administrateurs as $administrateur)
                        <tr>
                          
                            <td>{{ $administrateur->email }}</td>
                            <td>{{ $administrateur->nom }}</td>
                            <td>{{ $administrateur->prenom }}</td>
                 
                        </tr>
                    @endforeach
                </tbody>
            </table>
              <!-- End Active Table -->

            </div>
          </div>

          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Tables certificats</h5>
              <!-- Active Table -->
          <table class="table">
            <thead>
                <tr>
                    <th>Etudiant</th>
                    <th>type</th>
                    <th>Date de demande</th>
                    <th>Statut</th>


                </tr>
            </thead>
            <tbody>
              @foreach($certificats as $certificat)
              <tr>
                <td>{{ $certificat->etudiant->nom }}</td> <!-- Assuming 'nom' is the field for the student's name -->
                  <td>{{ $certificat->type }}</td>
                  <td>{{ $certificat->date_demande }}</td>
                  <td>{{ $certificat->statut }}</td>
              </tr>
          @endforeach
          
            </tbody>
        </table>
              <!-- End Tables without borders -->

            </div>
          </div>

          

        </div>

        <div class="col-lg-6">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Table Cours</h5>

              <!-- Table with stripped rows -->
              <table class="table">
                <thead>
                    <tr>
                         <th>Titre</th>
                        <th>Description</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cours as $cours)
                        <tr>
                            <td>{{ $cours->titre }}</td>
                            <td>{{ $cours->description }}</td>
                 
                        </tr>
                    @endforeach
                </tbody>
            </table>
              <!-- End Table with stripped rows -->

            </div>
          </div>

          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Table Professeur</h5>

              <!-- Table with hoverable rows -->
              <table class="table">
                <thead>
                    <tr>
                         <th>Nom</th>
                        <th>Prénom</th>
                        <th>Email</th>
                        
                    </tr>
                </thead>
                <tbody>
                    @foreach($professeurs as $professeur)
                        <tr>
                            <td>{{ $professeur->nom }}</td>
                            <td>{{ $professeur->prenom }}</td>
                            <td>{{ $professeur->email }}</td>
    
                        </tr>
                    @endforeach
                </tbody>
            </table>
              <!-- End Table with hoverable rows -->

            </div>
          </div>

          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Table portfolio</h5>
              <!-- Bordered Table -->
              <table class="table">
                <thead>
                    <tr>
                         <th>Titre</th>
                        <th>Description</th>
                        <th>Lien du Projet</th>
                        <th>Nom Etudiant</th>
    
                    </tr>
                </thead>
                <tbody>
                  @foreach($portfolios as $portfolio)
                  <tr>
                      <td>{{ $portfolio->titre }}</td>
                      <td>{{ $portfolio->description }}</td>
                      <td>{{ $portfolio->lien_project }}</td>
                      <td>{{ $portfolio->etudiant->nom }}</td> <!-- Assuming 'nom' is the field for the student's name -->
                  </tr>
              @endforeach
              
                </tbody>
            </table>
              

            </div>
          </div>

     

        </div>
      </div>
    </section>

  </main><!-- End #main -->


  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="../dashboard/assets/vendor/apexcharts/apexcharts.min.js"></script>
  <script src="../dashboard/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="../dashboard/assets/vendor/chart.js/chart.umd.js"></script>
  <script src="../dashboard/assets/vendor/echarts/echarts.min.js"></script>
  <script src="../dashboard/assets/vendor/quill/quill.js"></script>
  <script src="../dashboard/assets/vendor/simple-datatables/simple-datatables.js"></script>
  <script src="../dashboard/assets/vendor/tinymce/tinymce.min.js"></script>
  <script src="../dashboard/assets/vendor/php-email-form/validate.js"></script>

  <!-- Template Main JS File -->
  <script src="../dashboard/assets/js/main.js"></script>

</body>

</html>