<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
use App\Disponibilite;
use App\Database;
use APP\Tarification;

Flight::set('flight.views.path', __DIR__ . '/../views');

// Page d'accueil : formulaire de réservation et liste des réservations.
Flight::route('GET /', function () {
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => null,        // texte affiché en haut de page
        'type' => 'succes',       // 'succes' ou 'erreur'
        'saisie' => [],           // valeurs à remettre dans le formulaire
        'dateJour' => '2026-03-02',
    ]);
});

$stmtMenu = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
$stmtMenu->execute([':code' => $saisie['menu']]);
$prixUnitaire = (int) $stmtMenu->fetchColumn();

$debut = DateTimeImmutable::createFromFormat('!Y-m-d', $saisie['date_debut']);
$fin = DateTimeImmutable::createFromFormat('!Y-m-d', $saisie['date_fin']);
$jours = (int) $debut->diff($fin)->format('%a') + 1;
$ecart = Disponibilite::ecartJours($dateJour, $saisie['date_debut']);

$montant = Tarification::calculerMontant($couverts, $jours, $prixUnitaire, $ecart);

Flight::route('POST /reserver', function () {
    $pdo = Database::connexion();
    $data = Flight::request()->data->getData();

    // Lecture et nettoyage des champs du formulaire
    $client    = trim((string) ($data['client'] ?? ''));
    $menu      = trim((string) ($data['menu'] ?? ''));
    $couverts  = trim((string) ($data['couverts'] ?? ''));
    $dateDebut = trim((string) ($data['date_debut'] ?? ''));
    $dateFin   = trim((string) ($data['date_fin'] ?? ''));
    $dateJour  = trim((string) ($data['date_jour'] ?? '2026-03-02'));
    if ($dateJour === '') {
        $dateJour = '2026-03-02';
    }

    // Helper local pour réafficher la page avec un message (succès ou erreur)
    $afficherAccueil = function (string $message, string $type) use ($pdo, $data, $dateJour): void {
        Flight::render('accueil', [
            'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
            'menus'        => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
            'message'      => $message,
            'type'         => $type,
            'saisie'       => $data,
            'dateJour'     => $dateJour,
        ]);
    };

    // Controle du nombre de caractère
    $longueurClient = mb_strlen($client, 'UTF-8');
    $nbCouverts = 0;

    if ($longueurClient < 1 || $longueurClient > 40) {
        $erreur = 'R1 : le nom du client doit contenir entre 1 et 40 caractères.';
    }
    // Controle du nombre de couvert
    elseif (preg_match('/^\d+$/', $couverts) !== 1) {
        $erreur = 'R1 : le nombre de couverts doit être un entier entre 1 et 50.';
    } else {
        $nbCouverts = (int) $couverts;
        if ($nbCouverts < 1 || $nbCouverts > 50) {
            $erreur = 'R1 : le nombre de couverts doit être un entier entre 1 et 50.';
        }
    }

    // Verfication du menu dans la bases
    if (!isset($erreur)) {
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM menus WHERE code = :code');
        $stmt->execute([':code' => $menu]);
        if ((int) $stmt->fetchColumn() === 0) {
            $erreur = 'R1 : menu inconnu.';
        }
    }

    // Réaffichage en cas d'erreur (R1)
    if (isset($erreur)) {
        $afficherAccueil($erreur, 'erreur');
        return;
    }
    $valideDebut = preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateDebut) === 1;
    $valideFin   = preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFin) === 1;
    $debutObj = null;
    $finObj   = null;

    if (!$valideDebut || !$valideFin) {
        $erreur = 'R2 : les dates doivent être au format AAAA-MM-JJ.';
    } else {
        [$anD, $moisD, $jourD] = array_map('intval', explode('-', $dateDebut));
        [$anF, $moisF, $jourF] = array_map('intval', explode('-', $dateFin));

        if (!checkdate($moisD, $jourD, $anD) || !checkdate($moisF, $jourF, $anF)) {
            $erreur = 'R2 : une des dates n\'existe pas.';
        } else {
            $debutObj = DateTimeImmutable::createFromFormat('!Y-m-d', $dateDebut);
            $finObj   = DateTimeImmutable::createFromFormat('!Y-m-d', $dateFin);

            if ($finObj < $debutObj) {
                $erreur = 'R2 : la date de fin ne peut pas être avant la date de début.';
            } else {
                $dureeJours = (int) $debutObj->diff($finObj)->format('%a') + 1;
                if ($dureeJours > 5) {
                    $erreur = 'R2 : la durée ne doit pas dépasser 5 jours.';
                }
            }
        }
    }

