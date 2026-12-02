# Deploiement OVHcloud - Offre Perso (integration Git)

> Guide mis a jour le 02/12/2026 : le site est desormais deploye via l'integration
> Git d'OVH (depot GitHub Point-Com-97/Site, branche main). Le FTP ne sert plus
> qu'a poser les fichiers hors Git (voir section 4).

## 1. Architecture d'hebergement (multisite)

Deux entrees dans l'onglet Multisite de l'hebergement :

| Entree | Domaine(s) | Dossier racine | Git |
|---|---|---|---|
| « Deploiement » | preview.cfa-pcom.fr | `public_html` | Oui : depot GitHub Point-Com-97/Site, branche `main` |
| « Production » | cfa-pcom.fr + www.cfa-pcom.fr | `public_html/public` | Non |

Principe : le bouton « Deployer Git » met a jour tout `public_html`, et la
production sert son sous-dossier `public/`. Aucun changement de dossier racine
n'est necessaire au quotidien : deploiement Git et production vivent ensemble.

### Lecon OVH a retenir (blocage resolu en novembre 2026)

OVH interdit de modifier le dossier racine d'un domaine tant qu'une
configuration Git lui est rattachee (l'option « Dissocier Git » n'etait pas
proposee dans le menu). Solution utilisee : supprimer l'entree multisite
concernee (aucun impact sur les fichiers FTP, la base ou les domaines, les DNS
sont conserves), puis recreer les deux entrees du tableau ci-dessus.

## 2. Arborescence sur le serveur

```
public_html/               # racine FTP = racine de l'entree « Deploiement »
├── .htaccess              # protection dossiers sensibles
├── .env                   # configuration (NE PAS COMMITTER, pose en SFTP)
├── public/                # DocumentRoot de la production
│   ├── .htaccess          # front controller, redirection HTTPS+www, securite HTTP,
│   │                      # compression (mod_deflate), cache (mod_expires), types MIME
│   ├── index.php          # point d'entree
│   ├── admin/             # administration
│   ├── uploads/           # fichiers uploades (NON versionnes, poses en SFTP)
│   └── assets/
│       ├── css/           # CSS COMPILES - versionnes dans Git
│       ├── scss/          # sources SCSS (reference, non servis au navigateur)
│       └── vendor|font|image|video/
├── src/                   # code source PHP (NON accessible web)
├── data/
│   ├── config/            # *.example.php VERSIONNES ; database.php + mail.php NON versionnes
│   └── sql/               # schema + seed NON versionnes (NON accessibles web)
├── admin/                 # auth admin (NON accessible web)
├── var/tmp/               # logs (NON accessible web, a creer en SFTP)
└── vendor/                # dependances Composer
```

## 3. Flux de deploiement (quotidien)

```bash
# 1. Si le SCSS a ete modifie : compiler en local (l'offre Perso n'a ni SSH ni Sass)
#    puis versionner le CSS compile
git add public/assets/css/
git commit -m "refonte: mise a jour CSS compile"

# 2. Si le CSS a change : incrementer la version de cache-busting
#    dans public/templates/header.php ET public/templates/admin/header.php
#    (main.css?v=1.26 -> 1.27) : les visiteurs ne gardent pas l'ancien fichier en cache

# 3. Committer, pousser
git push origin main
```

Puis dans l'espace client OVH : Web Cloud > Hebergements > onglet Multisite >
ligne « Deploiement » > menu « ... » > **Deployer Git**. OVH deploie le dernier
commit pousse sur `main`.

Verification : le site de production (www.cfa-pcom.fr) doit refletter le commit
de `preview.cfa-pcom.fr` (les deux servent le meme dossier physique).

**Retour arriere** : `git revert <commit>` en local, push, puis re-deployer.
Le prochain « Deployer Git » appliquera l'etat du dernier commit de `main`.

### Branches

- `main` = production. L'association Git OVH ne doit JAMAIS pointer sur une
  autre branche.
- `preview` = branche de test des fonctionnalites, fusionnee vers `main` apres
  validation locale.
- L'offre Perso n'inclut qu'une seule association Git : un test en ligne isole
  passe par un deploiement SFTP manuel (`git archive --format=zip -o site.zip HEAD`)
  dans un dossier de preproduction dedie.
- Webhook de deploiement automatique : ecarte volontairement, les deploiements
  sont manuels et maitrises.

## 4. Fichiers hors Git (poses en SFTP, a re-verifier apres chaque incident)

Ces fichiers ne sont pas dans le depot (exclus via `.gitignore`) et doivent
exister sur le serveur :

