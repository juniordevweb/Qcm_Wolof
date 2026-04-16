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
          <h6>taggatu 1 :</h6>
          <p class="text-muted small">Pas encore répondu</p>
          <p class="small">Noté sur 1,00</p>
          <a href="#" class="small">Marquer la question</a>
        </div>
      </div>
    </aside>

    <!-- CONTENU CENTRAL -->
    <main class="col-lg-7 col-md-6 p-4">
      <div class="mb-4 p-4 rounded bg-white shadow-sm">
  <h6 class="mb-1 text-primary">
    Njàng 2 : <span class="text-dark">jëfaan.</span></h6> 
     <h6 class="mb-1 text-primary">Leçon 2 : <span class="text-dark"> L’emphatique du verbe </span> </h6>   
</div>
        <!-- QUESTION 1 -->
<div class="question question-active">
  <div class="question-box p-4 rounded">
    <h5>taggatu 1 : :</h5>
    <p class="text-primary fw-bold">
      	Ma demal waxe «jóg » ci jëfaan , Ñaasal ci këralelu tontu li jub. </p>
        <p class="text-primary fw-bold"> Je conjugue le verbe « se lever » à l’emphatique du verbe.</p>
        
   

    <form>
      <p><strong>1.</strong></p>
      
      <label><input type="radio" name="q1[0]" value="Maa jóg"> Maa jóg</label><br>
      <label><input type="radio" name="q1[0]" value="Ma jóg"> Ma jóg</label><br>
      <label><input type="radio" name="q1[0]" value="Dama jóg"> Dama jóg</label>

      <hr>
      <p><strong>2.</strong></p>
      <label><input type="radio" name="q1[1]" value="Jóg nga"> Jóg nga</label><br>
      <label><input type="radio" name="q1[1]" value="Danga jóg"> Danga jóg</label><br>
      <label><input type="radio" name="q1[1]" value="Yaa jóg"> Yaa jóg</label>

      <hr>
      <p><strong>3.</strong></p>
      <label><input type="radio" name="q1[2]" value="Moo jóg"> Moo jóg</label><br>
      <label><input type="radio" name="q1[2]" value="Dafa jóg"> Dafa jóg</label><br>
      <label><input type="radio" name="q1[2]" value="Mu jóg"> Mu jóg</label>

      <hr>
      <p><strong>4.</strong></p>
      
      <label><input type="radio" name="q1[3]" value="Danu jóg"> Danu jóg</label><br>
      <label><input type="radio" name="q1[3]" value="Noo jóg"> Noo jóg</label><br>
      <label><input type="radio" name="q1[3]" value="Nu jóg"> Nu jóg</label>

      <hr>
      <p><strong>5.</strong></p>
      
      <label><input type="radio" name="q1[4]" value="Ngeen jóg"> Ngeen jóg</label><br>
      <label><input type="radio" name="q1[4]" value="Yeen a jóg"> Yeen a jóg</label><br>
      <label><input type="radio" name="q1[4]" value="Dangeen jóg"> Dangeen jóg</label>

      <hr>
      <p><strong>6.</strong></p>
      <label><input type="radio" name="q1[5]" value="Ñoo jóg"> Ñoo jóg</label><br>
      <label><input type="radio" name="q1[5]" value="Dañu jóg"> Dañu jóg</label><br>
      <label><input type="radio" name="q1[5]" value="Ñu jóg"> Ñu jóg</label>
    </form>
  </div>
</div>

<!-- QUESTION 2 -->
<div class="question">
  <div class="question-box p-4 rounded">
    <h5>taggatu 2 :</h5>
      <p class="text-primary fw-bold"> Ma sotti kàddu yi te jëfandikoo kuutlaay jëmm yi méngoo ak jëfaan . <br>
      Je recopie les phrases en mettant les pronoms personnels convenables pour l’emphatique du verbe </p>
    <form>
      <p>..... seetaan tele</p>
      <label><input type="radio" name="q2[0]" value="Moo"> Moo</label>
      <label><input type="radio" name="q2[0]" value="Dafa"> Dafa</label>
      <label><input type="radio" name="q2[0]" value="Mu"> Mu</label>

      <hr>

      <p>..... dem ekool</p>
      <label><input type="radio" name="q2[1]" value="Dañu"> Dañu</label>
      <label><input type="radio" name="q2[1]" value="Ñu"> Ñu</label>
      <label><input type="radio" name="q2[1]" value="Ñoo"> Ñoo</label>
    </form>
  </div>
</div>

<!-- QUESTION 3 -->
<div class="question">
  <div class="question-box p-4 rounded">
    <h5>taggatu 3 :</h5>
    <p class="text-primary">Ma soppi kàddu yi te jëfandikoo jëfaan. <br>
    . Je transforme les phrases en utilisant l’emphatique du verbe.</p>
    <form>
      <p>Maa dem ekool</p>
      <label><input type="radio" name="q3[0]" value="Dama dem"> Dama dem</label>
      <label><input type="radio" name="q3[0]" value="Ma dem"> Ma dem</label>
      <label><input type="radio" name="q3[0]" value="Dem naa"> Dem naa</label>

      <hr>

      <p>Moo wax dëgg</p>
      <label><input type="radio" name="q3[1]" value="Mu wax"> Mu wax</label>
      <label><input type="radio" name="q3[1]" value="Dafa wax"> Dafa wax</label>
      <label><input type="radio" name="q3[1]" value="Wax na"> Wax na</label>
    </form>
  </div>
</div>

<div class="text-end mt-4">
  <button type="button" id="nextBtn"
        class="btn btn-primary px-4"
        data-url="<?= base_url('C_exo2/save') ?>"
        data-finish="<?= base_url('C_exo2/finish') ?>">
  Page suivante
</button>


</div>


      
    </main>

    
    <!-- COLONNE DROITE -->
    <aside class="col-lg-3 col-md-3 bg-white border-start p-3">
      <h6>Navigation du test</h6>

      <div class="d-flex flex-wrap gap-2 mt-3">
        <button class="btn btn-outline-dark btn-sm">1</button>
        <button class="btn btn-outline-dark btn-sm">2</button>
        <button class="btn btn-outline-dark btn-sm">3</button>
   
      </div>

      <a href="#" class="d-block mt-4 text-primary">Terminer le test...</a>
    </aside>

  </div>
</div>
<script src="<?= base_url('assets/scriptes/script2.js') ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="script.js"></script>
</body>
</html>
