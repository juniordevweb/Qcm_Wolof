<?= $this->include('header.php') ?>

<main class="container mt-4">

<div class="mb-4 p-4 rounded bg-white shadow-sm">
    <h6 class="mb-1 text-primary">Pàcc 5 : Waawal ak gàntal</h6>
    <h6 class="mb-1 text-primary">Njàng 18 : <span class="text-dark">Waawal, gàntal ak « u »</span></h6>
    
    <h6 class="mb-1 text-primary">Leçon 18 : <span class="text-dark">La négation avec « u »</span></h6>
</div>

<!-- ================= TÀGGATU 1 ================= -->
<div class="question question-active">
    <div class="question-box p-4 rounded bg-primary bg-opacity-10">

        <h5>Tàggatu 1 :</h5>
        <p class="text-primary">
            Ma soppi kàddu yi te jëfandikoo gàntal ak « -u ».
        </p>
        <p class="text-primary">Je transforme les phrases en utilisant la négation avec « -u ».</p>

        <!-- Q1 -->
        <p>Nëw naa kër ga. Je suis venu à la maison.</p>
        <label><input type="radio" name="q1[0]" value="nëwuma kër ga"> Nëwuma kër ga</label><br>
        <label><input type="radio" name="q1[0]" value="dafa nëwul kër ga"> Dafa nëwul kër ga</label>

        <hr>

        <!-- Q2 -->
        <p>Dama sonn. Je suis fatigué.</p>
        <label><input type="radio" name="q1[1]" value="sonnuma"> Sonnuma</label><br>
        <label><input type="radio" name="q1[1]" value="dama sonnul"> Dama sonnul</label>

        <hr>

        <!-- Q3 -->
        <p>Tekki na dara. Il vaut quelque chose.</p>
        <label><input type="radio" name="q1[2]" value="tekkiwul dara"> Tekkiwul dara</label><br>
        <label><input type="radio" name="q1[2]" value="dafa tekkiwul dara"> Dafa tekkiwul dara</label>

    </div>
</div>

<!-- ================= TÀGGATU 2 ================= -->
<div class="question">
    <div class="question-box p-4 rounded bg-primary bg-opacity-10">

        <h5>Tàggatu 2 :</h5>
        <p class="text-primary">
            Ma soppi kàddu yi te jëfandikoo waawal.
        </p> 
        <p class="text-primary">Je transforme les phrases en utilisant l’affirmation.</p>

        <!-- Q4 -->
        <p>Demuloo foofu.   Tu n’es pas parti là-bas.</p>
        <label><input type="radio" name="q2[0]" value="dem nga foofu"> Dem nga foofu</label><br>
        <label><input type="radio" name="q2[0]" value="danga dem foofu"> Danga dem foofu</label>

        <hr>

        <!-- Q5 -->
        <p>Maa la gisul woon.    Je ne t’avais pas vu.</p>
        <label><input type="radio" name="q2[1]" value="maa ngi laay gis"> Maa ngi laay gis</label><br>
        <label><input type="radio" name="q2[1]" value="maa la gisoon"> Maa la gisoon</label>

    </div>
</div>

<!-- ================= BOUTON ================= -->
<div class="text-end mt-4">
    <button type="button" id="nextBtn"
        class="btn btn-primary px-4"
        data-url="<?= base_url('exo18/save') ?>"
        data-finish="<?= base_url('exo18/finish') ?>">
        Page suivante
    </button>
</div>

</main>

<script src="<?= base_url('assets/scriptes/script7.js') ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
