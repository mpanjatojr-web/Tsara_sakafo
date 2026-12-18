<?php

declare(strict_types=1);

namespace App;

final class Tarification
{

    public static function calculerMontant(
        int $couverts,
        int $jours,
        int $prixUnitaire,
        int $ecartJours
    ): int {
        $repas = $couverts * $jours;

        $montant = $repas * $prixUnitaire;
        if ($ecartJours >= 2 && $ecartJours <= 4) {
            $majoration = intdiv($montant * 10, 100);
            $montant += $majoration;
        }


        if ($repas >= 100) {
            $remise = intdiv($montant * 10, 100);
            $montant -= $remise;
        }

        $reste = $montant % 100;
        if ($reste !== 0) {
            $montant += 100 - $reste;
        }

        return $montant;
    }
}
