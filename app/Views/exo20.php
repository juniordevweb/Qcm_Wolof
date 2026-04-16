<?= $this->include('header.php') ?>

<main class="container mt-4">

<div class="mb-4 p-4 rounded bg-white shadow-sm">
    <h6 class="text-primary">Njàng 20 <span class="text-dark">Waawal, gàntal ak « agu »</span></h6>
    <h6 class="text-primary">Leçon : <span class="text-dark">La négation avec « agu »</span></h6>
</div>

<!-- ================= TÀGGATU 1 ================= -->
<div class="question question-active">
    <div class="p-4 rounded bg-primary bg-opacity-10">
        <h5>Tàggatu 1</h5>
        <p class="text-primary">Ma soppi kàddu yi te jëfandikoo gàntal ak « agu ».</p>
             <p class="text-primary">Je transforme les phrases en utilisant la négation avec « agu ».</p>

        <p>Ray nanu xar mi.</p>
        <label><input type="radio" name="q1[0]" value="rayunu xar mi"> Rayunu xar mi</label><br>
        <label><input type="radio" name="q1[0]" value="rayagunu xar mi"> Rayagunu xar mi</label>

        <hr>

        <p>Takk na ñaarel.</p>
        <label><input type="radio" name="q1[1]" value="takkul ñaarel"> Takkul ñaarel</label><br>
        <label><input type="radio" name="q1[1]" value="takkagul ñaarel"> Takkagul ñaarel</label>
    </div>
</div>

<!-- ================= TÀGGATU 2 ================= -->
<div class="question">
    <div class="p-4 rounded bg-primary bg-opacity-10">
        <h5>Tàggatu 2</h5>
        <p class="text-primary">Ma soppi kàddu yi te jëfandikoo waawal.</p>
           <p class="text-primary">waawal. Je transforme les phrases en utilisant l’affirmation.</p>

        <p>Waxagoo dara.</p>
        <label><input type="radio" name="q2[0]" value="wax nga dara"> Wax nga dara</label><br>
        <label><input type="radio" name="q2[0]" value="waxal dara"> Waxal dara</label>
    </div>
</div>

<!-- ================= BOUTON ================= -->
<div class="text-end mt-4">
    <button type="button" id="nextBtn"
        class="btn btn-primary px-4"
        data-url="<?= base_url('exo20/save') ?>"
        data-finish="<?= base_url('exo20/finish') ?>">
        Page suivante
    </button>
</div>

</main>

<script src="<?= base_url('assets/scriptes/script7.js') ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
