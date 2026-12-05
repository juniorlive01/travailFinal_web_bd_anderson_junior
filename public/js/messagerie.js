const conversation = document.getElementById('conversation');
const notesPrivees = document.getElementById('notes-privees');
const idTicket     = conversation.dataset.idTicket;
let enCours        = false;

function dernierIdDans(conteneur) {
    const blocs = conteneur.querySelectorAll('[data-id]');

    if (blocs.length === 0) {
        return 0;
    }

    const positionDernier = blocs.length - 1;
    const dernierBloc     = blocs[positionDernier];
    const texteId         = dernierBloc.dataset.id;
    const nombreId        = parseInt(texteId, 10);
    return nombreId;

}

function chargerNouveautes(conteneur, type) {
    const apres = dernierIdDans(conteneur);

    requeteFetch =  fetch(`index.php?action=evenement&id=${idTicket}&type=${type}&apres=${apres}`)
        .then(function (reponse) {
            if (!reponse.ok) {
                throw new Error('Réponse invalide');
            }
            return reponse.text();
        })
        .then(function (html) {
            if (html.trim() !== '') {

                //selectionne le paragraph enfant du conteneur.
                const vide = conteneur.querySelector(':scope > p');
                if (vide) {
                    vide.remove();
                }
                conteneur.insertAdjacentHTML('beforeend', html);
            }
        });
        return requeteFetch;
}

//verifie si il y'a des nouveaux messages
function verifierNouveautes() {
    if (enCours) {
        return;
    }
    enCours = true;

    chargerNouveautes(conversation, 'messages')
    .then(function () {
        if (notesPrivees) {
            return chargerNouveautes(notesPrivees, 'notes');
        }
    })
    .catch(function () {
    })
    .finally(function () {
        enCours = false;
    });
}

//Éffectue la vérification toute les une seconde.
setInterval(verifierNouveautes, 1000);