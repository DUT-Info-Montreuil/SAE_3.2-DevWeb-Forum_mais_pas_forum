const textarea = document.getElementById('description');
const restant = document.getElementById('restant');


const etextarea = document.getElementById('email');
const erestant = document.getElementById('email_restant');


const description_avis_textarea = document.getElementById('description_avis');
const description_avis_restant = document.getElementById('restant_avis');



const MAX_CHARS = textarea?.maxLength;
const MAX_EMAIL = etextarea?.maxLength;
const MAX_AVIS = description_avis_textarea?.maxLength;


function compteur() {
    const total = MAX_CHARS - textarea.value.length;
    const couleur = total < MAX_CHARS * 0.2 ? 'red' : '';

    restant.textContent = ` Il reste ${total} de caracteres restants`;
    restant.style.color = couleur ;
}

if (textarea) {
    textarea.addEventListener('input', compteur);
    compteur();
}



function compteur2() {
    const total = MAX_EMAIL - etextarea.value.length;
    const couleur = total < MAX_EMAIL * 0.2 ? 'red' : '';

    erestant.textContent = ` Il reste ${total} de caracteres restants`;
    erestant.style.color = couleur ;
}

if (etextarea) {
    etextarea.addEventListener('input', compteur2);
    compteur2();
}


function compteur3() {
    const total = MAX_AVIS - description_avis_textarea.value.length;
    const couleur = total < MAX_AVIS * 0.2 ? 'red' : '';

    description_avis_restant.textContent = ` Il reste ${total} de caracteres restants`;
    description_avis_restant.style.color = couleur ;
}

if (description_avis_textarea) {
    description_avis_textarea.addEventListener('input', compteur3);
    compteur3();
}