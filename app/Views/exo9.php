<?= $this->include('header.php') ?>

<main class="container mt-4">

<div class="mb-4 p-4 rounded bg-white shadow-sm">
  <h6 class="mb-1 text-primary">Njàng 9 : <span class="text-dark">ndigalaan</span></h6>
  <h6 class="mb-1 text-primary">Leçon 9 : <span class="text-dark"> L’obligatif</span></h6>
</div>

<!-- ================= QUESTION 1 ================= -->
<div class="question question-active">
<div class="question-box p-4 rounded">

<h5>Tàggatu 1</h5>
<p class="text-primary ">Ma demal waxe « am xam-xam » ci ndigalaan.</p>
<p class="text-primary ">
Je conjugue le verbe « avoir des connaissances » à l’obligatif.
</p>

<!-- Q1 -->
 <label><input type="radio" name="q1[0]" value="Ma am xam-xam"> Ma am xam-xam.</label><br>
<label><input type="radio" name="q1[0]" value="naa am xam-xam"> Naa am xam-xam</label><br>
<label><input type="radio" name="q1[0]" value="maa am xam-xam"> Maa am xam-xam</label>

<hr>

<!-- Q2 -->
 <label><input type="radio" name="q1[1]" value="Yaa am xam-xam."> Yaa am xam-xam.</label><br>
<label><input type="radio" name="q1[1]" value="nga am xam-xam"> Nga am xam-xam</label><br>
<label><input type="radio" name="q1[1]" value="nanga am xam-xam"> Nanga am xam-xam</label>

<hr>

<!-- Q3 -->
 <label><input type="radio" name="q1[2]" value="Moo am xam-xam"> Moo am xam-xam</label><br>
<label><input type="radio" name="q1[2]" value="mu am xam-xam"> Mu am xam-xam</label><br>
<label><input type="radio" name="q1[2]" value="na am xam-xam"> Na am xam-xam</label>

<hr>

<!-- Q4 -->
<label><input type="radio" name="q1[3]" value="nu am xam-xam"> Nu am xam-xam</label><br>
<label><input type="radio" name="q1[3]" value="nanu am xam-xam"> Nanu am xam-xam</label><br>
<label><input type="radio" name="q1[3]" value="Noo am xam-xam"> Noo am xam-xam</label>

<hr>

<!-- Q5 -->
<label><input type="radio" name="q1[4]" value="nangeen am xam-xam"> Nangeen am xam-xam</label><br>
<label><input type="radio" name="q1[4]" value="Noo am xam-xam."> Noo am xam-xam</label><br>
<label><input type="radio" name="q1[4]" value="ngeen am xam-xam"> Ngeen am xam-xam</label>

<hr>

<!-- Q6 -->
<label><input type="radio" name="q1[5]" value="ñoo am xam-xam"> Ñoo am xam-xam</label><br>
<label><input type="radio" name="q1[5]" value="Nañu am xam-xam"> Nañu am xam-xam</label><br>
<label><input type="radio" name="q1[5]" value="ñu am xam-xam"> Ñu am xam-xam</label>

</div>
</div>

<!-- ================= QUESTION 2 ================= -->
<div class="question">
<div class="question-box p-4 rounded">

<h5>Tàggatu 2</h5>
<p class="text-primary ">Ma sotti kàddu yi te jëfandikoo kuutlaay jëmm yi méngoo ak ndigalaan</p>
<p class="text-primary ">
 Je
recopie les phrases en mettant les pronoms personnels convenables pour
l’obligatif :.
</p>

<!-- Q7 -->
<p>(.....) buru.</p>
<label><input type="radio" name="q2[0]" value="jëndal"> Jëndal</label>
<label><input type="radio" name="q2[0]" value="nanga jënd"> Nanga jënd</label>

<hr>

<!-- Q8 -->
<p>(......) leen wax dëgg.</p>
<label><input type="radio" name="q2[1]" value="waxleen"> Waxleen</label>
<label><input type="radio" name="q2[1]" value="nangeen"> Nangeen</label>

</div>
</div>

<!-- ================= QUESTION 3 ================= -->
<div class="question">
<div class="question-box p-4 rounded">

<h5>Tàggatu 3</h5>
<p class="text-primary ">Ma soppi kàddu yi te jëfandikoo ndigalaan.</p>
<p class="text-primary ">
Je transforme les phrases à l’obligatif.
</p>

<!-- Q9 -->
<p>Ma dëglu</p>
<label><input type="radio" name="q3[0]" value="naa dëglu"> Naa dëglu</label><br>
<label><input type="radio" name="q3[0]" value="ma dëglu"> Ma dëglu</label>

<hr>

<!-- Q10 -->
<p>Nu ubbi sunu téere</p>
<label><input type="radio" name="q3[1]" value="nanu ubbi sunu téere"> Nanu ubbi sunu téere</label><br>
<label><input type="radio" name="q3[1]" value="danu ubbi sunu téere"> Danu ubbi sunu téere</label>

</div>
</div>

<!-- BOUTON -->
<div class="text-end mt-4">
<button type="button" id="nextBtn"
class="btn btn-primary px-4"
data-url="<?= base_url('exo9/save') ?>"
data-finish="<?= base_url('exo9/finish') ?>">
Page suivante
</button>
</div>

</main>

<script src="<?= base_url('assets/scriptes/script5.js') ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

