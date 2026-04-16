<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>QCM Wolof - Tàggatu</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- CSS Exercice -->
  <link rel="stylesheet" href="<?= base_url('assets/exo1.css') ?>">
</head>

<body class="bg-light">

<!-- ================= NAVBAR ================= -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">

    <a class="navbar-brand" href="#">Muse-ak-Madam</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mainNavbar">
      <ul class="navbar-nav ms-auto">

        <!-- ===== MENU EXERCICES ===== -->
        <li class="nav-item dropdown fs-5 text-white">
          <a class="nav-link dropdown-toggle fs-5 text-dark"
             href="#"
             role="button"
             data-bs-toggle="dropdown"
             aria-expanded="false">
            Exercices
          </a>

          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="<?= base_url('C_exo1') ?>">Aji-jëfaan</a></li>
             <li><a class="dropdown-item" href="<?= base_url('C_exo2') ?>">Jëfaan</a></li>
            <li><a class="dropdown-item" href="<?= base_url('exo3') ?>"> Mottalaan(1)</a></li>
            <li><a class="dropdown-item" href="<?= base_url('exo4') ?>"> Mottalaan(2)</a></li>
            <li><a class="dropdown-item" href="<?= base_url('exo5') ?>">Nettalaan(1)</a></li>
            <li><a class="dropdown-item" href="<?= base_url('exo6') ?>">Nettalaan(2)</a></li>
               <li><a class="dropdown-item" href="<?= base_url('exo7') ?>">Tolluwaan</a></li>
                <li><a class="dropdown-item" href="<?= base_url('exo8') ?>">Santaanewaan</a></li>
                 <li><a class="dropdown-item" href="<?= base_url('exo9') ?>">Ndigalaan</a></li>
                   <li><a class="dropdown-item" href="<?= base_url('exo10') ?>">Aju-jamonool</a></li>
                     <li><a class="dropdown-item" href="<?= base_url('exo11') ?>">Aju-yéeneel</a></li>
                       <li><a class="dropdown-item" href="<?= base_url('exo12') ?>">Weesaan-wonni</a></li>
                         <li><a class="dropdown-item" href="<?= base_url('exo13') ?>">Weesaan-tàmmeel</a></li>
                           <li><a class="dropdown-item" href="<?= base_url('exo14') ?>">Sotti ak sotteed(1)</a></li>
                           <li><a class="dropdown-item" href="<?= base_url('exo15') ?>">Sotti ak sotteed(2)</a></li>
                           <li><a class="dropdown-item" href="<?= base_url('exo16') ?>">Sotti ak sotteed(3)</a></li>
                           <li><a class="dropdown-item" href="<?= base_url('exo17') ?>">Aji-jëf xameesul</a></li>
                           <li><a class="dropdown-item" href="<?= base_url('exo18') ?>">Waawal ak gàntal(1)</a></li>
                           <li><a class="dropdown-item" href="<?= base_url('exo19') ?>">Waawal ak gàntal(2)</a></li>
                           <li><a class="dropdown-item" href="<?= base_url('exo20') ?>">Waawal ak gàntal(3)</a></li>
                           
          </ul>
        </li>

        <!-- ===== MENU CORRECTIONS ===== -->
        <li class="nav-item dropdown fs-5 text-white">
          <a class="nav-link dropdown-toggle text-dark"
             href="#"
             role="button"
             data-bs-toggle="dropdown"
             aria-expanded="false">
            Corrections
          </a>

          <ul class="dropdown-menu dropdown-menu-end">
            <li>
              <a class="dropdown-item"
                 href="<?= base_url('assets/pdf/corrections_exercices_wolof.pdf') ?>"
                 target="_blank">
                📘 Corrections complètes (PDF)
              </a>
            </li>
          </ul>
        </li>
          <!-- ===== MENU TERMINOLOGIES===== -->
        <li class="nav-item dropdown fs-5 text-dark">
          <a class="nav-link dropdown-toggle text-dark"
             href="#"
             role="button"
             data-bs-toggle="dropdown"
             aria-expanded="false">
            Terminologies
          </a>

          <ul class="dropdown-menu dropdown-menu-end">
            <li>
              <a class="dropdown-item"
                 href="<?= base_url('assets/pdf/TERMINOLOGIES_TEERE_DEMALIN_WAXE MUSE_AK_MADAM.pdf') ?>"
                 target="_blank">
                📘 TERMINOLOGIES pdf
              </a>
            </li>
          </ul>
        </li>

      </ul>
    </div>
  </div>
</nav>

<!-- ================= CONTENU ================= -->
<div class="container-fluid">
  <div class="row min-vh-100">

    <!-- SIDEBAR GAUCHE -->
    <aside class="col-lg-2 bg-white border-end p-3">
      <h6>Progression</h6>
      <div class="card mt-3">
        <div class="card-body small">
          Question active
        </div>
      </div>
    </aside> 

    <!-- ================= MAIN ================= -->
    <main class="col-lg-7 col-md-6 p-4">
      <!-- ===== ENTÊTE LEÇON ===== -->
<div class="mb-4 p-4 rounded bg-white shadow-sm">
  <h6 class="mb-1 text-primary">
    Pàcc 1 : <span class="text-dark">Demalini waxe. Chapitre 1 : Les modes et modèles de conjugaison</span></h6>
