// Menu op kleine schermen
const knop = document.querySelector('.menu-knop');
const menu = document.querySelector('.menu');
knop.addEventListener('click', () => {
    const open = menu.classList.toggle('open');
    knop.setAttribute('aria-expanded', open);
});

// Bevestiging vragen voordat iets wordt verwijderd
document.querySelectorAll('form[data-bevestig]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!confirm(form.dataset.bevestig)) event.preventDefault();
    });
});

// Filters direct toepassen na een keuze
document.querySelectorAll('select[data-autoverzend]').forEach((select) => {
    select.addEventListener('change', () => select.form.requestSubmit());
});

// Teller bij tekstvelden met een maximum
document.querySelectorAll('textarea[data-teller]').forEach((veld) => {
    const teller = document.getElementById(veld.dataset.teller);
    const toon = () => { teller.textContent = `${veld.value.length} van ${veld.maxLength} tekens`; };
    veld.addEventListener('input', toon);
    toon();
});
