document.addEventListener('DOMContentLoaded', function () {
    let current = 0;
    const questions = document.querySelectorAll('.question');
    const nextBtn = document.getElementById('nextBtn');

    if (!nextBtn || questions.length === 0) {
        console.error('Bouton ou questions introuvables');
        return;
    }

    const saveUrl = nextBtn.dataset.url;
    const finishUrl = nextBtn.dataset.finish;

    function showQuestion(index) {
        questions.forEach((q, i) => {
            q.classList.toggle('question-active', i === index);
        });

  // changer le texte du bouton
  if (index === questions.length - 1) {
    nextBtn.textContent = 'Soumettre les réponses';
  } else {
    nextBtn.textContent = 'Page suivante';
  }
}



    showQuestion(current);

    nextBtn.addEventListener('click', function (e) {
        e.preventDefault();

        const checkedInputs = questions[current].querySelectorAll('input[type="radio"]:checked');
        let reponses = [];

        checkedInputs.forEach(input => {
            reponses.push(input.value);
        });

        fetch(saveUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                question: current + 1,
                reponses: reponses
            })
        })
        .then(() => {
            if (current < questions.length - 1) {
                current++;
                showQuestion(current);
            } else {
                window.location.href = finishUrl;
            }
        })
        .catch(err => {
            console.error(err);
            if (current < questions.length - 1) {
                current++;
                showQuestion(current);
            } else {
                window.location.href = finishUrl;
            }
        });
    });
});
