<?php
declare(strict_types=1);
namespace Bungalows;

use PDO;

final class Validation
{
    public static function verifier(PDO $db, array $d, string $jour): array
    {
        foreach (["arrivee", "depart", "jour"] as $champ) {
            if (Dates::lire((string) ($champ === "jour" ? $jour : $d[$champ] ?? "")) === null) {
                return ["La date {$champ} est invalide."];
            }
        }
        $a = (string) $d["arrivee"];
        $dep = (string) $d["depart"];
        $erreurs = [];
        if ($a < $jour) {
            $erreurs[] = "La date d'arrivée ne peut pas être dans le passé.";
        }
        if ($dep <= $a) {
            $erreurs[] = "Le départ doit être strictement après l'arrivée.";
        }
        if ((int) ($d["adultes"] ?? 0) < 1) {
            $erreurs[] = "Il faut au moins un adulte.";
        }
        if ((int) ($d["enfants"] ?? -1) < 0) {
            $erreurs[] = "Le nombre d'enfants ne peut pas être négatif.";
        }
        if ($dep > $a && Dates::ecartJours($a, $dep) > 30) {
            $erreurs[] = "Un séjour ne peut pas dépasser 30 nuits.";
        }
        $q = $db->prepare("SELECT capacite FROM bungalow WHERE id = ?");
        $q->execute([(int) ($d["id_bungalow"] ?? 0)]);
        $capacite = $q->fetchColumn();
        if ($capacite === false) {
            $erreurs[] = "Le bungalow demandé n'existe pas.";
        } elseif ((int) ($d["adultes"] ?? 0) + intdiv((int) ($d["enfants"] ?? 0) + 1, 2) > (int) $capacite) {
            $erreurs[] = "La capacité du bungalow est dépassée.";
        }
        return $erreurs;
    }
}
