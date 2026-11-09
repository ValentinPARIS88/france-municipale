<!doctype html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>France Municipale</title>
        <link rel="stylesheet" href="assets/css/root.css">
        <link rel="stylesheet" href="assets/css/style.css">
        <link rel="stylesheet" href="assets/css/acceuil.css">
        <link rel="icon" href="assets/img/logo/logo_light.png">
        <script src="assets/js/theme.js" defer></script>
    </head>
    <body>
        <?php require __DIR__ . '/../parts/part_header.php'; ?>
        <div class="banniere">
            <img src="assets/img/images/banniere.png" alt="">
        </div>
        <main id="contenu-principal" class="accueil-main">
            <section class="accueil-intro" aria-labelledby="accueil-titre">

                <div class="accueil-intro__contenu">

                    <p class="accueil-surtitre">
                        La plateforme des élections municipales en France
                    </p>

                    <h1 id="accueil-titre">
                        Les élections municipales,
                        <span>au cœur de votre territoire.</span>
                    </h1>

                    <p class="accueil-intro__texte">
                        France Municipale est une plateforme web conçue pour centraliser
                        les élections municipales : gestion des candidatures,
                        organisation des scrutins, participation des électeurs,
                        consultation des résultats et statistiques.
                    </p>

                    <div class="accueil-actions">

                        <a class="accueil-bouton accueil-bouton--principal" href="liste-elections">
                            Consulter les élections
                            <span aria-hidden="true">→</span>
                        </a>

                        <a class="accueil-bouton accueil-bouton--secondaire" href="carte">
                            Explorer la carte
                        </a>

                    </div>

                </div>

                <aside class="accueil-intro__repere" aria-label="Périmètre du projet">

                    <span class="accueil-intro__repere-label">
                        Un projet à l'échelle nationale
                    </span>

                    <p>
                        Une organisation pensée pour prendre en compte les électeurs,
                        les candidats et les institutions qui interviennent dans le processus électoral.
                    </p>

                </aside>

            </section>
            <section class="accueil-contexte" aria-labelledby="contexte-titre">
                <div class="accueil-contexte__texte">
                    <p class="accueil-surtitre">
                        Contexte du projet
                    </p>
                    <h2 id="contexte-titre">
                        Une gestion centralisée
                    </h2>
                    <p>
                        Les opérations électorales mobilisent différents intervenants et plusieurs niveaux territoriaux. France Municipale vise à réunir ces opérations dans un même outil, tout en attribuant à chaque utilisateur des droits adaptés à ses responsabilités, accessible à tout le monde, partout dans le monde.
                    </p>
                    <p>
                        La France métropolitaine, la Guyane française, la Guadeloupe, la Martinique, Mayotte, La Réunion et Saint-Pierre-et-Miquelon. Des organisations particulières sont prévues pour les villes de Paris, Marseille et Lyon ainsi que la métropole de Lyon.
                    </p>
                </div>
                <div class="accueil-acteurs">
                    <h3>Les acteurs de la plateforme</h3>
                    <ul>
                        <li>
                            <span>Électeurs</span>
                            <small>Participer au vote et consulter les résultats</small>
                        </li>
                        <li>
                            <span>Candidats</span>
                            <small>Déposer une candidature et transmettre une liste</small>
                        </li>
                        <li>
                            <span>Mairies</span>
                            <small>Organiser les élections au niveau communal</small>
                        </li>
                        <li>
                            <span>Ministère de l'Intérieur</span>
                            <small>Administrer les données nationales et territoriales</small>
                        </li>
                        <li>
                            <span>Maintenance et tribunaux</span>
                            <small>Intervenir selon les droits prévus par le projet</small>
                        </li>
                    </ul>
                </div>
            </section>
            <section class="accueil-section" aria-labelledby="missions-titre">
                <div class="accueil-section__entete">
                    <p class="accueil-surtitre">
                        Les fonctionnalités principales
                    </p>
                    <h2 id="missions-titre">
                        Un espace pour chaque étape du scrutin
                    </h2>
                    <p>
                        La plateforme rassemble les informations et les outils nécessaires
                        au suivi d'une élection municipale.
                    </p>
                </div>
                <div class="accueil-cartes accueil-cartes--missions">
                    <article class="accueil-carte">
                        <span class="accueil-carte__numero" aria-hidden="true">1</span>
                        <h3>Préparer</h3>
                        <p>
                            Organiser les élections locales, définir les dates du scrutin et gérer des listes candidates.
                        </p>
                    </article>
                    <article class="accueil-carte">
                        <span class="accueil-carte__numero" aria-hidden="true">2</span>
                        <h3>Accompagner</h3>
                        <p>
                            Permettre aux électeurs d'accéder à leur espace, de suivre le parcours de vote prévu et de consulter les résultats publiés.
                        </p>
                    </article>
                    <article class="accueil-carte">
                        <span class="accueil-carte__numero" aria-hidden="true">3</span>
                        <h3>Consulter</h3>
                        <p>
                            Présenter les résultats, avec un dépouillement réalisé par la plateforme.
                        </p>
                    </article>
                    <article class="accueil-carte">
                        <span class="accueil-carte__numero" aria-hidden="true">4</span>
                        <h3>Comprendre</h3>
                        <p>
                            Explorer les communes et subdivisions électorales grâce à une cartographie interactive et consulter les résultats et statistiques disponibles.
                        </p>
                    </article>
                </div>
            </section>
            <section class="accueil-scrutin" aria-labelledby="scrutin-titre">
                <div class="accueil-section__entete">
                    <p class="accueil-surtitre">
                        Le mode de scrutin prévu
                    </p>
                    <h2 id="scrutin-titre">
                        Un vote, une liste
                    </h2>
                    <p>
                        Dans le parcours, l'électeur choisit une liste associée à l'élection de sa commune, puis confirme son choix.
                    </p>
                </div>
                <ol class="accueil-etapes">
                    <li>
                        <span class="accueil-etape__numero" aria-hidden="true">1</span>
                        <div>
                            <h3>Authentification</h3>
                            <p>L'électeur se connecte à son espace personnel.</p>
                        </div>
                    </li>
                    <li>
                        <span class="accueil-etape__numero" aria-hidden="true">2</span>
                        <div>
                            <h3>Première signature</h3>
                            <p>Une signature est demandée avant l'affichage des listes candidates.</p>
                        </div>
                    </li>
                    <li>
                        <span class="accueil-etape__numero" aria-hidden="true">3</span>
                        <div>
                            <h3>Choix de la liste</h3>
                            <p>L'électeur sélectionne la liste pour laquelle il souhaite voter.</p>
                        </div>
                    </li>
                    <li>
                        <span class="accueil-etape__numero" aria-hidden="true">4</span>
                        <div>
                            <h3>Confirmation du vote</h3>
                            <p>Une seconde signature est demandée avant l'enregistrement du bulletin.</p>
                        </div>
                    </li>
                </ol>
                <div class="accueil-securite">
                    <div class="accueil-securite__icone" aria-hidden="true">✓</div>
                    <div>
                        <h3>Un vote unique et anonyme</h3>
                        <p>
                            Le projet prévoit un contrôle de la participation pour empêcher un second vote. Les données administratives et le suivi de participation sont conservés dans la base principale, tandis que les bulletins sont stockés sous forme chiffrée dans une base dédiée, sans identité directement associée au bulletin.
                        </p>
                    </div>
                </div>
            </section>
        </main>
    </body>
</html>