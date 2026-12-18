<?php
declare(strict_types=1);
namespace Bungalows;

use PDO;

final class TarificationNuits
{
    public static function coefficient(string $nuit): int
    {
        $md = substr($nuit, 5);
        if (($md >= "07-15" && $md <= "09-15") || $md >= "12-15" || $md <= "01-05") {
            return 150;
        }
        if (($md >= "05-01" && $md <= "07-14") || ($md >= "09-16" && $md <= "11-30")) {
            return 120;
        }
        return 100;
    }

    public static function calculer(PDO $db, array $d, string $jour): array
    {
        $nuits = Dates::nuits($d["arrivee"], $d["depart"]);
        $haute = false;
        $noel = false;
        foreach ($nuits as $n) {
            $c = self::coefficient($n);
            $haute = $haute || $c === 150;
            $md = substr($n, 5);
            $noel = $noel || $md >= "12-24" || $md <= "01-01";
        }
        $minimum = $noel ? 5 : ($haute ? 3 : 1);
        if (count($nuits) < $minimum) {
            return ["erreurs" => ["Ce séjour exige au minimum {$minimum} nuit(s)."]];
        }
        $q = $db->prepare("SELECT prix_base FROM bungalow WHERE id=?");
        $q->execute([$d["id_bungalow"]]);
        $base = $q->fetchColumn();
        if ($base === false) {
            return ["erreurs" => ["Le bungalow demandé n'existe pas."]];
        }
        $detail = [];
        $sousTotal = 0;
        foreach ($nuits as $n) {
            $saison = self::coefficient($n);
            $date = new \DateTimeImmutable($n);
            $w = (int) $date->format("N");
            $weekend = $w === 5 || $w === 6 ? 120 : 100;
            $prix = intdiv((int) $base * $saison * $weekend + 5000, 10000);
            $detail[] = [$n, $prix];
            $sousTotal += $prix;
        }
        return [
            "erreurs" => [],
            "nuits" => $nuits,
            "detail" => $detail,
            "sous_total" => $sousTotal,
            "haute" => $haute,
            "coefficient_arrivee" => self::coefficient($d["arrivee"]),
        ];
    }
}
