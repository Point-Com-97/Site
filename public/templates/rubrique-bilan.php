<?php
// Template spécifique : Bilan de compétences
// Adapté le 17/12/2026 avec le contenu de la page de l'ancien site
// (définition Code du travail, 3 phases légales R6322-35, formules et tarifs,
// publics sans prérequis, suivi/certificat de réalisation, contact Mme CARLOTTI).
// Seules des classes déjà compilées sont utilisées : pas de recompile SCSS ni bump CSS.
?>
<section class="page-titre text-white py-5">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="<?= !empty($conf['image']) ? 'col-12 col-lg-7' : 'col-12 text-center' ?>">
                <h1 class="reveal"><i class="bi <?= e($icone) ?>"></i> <?= e($current_page['titre']) ?></h1>
                <?php if (!empty($conf['intro'])): ?>
                    <p class="lead reveal"><?= e($conf['intro']) ?></p>
                <?php endif; ?>
            </div>
            <?php if (!empty($conf['image'])): ?>
                <div class="col-12 col-lg-5 reveal">
                    <img src="<?= e($conf['image']) ?>" alt="" class="img-fluid rounded" loading="lazy">
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Section présentation bilan -->
<section class="bilan-section py-5">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-12 col-lg-6 reveal">
                <div class="bilan-content">
                    <h2 class="h3 mb-4">Une démarche volontaire et individuelle</h2>
                    <p class="lead">Le bilan de compétences est un processus formel d'évaluation de vos connaissances, de vos compétences, de vos intérêts et de vos motivations. Réalisé chez Point Com, centre agréé, il vous donne une image claire de vos forces et de vos faiblesses pour prendre des décisions éclairées sur votre avenir professionnel.</p>
                    <blockquote class="blockquote">
                        <p class="mb-2 small">« Les bilans de compétences ont pour objet de permettre à des travailleurs d'analyser leurs compétences professionnelles et personnelles ainsi que leurs aptitudes et leurs motivations afin de définir un projet professionnel et, le cas échéant, un projet de formation. »</p>
                        <p class="mb-2 small">« La durée du bilan de compétences ne peut excéder vingt-quatre heures par bilan. »</p>
                        <footer class="blockquote-footer">Articles L6313-4 et R6313-4 et suivants du code du travail</footer>
                    </blockquote>
                </div>
            </div>
            <div class="col-12 col-lg-6 reveal">
                <div class="bilan-avantages">
                    <div class="bilan-avantage">
                        <div class="bilan-avantage-icon"><i class="bi bi-clipboard-check-fill"></i></div>
                        <div>
                            <h3 class="h5">Cerner votre profil</h3>
                            <p class="text-muted mb-0">Analysez vos compétences professionnelles et personnelles.</p>
                        </div>
                    </div>
                    <div class="bilan-avantage">
                        <div class="bilan-avantage-icon"><i class="bi bi-compass-fill"></i></div>
                        <div>
                            <h3 class="h5">Évaluer votre potentiel</h3>
                            <p class="text-muted mb-0">Identifiez vos aptitudes, vos valeurs et vos motivations.</p>
                        </div>
                    </div>
                    <div class="bilan-avantage">
                        <div class="bilan-avantage-icon"><i class="bi bi-graph-up-arrow"></i></div>
                        <div>
                            <h3 class="h5">Construire votre projet professionnel</h3>
                            <p class="text-muted mb-0">Définissez un projet réaliste et motivant, avec un plan d'action.</p>
                        </div>
                    </div>
                    <div class="bilan-avantage">
                        <div class="bilan-avantage-icon"><i class="bi bi-wallet-fill"></i></div>
                        <div>
                            <h3 class="h5">Financement CPF</h3>
                            <p class="text-muted mb-0">Le bilan de compétences est finançable via votre Compte Personnel de Formation.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Objectifs -->
<section class="bilan-section py-5">
    <div class="container">
        <h2 class="h3 text-center mb-5 reveal">À l'issue du bilan, vous serez en mesure de :</h2>
        <div class="row g-3 justify-content-center reveal">
            <div class="col-12 col-lg-10">
                <ul class="list-unstyled mb-0">
                    <li class="mb-2"><i class="bi bi-check2-circle text-success me-2"></i>Faire le point sur votre expérience et vos compétences, connaître vos atouts et vos axes d'amélioration</li>
                    <li class="mb-2"><i class="bi bi-check2-circle text-success me-2"></i>Analyser vos aptitudes et vos motivations</li>
                    <li class="mb-2"><i class="bi bi-check2-circle text-success me-2"></i>Définir un projet ou des pistes professionnelles et/ou de formation</li>
                    <li class="mb-2"><i class="bi bi-check2-circle text-success me-2"></i>Vous positionner dans votre environnement professionnel et sur le marché de l'emploi</li>
                    <li class="mb-2"><i class="bi bi-check2-circle text-success me-2"></i>Organiser vos priorités professionnelles</li>
                    <li class="mb-2"><i class="bi bi-check2-circle text-success me-2"></i>Déterminer vos compétences transférables et les opportunités de carrière à explorer</li>
                    <li class="mb-2"><i class="bi bi-check2-circle text-success me-2"></i>Identifier les compétences nécessaires pour atteindre vos objectifs et élaborer un plan d'action</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Déroulement -->
