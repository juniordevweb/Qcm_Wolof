 <?= $this->include('header.php') ?>

<main class="container mt-4">

<div class="mb-4 p-4 rounded bg-white shadow-sm">
    <h6 class="text-primary mb-1">Njàng 11 : <span class="text-dark"> Nasin-aju-yéeneel</span></h6>  
    <h6 class="text-primary mb-1">Leçon 11 : <span class="text-dark"> Le subordinatif hypothétique</span></h6>
</div>

<form id="qcmForm">

<!-- ================= QUESTION 1 ================= -->
<div class="question question-active">
<div class="question-box p-4 rounded bg-primary-subtle  shadow-sm">


<h5>Tàggatu 1</h5>
<p class="text-primary fw-bold">Ma demal waxe « nekk/doon IEF » ci nasin-aju-yéeneel.</p>

<p class="text-primary fw-bold">Je conjugue le verbe « être IEF » au subordinatif hypothétique.</p>

<hr>
<label><input type="radio" name="q1[0]" value="Su ma nekkee IEF"> Su ma nekkee IEF</label><br>
<label><input type="radio" name="q1[0]" value="Bu ma nekkee IEF"> Bu ma nekkee IEF</label>

<hr>
<label><input type="radio" name="q1[1]" value="Soo nekkee IEF"> Soo nekkee IEF</label><br>
<label><input type="radio" name="q1[1]" value="Boo nekkee IEF"> Boo nekkee IEF</label>

<hr>
<label><input type="radio" name="q1[2]" value="Bu nekkee IEF"> Bu nekkee IEF</label><br>
<label><input type="radio" name="q1[2]" value="Su nekkee IEF"> Su nekkee IEF</label>

</div>
</div>

<!-- ================= QUESTION 2 ================= -->
<div class="question">
<div class="question-box p-4 rounded bg-primary-subtle border border-primary shadow-sm">


<h5>Tàggatu 2</h5>
<p class="text-primary">Ma soppi kàddu yi te jëfandikoo nasin-aju-yéeneel.</p>
<p class="text-primary ">
Je transforme les phrases en utilisant le subordinatif hypothétique.
</p>

<p>Ma dem Gine.</p>
<label><input type="radio" name="q2[0]" value="Su ma demee Gine"> Su ma demee Gine</label><br>
<label><input type="radio" name="q2[0]" value="Bi ma demee Gine"> Bi ma demee Gine</label>

<hr>

<p>Usmaan nek na Peresidãa.</p>
<label><input type="radio" name="q2[1]" value="Su Usmaan nekkee Peresidãa"> Su Usmaan nekkee Peresidãa</label><br>
<label><input type="radio" name="q2[1]" value="Bi Usmaan nekkee Peresidãa"> Bi Usmaan nekkee Peresidãa</label>

</div>
</div>

<!-- ================= BOUTON ================= -->
<div class="text-end mt-4">
<button type="button" id="nextBtn"
class="btn btn-primary px-4"
data-url="<?= base_url('exo11/save') ?>"
data-finish="<?= base_url('exo11/finish') ?>">
Page suivante
</button>
</div>

</form>
</main>

<script src="<?= base_url('assets/scriptes/script7.js') ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>