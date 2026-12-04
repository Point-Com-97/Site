<?php
require_once __DIR__ . '/../../src/php/Page.php';
require_once __DIR__ . '/../../src/php/Visite.php';
require_once __DIR__ . '/../../src/php/helpers.php';


function sidebar(string $titre, array $liste): void
{
    $c_titre = e($titre);
    echo "<div class='sidebar_body p-2 m-1'>";
    echo "<div><h4 class='text-center'>$c_titre</h4>";

    if (empty($liste)) {
        echo 'Aucun contenu pour le moment';
        echo '</div>';
        echo '</div>';
    } else {

        echo "<ul class='list-group'>";
        foreach ($liste as $l) {
            $name = $l['titre'];
            $href = '/' . $l['slug'];

            $c_name = e($name);
            $c_href = e($href);
            echo "<a class='list-group-item list-group-item-action list-group-item-light' href='$c_href'>$c_name</a>";
        }
        echo '</ul>';
        echo '</div>';
    }
    echo '</div>';
}

function render_sidebar(): void
{
    $page = new Page();
    $pages = $page->getLastPage();
    sidebar('ACTUALITÉS', $pages);

    $recrutement = $page->getRecrutements();
    sidebar('RECRUTEMENT', $recrutement);

    $visite = new Visite();
    $visite->SessionCleanup();
    $user_count = $visite->CountUsers();

    if ($user_count === null) {
        echo "<div class='sidebar_body p-2 m-1'> <div><h4 class='text-center'>UTILISATEURS EN LIGNE</h4>Compteur indisponible</div></div>";
        return;
    }
    echo "<div class='sidebar_body p-2 m-1'> <div><h4 class='text-center'>UTILISATEURS EN LIGNE</h4> Nombre d'invités : $user_count</div></div>";
}
