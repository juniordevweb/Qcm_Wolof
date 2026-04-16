document.addEventListener('DOMContentLoaded', function () {
    let current = 0;
    const questions = document.querySelectorAll('.question');
    const nextBtn = document.getElementById('nextBtn');

    const saveUrl = nextBtn.dataset.url;
    const finishUrl = nextBtn.dataset.finish;

    function showQuestion(index) {
        questions.forEach((q, i) => {
            q.classList.toggle('question-active', i === index);
        });
        nextBtn.textContent =
            (index === questions.length - 1)
                ? 'Soumettre les réponses'
                : 'Page suivante';
    }

    showQuestion(current);

    nextBtn.addEventListener('click', function (e) {
        e.preventDefault(); // 🔹 Très important !

        const checkedInputs = questions[current].querySelectorAll('input[type="radio"]:checked');

        let reponses = [];

        checkedInputs.forEach(input => {
            // ex: name="q1[3]" → récupère 3
            let match = input.name.match(/\[(\d+)\]/);
            if (match) {
                let index = parseInt(match[1]);
                reponses[index] = input.value.trim().toLowerCase();
            }
        });

        let questionNumber = current + 1;

        fetch(saveUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                question: questionNumber,
                reponses: reponses
            })
        })
        .then(res => res.json())
        .then(() => {
            if (current < questions.length - 1) {
                current++;
                showQuestion(current);
            } else {
                window.location.href = finishUrl;
            }
        })
        .catch(err => console.error(err));
    });
});