<section class="bilan-deroulement py-5 bg-light">
    <div class="container">
        <h2 class="h3 text-center mb-3 reveal">Comment se déroule le bilan ?</h2>
        <p class="text-center text-muted mb-5 reveal">La démarche se compose de trois phases, conformément à la définition légale (article R6322-35 du code du travail). En amont de la première phase, un entretien préalable gratuit et sans engagement est réalisé.</p>
        <div class="row g-4">
            <div class="col-12 col-md-4 reveal">
                <div class="deroulement-card text-center">
                    <div class="deroulement-icon"><i class="bi bi-chat-square-text-fill"></i></div>
                    <div class="deroulement-duree">Phase 1</div>
                    <h3 class="h5">Phase préliminaire</h3>
                    <p class="text-muted">Analyse de la demande et des besoins du bénéficiaire ; information sur les conditions de déroulement du bilan et sur les méthodes et techniques mises en oeuvre.</p>
                </div>
            </div>
            <div class="col-12 col-md-4 reveal">
                <div class="deroulement-card text-center">
                    <div class="deroulement-icon"><i class="bi bi-search-heart-fill"></i></div>
                    <div class="deroulement-duree">Phase 2</div>
                    <h3 class="h5">Phase d'investigation</h3>
                    <p class="text-muted">Analyse du parcours personnel et professionnel ; identification des centres d'intérêts professionnels, des valeurs, des traits de personnalité, des aptitudes et des motivations ; construction du projet et vérification de sa pertinence.</p>
                </div>
            </div>
            <div class="col-12 col-md-4 reveal">
                <div class="deroulement-card text-center">
                    <div class="deroulement-icon"><i class="bi bi-flag-fill"></i></div>
                    <div class="deroulement-duree">Phase 3</div>
                    <h3 class="h5">Phase de conclusions</h3>
                    <p class="text-muted">Prise de connaissance des résultats détaillés ; recensement des facteurs susceptibles de favoriser ou non la réalisation du projet professionnel et, le cas échéant, du projet de formation ; remise d'un document de synthèse.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Publics concernés -->
