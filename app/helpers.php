<?php
/** Petites fonctions d'affichage utilisées par les vues. */

function e(mixed $s): string { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); }

/** Montant en Ariary : 1 234 567 */
function ar(mixed $n): string { return number_format((float) $n, 0, ',', "\u{202F}"); }

function nb(mixed $n, int $dec = 1): string { return number_format((float) $n, $dec, ',', "\u{202F}"); }

function jour_fr(string $iso): string
{
    $j = ['dim', 'lun', 'mar', 'mer', 'jeu', 'ven', 'sam'];
    $d = new DateTime($iso);
    return $j[(int) $d->format('w')] . ' ' . $d->format('d/m/Y');
}

/** Formulaire de filtre par période (GET). */
function filtre_periode(string $du, string $au, string $extra = ''): string
{
    return '<form method="get" class="filtre"><label>Du <input type="date" name="du" value="' . e($du) . '"></label> '
         . '<label>au <input type="date" name="au" value="' . e($au) . '"></label> ' . $extra
         . '<button>Filtrer</button> <a href="?">Réinitialiser</a></form>';
}
