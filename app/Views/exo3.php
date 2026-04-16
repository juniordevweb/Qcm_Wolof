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
  <h6 class="mb-1 text-primary">Njàng 3 : <span class="text-dark">mottalaan</span></h6>
  <h6 class="mb-1 text-primary">Leçon 3 : <span class="text-dark">l’emphatique du complément</span></h6>
</div>

<!-- ================= TAGGATU 1 ================= -->
<div class="question question-active">
<div class="question-box p-4 rounded bg-primary bg-opacity-10">

<h5>Taggatu 1</h5>
<p class="fw-bold text-primary">
Ma demal waxe « dem Dakaar » ci mottalaan <br>
Je conjugue le verbe « aller
à Dakar » à l’emphatique du complément
</p>

<form>

<!-- 1 -->
<p><strong>1.</strong></p>
<label><input type="radio" name="q1[0]" value="Maa dem Dakaar"> Maa dem Dakaar</label><br>
<label><input type="radio" name="q1[0]" value="Dakaar laa dem"> Dakaar laa dem</label><br>
<label><input type="radio" name="q1[0]" value="Dama dem Dakaar"> Dama dem Dakaar</label>

<hr>

<!-- 2 -->
<p><strong>2.</strong></p>
<label><input type="radio" name="q1[1]" value="Yaa dem Dakaar"> Yaa dem Dakaar</label><br>
<label><input type="radio" name="q1[1]" value="Danga dem Dakaar"> Danga dem Dakaar</label><br>
<label><input type="radio" name="q1[1]" value="Dakaar nga dem"> Dakaar nga dem</label>

<hr>

<!-- 3 -->
<p><strong>3.</strong></p>
<label><input type="radio" name="q1[2]" value="Dafa dem Dakaar"> Dafa dem Dakaar</label><br>
<label><input type="radio" name="q1[2]" value="Moo dem Dakaar"> Moo dem Dakaar</label><br>
<label><input type="radio" name="q1[2]" value="Dakaar la dem"> Dakaar la dem</label>

<hr>

<!-- 4 -->
<p><strong>4.</strong></p>
<label><input type="radio" name="q1[3]" value="Dakaar lanu dem"> Dakaar lanu dem</label><br>
<label><input type="radio" name="q1[3]" value="Noo dem Dakaar"> Noo dem Dakaar</label><br>
<label><input type="radio" name="q1[3]" value="Danu dem Dakaar"> Danu dem Dakaar</label>

<hr>

<!-- 5 -->
<p><strong>5.</strong></p>
<label><input type="radio" name="q1[4]" value="Dangeen dem Dakaar"> Dangeen dem Dakaar</label><br>
<label><input type="radio" name="q1[4]" value="Dakaar ngeen dem"> Dakaar ngeen dem</label><br>
<label><input type="radio" name="q1[4]" value="Yeen a dem Dakaar"> Yeen a dem Dakaar</label>

<hr>

<!-- 6 -->
<p><strong>6.</strong></p>
<label><input type="radio" name="q1[5]" value="Ñoo dem Dakaar"> Ñoo dem Dakaar</label><br>
<label><input type="radio" name="q1[5]" value="Dañu dem Dakaar"> Dañu dem Dakaar</label><br>
<label><input type="radio" name="q1[5]" value="Dakaar lañu dem"> Dakaar lañu dem</label>

</form>
</div>
</div>

<!-- ================= TAGGATU 2 ================= -->
<div class="question">
<div class="question-box p-4 rounded bg-primary bg-opacity-10">

<h5>Taggatu 2</h5>
<p class="text-primary">Ma sotti kàddu yi te jëfandikoo kuutlaay jëmm yi méngoo ak mottalaan <br> Je
recopie les phrases en mettant les pronoms personnels convenables pour
l’emphatique du complément :
</p>
<form>
<p>Dëgg gu wér péng ..... wax</p>
<label><input type="radio" name="q2[0]" value="Yaa"> Yaa</label>
<label><input type="radio" name="q2[0]" value="nga"> nga</label>
<label><input type="radio" name="q2[0]" value="danga"> danga</label>

<hr>

<p>Mbir mu doy waar ..... dégg</p>
<label><input type="radio" name="q2[1]" value="maa"> maa</label>
<label><input type="radio" name="q2[1]" value="dama"> dama</label>
<label><input type="radio" name="q2[1]" value="laa"> laa</label>
</form>

</div>
</div>

<!-- ================= TAGGATU 3 ================= -->
<div class="question">
<div class="question-box p-4 rounded bg-primary bg-opacity-10">

<h5>Taggatu 3</h5>
<p class="text-primary">Ma soppi kàddu yi te jëfandikoo mottalaan. <br> Je transforme les phrases en
utilisant l’emphatique du complément.
</p>
<form>
<p>Maa dem Gàmbi</p>
<label><input type="radio" name="q3[0]" value="Dama dem Gàmbi"> Dama dem Gàmbi</label>
<label><input type="radio" name="q3[0]" value="Ma dem Gàmbi"> Ma dem Gàmbi</label>
<label><input type="radio" name="q3[0]" value="Gàmbi laa dem"> Gàmbi laa dem</label>

<hr>

<p>Dafa am xam-xam</p>
<label><input type="radio" name="q3[1]" value="Moo am xam-xam"> Moo am xam-xam</label>
<label><input type="radio" name="q3[1]" value="Xam-xam la am"> Xam-xam la am</label>
<label><input type="radio" name="q3[1]" value="Am na xam-xam"> Am na xam-xam</label>
</form>

</div>
</div>

<!-- ===== BOUTON ===== -->
<div class="text-end mt-4">
<button type="button" id="nextBtn"
class="btn btn-primary px-4"
data-url="<?= base_url('exo3/save') ?>"
data-finish="<?= base_url('exo3/finish') ?>">
Page suivante
</button>
</div>

</main>
</div>
</div>

<script src="<?= base_url('assets/scriptes/script3.js') ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
