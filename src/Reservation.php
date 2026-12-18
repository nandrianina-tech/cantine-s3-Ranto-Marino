<?php

declare(strict_types=1);

require_once __DIR__ . '/ReglesNiveau1B.php';

class Reservation
{
    public static function enregistrer(PDO $pdo, array $donnees): array
    {
        $client = trim((string) ($donnees['client'] ?? ''));
        $menu = (string) ($donnees['menu'] ?? '');
        $couverts = trim((string) ($donnees['couverts'] ?? ''));
        $dateDebut = (string) ($donnees['date_debut'] ?? '');
        $dateFin = (string) ($donnees['date_fin'] ?? '');
        $dateJour = (string) ($donnees['date_jour'] ?? '2026-03-02');

        $saisie = [
            'client' => $client,
            'menu' => $menu,
            'couverts' => $couverts,
            'date_debut' => $dateDebut,
            'date_fin' => $dateFin
        ];
        $message = null;
        $type = 'erreur';

        // R1 : Validation des informations

        if (
            mb_strlen($client, 'UTF-8') < 1 ||
            mb_strlen($client, 'UTF-8') > 40
        ) {
            $message = "R1 : Nom du client invalide.";
        } elseif (
            !ctype_digit($couverts) ||
            (int) $couverts < 1 ||
            (int) $couverts > 50
        ) {
            $message = "R1 : Nombre de couverts invalide.";
        } else {
            $stmt = $pdo->prepare(
                'SELECT COUNT(*) FROM menus WHERE code = :menu'
            );

            $stmt->execute([':menu' => $menu]);

            if ((int) $stmt->fetchColumn() === 0) {
                $message = "R1 : Menu inexistant.";
            }
        }

        // R2 : Validation des dates
        if ($message === null) {

            $dateValide = function (string $date): bool {

                if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
                    return false;
                }

                $annee = (int) substr($date, 0, 4);
                $mois = (int) substr($date, 5, 2);
                $jour = (int) substr($date, 8, 2);

                return checkdate($mois, $jour, $annee);
            };

            if (!$dateValide($dateDebut) || !$dateValide($dateFin)) {

                $message = "R2 : Format ou date invalide.";

            } else {

                $debut = new DateTime($dateDebut);
                $fin = new DateTime($dateFin);

                if ($fin < $debut) {

                    $message = "R2 : La date de fin precède le debut.";

                } else {

                    $duree = (int) $debut->diff($fin)->format('%a') + 1;

                    if ($duree > 5) {
                        $message = "R2 : La duree maximale est de 5 jours.";
                    }
                }
            }
        }

        // R3 : Verification du delai par B

        if ($message === null) {

            if (!ReglesNiveau1B::delaiRespecte($dateJour, $dateDebut)) {

                $message = "R3 : Delai de reservation non respecte.";
            }
        }

        // R4 : Verification de la disponibilite par B

        if ($message === null) {

            if (!ReglesNiveau1B::disponible(
                $pdo,
                $dateDebut,
                $dateFin,
                (int) $couverts
            )) {

                $message = "R4 : Capacite maximale depassee.";
            }
        }

        // Enregistrement si toutes les règles sont respectees

        if ($message === null) {

            $stmt = $pdo->prepare(
                "INSERT INTO reservations
                (
                    client,
                    menu,
                    couverts,
                    date_debut,
                    date_fin,
                    montant,
                    statut,
                    date_reservation
                )
                VALUES
                (
                    :client,
                    :menu,
                    :couverts,
                    :date_debut,
                    :date_fin,
                    0,
                    'confirmee',
                    :date_jour
                )"
            );

            $stmt->execute([
                ':client' => $client,
                ':menu' => $menu,
                ':couverts' => (int) $couverts,
                ':date_debut' => $dateDebut,
                ':date_fin' => $dateFin,
                ':date_jour' => $dateJour
            ]);
            $message = "Reservation enregistree avec succès !";
            $type = 'succes';
        }
        return [
            'message' => $message,
            'type' => $type,
            'saisie' => $saisie
        ];
    }
    }
}