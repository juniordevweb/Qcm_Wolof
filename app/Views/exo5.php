<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>QCM - Test</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="<?= base_url('assets/exo1.css')?>">

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" 
  integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <link rel="stylesheet" href="exo1.css">
</head>

<body class="bg-light">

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


<div class="container-fluid">
  <div class="row min-vh-100">

    <!-- COLONNE GAUCHE -->
    <aside class="col-lg-2 col-md-3 bg-white border-end p-3">
      <button class="btn btn-secondary btn-sm mb-3">← Retour</button>

      <div class="card">
        <div class="card-body">
          <h6>Tàggatu 1</h6>
          <p class="text-muted small">Pas encore répondu</p>
          <p class="small">Noté sur 1,00</p>
          <a href="#" class="small">Marquer la question</a>
        </div>
      </div>
    </aside>

    <!-- CONTENU CENTRAL -->
    <main class="col-lg-7 col-md-6 p-4">

<div class="mb-4 p-4 rounded bg-white shadow-sm">
  <h6 class="text-primary">Njàng 5 : <span class="text-dark">nettalaan</span></h6>
  <h6 class="text-primary">Leçon 5 : <span class="text-dark">le narratif</span></h6>
</div>

<!-- ================= TÀGGATU 1 ================= -->
<div class="question question-active">
<div class="question-box p-4 rounded bg-primary bg-opacity-10">


<h5>Tàggatu 1</h5>
<p class="fw-bold text-primary">
Ma demal waxe « gis gaynde » ci nettalaan. <br>
Je conjugue le verbe « voir un lion » au narratif.
</p>

<hr>

<p><strong>1.</strong></p>
<label><input type="radio" name="q1[0]" value="Maa gis gaynde"> Maa gis gaynde</label><br>
<label><input type="radio" name="q1[0]" value="Dama gis gaynde"> Dama gis gaynde</label><br>
<label><input type="radio" name="q1[0]" value="Ma gis gaynde"> Ma gis gaynde</label>

<hr>

<p><strong>2.</strong></p>
<label><input type="radio" name="q1[1]" value="Danga gis gaynde"> Danga gis gaynde</label><br>
<label><input type="radio" name="q1[1]" value="Nga gis gaynde"> Nga gis gaynde</label><br>
<label><input type="radio" name="q1[1]" value="Yaa gis gaynde"> Yaa gis gaynde</label>

<hr>

<p><strong>3.</strong></p>
<label><input type="radio" name="q1[2]" value="Moo gis gaynde"> Moo gis gaynde</label><br>
<label><input type="radio" name="q1[2]" value="Dafa gis gaynde"> Dafa gis gaynde</label><br>
<label><input type="radio" name="q1[2]" value="Mu gis gaynde"> Mu gis gaynde</label>

<hr>

<p><strong>4.</strong></p>
<label><input type="radio" name="q1[3]" value="Nu gis gaynde"> Nu gis gaynde</label><br>
<label><input type="radio" name="q1[3]" value="Danu gis gaynde"> Danu gis gaynde</label><br>
<label><input type="radio" name="q1[3]" value="Noo gis gaynde"> Noo gis gaynde</label>

<hr>

<p><strong>5.</strong></p>
<label><input type="radio" name="q1[4]" value="Yeen gis gaynde"> Yeen gis gaynde</label><br>
<label><input type="radio" name="q1[4]" value="Ngeen gis gaynde"> Ngeen gis gaynde</label><br>
<label><input type="radio" name="q1[4]" value="Yeen a gis gaynde"> Yeen a gis gaynde</label>

<hr>

<p><strong>6.</strong></p>
<label><input type="radio" name="q1[5]" value="Ñu gis gaynde"> Ñu gis gaynde</label><br>
<label><input type="radio" name="q1[5]" value="Dañu gis gaynde"> Dañu gis gaynde</label><br>
<label><input type="radio" name="q1[5]" value="Ñoo gis gaynde"> Ñoo gis gaynde</label>

</div>
</div>


<!-- ===== TÀGGATU 2 ===== -->
<div class="question">
<div class="question-box p-4 rounded bg-primary bg-opacity-10">

<h5>Tàggatu 2</h5>
<p class="text-primary">2 : Ma sotti kàddu yi te jëfandikoo kuutlaay jëmm yi méngoo ak
nattalaan . <br>
Je recopie les phrases en mettant les pronoms personnels
convenables pour le narratif.</p>

<p>....... dem ekool, gis fa ay tubaab (......) toog ci biir kalaas yi.</p>
<div class="container">
  <div class="row">
    <div class="col-12 col-sm-6 col-lg-6 col-md-6">
      <label><input type="radio" name="q2[0]" value="Ma"> Ma</label><br>
<label><input type="radio" name="q2[0]" value="Maa"> Maa</label><br>
<label><input type="radio" name="q2[0]" value="Dama"> Dama</label>
    </div>
    <hr>
    <div class="col-12 col-sm-6 col-lg-6 col-md-6">
      <label><input type="radio" name="q3[0]" value="dañu"> dañu</label><br>
<label><input type="radio" name="q3[0]" value="ñu"> ñu</label><br>
<label><input type="radio" name="q3[0]" value="ñoo"> ñoo</label>
    </div>
  </div>
</div>

</div>
</div>

<!-- ===== TÀGGATU 3 ===== -->
<div class="question">
<div class="question-box p-4 rounded bg-primary bg-opacity-10">

<h5>Tàggatu 3</h5>
<p class="text-primary">Ma soppi kàddu yi te jëfandikoo nettalaan.  <br>
Je transforme les phrases en utilisant le narratif.</p>
<hr>

<div class="container">
  <div class="row">
    <div class="col-12  col-sm-6 col-lg-6 col-md-6">
      <p>Téere laa jàng./ J’ai lu un livre.</p>
<p>...... jàng téere.</p>
      <label><input type="radio" name="q4[0]" value="Ma"> Ma</label><br>
<label><input type="radio" name="q4[0]" value="Maa"> Maa</label><br>
<label><input type="radio" name="q4[0]" value="Dama"> Dama</label>

    </div>
    <hr>
    <div class="col-12  col-sm-6 col-lg-6 col-md-6">
      Danga nëw démb./ Tu es venu hier.
      <P>(......) nëw démb.</P>
      <label><input type="radio" name="q5[0]" value="Yaw">Yaw</label><br>
<label><input type="radio" name="q5[0]" value="Yaa"> Yaa</label><br>
<label><input type="radio" name="q5[0]" value="Nga"> Nga</label>

    </div>
  </div>
</div>


</div>
</div>

<div class="text-end mt-4">
<button type="button" id="nextBtn"
  class="btn btn-primary px-4"
  data-url="<?= base_url('exo5/save') ?>"
  data-finish="<?= base_url('exo5/finish') ?>">
  Page suivante
</button>
</div>

</main>
</div>
</div>

<script src="<?= base_url('assets/scriptes/script5.js') ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
