<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>QCM – Exercice 6</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/exo1.css') ?>">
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
            <li><a class="dropdown-item" href="<?= base_url('exo6') ?>">Nettalaan(2_)</a></li>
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
    <aside class="col-lg-2 bg-white border-end p-3">
      <button class="btn btn-secondary btn-sm mb-3">← Retour</button>
      <div class="card">
        <div class="card-body">
          <h6>Exercice 6</h6>
          <p class="text-muted small">Le présentatif</p>
          <p class="small">Noté sur 10</p>
        </div>
      </div>
    </aside>

    <!-- CONTENU -->
    <main class="col-lg-7 p-4">
        <div class="mb-4 p-4 rounded bg-white shadow-sm">
  <h6 class="mb-1 text-primary"> Njàng 6: <span class="text-dark"> nekkaan.</span></h6> 
     <h6 class="mb-1 text-primary">Leçon 6 : <span class="text-dark">Le présentatif</span></h6> 
</div>

      <!-- QUESTION 1 -->
      <div class="question question-active">
        <div class="question-box p-4 rounded">
          <h5>Tàggatu 1</h5>
          <p class="fw-bold text-primary">Ma demal waxe «sangu »  ci nekkaan.. Ñaasal ci këralelu tontu li jub. </p>
            <p class="fw-bold text-primary">Je conjugue le verbe «se laver » au présentatif.</p>

          <form>
            <p><strong>1.</strong></p>
            <label><input type="radio" name="q1[0]" value="Maa ngi sangu"> Maa ngi sangu</label><br>
            <label><input type="radio" name="q1[0]" value="Maa sangu"> Maa sangu</label><br>
            <label><input type="radio" name="q1[0]" value="Dama sangu"> Dama sangu</label>

            <hr>
            <p><strong>2.</strong></p>
            <label><input type="radio" name="q1[1]" value="Danga sangu"> Danga sangu</label><br>
            <label><input type="radio" name="q1[1]" value="Mu ngi sangu"> Mu ngi sangu</label><br>
            <label><input type="radio" name="q1[1]" value="Yaa ngi sangu"> Yaa ngi sangu</label>

            <hr>
            <p><strong>3.</strong></p>
            <label><input type="radio" name="q1[2]" value="Mu ngi sangu"> Mu ngi sangu</label><br>
            <label><input type="radio" name="q1[2]" value="Danu sangu"> Danu sangu</label><br>
            <label><input type="radio" name="q1[2]" value="Yeen a ngi sangu"> Yeen a ngi sangu</label>

            <hr>
            <p><strong>4.</strong></p>
            <label><input type="radio" name="q1[3]" value="Dañu sangu"> Dañu sangu</label><br>
            <label><input type="radio" name="q1[3]" value="Noo sangu"> Noo sangu</label><br>
             <label><input type="radio" name="q1[3]" value="Nu ngi sangu"> Nu ngi sangu</label>

            <hr>
            <p><strong>5.</strong></p>
            <label><input type="radio" name="q1[4]" value="Nu ngi sangu"> Nu ngi sangu</label><br>
            <label><input type="radio" name="q1[4]" value="Yeen a ngi sangu"> Yeen a ngi sangu</label><br>
            <label><input type="radio" name="q1[4]" value="Dañu sangu"> Dañu sangu</label>

            <hr>
            <p><strong>6.</strong></p>
            <label><input type="radio" name="q1[5]" value="Ñoo sangu">Ñoo sangu</label><br>
            <label><input type="radio" name="q1[5]" value="Dañu sangu"> Dañu sangu</label><br>
            <label><input type="radio" name="q1[5]" value="Ñu ngi sangu"> Ñu ngi sangu</label>
          </form>
        </div>
      </div>

      <!-- QUESTION 2 -->
      <div class="question">
        <div class="question-box p-4 rounded">
          <h5>Tàggatu 2</h5>
          <p class="fw-bold text-primary">Ma sotti kàddu yi te jëfandikoo kuutlaay jëmm yi méngoo ak nekkaan : </p>
          <p class="fw-bold text-primary">Je recopie les phrases en mettant les pronoms personnels convenables pour le présentatif :</p>

          <form>
            <p>..... jàng bataaxal bi</p>
            <label><input type="radio" name="q2[0]" value="Maa ngi"> Maa ngi</label>
            <label><input type="radio" name="q2[0]" value="Dama"> Dama</label>

            <hr>
            <p>..... nuyu sunu xarit</p>
            <label><input type="radio" name="q2[1]" value="Danu"> Danu</label>
            <label><input type="radio" name="q2[1]" value="Nu ngi"> Nu ngi</label>
          </form>
        </div>
      </div>

      <!-- QUESTION 3 -->
      <div class="question">
        <div class="question-box p-4 rounded">
          <h5>Tàggatu 3</h5>
          <p class="fw-bold text-primary">Ma soppi kàddu yi te jëfandikoo nekkaan</p>
          <p class="fw-bold text-primary">. Je transforme les phrases en utilisant le présentatif.</p>

          <form>
            <p>Ma nafar njàng mi</p>
            <label><input type="radio" name="q3[0]" value="Maa"> Maa</label>
            <label><input type="radio" name="q3[0]" value="Maa ngi"> Maa ngi</label>
            <label><input type="radio" name="q3[0]" value="Dama"> Dama</label>

            <hr>
            <p>Yeen a def lu am solo</p>
            <label><input type="radio" name="q3[1]" value="Yeen a ngi"> Yeen a ngi</label>
            <label><input type="radio" name="q3[1]" value="Dangeen"> Dangeen</label>
            <label><input type="radio" name="q3[1]" value="Ngeen"> Ngeen</label>
          </form>
        </div>
      </div>

      <div class="text-end mt-4">
        <button type="button" id="nextBtn"
                class="btn btn-primary px-4"
                data-url="<?= base_url('exo6/save') ?>"
                data-finish="<?= base_url('exo6/finish') ?>">
          Page suivante
        </button>
      </div>

    </main>

    <aside class="col-lg-3 bg-white border-start p-3">
      <h6>Navigation</h6>
      <div class="d-flex gap-2 mt-3">
        <button class="btn btn-outline-dark btn-sm">1</button>
        <button class="btn btn-outline-dark btn-sm">2</button>
        <button class="btn btn-outline-dark btn-sm">3</button>
      </div>
    </aside>

  </div>
</div>

<script src="<?= base_url('assets/scriptes/script6.js') ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
