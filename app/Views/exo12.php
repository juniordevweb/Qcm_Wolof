<?= $this->include('header.php') ?>

<main class="container mt-4">

<div class="mb-4 p-4 rounded bg-white shadow-sm">
    <h6 class="mb-1 text-primary">Njàng 12 : <span class="text-dark"> weesaan-wonni</span></h6>
    <h6 class="mb-1 text-primary">Leçon 12: <span class="text-dark">Le passé révolu</span></h6>
</div>

<!-- ================= QUESTION 1 ================= -->
<div class="question question-active">
    <div class="question-box p-4 rounded bg-primary bg-opacity-10">

        <h5>Tàggatu 1</h5>
        <p class="text-primary">Ma soppi kàddu yi te jëfandikoo weesaan-wonni.</h6>
         <p class="text-primary">Je transforme les phrases en utilisant le passé révolu.</h6>

        <!-- Q1 -->
        <p>Yaa lekk kaani gi.</p>
        <label><input type="radio" name="q1[0]" value="yaa ngi lekk kaani gi"> Yaa ngi lekk kaani gi</label><br>
        <label><input type="radio" name="q1[0]" value="yaa lekkoon kaani gi"> Yaa lekkoon kaani gi</label>

        <hr>

        <!-- Q2 -->
        <p>Dañu julliji jumaa.</p>
        <label><input type="radio" name="q1[1]" value="dañu julliji woon jumaa"> Dañu julliji woon jumaa</label><br>
        <label><input type="radio" name="q1[1]" value="ñu julliji jumaa"> Ñu julliji jumaa</label>

        <hr>

        <!-- Q3 -->
        <p>Dem naa foofu.</p>
        <label><input type="radio" name="q1[2]" value="demoon naa foofu"> Demoon naa foofu</label><br>
        <label><input type="radio" name="q1[2]" value="maa dem foofu"> Maa dem foofu</label>

        <hr>

        <!-- Q4 -->
        <p>Gaynde la gis.</p>
         <label><input type="radio" name="q1[3]" value="Gaynde la gisoon"> Gaynde la gisoon</label><br>
        <label><input type="radio" name="q1[3]" value="dafa gis gaynde"> Dafa gis gaynde</label>
       

        <hr>

        <!-- Q5 -->
        <p>Nu ngi ubbi ekool bi.</p>
        <label><input type="radio" name="q1[4]" value="nu ngi ubbi woon ekool bi"> Nu ngi ubbi woon ekool bi</label><br>
        <label><input type="radio" name="q1[4]" value="danu ubbi ekool bi"> Danu ubbi ekool bi</label>

    </div>
</div>

<!-- BOUTON -->
<div class="text-end mt-4">
    <button type="button" id="nextBtn"
        class="btn btn-primary px-4"
        data-url="<?= base_url('exo12/save') ?>"
        data-finish="<?= base_url('exo12/finish') ?>">
        Page suivante
    </button>
</div>

</main>

<script src="<?= base_url('assets/scriptes/script7.js') ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
