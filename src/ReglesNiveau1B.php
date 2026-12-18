<?php

declare(strict_types=1);

class ReglesNiveau1B
{
    // R3 : Vérifier le délai entre la réservation et le début du séjour

    public static function delaiRespecte(
        string $dateJour,
        string $dateDebut
    ): bool {

        $jour = new DateTime($dateJour);
        $debut = new DateTime($dateDebut);

        $ecart = (int) $jour->diff($debut)->format('%r%a');

        return $ecart >= 2;
    }


    // R4 : Vérifier la capacité disponible chaque jour

    public static function disponible(
        PDO $pdo,
        string $dateDebut,
        string $dateFin,
        int $couverts
    ): bool {

        $stmt = $pdo->prepare(
            "SELECT COALESCE(SUM(couverts), 0)
             FROM reservations
             WHERE statut = 'confirmee'
             AND date_debut <= :jour
             AND date_fin >= :jour"
        );

        $jour = new DateTime($dateDebut);
        $fin = new DateTime($dateFin);

        while ($jour <= $fin) {

            $date = $jour->format('Y-m-d');

            $stmt->execute([
                ':jour' => $date
            ]);

            $dejaReserves = (int) $stmt->fetchColumn();

            if ($dejaReserves + $couverts > 120) {
                return false;
            }

            $jour->modify('+1 day');
        }

        return true;
    }
}