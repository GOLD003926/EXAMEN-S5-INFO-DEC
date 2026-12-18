<?php
declare(strict_types=1);
namespace Bungalows;

use PDO;

final class Devis
{
    public static function calculer(PDO $db, array $d, string $jour, array $t): array
    {
        if ($t['erreurs']) return ['erreurs'=>$t['erreurs'],'lignes'=>[],'detail'=>[],'reservable'=>false];
        $n=count($t['nuits']); $long=$n>=14?15:($n>=7?10:0); $fidelite=0;
        if (!$t['haute'] && trim($d['email'])!=='') {
            $q=$db->prepare("SELECT COUNT(*) FROM reservation WHERE statut='CONFIRMEE' AND depart<=:jour AND lower(trim(email))=lower(trim(:email))");
            $q->execute([':jour'=>$jour,':email'=>$d['email']]); $c=(int)$q->fetchColumn();
            $fidelite=$c>=5?8:($c>=2?5:0);
        }
        $type='aucune'; $pct=0;
        if ($long >= $fidelite && $long>0) {$type='longue durée';$pct=$long;}
        elseif ($fidelite>0) {$type='fidélité';$pct=$fidelite;}
        $remise=intdiv($t['sous_total']*$pct+50,100); $net=$t['sous_total']-$remise;
        $taxe=(int)$d['adultes']*2000*min(7,$n); $total=$net+$taxe;
        $acompte=Dates::ecartJours($jour,$d['arrivee'])<7?$net:min($net,intdiv($net*30+999,1000)*1000);
        return ['erreurs'=>[], 'detail'=>$t['detail'], 'reservable'=>true,
            'lignes'=>[['Nombre de nuits',$n],['Sous-total',$t['sous_total']],['Remise '.$type.' ('.$pct.' %)',$remise],
                ['Net',$net],['Taxe de séjour (sur place)',$taxe],['Total',$total],['Acompte à verser',$acompte]],
            'calcul'=>['net'=>$net,'taxe'=>$taxe,'verse'=>$acompte,'penalite'=>null,'remboursement'=>null]];
    }
}