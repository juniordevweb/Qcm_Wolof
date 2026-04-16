<?= $this->include('header.php') ?>

<main class="container mt-4">

<div class="mb-4 p-4 rounded bg-white shadow-sm">
  <h6 class="mb-1 text-primary">Njàng 8 : <span class="text-dark">santaanewaan.</span></h6>
  <h6 class="mb-1 text-primary">Leçon 8 : <span class="text-dark">L’impératif</span></h6>
</div>

<!-- ================= TÀGGATU 1 ================= -->
<div class="question question-active">
<div class="question-box p-4 rounded">

<h5>Tàggatu 1</h5>
<p class="fw-bold text-primary"> Ma demal waxe « jàng xam-xam» ci santaanewaan. Je</p>
<p class="fw-bold text-primary">
Je conjugue le verbe « apprendre des connaissances » à l’impératif.
</p>

<!-- Q1 -->
<p>1</p>
<label><input type="radio" name="q1[0]" value="ma jàng xam-xam"> Ma jàng xam-xam</label><br>
<label><input type="radio" name="q1[0]" value="dama jàng xam-xam"> Dama jàng xam-xam</label><br>
<label><input type="radio" name="q1[0]" value="Jàngal xam-xam ">Jàngal xam-xam</label>

<hr>

<!-- Q2 -->
<p>2</p>
<label><input type="radio" name="q1[1]" value="ngeen jàng xam-xam"> Ngeen jàng xam-xam</label><br>
<label><input type="radio" name="q1[1]" value="jàngleen xam-xam"> Jàngleen xam-xam</label>

</div>
</div>

<!-- ================= TÀGGATU 2 ================= -->
<div class="question">
<div class="question-box p-4 rounded">

<h5>Tàggatu 2</h5>
<p class="fw-bold text-primary">Ma soppi kàddu yi te jëfandikoo santaanewaan.</p>
<p class="fw-bold text-primary">
Je transforme les phrases en utilisant l’impératif.
</p>

<!-- Q3 -->
<p>Yaa ngi bind ci sa arduwaas.</p>
<p>(Nga bind / Bindal) ci sa arduwaas.</p>
<label><input type="radio" name="q2[0]" value="nga bind"> Nga bind</label>
<label><input type="radio" name="q2[0]" value="bindal"> Bindal</label>

<hr>

<!-- Q4 -->
<p>Yeen a ngi wax dëgg.</p>
<p>(Waxleen / Yeen a) wax dëgg.</p>
<label><input type="radio" name="q2[1]" value="waxleen"> Waxleen</label>
<label><input type="radio" name="q2[1]" value="yeen a"> Yeen a</label>

</div>
</div>

<!-- ================= BOUTON ================= -->
<div class="text-end mt-4">
<button type="button" id="nextBtn"
class="btn btn-primary px-4"
data-url="<?= base_url('exo8/save') ?>"
data-finish="<?= base_url('exo8/finish') ?>">
Page suivante
</button>
</div>

</main>

<script src="<?= base_url('assets/scriptes/script7.js') ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
