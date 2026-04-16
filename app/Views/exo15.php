<?= $this->include('header.php') ?>

<main class="container mt-4">

<div class="mb-4 p-4 rounded bg-white shadow-sm">
    <h6 class="mb-1 text-primary">Njàng 15 : <span class="text-dark">Sotteedi ak « di »</span></h6>
    <h6 class="mb-1 text-primary">Leçon 15 : <span class="text-dark">L’inaccompli avec « di »</span></h6>
</div>

<!-- ================= QUESTION 1 ================= -->
<div class="question question-active">
    <div class="question-box p-4 rounded bg-primary bg-opacity-10">
        <h5>Tàggatu 1 :</h5>

        <P class="mb-1 text-primary">Ma soppi kàddu yi te jëfandikoo sotteedi ak « di ».</P>
        <p class="text-primary mb-1">Je transforme les phrases en utilisant l’inaccompli avec « di ».</p>  <br>

        <!-- Q1 -->
        <p>Maa ngi dem kër ga. Je vais à la maison.</p>
        <label><input type="radio" name="q1[0]" value="maa ngiy dem"> Maa ngiy dem</label><br>
        <label><input type="radio" name="q1[0]" value="maa ngi di dem"> Maa ngi di dem</label>

        <hr>

        <!-- Q2 -->
        <p>Moo yuuxu. Il a crié.</p>
        <label><input type="radio" name="q1[1]" value="moo di yuuxu"> Moo di yuuxu</label><br>
        <label><input type="radio" name="q1[1]" value="mooy yuuxu"> Mooy yuuxu</label>

        <hr>

        <!-- Q3 -->
        <p>Lekk na ceeb bi. Il a mangé le riz.</p>
        <label><input type="radio" name="q1[2]" value="dina lekk ceeb bi"> Dina lekk ceeb bi</label><br>
        <label><input type="radio" name="q1[2]" value="nay lekk ceeb bi"> Nay lekk ceeb bi</label>

    </div>
</div>

<!-- ================= QUESTION 2 ================= -->
<div class="question">
    <div class="question-box p-4 rounded bg-primary bg-opacity-10">

        <h5>Tàggatu 2 :</h5>
         <P class="mb-1 text-primary">Ma soppi kàddu yi te jëfandikoo sotti.</P>
<p  class="mb-1 text-primary">Je transforme les phrases en utilisant l’accompli.</p>
        <!-- Q4 -->
        <p>Bintaa di fecc. Bineta danse.</p>
        <label><input type="radio" name="q2[0]" value="bintaay fecc"> Bintaay fecc</label><br>
        <label><input type="radio" name="q2[0]" value="bintaa fecc"> Bintaa fecc</label>

        <hr>

        <!-- Q5 -->
        <p>Dinaa jàng. J’apprendrai.</p>
        <label><input type="radio" name="q2[1]" value="jàng naa"> Jàng naa</label><br>
        <label><input type="radio" name="q2[1]" value="maa jàng"> Maa jàng</label>

    </div>
</div>

<!-- BOUTON -->
<div class="text-end mt-4">
    <button type="button" id="nextBtn"
        class="btn btn-primary px-4"
        data-url="<?= base_url('exo15/save') ?>"
        data-finish="<?= base_url('exo15/finish') ?>">
        Page suivante
    </button>
</div>

</main>

<script src="<?= base_url('assets/scriptes/script7.js') ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
