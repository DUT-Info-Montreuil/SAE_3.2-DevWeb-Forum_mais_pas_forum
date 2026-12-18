const textarea = document.getElementById('description_avis');
const restant = document.getElementById('restant');
const MAX_CHARS = textarea.maxLength;

function compteur() {
    const total = MAX_CHARS - textarea.value.length;
    const couleur = total < MAX_CHARS * 0.2 ? 'red' : '';

    restant.textContent = ` Il reste ${total} caractères restants`;
    restant.style.color = couleur ;
}

textarea.addEventListener('input', compteur);
compteur();

