<?= $this->include('header.php') ?>

<main class="container mt-4">

<div class="mb-4 p-4 rounded bg-white shadow-sm">
    <h6 class="mb-1 text-primary">Pàcc 4 :Aji-jëf xameesul.</h6>
    <h6 class="mb-1 text-primary">Njàng 17 : <span class="text-dark">Aji-jëf xameesul ak « ees »</span></h6>
    <h6 class="mb-1 text-primary">Leçon 17 : <span class="text-dark">l’impersonnel avec « ees »</span></h6>
</div>

<!-- ================= QUESTION 1 ================= -->
<div class="question question-active">
    <div class="question-box p-4 rounded bg-primary bg-opacity-10">

        <h5>Tàggatu 1 :</h5>
        <p class="text-primary">Ma soppi kàddu yi te jëfandikoo aji-jëf xameesul.</p>
        <p class="text-primary">Je transforme les phrases en utilisant l’impersonnel.</p>

        <!-- Q1 -->
        <p>Bàkk nañu mbër mi. Ils ont motivé du lutteur.</p>
        <label><input type="radio" name="q1[0]" value="dañu bàkk mbër mi"> Dañu bàkk mbër mi</label><br>
        <label><input type="radio" name="q1[0]" value="bàkkees na mbër mi"> Bàkkees na mbër mi</label>

        <hr>

        <!-- Q2 -->
        <p>Lu ñu war a def la. Ce qu’ils doivent faire.</p>
        <label><input type="radio" name="q1[1]" value="lees war a def la"> Lees war a def la</label><br>
        <label><input type="radio" name="q1[1]" value="lu ñuy war a def la"> Lu ñuy war a def la</label>

        <hr>

        <!-- Q3 -->
        <p>Fu ñu war a dem. Là où ils devraient partir.</p>
        <label><input type="radio" name="q1[2]" value="fu ñuy xar a dem"> Fu ñuy xar a dem</label><br>
        <label><input type="radio" name="q1[2]" value="fees war a dem"> Fees war a dem</label>

        <hr>

        <!-- Q4 -->
        <p>Ni ñuy xalaate léegi doy na waar. La manière de penser maintenant est bizarre.</p>
        <label><input type="radio" name="q1[3]" value="ness xalaate léegi doy na waar"> Ness xalaate léegi doy na waar</label><br>
        <label><input type="radio" name="q1[3]" value="ni ñu xalaate léegi doy na waar"> Ni ñu xalaate léegi doy na waar</label>

    </div>
</div>

<!-- BOUTON -->
<div class="text-end mt-4">
    <button type="button" id="nextBtn"
        class="btn btn-primary px-4"
        data-url="<?= base_url('exo17/save') ?>"
        data-finish="<?= base_url('exo17/finish') ?>">
        Soumettre les réponses
    </button>
</div>

</main>

<script src="<?= base_url('assets/scriptes/script7.js') ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
