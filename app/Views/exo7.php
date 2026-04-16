<?= $this->include('header.php') ?>

<main class="container mt-4">

<div class="mb-4 p-4 rounded bg-white shadow-sm">
  <h6 class="mb-1 text-primary">Njàng 7 : <span class="text-dark">tolluwaan.</span></h6>
  <h6 class="mb-1 text-primary">Leçon 7: <span class="text-dark"> L’énonciatif (constatif)</span></h6>
</div>

<!-- ================= QUESTION 1 ================= -->
<div class="question question-active">
<div class="question-box p-4 rounded">

<h5>Tàggatu 1</h5>
<p class="text-primary fw-bold">Ma demal waxe « ubbi bunt bi » ci tolluwaan.</p>
<p class="text-primary fw-bold"> Je conjugue le verbe
«ouvrir la porte » à l’énonciatif.</p>

<!-- Q1 -->
<label><input type="radio" name="q1[0]" value="maa ubbi bunt bi"> Maa ubbi bunt bi</label><br>
<label><input type="radio" name="q1[0]" value="ubbi naa bunt bi"> Ubbi naa bunt bi</label><br>
<label><input type="radio" name="q1[0]" value="dama ubbi bunt bi"> Dama ubbi bunt bi</label>

<hr>

<!-- Q2 -->
<label><input type="radio" name="q1[1]" value="danga ubbi bunt bi"> Danga ubbi bunt bi</label><br>
<label><input type="radio" name="q1[1]" value="yaa ubbi bunt bi"> Yaa ubbi bunt bi</label><br>
<label><input type="radio" name="q1[1]" value="ubbi nga bunt bi"> Ubbi nga bunt bi</label>

<hr>

<!-- Q3 -->
<label><input type="radio" name="q1[2]" value="dafa ubbi bunt bi"> Dafa ubbi bunt bi</label><br>
<label><input type="radio" name="q1[2]" value="ubbi na bunt bi"> Ubbi na bunt bi</label><br>
<label><input type="radio" name="q1[2]" value="moo ubbi bunt bi"> Moo ubbi bunt bi</label>

<hr>

<!-- Q4 -->
<label><input type="radio" name="q1[3]" value="ubbi nanu bunt bi"> Ubbi nanu bunt bi</label><br>
<label><input type="radio" name="q1[3]" value="noo ubbi bunt bi"> Noo ubbi bunt bi</label><br>
<label><input type="radio" name="q1[3]" value="danu ubbi bunt bi"> Danu ubbi bunt bi</label>

<hr>

<!-- Q5 -->
<label><input type="radio" name="q1[4]" value="yeen a ubbi bunt bi"> Yeen a ubbi bunt bi</label><br>
<label><input type="radio" name="q1[4]" value="dangeen ubbi bunt bi"> Dangeen ubbi bunt bi</label><br>
<label><input type="radio" name="q1[4]" value="ubbi ngeen bunt bi"> Ubbi ngeen bunt bi</label>

<hr>

<!-- Q6 -->
 <label><input type="radio" name="q1[5]" value="ubbi nañu bunt bi"> Ubbi nañu bunt bi</label><br>
<label><input type="radio" name="q1[5]" value="ñoo ubbi bunt bi"> Ñoo ubbi bunt bi</label><br>
<label><input type="radio" name="q1[5]" value="dañu ubbi bunt bi"> Dañu ubbi bunt bi</label>


</div>
</div>

<!-- ================= QUESTION 2 ================= -->
<div class="question">
<div class="question-box p-4 rounded">

<h5>Tàggatu 2</h5>
<p class="text-primary fw-bold">Ma sotti kàddu yi te jëfandikoo kuutlaay jëmm yi méngoo ak tolluwaan . </p>
<p class="text-primary fw-bold">Je recopie les phrases en mettant les pronoms personnels
convenables pour l’énonciatif .</p>

<!-- Q7 -->
<p>Wax (.......) la ko.</p>
<label><input type="radio" name="q2[0]" value="nga"> nga</label>
<label><input type="radio" name="q2[0]" value="naa"> naa</label>
<label><input type="radio" name="q2[0]" value="yaa"> yaa</label>

<hr>

<!-- Q8 -->
<p>Nëw (.......) fi dèmb.</p>
<label><input type="radio" name="q2[1]" value="ñu"> ñu</label>
<label><input type="radio" name="q2[1]" value="nañu"> nañu</label>
<label><input type="radio" name="q2[1]" value="ñoo"> ñoo</label>

</div>
</div>

<!-- ================= QUESTION 3 ================= -->
<div class="question">
<div class="question-box p-4 rounded">

<h5>Tàggatu 3</h5>
<P class="text-primary fw-bold">Ma soppi kàddu yi te jëfandikoo tolluwaan Ma tànn tontu li jub. </P>
<P  class="text-primary fw-bold">Je transforme les phrases
en utilisant l’emphatique du complément.</P>

<!-- Q9 -->
<p>Maa ngi liggeey.</p>
<p>liggeey ...... </p>
<label><input type="radio" name="q3[0]" value="naa"> naa</label>
<label><input type="radio" name="q3[0]" value="na"> na</label>

<hr>

<!-- Q10 -->
<p>Gàmbi la dëkk.</p>
<p>Dëkk ......  Gàmbi</p>
<label><input type="radio" name="q3[1]" value="nga"> nga</label><br>
<label><input type="radio" name="q3[1]" value="na"> na</label>

</div>
</div>

<!-- BOUTON -->
<div class="text-end mt-4">
<button type="button" id="nextBtn"
class="btn btn-primary px-4"
data-url="<?= base_url('exo7/save') ?>"
data-finish="<?= base_url('exo7/finish') ?>">
Page suivante
</button>
</div>

</main>

<script src="<?= base_url('assets/scriptes/script7.js') ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
