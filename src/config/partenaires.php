<?php

function list_partenaires(): array

{
    $infos = [
        'ctg' => ['nom' => 'COLLECTIVITE TERRITORIALE DE LA GUYANE', 'image' => '/assets/image/CTG.webp', 'url' => 'https://www.ctguyane.fr/', 'class' => 'active'],
        'akto' => ['nom' => 'AKTO', 'image' => '/assets/image/AKTO.webp', 'url' => 'https://www.akto.fr/', 'class' => ''],
        'france-travail' => ['nom' => 'FRANCE TRAVAIL', 'image' => '/assets/image/FT.webp', 'url' => 'https://www.francetravail.fr/accueil/', 'class' => ''],
        'ocapiat' => ['nom' => 'OCAPIAT', 'image' => '/assets/image/OCAPIAT.webp', 'url' => 'https://www.ocapiat.fr/', 'class' => ''],
        'mlg' => ['nom' => 'MISSION LOCALE GUYANE', 'image' => '/assets/image/MLG.webp', 'url' => 'https://missionlocaleguyane.fr/', 'class' => ''],
        'certifopac' => ['nom' => 'CERTIFOPAC', 'image' => '/assets/image/Certifopac.webp', 'url' => 'https://certifopac.fr/', 'class' => ''],
        'opco' => ['nom' => 'OPCO', 'image' => '/assets/image/OPCO.webp', 'url' => 'https://www.opcoep.fr/', 'class' => ''],
        'les-entreprises-engagent' => ['nom' => "LES ENTREPRISES S'ENGAGENT", 'image' => '/assets/image/LES.webp', 'url' => 'https://lesentreprises-sengagent.gouv.fr/', 'class' => ''],
        'immersion-facilitee' => ['nom' => 'IMMERSION FACILITÉE', 'image' => '/assets/image/ISF.webp', 'url' => 'https://immersion-facile.beta.gouv.fr/', 'class' => ''],
        'crf' => ['nom' => 'CROIX ROUGE FRANÇAISE', 'image' => '/assets/image/CR.webp', 'url' => 'https://www.croix-rouge.fr/', 'class' => ''],
        'dreets' => ['nom' => 'DREETS', 'image' => '/assets/image/DREETS.webp', 'url' => 'https://dreets.gouv.fr/', 'class' => ''],
        'epnak' => ['nom' => 'EPNAK', 'image' => '/assets/image/EPNAK.webp', 'url' => 'https://www.epnak.org/', 'class' => ''],
        'handi-bienveillant' => ['nom' => 'HANDI BIENVEILLANT', 'image' => '/assets/image/HANDI.webp', 'url' => '', 'class' => ''],
    ];
    return $infos;
}
