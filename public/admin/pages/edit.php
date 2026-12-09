<?php require __DIR__ . '/../auth-check.php';

require_once __DIR__ . '/../../templates/admin/header.php';
require_once __DIR__ . '/../../templates/admin/item/bloc.php';

try {
    require_once __DIR__ . '/../../../src/php/Page.php';
    require_once __DIR__ . '/../../../src/php/Bloc.php';
    require_once __DIR__ . '/../../../src/php/Media.php';
    require_once __DIR__ . '/../../../src/php/Csrf.php';
    require_once __DIR__ . '/../../../src/php/helpers.php';
    require_once __DIR__ . '/../../../src/config/menus.php';

    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    if (!$id) {
        echo 'Une erreur est survenue';
        exit;
    }

    $page = new Page();
    $bloc = new Bloc();
    $media = new Media();


    $page_info = $page->getById($id);

    if ($page_info === null) {
        echo 'Erreur lors du chargement';
        exit;
    }

    if (!page_editable($page_info)) {
        echo 'Cette page est gérée par la configuration et ne peut pas être modifiée. <a href="/admin/dashboard.php">Retour</a>';
        exit;
    }

    $bloc_info = $bloc->getByPageId($id);
    $all_medias = $media->getAllImages();
    $csrf = generer_csrf_token();

    $media_options = '';
    foreach ($all_medias as $m) {
        $media_options .= '<option value="' . htmlspecialchars($m['id'], ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars($m['titre'], ENT_QUOTES, 'UTF-8') . '</option>';
    }

    echo <<< HTML
            <div class="btn-toolbar m-1" role="toolbar" aria-label="Toolbar with button groups">
                <div class="btn-group me-2" role="group" aria-label="First group">
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#new_bloc">
                        Nouveau Bloc
                    </button>
                </div>
            </div>
        HTML;

    echo <<< HTML
            <div class="modal fade" id="new_bloc" tabindex="-1" aria-labelledby="new_bloc_label" aria-hidden="true">
                <div class="modal-dialog modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="new_bloc_label">Nouveau Bloc</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                             <form class="container-fluid d-grid gap-2 mx-auto add_form_bloc" method="post">

                                <select class="form-select form-select-lg mb-3" id="bloc_type" name="type">
                                    <option value="texte">Texte</option>
                                    <option value="image">Image</option>
                                    <option value="video">Vidéo</option>
                                    <option value="stats">Statistiques</option>
                                    <option value="tableau">Tableau</option>
                                </select>  

                                <input type="hidden" name="page_id" value="{$id}">
                                <input type="hidden" name="csrf_token" value="$csrf"> 

                                <input type="text" name="classes_css" value="" id="css_class" class="form-control" placeholder="Exemple: text-center, bg-dark, text-light, ...">
                                
                                <div class="champs-bloc" data-type="texte">
                                    <div id="quill-editor" style="height: 300px;"></div>
                                    <input type="hidden" name="contenu" id="hidden-contenu">
                                </div>

                                <div class="champs-bloc" data-type="video" style="display:none;">
                                    <input type="text" name="url" class="form-control" placeholder="URL embed">
                                    <input type="text" name="legende" class="form-control" placeholder="Légende">
                                </div>

                                <div class="champs-bloc" data-type="image" style="display:none;">
                                    <select name="media_id" class="form-select">
                                        $media_options
                                    </select>
                                    <input type="text" name="legende" class="form-control" placeholder="Légende">
                                </div>

                                <div class="champs-bloc" data-type="stats" style="display:none;">

                                        <select class="form-select" name="chart_type" aria-label="Type de graphique">
                                            <option selected value="">Type de graphique</option>
                                            <option value="bar">Barres</option>
                                            <option value="doughnut">Donut</option>
                                            <option value="pie">Tarte</option>
                                            <option value="line">Ligne</option>
                                        </select>

                                        <input type="text" aria-label="datasets-label" name="dataset_label" class="form-control" placeholder="Nom du graphique">

                                        <label for="nb_label" class="form-label">Nombre de champs</label>
                                        <input type="range" class="form-range" min="2" max="10" value="2" id="nb_label">
                                        <output for="nb_label" id="label_value" aria-hidden="true" class="text"></output>

                                        <div id="stats-fields">
                                            <div class="input-group">
                                                <span class="input-group-text">Données</span>
                                                <input type="text" name="labels_1" class="form-control" placeholder="Nom du champs">
                                                <input type="text" name="data_1" class="form-control" placeholder="Valeur">
                                            </div>
                                            <div class="input-group">
                                                <span class="input-group-text">Données</span>
                                                <input type="text" name="labels_2" class="form-control" placeholder="Nom du champs">
                                                <input type="text" name="data_2" class="form-control" placeholder="Valeur">
                                            </div>
                                        </div>
                                </div>

                                <div class="champs-bloc" data-type="tableau" style="display:none;">

                                    <input type="text" aria-label="datasets-label" name="name_tab" class="form-control" placeholder="Nom du tableau">

                                        <label for="nb_col" class="form-label">Nombre de colonnes</label>
                                        <input type="range" class="form-range" min="2" max="6" value="2" id="nb_col">
                                        <output for="nb_col" id="col_value" aria-hidden="true" class="text"></output></br>

                                        <label for="nb_row" class="form-label">Nombre de lignes</label>
                                        <input type="range" class="form-range" min="1" max="20" value="1" id="nb_row">
                                        <output for="nb_row" id="row_value" aria-hidden="true" class="text"></output>

                                        <span class="input-group-text">Colonnes</span>
                                            <div class="input-group" id="tableau-col-fields" >
                                                <input type="text" name="col_1" class="form-control" placeholder="col_n°1">
                                                <input type="text" name="col_2" class="form-control" placeholder="col_n°2">
                                            </div>
                                        
                                        <span class="input-group-text">Lignes</span>
                                            <div id="row-fields">
                                                <div class="input-group" id="tableau-row-fields">
                                                    <input type="text" name="cell_1_1" class="form-control" placeholder="row_n°1">
                                                    <input type="text" name="cell_2_1" class="form-control" placeholder="row_n°2">
                                                </div>
                                            </div>
                                </div>
                        </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                                    <button type="submit" class="btn btn-primary">Valider</button>
                                </div>
                        </form>
                    </div>
                </div>
            </div>
        HTML;

    $menu = list_menus()[$page_info['menu_slug'] ?? ''] ?? [];
    $nom_menu = $menu['label'] ?? 'Aucun';
    $sous_menu = $page_info['sous_menu'] ?? null;
    if ($sous_menu !== null && isset($menu['sous_menus'][$sous_menu])) {
        $nom_menu .= ' / ' . $menu['sous_menus'][$sous_menu];
    }

    $titre = e($page_info['titre']);
    $slug = e($page_info['slug']);

    $badge_visible = $page_info['visible']
        ? '<span class="badge bg-success">En ligne</span>'
        : '<span class="badge bg-secondary">Hors ligne</span>';

    echo <<< HTML
    <div class="container-fluid">
        <a href="/admin/dashboard.php" class="btn btn-link ps-0 mb-2"><i class="bi bi-arrow-left"></i> Retour</a>
            <a href="/{$slug}" target="_blank" class="btn btn-outline-primary mb-2">
        <i class="bi bi-eye"></i> Voir le rendu
    </a>
        <div class="card mb-3 page-header-card">
            <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h1 class="h3 mb-1">{$titre}</h1>
                    <span class="text-muted">/{$slug} · Menu : {$nom_menu}</span>
                </div>
                <div>{$badge_visible}</div>
            </div>
        </div>
    </div>
HTML;

    echo "<div id='bloc-list'>";
    foreach ($bloc_info as $b) {
        echo render_bloc($b);
    }
    echo "</div>";




    require_once __DIR__ . '/../../templates/footer.php';
} catch (PDOException $e) {

    error_log("Erreur de connexion PDO : " . $e->getMessage(), 3, __DIR__ . "/../../../var/tmp/erreur.log"); // Message d'erreur pour le développeur

    die(" Une erreur est survenue, veuillez réessayer plus tard."); // Message d'erreur pour l'admin
}
