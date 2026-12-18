<?php
declare(strict_types=1);
require __DIR__.'/vendor/autoload.php';
use Bungalows\{Base,Disponibilite,ReservationSure};

$f=tempnam(sys_get_temp_dir(),'bungalows-');
try {
    $db=new PDO('sqlite:'.$f); $db->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION); $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);
    $db->exec('PRAGMA foreign_keys=ON');
    $db->exec(file_get_contents(__DIR__.'/schema.sql')); $db->exec(file_get_contents(__DIR__.'/seed.sql'));
    $db2=new PDO('sqlite:'.$f); $db2->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION); $db2->exec('PRAGMA busy_timeout=1000');
    $d=['id_bungalow'=>2,'nom_client'=>'Test','email'=>'test@exemple.mg','arrivee'=>'2027-04-10','depart'=>'2027-04-12','adultes'=>2,'enfants'=>0];
    echo "Sans verrou : ";
    $libreA=Disponibilite::estLibre($db,2,$d['arrivee'],$d['depart']);
    $libreB=Disponibilite::estLibre($db2,2,$d['arrivee'],$d['depart']);
    if ($libreA && $libreB) {
        $ins=$db->prepare("INSERT INTO reservation(id_bungalow,nom_client,email,arrivee,depart,adultes,enfants,statut,net,taxe,verse,cree_le) VALUES(2,'A','a@exemple.mg',?,?,2,0,'CONFIRMEE',1,0,1,'2026-12-18')");
        $ins->execute([$d['arrivee'],$d['depart']]);
        $ins=$db2->prepare("INSERT INTO reservation(id_bungalow,nom_client,email,arrivee,depart,adultes,enfants,statut,net,taxe,verse,cree_le) VALUES(2,'B','b@exemple.mg',?,?,2,0,'CONFIRMEE',1,0,1,'2026-12-18')");
        $ins->execute([$d['arrivee'],$d['depart']]); echo "les deux lectures ont vu libre et deux insertions conflictuelles sont passées.\n";
    }
    $db->exec("UPDATE reservation SET statut='ANNULEE' WHERE arrivee='2027-04-10'");
    echo "Avec réservation sûre : ";
    $premiere=ReservationSure::reserver($db,$d,'2026-12-18');
    $seconde=ReservationSure::reserver($db2,$d,'2026-12-18');
    echo ($premiere['ok']?'première acceptée':'première refusée').'; '.($seconde['ok']?'seconde acceptée (ERREUR)':'seconde refusée')."\n";
} finally { @unlink($f); }