<h6 class="mb-1 text-primary">Pàccaat 1 : <span class="text-dark">Nasin tegtal. Sous chapitre 1 : le mode indicatif   </span></h6> 
   <h6 class="mb-1 text-primary"> Nisar :   <span class="text-dark"> demal waxe ci aji-jëfaan. Objectif : conjuguer à ‘emphatique du sujet</span></h6> 
      
</div>


      <form id="qcmForm">

      

<!-- QUESTION 1 -->
<!-- QUESTION 1 -->
<div class="question question-active">
  <div class="question-box p-4 rounded">
    <h5>Tàggatu1 :</h5>
    <p class="text-primary fw-bold">
      Ma demal waxe « jàng » ci aji-jëfaan. <br>
        Je conjugue le verbe « apprendre » à l’emphatique du verbe.
</p>
  

      <p><strong>1.</strong></p>
      <label><input type="radio" name="q1[0]" value="Dama jàng"> Dama jàng</label><br>
      <label><input type="radio" name="q1[0]" value="Maa jàng"> Maa jàng</label><br>
      <label><input type="radio" name="q1[0]" value="Ma jàng"> Ma jàng</label>

      <hr>

      <p><strong>2.</strong></p>
      <label><input type="radio" name="q1[1]" value="Danga jàng"> Danga jàng</label><br>
      <label><input type="radio" name="q1[1]" value="Yaa jàng"> Yaa jàng</label><br>
      <label><input type="radio" name="q1[1]" value="Nga jàng"> Nga jàng</label>

      <hr>

      <p><strong>3.</strong></p>
      <label><input type="radio" name="q1[2]" value="Moo jàng"> Moo jàng</label><br>
      <label><input type="radio" name="q1[2]" value="Dafa jàng"> Dafa jàng</label><br>
      <label><input type="radio" name="q1[2]" value="Mu jàng"> Mu jàng</label>

      <hr>

      <p><strong>4.</strong></p>
      <label><input type="radio" name="q1[3]" value="Danu jàng"> Danu jàng</label><br>
      <label><input type="radio" name="q1[3]" value="Nu jàng"> Nu jàng</label><br>
      <label><input type="radio" name="q1[3]" value="Noo jàng"> Noo jàng</label>

      <hr>

      <p><strong>5.</strong></p>
      <label><input type="radio" name="q1[4]" value="Dangeen jàng"> Dangeen jàng</label><br>
      <label><input type="radio" name="q1[4]" value="Ngeen jàng"> Ngeen jàng</label><br>
      <label><input type="radio" name="q1[4]" value="Yeen a jàng"> Yeen a jàng</label>

      <hr>

      <p><strong>6.</strong></p>
      <label><input type="radio" name="q1[5]" value="Dañu jàng"> Dañu jàng</label><br>
      <label><input type="radio" name="q1[5]" value="Ñu jàng"> Ñu jàng</label><br>
      <label><input type="radio" name="q1[5]" value="Ñoo jàng"> Ñoo jàng</label>
  </div>
</div>

<!-- QUESTION 2 -->
<div class="question">
  <div class="question-box p-4 rounded">
    <h5>Tàggatu 2 :</h5>
    <p class="text-primary fw-bold">
       Ma sotti kàddu yi te jëfandikoo kuutlaay jëmm yi méngoo ak aji-jëfaan
</p>
    <p class="text-primary fw-bold">
      Je recopie les phrases en mettant les pronoms personnels emphatiques convenables.
    </p>

      <p>
        Man,
        (.... ) laaj waaye yaw,
        (.....) tontu.
      </p>

      <label>
        <input type="radio" name="q2[0]" value="Maa"> Maa
      </label>
      <label>
        <input type="radio" name="q2[0]" value="Dama"> Dama
      </label>

      <hr>

      <label>
        <input type="radio" name="q2[1]" value="Nga"> Nga
      </label>
      <label>
        <input type="radio" name="q2[1]" value="Danga"> Danga
      </label>
      <label>
        <input type="radio" name="q2[1]" value="Yaa"> Yaa
      </label>

      <hr>

      <p>
        Nun,
        (....) gàddu ndam li.
        Ñoom,
        (.....) lajj.
      </p>

      <label>
        <input type="radio" name="q2[2]" value="Nu"> Nu
      </label>
      <label>
        <input type="radio" name="q2[2]" value="Noo"> Noo
      </label>
      <label>
        <input type="radio" name="q2[2]" value="Danu"> Danu
      </label>

      <hr>

      <label>
        <input type="radio" name="q2[3]" value="Ñoo"> Ñoo
      </label>
      <label>
        <input type="radio" name="q2[3]" value="Dañu"> Dañu
      </label>

  </div>
</div>




<div class="text-end mt-4">
  <button type="button" id="nextBtn"
        class="btn btn-primary px-4"
        data-url="<?= base_url('C_exo1/save') ?>"
        data-finish="<?= base_url('C_exo1/finish') ?>">
    Page suivante
  </button>
</div>

</main>


    <!-- SIDEBAR DROITE -->
    <aside class="col-lg-3 bg-white border-start p-3">
      <h6>Navigation</h6>
      <div class="d-flex gap-2 mt-3">
        <button class="btn btn-outline-secondary btn-sm">1</button>
        <button class="btn btn-outline-secondary btn-sm">2</button>
        <button class="btn btn-outline-secondary btn-sm">3</button>
      </div>
    </aside>

  </div>
</div>

<!-- SCRIPTS -->
<script src="<?= base_url('assets/scriptes/script1.js') ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
