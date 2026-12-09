// Quiz : une question à la fois
const formulaire = document.getElementById('quiz-form');
const questions = formulaire.querySelectorAll('fieldset');
const compteur = document.getElementById('compteur');
const progression = document.getElementById('progression');
const message = document.getElementById('message-choix');
const btnPrecedent = document.getElementById('btn-precedent');
const btnSuivant = document.getElementById('btn-suivant');
const btnValider = document.getElementById('btn-valider');

let courante = 0;

function estRepondue(question) {
    return question.querySelector('input[type="radio"]:checked') !== null;
}

function afficher(numero) {
    courante = numero;

    questions.forEach(function (question, i) {
        question.classList.toggle('active', i === courante);
    });

    const texte = formulaire.dataset.compteur
        .replace('{n}', courante + 1)
        .replace('{total}', questions.length);
    compteur.textContent = texte;
    progression.value = courante + 1;
    message.hidden = true;

    const derniere = courante === questions.length - 1;
    btnPrecedent.hidden = courante === 0;
    btnSuivant.hidden = derniere;
    btnValider.hidden = !derniere;
}

btnSuivant.addEventListener('click', function () {
    if (!estRepondue(questions[courante])) {
        message.textContent = formulaire.dataset.erreur;
        message.hidden = false;
        return;
    }
    afficher(courante + 1);
});

btnPrecedent.addEventListener('click', function () {
    afficher(courante - 1);
});

// On active le mode "une question à la fois"
formulaire.classList.add('pas-a-pas');
compteur.hidden = false;
progression.hidden = false;

// On commence à la première question sans réponse
let depart = 0;
while (depart < questions.length - 1 && estRepondue(questions[depart])) {
    depart++;
}
afficher(depart);