<section class="bilan-publics py-5">
    <div class="container">
        <h2 class="h3 text-center mb-3 reveal">À qui s'adresse le bilan de compétences ?</h2>
        <p class="text-center text-muted mb-5 reveal">Aucun prérequis : c'est une démarche volontaire, ouverte à tout public souhaitant s'engager dans une réflexion sur son avenir professionnel.</p>
        <div class="row g-4 justify-content-center">
            <div class="col-12 col-md-6 col-lg-4 reveal">
                <div class="public-card">
                    <i class="bi bi-arrow-repeat"></i>
                    <h3 class="h5">Vous envisagez une reconversion</h3>
                    <p class="text-muted mb-0">Vous souhaitez changer de métier ou de secteur d'activité.</p>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-4 reveal">
                <div class="public-card">
                    <i class="bi bi-ladder"></i>
                    <h3 class="h5">Vous visez une évolution</h3>
                    <p class="text-muted mb-0">Vous souhaitez évoluer vers de nouvelles responsabilités.</p>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-4 reveal">
                <div class="public-card">
                    <i class="bi bi-lightbulb-fill"></i>
                    <h3 class="h5">Vous créez votre entreprise</h3>
                    <p class="text-muted mb-0">Vous avez un projet entrepreneurial et souhaitez valider vos compétences.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Durées et tarifs -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="h3 text-center mb-3 reveal">Durées et tarifs</h2>
        <p class="text-center text-muted mb-5 reveal">Le bilan de compétences est une démarche globale qui ne peut pas être modularisée. Il est toutefois proposé en plusieurs formules, en fonction de vos besoins.</p>
        <div class="row g-4">
            <div class="col-12 col-md-4 reveal">
                <div class="deroulement-card text-center h-100">
                    <div class="deroulement-icon"><i class="bi bi-stopwatch-fill"></i></div>
                    <div class="deroulement-duree">16 heures</div>
                    <h3 class="h5">Bilan essentiel</h3>
                    <p class="text-muted">10 h d'entretiens individuels et 6 h de travail personnel.</p>
                    <p class="h4 mb-0">1 200 €</p>
                </div>
            </div>
            <div class="col-12 col-md-4 reveal">
                <div class="deroulement-card text-center h-100">
                    <div class="deroulement-icon"><i class="bi bi-stopwatch-fill"></i></div>
                    <div class="deroulement-duree">20 heures</div>
                    <h3 class="h5">Bilan classique</h3>
                    <p class="text-muted">13 h d'entretiens individuels et 7 h de travail personnel.</p>
                    <p class="h4 mb-0">1 500 €</p>
                </div>
            </div>
            <div class="col-12 col-md-4 reveal">
                <div class="deroulement-card text-center h-100">
                    <div class="deroulement-icon"><i class="bi bi-stopwatch-fill"></i></div>
                    <div class="deroulement-duree">24 heures</div>
                    <h3 class="h5">Bilan renforcé</h3>
                    <p class="text-muted">16 h d'entretiens individuels et 8 h de travail personnel.</p>
                    <p class="h4 mb-0">1 800 €</p>
                </div>
            </div>
        </div>
        <p class="text-center text-muted mt-4 reveal">Conformément au code du travail, la durée du bilan ne peut excéder 24 heures.</p>
        <p class="text-center text-muted small reveal">À l'issue du bilan, une synthèse vous est remise. Une attestation de présence est signée au cours des séances et un certificat de réalisation est émis conformément au modèle du ministère du Travail (associations Transitions Pro, applicable depuis le 1er juin 2020).</p>
    </div>

    <div class="container">
        <h2 class="h3 text-center mb-3 reveal">Documentation</h2>
        <p class="text-center text-muted mb-5 reveal">Vous pouvez consulter les documents officiels relatifs au bilan de compétences.</p>
        <ul>
            <li class="reveal"><a href="/uploads/ddab038a59773b6c95ab979f4630a1aa.pdf" target="_blank" rel="noopener noreferrer"><i class="bi bi-file-earmark-text-fill"></i>Programme détaillé</a></li>
            <li class="reveal"><a href="/uploads/99f33ac1610511f6f8af4856a597067a.pdf" target="_blank" rel="noopener noreferrer"><i class="bi bi-file-earmark-text-fill"></i>Brochure informative</a></li>
            <li class="reveal"><a href="/uploads/b23484e80e3c655dd0c79b6e96737531.pdf" target="_blank" rel="noopener noreferrer"><i class="bi bi-file-earmark-text-fill"></i>Guide d'éligibilité au CPF</a></li>
            <li class="reveal"><a href="https://travail-emploi.gouv.fr/IMG/pdf/certificat_de_realisation.pdf" target="_blank" rel="noopener noreferrer"><i class="bi bi-file-earmark-text-fill"></i>Certificat de réalisation</a></li>
        </ul>
    </div>
</section>

<!-- CTA -->
<section class="bilan-cta py-5">
    <div class="container">
        <div class="bilan-cta-card text-center reveal">
            <h2 class="h3 text-white mb-3">Prêt à faire le bilan ?</h2>
            <p class="text-white-50 mb-2">Contactez notre référente pour échanger sur votre projet et planifier l'entretien préalable, gratuit et sans engagement.</p>
            <p class="text-white mb-4">Mme Claude CARLOTTI : <a class="text-white" href="tel:0594281905"><i class="bi bi-telephone"></i> 0594 28 19 05</a> / <a class="text-white" href="tel:0694030421"> <i class="bi bi-telephone"></i> 0694 03 04 21</a></p>
            <a href="/contact" class="btn btn-light btn-lg"><i class="bi bi-calendar-check"></i> Prendre rendez-vous</a>
        </div>
    </div>
</section>

<div class="container py-4">
    <?php render_blocs($all_blocs); ?>

    <?php if (!empty($pages_liees)): ?>
        <h2 class="h4 mt-4 mb-3">En savoir plus</h2>
        <div class="row g-3">
            <?php foreach ($pages_liees as $p): ?>
                <div class="col-12 col-md-6 col-lg-4 reveal reveal--fade-up">
                    <a class="card card-rubrique h-100 text-decoration-none" href="<?= e('/' . $p['slug']) ?>">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <span><?= e($p['titre']) ?></span><i class="bi bi-arrow-right"></i>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>