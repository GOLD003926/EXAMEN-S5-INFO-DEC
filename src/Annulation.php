<?php
declare(strict_types=1);
namespace Bungalows;

use PDO;
use Throwable;

final class Annulation
{
    public static function annuler(PDO $db, int $id, string $jour): array
    {
        if (Dates::lire($jour) === null) {
            return ["ok" => false, "message" => "La date d’annulation est invalide."];
        }
        try {
            $db->beginTransaction();
            $q = $db->prepare("SELECT * FROM reservation WHERE id=?");
            $q->execute([$id]);
            $r = $q->fetch();
            if (!$r) {
                throw new \DomainException("Réservation inconnue.");
            }
            if ($r["statut"] !== "CONFIRMEE") {
                throw new \DomainException("Cette réservation est déjà annulée.");
            }
            if ($jour >= $r["depart"]) {
                throw new \DomainException("Le séjour est terminé; annulation refusée.");
            }
            $jours = Dates::ecartJours($jour, $r["arrivee"]);
            $haute = TarificationNuits::coefficient($r["arrivee"]) === 150;
            $pct =
                $jours < 0
                    ? 100
                    : ($haute
                        ? ($jours >= 28
                            ? 0
                            : ($jours >= 14
                                ? 30
                                : ($jours >= 4
                                    ? 70
                                    : 100)))
                        : ($jours >= 14
                            ? 0
                            : ($jours >= 7
                                ? 30
                                : ($jours >= 2
                                    ? 70
                                    : 100))));
            $penalite = intdiv((int) $r["net"] * $pct + 50, 100);
            $remb = max(0, (int) $r["verse"] - $penalite);
            $reste = max(0, $penalite - (int) $r["verse"]);
            $u = $db->prepare("UPDATE reservation SET statut='ANNULEE',penalite=?,remboursement=?,annulee_le=? WHERE id=?");
            $u->execute([$penalite, $remb, $jour, $id]);
            $db->commit();
            return ["ok" => true, "message" => "Annulation enregistrée : pénalité {$penalite} Ar, remboursement {$remb} Ar, reste dû {$reste} Ar."];
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            return ["ok" => false, "message" => $e instanceof \DomainException ? $e->getMessage() : "L'annulation a échoué."];
        }
    }
}
