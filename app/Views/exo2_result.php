<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Résultat du QCM</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="bg-light">

<div class="container mt-5">

  <!-- NOTE GLOBALE -->
  <div class="alert alert-primary text-center">
    <h3 class="mb-0">
      Note finale : <strong><?= esc($score) ?> / <?= esc($total) ?></strong>
    </h3>
  </div>

  <!-- DÉTAIL PAR QUESTION -->
  <?php foreach ($resultats as $q): ?>
    <div class="card mb-4 shadow-sm">
      <div class="card-header bg-secondary text-white">
        <strong>Tàggatu <?= esc($q['question']) ?></strong>
      </div>
      <div class="card-body">
        <?php foreach ($q['details'] as $index => $d): ?>
          <div class="mb-3 p-3 rounded
            <?= $d['ok'] ? 'bg-success-subtle' : 'bg-danger-subtle' ?>">
            <p class="mb-1">
              <strong>Réponse <?= $index + 1 ?> :</strong>
              <?= esc($d['user']) ?: '<em>(vide)</em>' ?>
            </p>
            <?php if ($d['ok']): ?>
              <span class="badge bg-success">
                ✔ Correct (+<?= esc($d['points']) ?> pt)
              </span>
            <?php else: ?>
              <span class="badge bg-danger">
                ✘ Faux (0 pt)
              </span>
              <p class="mt-2 mb-0">
                <small>
                  Bonne réponse :
                  <strong><?= esc($d['correct']) ?></strong>
                </small>
              </p>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  <?php endforeach; ?>

  <!-- BOUTON RETOUR -->
  <div class="text-center mt-4">
    <a href="<?= base_url('C_exo2/reset') ?>" class="btn btn-outline-primary">
      Refaire le test
    </a>
  </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const score = <?= $score ?>;
    let title = '';
    let text = '';
    let icon = '';
    let footer = '';

    if (score === 10) {
        title = 'Amoo moroom! 🎉🌸';
        text = 'Excellent travail ! Toutes les réponses sont correctes.';
        icon = 'success';
    } else if (score >= 8) {
        title = 'Jaajëf! 👍';
        text = 'Très bon travail !';
        icon = 'success';
    } else if (score >= 5) {
        title = 'Baax na 😊';
        text = 'Correct mais il reste quelques erreurs. Dollil tàggatu rekk !';
        icon = 'info';
    } else {
        title = 'Dina baax 😢';
        text = 'Il faut revoir les leçons. Dollil tàggatu rekk !';
        icon = 'error';
    }

    Swal.fire({
        title: title,
        text: text,
        icon: icon,
        confirmButtonText: 'OK',
        footer: footer,
        timer: 5000,
        timerProgressBar: true,
        backdrop: true,
        showClass: {
            popup: 'animate__animated animate__fadeInDown'
        },
        hideClass: {
            popup: 'animate__animated animate__fadeOutUp'
        }
    });
});
</script>

<!-- Animate.css pour effets cool -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

</body>
</html>
