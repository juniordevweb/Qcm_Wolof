<?= $this->include('header.php') ?>

<main class="container mt-4">

<div class="mb-4 p-4 rounded bg-white shadow-sm">
    <h6 class="mb-1 text-primary">Njàng 14 : <span class="text-dark">Sotti, sotteedi ak « y »</span></h6>
    <h6 class="mb-1 text-primary">Leçon 14 : <span class="text-dark">L’accompli et l’inaccompli avec « y »</span></h6>
     
</div>

<!-- ================= QUESTION 1 ================= -->
<div class="question question-active">
    <div class="question-box p-4 rounded bg-primary bg-opacity-10">
       <h5>Tàggatu 1</h5>
        <p class="mb-1 text-primary">Ma soppi kàddu yi te jëfandikoo sotteedi ak « y ».</p>
        <P class="mb-1 text-primary">Je transforme les   phrases en utilisant l’inaccompli avec « y ».</P>

        <!-- Q1 -->
        <p>Dafa sonn. Il est fatigué.</p>
        <label><input type="radio" name="q1[0]" value="moo sonn"> Moo sonn</label><br>
        <label><input type="radio" name="q1[0]" value="dafay sonn"> Dafay sonn</label><br>
        <label><input type="radio" name="q1[0]" value="sonn na"> Sonn na</label>

        <hr>

        <!-- Q2 -->
        <p>Noo wax ak ñoom. Nous parlons avec eux.</p>
        <label><input type="radio" name="q1[1]" value="nooy wax ak moom"> Nooy wax ak moom</label><br>
        <label><input type="radio" name="q1[1]" value="nu wax ak moom"> Nu wax ak moom</label><br>
        <label><input type="radio" name="q1[1]" value="wax nanu ak moom"> Wax nanu ak moom</label>

        <hr>

        <!-- Q3 -->
        <p>Lem la naan. Il boit du miel.</p>
        <label><input type="radio" name="q1[2]" value="naan na lem"> Naan na lem</label><br>
        <label><input type="radio" name="q1[2]" value="lem lay naan"> Lem lay naan</label><br>
        <label><input type="radio" name="q1[2]" value="dafa naan lem"> Dafa naan lem</label>

    </div>
</div>

<!-- ================= QUESTION 2 ================= -->
<div class="question">
    <div class="question-box p-4 rounded bg-primary bg-opacity-10">

        <h5>Tàggatu 2 :</h5>
        <p class="mb-1 text-primary">Ma soppi kàddu yi te jëfandikoo sotti.</p>
        <p class="mb-1 text-primary">Je transforme les phrases enutilisant l’accompli.</p>

        <!-- Q4 -->
        <p>Maa ngiy nëw. J’arrive.</p>
        <label><input type="radio" name="q2[0]" value="ma nëw"> Ma nëw</label><br>
        <label><input type="radio" name="q2[0]" value="maa ngi nëw"> Maa ngi nëw</label>

        <hr>

        <!-- Q5 -->
        <p>Dugub lay bey. Il cultive du riz.</p>
        <label><input type="radio" name="q2[1]" value="dugub la bey"> Dugub la bey</label><br>
        <label><input type="radio" name="q2[1]" value="bey na dugub"> Bey na dugub</label>

    </div>
</div>

<!-- BOUTON -->
<div class="text-end mt-4">
    <button type="button" id="nextBtn"
        class="btn btn-primary px-4"
        data-url="<?= base_url('exo14/save') ?>"
        data-finish="<?= base_url('exo14/finish') ?>">
        Page suivante
    </button>
</div>

</main>

<script src="<?= base_url('assets/scriptes/script7.js') ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
