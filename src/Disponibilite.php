<?php
declare(strict_types=1);
namespace Bungalows;

use PDO;

final class Disponibilite
{
    public static function estLibre(PDO $db, int $idBungalow, string $arrivee, string $depart, ?int $ignorerId = null): bool
    {
        $sql = "SELECT
          (SELECT COUNT(*) FROM reservation r WHERE r.id_bungalow = :b1 AND r.statut = 'CONFIRMEE'
             AND r.arrivee < :fin1 AND r.depart > :debut1 AND (:ignore1 IS NULL OR r.id <> :ignore2))
          +
          (SELECT COUNT(*) FROM fermeture f WHERE f.id_bungalow = :b2
             AND f.debut < :fin2 AND f.fin > :debut2)";
        $q = $db->prepare($sql);
        $q->execute([':b1'=>$idBungalow, ':fin1'=>$depart, ':debut1'=>$arrivee,
            ':ignore1'=>$ignorerId, ':ignore2'=>$ignorerId, ':b2'=>$idBungalow,
            ':fin2'=>$depart, ':debut2'=>$arrivee]);
        return (int) $q->fetchColumn() === 0;
    }
}