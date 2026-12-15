<?php
/**
 * Rendu d'un média dans l'interface d'administration.
 */

function render_media(array $media)
{
    $csrf = generer_csrf_token();
    $titre = htmlspecialchars($media['titre'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $url = htmlspecialchars($media['url'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $date = htmlspecialchars($media['created_at'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $mediaId = (int) ($media['id'] ?? 0);
    $type = $media['type'] ?? 'image';

    if ($type === 'pdf') {
        return <<< HTML
            <div class="col" data-id="{$mediaId}">
                <div class="card card-media">
                    <img src="/assets/image/pdf.webp" class="card-img-top" alt="{$titre}">
                    <div class="card-body">
                        <h5 class="text-truncate" title="{$titre}">{$titre}</h5>
                        <p class="card-text">Date de création : {$date}</p>
                        <a href="{$url}" target="_blank" rel="noopener noreferrer" class="btn btn-primary">Afficher</a>
                        <a href="{$url}" download class="btn btn-secondary">Télécharger</a>
                    </div>
                    <div class="btn-group">
                        <button onclick="remove_media({$mediaId}, '{$csrf}')" class="btn btn-danger"><i class="bi bi-trash3-fill"></i></button>
                    </div>
                </div>
            </div>
        HTML;
    }

    // Par défaut : image
    return <<< HTML
        <div class="col" data-id="{$mediaId}">
            <div class="card card-media">
                <img src="{$url}" class="card-img-top img-thumbnail" alt="{$titre}">
                <div class="card-body">
                    <h5 class="text-truncate" title="{$titre}">{$titre}</h5>
                    <p class="card-text">Date de création : {$date}</p>
                    <a href="{$url}" target="_blank" rel="noopener noreferrer" class="btn btn-primary">Afficher</a>
                    <a href="{$url}" download class="btn btn-secondary">Télécharger</a>
                </div>
                <div class="btn-group">
                    <button onclick="remove_media({$mediaId}, '{$csrf}')" class="btn btn-danger"><i class="bi bi-trash3-fill"></i></button>
                </div>
            </div>
        </div>
    HTML;
}
