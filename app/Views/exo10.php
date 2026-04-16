<?= $this->include('header.php') ?>

<main class="container mt-4">

<div class="mb-4 p-4 rounded bg-white shadow-sm">
  <h6 class="mb-1 text-primary">Njàng 10 : <span class="text-dark"> Nasin-aju-jamonool</span></h6>
  <h6 class="mb-1 text-primary">Leçon 10 : <span class="text-dark"> Le subordinatif temporel</span></h6>
</div>

<!-- ================= QUESTION 1 ================= -->
<div class="question question-active">
<div class="question-box p-4 rounded">

<h5>Tàggatu 1</h5>
<p  class="text-primary">Ma demal waxe « nëw » ci nasin-aju-jamonool.</pack>
<p class="text-primary">
Je conjugue le verbe « venir » au subordinatif temporel.
</p>

<!-- Q1 -->
<label><input type="radio" name="q1[0]" value="bi ma nëwee"> Bi ma nëwee</label><br>
<label><input type="radio" name="q1[0]" value="ma nëw"> Ma nëw</label><br>
<label><input type="radio" name="q1[0]" value="dama nëw"> Dama nëw</label>

<hr>

<!-- Q2 -->
<label><input type="radio" name="q1[1]" value="nga nëw"> Nga nëw</label><br>
<label><input type="radio" name="q1[1]" value="danga nëw"> Danga nëw</label><br>
<label><input type="radio" name="q1[1]" value="bi nga nëwee"> Bi nga nëwee</label>

<hr>

<!-- Q3 -->
<label><input type="radio" name="q1[2]" value="bi mu nëwee"> Bi mu nëwee</label><br>
<label><input type="radio" name="q1[2]" value="dafa nëw"> Dafa nëw</label><br>
<label><input type="radio" name="q1[2]" value="mu nëw"> Mu nëw</label>

</div>
</div>

<!-- ================= QUESTION 2 ================= -->
<div class="question">
<div class="question-box p-4 rounded">

<h5>Tàggatu 2</h5>
<p class="text-primary ">Ma soppi kàddu yi te jëfandikoo nasin-aju jamonool.</p>
<p class="text-primary ">
Je transforme les phrases en utilisant le subordinatif temporel.
</p>

<!-- Q4 -->
<p>Nanu bind bataaxal.</p>
<label><input type="radio" name="q2[0]" value="nu bind"> Nu bind</label><br>
<label><input type="radio" name="q2[0]" value="bi nu bindee"> Bi nu bindee</label>

<hr>

<!-- Q5 -->
<p>Naa wax ak moom.</p>
<label><input type="radio" name="q2[1]" value="bi ma waxee ak moom"> Bi ma waxee ak moom</label><br>
<label><input type="radio" name="q2[1]" value="dama wax ak moom"> Dama wax ak moom</label>

</div>
</div>

<!-- ================= BOUTON ================= -->
<div class="text-end mt-4">
<button type="button" id="nextBtn"
class="btn btn-primary px-4"
data-url="<?= base_url('exo10/save') ?>"
data-finish="<?= base_url('exo10/finish') ?>">
Page suivante
</button>
</div>

</main>

<script src="<?= base_url('assets/scriptes/script7.js') ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