// Réaffichage en cas d'erreur (R2)
    if (isset($erreur)) {
        $afficherAccueil($erreur, 'erreur');
        return;
    }

// Controle de la validiter de la date
    $jourObj = DateTimeImmutable::createFromFormat('!Y-m-d', $dateJour);
    if ($jourObj === false) {
        $afficherAccueil('R2 : date du jour invalide.', 'erreur');
        return;
    }
    $ecartJours = (int) $jourObj->diff($debutObj)->format('%r%a');
    if ($ecartJours < 2) {
        $afficherAccueil('R3 : la réservation doit commencer au moins 2 jours après la date du jour.', 'erreur');
        return;
    }
    $sqlDispo = "
        SELECT COALESCE(SUM(couverts), 0)
        FROM reservations
        WHERE statut = 'confirmee'
          AND date_debut <= :jour
          AND date_fin >= :jour
    ";
    $stmtDispo = $pdo->prepare($sqlDispo);

    $courant = $debutObj;
    while ($courant <= $finObj) {
        $jourStr = $courant->format('Y-m-d');
        $stmtDispo->execute([':jour' => $jourStr]);
        $dejaReserves = (int) $stmtDispo->fetchColumn();

        if ($dejaReserves + $nbCouverts > 120) {
            $afficherAccueil("R4 : capacité dépassée le {$jourStr} ({$dejaReserves} déjà réservés).", 'erreur');
            return;
        }
        $courant = $courant->modify('+1 day');
    }

    // Enregistrement de la réservation confirmée (niveau 1 : montant à 0)
    $stmtInsert = $pdo->prepare("
        INSERT INTO reservations (
            client, menu, couverts, date_debut, date_fin,
            montant, statut, date_reservation, date_annulation, remboursement
        ) VALUES (
            :client, :menu, :couverts, :date_debut, :date_fin,
            0, 'confirmee', :date_reservation, NULL, NULL
        )
    ");
    $stmtInsert->execute([
        ':client'           => $client,
        ':menu'             => $menu,
        ':couverts'         => $nbCouverts,
        ':date_debut'       => $dateDebut,
        ':date_fin'         => $dateFin,
        ':date_reservation' => $dateJour,
    ]);

    $afficherAccueil('Réservation enregistrée (montant : 0 Ar).', 'succes');
});


use App\Disponibilite;


$afficherAccueil = static function (
    PDO $pdo,
    ?string $message,
    string $type,
    array $saisie,
    string $dateJour
): void {
    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $message,
        'type' => $type,
        'saisie' => $saisie,
        'dateJour' => $dateJour,
    ]);
};

Flight::route('POST /reserver', function () use ($afficherAccueil): void {
    $pdo = Database::connexion();

    $saisie = [
        'client' => (string) (Flight::request()->data->client ?? ''),
        'menu' => (string) (Flight::request()->data->menu ?? ''),
        'couverts' => (string) (Flight::request()->data->couverts ?? ''),
        'date_debut' => (string) (Flight::request()->data->date_debut ?? ''),
        'date_fin' => (string) (Flight::request()->data->date_fin ?? ''),
    ];
    $dateJour = trim((string) (Flight::request()->data->date_jour ?? '2026-03-02'));



    // 2. R3 : délai de préparation
    $erreurR3 = Disponibilite::verifierDelaiR3($dateJour, $saisie['date_debut']);
    if ($erreurR3 !== null) {
        $afficherAccueil($pdo, $erreurR3, 'erreur', $saisie, $dateJour);
        return;
    }

    // 3. R4 : disponibilité (en supposant $couverts entier validé par R1)
    $couverts = (int) $saisie['couverts'];
    $erreurR4 = Disponibilite::verifierDisponibiliteR4(
        $pdo,
        $saisie['date_debut'],
        $saisie['date_fin'],
        $couverts
    );
    if ($erreurR4 !== null) {
        $afficherAccueil($pdo, $erreurR4, 'erreur', $saisie, $dateJour);
        return;
    }

    // 4. Enregistrement (niveau 1 : montant = 0, statut = 'confirmee')
    $stmt = $pdo->prepare(
        'INSERT INTO reservations (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
         VALUES (:client, :menu, :couverts, :date_debut, :date_fin, 0, :statut, :date_reservation)'
    );
    $stmt->execute([
        ':client' => trim($saisie['client']),
        ':menu' => $saisie['menu'],
        ':couverts' => $couverts,
        ':date_debut' => $saisie['date_debut'],
        ':date_fin' => $saisie['date_fin'],
        ':statut' => 'confirmee',
        ':date_reservation' => $dateJour,
    ]);

    $afficherAccueil($pdo, 'Réservation enregistrée.', 'succes', [], $dateJour);
});

Flight::start();