| Fichier / dossier | Role |
|---|---|
| `.env` | variables reelles : `APP_ENV=prod`, credentials BDD et SMTP |
| `data/config/database.php` | copie de `database.example.php` |
| `data/config/mail.php` | copie de `mail.example.php` |
| `var/tmp/` | dossier des logs applicatifs |
| `public/uploads/` | medias uploades via l'admin |

Apres un deploiement Git normal ils restent en place ; apres un vidage manuel
de `public_html` ou une reconstruction, il faut les re-poser et re-verifier
(a deja ete necessaire lors de la reconstruction du multisite).

Contenu attendu du `.env` (valeurs en placeholder) :

```env
DB_HOST=sql.xxxx.ovh.net
DB_NAME=db_pcom
DB_USER=votre_user_bdd
DB_PASS=votre_mot_de_passe_bdd
MAIL_HOST=smtp.mail.ovh.net
MAIL_USER=contact@cfa-pcom.fr
MAIL_PASS=votre_mot_de_passe_smtp
MAIL_PORT=587
APP_ENV=prod
```

> Le flag `secure` des cookies de session s'active automatiquement en prod
> (`is_prod() || HTTPS`) : les sessions restent testables en local.

## 5. Premiere mise en service (reference, deja faite)

1. **Multisite** : creer les deux entrees du tableau de la section 1.
2. **SFTP** : poser les fichiers hors Git (section 4), creer `var/tmp/`.
3. **BDD** : creer la base et l'utilisateur dans l'espace client OVH, importer
   le schema et les seeds, renseigner le `.env`.
4. **SSL** : certificats Let's Encrypt sur les deux domaines (gratuit, se
   re-emet tout seul).
5. **DNS** : verifier que les deux domaines pointent sur l'hebergement.
6. **Tests** : redirection 301 unique HTTP -> HTTPS + www, cadenas sur les deux
   domaines, `https://www.cfa-pcom.fr/uploads/` doit repondre 403.

## 6. Depannage : erreur 500 apres un deploiement

Premier reflexe : **consulter les logs** (espace client OVH, ou dossier `logs/`
de l'hebergement). Une seule directive Apache invalide met tout un dossier en
500. Trois cas deja rencontres, a retenir :

- une directive coupee sur deux lignes sans antislash `\` de continuation :
  la seconde ligne devient une commande inconnue ;
- un type MIME sans slash dans `ExpiresByType` (toujours `font/woff2`,
  jamais `font-woff2`) ;
- `php_flag` / `php_value` dans un `.htaccess` : directives mod_php
  interdites sur le mutualise OVH (PHP tourne en FPM). Pour interdire
  l'execution de PHP dans un dossier, utiliser un bloc
  `<FilesMatch "\.(php|phtml)$"> Require all denied </FilesMatch>`.

## 7. Checklist securite et performance

| Element | Statut |
|---------|--------|
| Credentials dans `.env` (hors depot) | OK |
| CSS compiles versionnes dans Git | OK |
| Config BDD/Mail + SQL non versionnes | OK |
| Dossier racine production = `public/` | OK |
| SSL Let's Encrypt sur les 2 domaines | OK |
| Redirection 301 unique HTTPS + www | OK |
| HSTS actif (sans preload) | OK |
| CSP | OK (compromis documentes : `unsafe-inline`, wildcard `https:`) |
| X-Frame-Options / X-Content-Type-Options / Referrer-Policy | OK |
| Permissions-Policy | OK |
| Sessions securisees (Secure, HttpOnly, SameSite=Lax) | OK |
| CSRF sur tous les formulaires | OK |
| Rate limiting (login, recherche, contact) | OK |
| Upload securise (deny PHP + 403 sur /uploads/) | OK |
| Requetes PDO preparees | OK |
| Logs hors web root | OK |
| Dossier Test/ bloque | OK |
| Compression mod_deflate + cache mod_expires | OK |
| Cache-busting CSS (`?v=1.26`, a incrementer) | OK |
| Types MIME polices (AddType font/woff2...) | OK |
| Header `Server` visible | Limite acceptee (non supprimable sur mutualise) |

## 8. Scan de securite (reference)

- Scan passif OWASP ZAP (Spider, mode Protected, contexte `cfa-pcom.fr` en
  scope) : 13 alertes informationnelles au premier passage, 3 apres
  corrections (rapport `2026-12-02-ZAP-Report-V2.html`).
- Ne jamais lancer de scan actif sur la production : ZAP en mode ATTACK ecrit
  reellement dans les formulaires. Un scan actif se fait en local uniquement.
