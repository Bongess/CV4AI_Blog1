// Očičko u políček s heslem – kliknutím heslo zobrazíš / skryješ
const okoOtevrene = '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg>';
const okoZavrene = '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><path d="M14.12 14.12a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>';

document.querySelectorAll('input[type="password"]').forEach(function (input) {
    // obalíme políčko, aby šlo očičko umístit dovnitř vpravo
    const obal = document.createElement("div");
    obal.className = "password-wrap";
    input.parentNode.insertBefore(obal, input);
    obal.appendChild(input);

    const tlacitko = document.createElement("button");
    tlacitko.type = "button"; // aby kliknutí neodeslalo formulář
    tlacitko.className = "password-toggle";
    tlacitko.innerHTML = okoOtevrene;
    tlacitko.setAttribute("aria-label", "Zobrazit heslo");
    tlacitko.setAttribute("aria-pressed", "false");
    obal.appendChild(tlacitko);

    tlacitko.addEventListener("click", function () {
        const skryte = input.type === "password";
        input.type = skryte ? "text" : "password";
        tlacitko.innerHTML = skryte ? okoZavrene : okoOtevrene;
        tlacitko.setAttribute("aria-label", skryte ? "Skrýt heslo" : "Zobrazit heslo");
        tlacitko.setAttribute("aria-pressed", skryte ? "true" : "false");
    });
});
