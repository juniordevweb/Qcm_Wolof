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
          <h6>Question 1</h6>
          <p class="text-muted small">Pas encore répondu</p>
          <p class="small">Noté sur 1,00</p>
          <a href="#" class="small">Marquer la question</a>
        </div>
      </div>
    </aside>

    <!-- CONTENU CENTRAL -->
    <main class="col-lg-7 col-md-6 p-4">

<div class="mb-4 p-4 rounded bg-white shadow-sm">
  <h6 class="text-primary">Njàng 4 :
    <span class="text-dark">mottalaan : « nekk » ak « doon »</span>
  </h6>
  <h6 class="text-primary">Leçon 4 :
    <span class="text-dark">l’emphatique du complément</span>
  </h6>
</div>

<form id="quizForm">

<!-- ================= TAGGATU 1 ================= -->
<div class="question question-active">
<div class="question-box p-4 rounded bg-primary bg-opacity-10">

<h5>Tàggatu 1</h5>
<p class="fw-bold text-primary">
  Ma demal waxe «doon sa-Senegaal » ci mottalaan <br>Je conjugue « être Sénégalais » à l’emphatique du complément.
</p>

<!-- 1 -->
<p>1</p>
<label><input type="radio" name="q1[0]" value="Maa nekk saa-Senegaal"> Maa nekk saa-Senegaal</label><br>
<label><input type="radio" name="q1[0]" value="Ma doon saa-Senegaal"> Ma doon saa-Senegaal</label><br>
<label><input type="radio" name="q1[0]" value="Saa-Senegaal laa"> Saa-Senegaal laa</label>
<hr>

<!-- 2 -->
<p>2</p>
<label><input type="radio" name="q1[1]" value="Yaa nekk saa-Senegaal"> Yaa nekk saa-Senegaal</label><br>
<label><input type="radio" name="q1[1]" value="Saa-Senegaal nga"> Saa-Senegaal nga</label><br>
<label><input type="radio" name="q1[1]" value="Nga doon saa-Senegaal"> Nga doon saa-Senegaal</label>

<hr>

<!-- 3 -->
<p>3</p>
<label><input type="radio" name="q1[2]" value="Saa-Senegaal la"> Saa-Senegaal la</label><br>
<label><input type="radio" name="q1[2]" value="Mu nekk saa-Senegaal"> Mu nekk saa-Senegaal</label><br>
<label><input type="radio" name="q1[2]" value="Mu doon saa-Senegaal"> Mu doon saa-Senegaal</label>

<hr>

<!-- 4 -->
<p>4</p>
<label><input type="radio" name="q1[3]" value="Nu nekk saa-Senegaal"> Nu nekk saa-Senegaal</label><br>
<label><input type="radio" name="q1[3]" value="Nu doon saa-Senegaal"> Nu doon saa-Senegaal</label><br>
<label><input type="radio" name="q1[3]" value="Saa-Senegaal lanu"> Saa-Senegaal lanu</label>

<hr>

<!-- 5 -->
<p>5</p>
<label><input type="radio" name="q1[4]" value="Ngeen nekk saa-Senegaal"> Ngeen nekk saa-Senegaal</label><br>
<label><input type="radio" name="q1[4]" value="Saa-Senegaal ngeen"> Saa-Senegaal ngeen</label><br>
<label><input type="radio" name="q1[4]" value="Ngeen doon saa-Senegaal"> Ngeen doon saa-Senegaal</label>

<hr>

<!-- 6 -->
<p>6</p>
<label><input type="radio" name="q1[5]" value="Saa-Senegaal lañu"> Saa-Senegaal lañu</label><br>
<label><input type="radio" name="q1[5]" value="Ñu nekk saa-Senegaal"> Ñu nekk saa-Senegaal</label><br>
<label><input type="radio" name="q1[5]" value="Ñu doon saa-Senegaal"> Ñu doon saa-Senegaal</label>

</div>
</div>

<!-- ================= TAGGATU 2 ================= -->
<div class="question">
<div class="question-box p-4 rounded bg-primary bg-opacity-10">

<h5>Tàggatu 2</h5>
<p class="text-primary">Ma sotti kàddu yi te jëfandikoo kuutlaay jëmm yi méngoo ak
mottalaan. <br> Je recopie les phrases en mettant les pronoms personnels
convenables pour l’emphatique du complément :
</p>

<p>Dakaar ....... nekk</p>
<label><input type="radio" name="q2[0]" value="maa"> maa</label>
<label><input type="radio" name="q2[0]" value="laa"> laa</label>
<label><input type="radio" name="q2[0]" value="dama"> dama</label>

<hr>

<p>Baykat bu mag ......</p>
<label><input type="radio" name="q2[1]" value="yaa"> yaa</label>
<label><input type="radio" name="q2[1]" value="nga"> nga</label>
<label><input type="radio" name="q2[1]" value="danga"> danga</label>

<hr>

<p>Ay Saa-Gambi ......</p>
<label><input type="radio" name="q2[2]" value="danu">danu</label>
<label><input type="radio" name="q2[2]" value="noo"> noo</label>
<label><input type="radio" name="q2[2]" value="lanu"> lanu</label>


</div>
</div>

<!-- ================= TAGGATU 3 ================= -->
<div class="question">
<div class="question-box p-4 rounded bg-primary bg-opacity-10">

<h5>Tàggatu 3</h5>
<p class="text-primary"> Ma soppi kàddu yi te jëfandikoo mottalaan. <br> Je transforme les phrases
en utilisant l’emphatique du complément</p>

<p>Jàmbaar ......</p>
<label><input type="radio" name="q3[0]" value="maa"> maa</label>
<label><input type="radio" name="q3[0]" value="laa"> laa</label>
<label><input type="radio" name="q3[0]" value="dama"> dama</label>

<hr>

<p>Dof ......</p>
<label><input type="radio" name="q3[1]" value="moo"> moo</label>
<label><input type="radio" name="q3[1]" value="dafa"> dafa</label>
<label><input type="radio" name="q3[1]" value="la"> la</label>

</div>
</div>

<div class="text-end mt-4">
<button
  type="button"
  id="nextBtn"
  class="btn btn-primary px-4"
  data-url="<?= base_url('exo4/save') ?>"
  data-finish="<?= base_url('exo4/finish') ?>">
  Page suivante
</button>
</div>

</form>

</main>
</div>
</div>

<script src="<?= base_url('assets/scriptes/script4.js') ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
