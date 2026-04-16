<?= $this->include('header.php') ?>

<main class="container mt-4">

<div class="mb-4 p-4 rounded bg-white shadow-sm">
    <h6 class="mb-1 text-primary">Njàng 13 : <span class="text-dark"> Weesaan-tàmmeel</span></h6>
   
    <h6 class="mb-1 text-primary">Leçon 13: <span class="text-dark">le passé habituel</span></h6>
    
</div>

<!-- ================= QUESTION 1 ================= -->
<div class="question question-active">
    <div class="question-box p-4 rounded bg-primary bg-opacity-10">

        <h5>Tàggatu 1</h5>
          <P class="mb-1 text-primary">Ma soppi kàddu yi te jëfandikoo weesaan-tàmmeel</P>
           <P class="mb-1 text-primary"> Mets une croix devant la réponse juste.</P>
        <!-- Q1 -->
        <p >Su amee xaalis, bég.</p>
        <label><input type="radio" name="q1[0]" value="su amaan xaalis, bég"> Su amaan xaalis, bég</label><br>
        <label><input type="radio" name="q1[0]" value="su amoon xaalis, bég"> Su amoon xaalis, bég</label>

        <hr>

        <!-- Q2 -->
        <p>Bu àddoo, nèpp dëglu.</p>
        <label><input type="radio" name="q1[1]" value="bu àddu woon népp dëglu"> Bu àddu woon népp dëglu</label><br>
        <label><input type="radio" name="q1[1]" value="bu àddu waan népp dëglu"> Bu àddu waan népp dëglu</label>

        <hr>

        <!-- Q3 -->
        <p>Boo ñàkkee, sonn.</p>
        <label><input type="radio" name="q1[2]" value="boo ñàkkoon, sonn"> Boo ñàkkoon, sonn</label><br>
        <label><input type="radio" name="q1[2]" value="boo ñàkkaan, sonn"> Boo ñàkkaan, sonn</label>

        <hr>

        <!-- Q4 -->
        <p>Su nu xoolee, gis dëgg.</p>
        <label><input type="radio" name="q1[3]" value="su nu xoolaan, gis dëgg"> Su nu xoolaan, gis dëgg</label><br>
        <label><input type="radio" name="q1[3]" value="su nu xooloon, gis dëgg"> Su nu xooloon, gis dëgg</label>

        <hr>

        <!-- Q5 -->
        <p>Su ma nëwee, xaleyi gatandu ma.</p>
        <label><input type="radio" name="q1[4]" value="su ma nëwoon, xaleyi gatandu ma"> Su ma nëwoon, xaleyi gatandu ma</label><br>
        <label><input type="radio" name="q1[4]" value="su ma nëwaan, xaleyi gatandu ma"> Su ma nëwaan, xaleyi gatandu ma</label>

    </div>
</div>

<!-- BOUTON -->
<div class="text-end mt-4">
    <button type="button" id="nextBtn"
        class="btn btn-primary px-4"
        data-url="<?= base_url('exo13/save') ?>"
        data-finish="<?= base_url('exo13/finish') ?>">
        Page suivante
    </button>
</div>

</main>

<script src="<?= base_url('assets/scriptes/script7.js') ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
