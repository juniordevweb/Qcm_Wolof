<?= $this->include('header.php') ?>

<main class="container mt-4">

<div class="mb-4 p-4 bg-white shadow-sm rounded">
    <h6 class="text-primary">Pàcc 5 : <span class="text-dark">waawal ak gàntal</span></h6>
    <h6 class="text-primary">Njàng 19 : <span class="text-dark">waawal, gàntal ak « du ; bu ».</span></h6>
    <h6 class="text-primary">Leçon 19  : <span class="text-dark">La négation avec « bu » et « du » – L’affirmation</span></h6>
</div>

<!-- ================= TÀGGATU 1 ================= -->
<div class="question question-active">
    <div class="p-4 rounded bg-primary bg-opacity-10">
        <h5>Tàggatu 1</h5>
        <p class="text-primary">Ma soppi kàddu yi te jëfandikoo gàntal ak « bu ».</p>
        <p class="text-primary">Je transforme les phrases en utilisant la négation avec « bu ».</p>


        <p>Bindal ci sa kaye.</p>
        <label><input type="radio" name="q1[0]" value="na nga bind ci sa kaye"> Na nga bind ci sa kaye</label><br>
        <label><input type="radio" name="q1[0]" value="bul bind ci sa kaye"> Bul bind ci sa kaye</label>

        <hr>

        <p>Nanu toog rekk.</p>
        <label><input type="radio" name="q1[1]" value="bunu toog rekk"> Bunu toog rekk</label><br>
        <label><input type="radio" name="q1[1]" value="nanu toog rekk"> Nanu toog rekk</label>
    </div>
</div>

<!-- ================= TÀGGATU 2 ================= -->
<div class="question">
    <div class="p-4 rounded bg-primary bg-opacity-10">
        <h5>Tàggatu 2</h5>
        <p class="text-primary">Ma soppi kàddu yi te jëfandikoo gàntal ak « du ».</p>
        <p class="text-primary">Je transforme les phrases en utilisant la négation avec « du ».</p>

        <p>Moo tëb miir bi.</p>
        <label><input type="radio" name="q2[0]" value="tëbul miir bi"> Tëbul miir bi</label><br>
        <label><input type="radio" name="q2[0]" value="moo dul tëb miir bi"> Moo dul tëb miir bi</label>

        <hr>

        <p>Dafa lekk ginaar gi.</p>
        <label><input type="radio" name="q2[1]" value="du lekk ginaar gi"> Du lekk ginaar gi</label><br>
        <label><input type="radio" name="q2[1]" value="lekkul ginaar gi"> Lekkul ginaar gi</label>
    </div>
</div>

<!-- ================= TÀGGATU 3 ================= -->
<div class="question">
    <div class="p-4 rounded bg-primary bg-opacity-10">
        <h5>Tàggatu 3</h5>
        <p class="text-primary">Ma soppi kàddu yi te jëfandikoo waawal.</p>
        <p class="text-primary">Je transforme les phrases en utilisant l’affirmation.</p>

        <p>Du wax loolu.</p>
        <label><input type="radio" name="q3[0]" value="na wax loolu"> Na wax loolu</label><br>
        <label><input type="radio" name="q3[0]" value="wax na loolu"> Wax na loolu</label>
    </div>
</div>

<!-- ================= BOUTONS ================= -->
<div class="text-end mt-4">
    <button type="button" id="nextBtn"
        class="btn btn-primary px-4"
        data-url="<?= base_url('exo19/save') ?>"
        data-finish="<?= base_url('exo19/finish') ?>">
        Page suivante
    </button>
</div>

</main>

<script src="<?= base_url('assets/scriptes/script7.js') ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
