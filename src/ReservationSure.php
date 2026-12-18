<?php
declare(strict_types=1);
namespace Bungalows;

use PDO;
use Throwable;

final class ReservationSure
{
    public static function reserver(PDO $db, array $d, string $jour): array
    {
        try {
            $db->exec('BEGIN IMMEDIATE');
            $erreurs=Validation::verifier($db,$d,$jour);
            if ($erreurs) throw new \DomainException(implode(' ',$erreurs));
            if (!Disponibilite::estLibre($db,$d['id_bungalow'],$d['arrivee'],$d['depart'])) throw new \DomainException("Le bungalow n'est pas disponible.");
            $t=TarificationNuits::calculer($db,$d,$jour);
            if ($t['erreurs']) throw new \DomainException(implode(' ',$t['erreurs']));
            $v=Devis::calculer($db,$d,$jour,$t);
            $c=$v['calcul'];
            $q=$db->prepare("INSERT INTO reservation (id_bungalow,nom_client,email,arrivee,depart,adultes,enfants,statut,net,taxe,verse,cree_le) VALUES (?,?,?,?,?,?,?,'CONFIRMEE',?,?,?,?)");
            $q->execute([$d['id_bungalow'],$d['nom_client'],$d['email'],$d['arrivee'],$d['depart'],$d['adultes'],$d['enfants'],$c['net'],$c['taxe'],$c['verse'],$jour]);
            $db->exec('COMMIT');
            return ['ok'=>true,'message'=>'Réservation confirmée. Acompte enregistré : '.number_format($c['verse'],0,',',' ').' Ar.'];
        } catch (Throwable $e) {
            if ($db->inTransaction()) $db->exec('ROLLBACK');
            return ['ok'=>false,'message'=>$e instanceof \DomainException?$e->getMessage():"La réservation a échoué; recommencez la demande."];
        }
    }
}