<?php

namespace App;

use DateTimeImmutable;
use PDO;



final class Disponibilite{


    public const CAPACITE_MAX_PAR_JOUR = 120;
    public const DELAI_MIN_JOURS = 2;


/// Calcul de l ecart de jour entre date du jour et date de reservation : return un int  
    public static function ecartJours(string $dateJour, string $dateDebut): int
    {
        
        $depart = DateTimeImmutable::createFromFormat('!Y-m-d', $dateJour);
        $debut = DateTimeImmutable::createFromFormat('!Y-m-d', $dateDebut);

        if ($depart === false || $debut === false) {
            return PHP_INT_MIN;
        }

        $ecart = (int) $depart->diff($debut)->format('%r%a');

        return $ecart;
    }

/// Verifie si la premier date  est bien 2 jour apres date du jour : return : un string d erreur
    public static function verifierDelaiR3(string $dateJour, string $dateDebut): ?string
    {
        $ecart = self::ecartJours($dateJour, $dateDebut);

        if ($ecart === PHP_INT_MIN) {
            return 'R3 : dates invalides pour le calcul du délai.';
        }

        if ($ecart < self::DELAI_MIN_JOURS) {
            return sprintf(
                'R3 : la réservation doit commencer au moins %d jours après le %s.',
                self::DELAI_MIN_JOURS,
                $dateJour
            );
        }

        return null;
    }

/// Somme des couvers sur les reservations confirmee selon leurs jour propre 
    public static function couvertsReservesLeJour(PDO $pdo, string $jour): int
    {
        $sql = <<<'SQL'
            SELECT COALESCE(SUM(couverts), 0)
            FROM reservations
            WHERE statut = 'confirmee'
              AND date_debut <= :jour
              AND date_fin >= :jour
        SQL;

        $stmt = $pdo->prepare($sql);
        $stmt->execute([':jour' => $jour]);

        return (int) $stmt->fetchColumn();
    }

/// Verifie si chaque reservation confirmee : couverts + demande <= 120 
    public static function verifierDisponibiliteR4(
        PDO $pdo,
        string $dateDebut,
        string $dateFin,
        int $couvertsDemandes
    ): ?string {
        $courant = DateTimeImmutable::createFromFormat('!Y-m-d', $dateDebut);
        $fin = DateTimeImmutable::createFromFormat('!Y-m-d', $dateFin);

        if ($courant === false || $fin === false) {
            return 'R4 : période invalide pour vérifier la disponibilité.';
        }

        while ($courant <= $fin) {
            $jour = $courant->format('Y-m-d');
            $dejaReserves = self::couvertsReservesLeJour($pdo, $jour);
            $total = $dejaReserves + $couvertsDemandes;

            if ($total > self::CAPACITE_MAX_PAR_JOUR) {
                return sprintf(
                    'R4 : capacité dépassée le %s (%d déjà réservés + %d demandés > %d).',
                    $jour,
                    $dejaReserves,
                    $couvertsDemandes,
                    self::CAPACITE_MAX_PAR_JOUR
                );
            }

            $courant = $courant->modify('+1 day');
        }

        return null;
    }



}
