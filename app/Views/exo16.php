<?= $this->include('header.php') ?>

<main class="container mt-4">

<div class="mb-4 p-4 rounded bg-white shadow-sm">
    <h6 class="mb-1 text-primary">Njàng 16 : <span class="text-dark">Sotteedi ak « doon/daan/dee »</span></h6>
    <h6 class="mb-1 text-primary">Leçon 16 : <span class="text-dark">L’inaccompli avec « doon/daan/dee »</span></h6>
</div>

<!-- ================= QUESTION 1 ================= -->
<div class="question question-active">
    <div class="question-box p-4 rounded bg-primary bg-opacity-10">

        <h5>Tàggatu 1 :</h5>
        <P class="text-primary">Ma soppi kàddu yi te jëfandikoo sotteedi ak «daan/daa/doon/dee”.</P>
        <p class="text-primary">Je transforme les phrases en utilisant l’inaccompli avec «daan/daa/doon/dee ».</p>

        <!-- Q1 -->
        <p>Su waxaan, nga bég. Lorsqu’il parlait, on était content.</p>
        <label><input type="radio" name="q1[0]" value="su waxee, nga bég"> Su waxee, nga bég</label><br>
        <label><input type="radio" name="q1[0]" value="su daan wax, nga bég"> Su daan wax, nga bég</label>

        <hr>

        <!-- Q2 -->
        <p>Xamoon naa ko. Je le savais.</p>
        <label><input type="radio" name="q1[1]" value="doon naa ko xam"> Doon naa ko xam</label><br>
        <label><input type="radio" name="q1[1]" value="dinaa ko xam"> Dinaa ko xam</label>

        <hr>

        <!-- Q3 -->
        <p>Bu demee, nga tëj bunt bi. Quand il partira, tu fermes la porte.</p>
        <label><input type="radio" name="q1[2]" value="bu demaan, nga tëj bunt bi"> Bu demaan, nga tëj bunt bi</label><br>
        <label><input type="radio" name="q1[2]" value="bu dee dem, nga tëj bunt bi"> Bu dee dem, nga tëj bunt bi</label>

    </div>
</div>

<!-- ================= QUESTION 2 ================= -->
<div class="question">
    <div class="question-box p-4 rounded bg-primary bg-opacity-10">

        <h5>Tàggatu 2 : </h5>
        <p class="text-primary">Ma soppi kàddu yi te jëfandikoo sotti.</p>
        <p class="text-primary">Je transforme les phrases en utilisant l’accompli.</p>

        <!-- Q4 -->
        <p>Soo dee bind, na leer. Si tu écris que ça soit clair;</p>
        <label><input type="radio" name="q2[0]" value="sooy bind, na leer"> Sooy bind, na leer</label><br>
        <label><input type="radio" name="q2[0]" value="soo bindee, na leer"> Soo bindee, na leer</label>

        <hr>

        <!-- Q5 -->
        <p>Su daan bëre, am xaalis. Lorsqu’il luttait, il avait de l’argent.</p>
        <label><input type="radio" name="q2[1]" value="su bëre waan, am xaalis"> Su bëre waan, am xaalis</label><br>
        <label><input type="radio" name="q2[1]" value="su bëre woon, am xaalis"> Su bëre woon, am xaalis</label>

    </div>
</div>

<!-- BOUTON -->
<div class="text-end mt-4">
    <button type="button" id="nextBtn"
        class="btn btn-primary px-4"
        data-url="<?= base_url('exo16/save') ?>"
        data-finish="<?= base_url('exo16/finish') ?>">
        Page suivante
    </button>
</div>

</main>

<script src="<?= base_url('assets/scriptes/script7.js') ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
