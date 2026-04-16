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
            q.classList.remove('question-active');
            if (i === index) q.classList.add('question-active');
        });

        nextBtn.textContent =
            (index === questions.length - 1)
                ? 'Soumettre les réponses'
                : 'Page suivante';
    }

    showQuestion(current);

    nextBtn.addEventListener('click', function (e) {
        e.preventDefault();

        const checked = questions[current].querySelectorAll('input:checked');
        let reponses = [];

        checked.forEach(c => reponses.push(c.value));

        fetch(saveUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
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
