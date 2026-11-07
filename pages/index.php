<!Doctype html>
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
            <img src="assets/img/images/banniere.png" alt="Bannière"> 
        </div>
        <main class="accueil-main">
        <!-- Présentation du site et de son objectif -->
        <section class="accueil-intro" aria-labelledby="accueil-titre">
            <div class="accueil-intro__contenu">
                <p class="accueil-surtitre">La plateforme des élections municipales</p>
                <h1 id="accueil-titre">Les élections municipales, <span>au cœur de votre territoire.</span></h1>
                <p class="accueil-intro__texte">
                    France Municipale est un projet de plateforme web conçu pour centraliser
                    les principales étapes des élections municipales : gestion des candidatures,
                    organisation des scrutins, participation des électeurs, consultation des
                    résultats et statistiques électorales.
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
                <span class="accueil-intro__repere-label">Un projet à l'échelle nationale</span>
                <strong>De la commune au territoire national</strong>
                <p>
                    Une organisation pensée pour prendre en compte les électeurs,
                    les candidats et les institutions qui interviennent dans le processus électoral.
                </p>
            </aside>
        </section>

        <!-- Les grandes missions de la plateforme -->
        <section class="accueil-section" aria-labelledby="missions-titre">
            <div class="accueil-section__entete">
                <p class="accueil-surtitre">Les fonctionnalités principales</p>
                <h2 id="missions-titre">Un espace pour chaque étape du scrutin</h2>
                <p>
                    La plateforme rassemble les informations et les outils nécessaires
                    au suivi d'une élection municipale.
                </p>
            </div>

            <div class="accueil-cartes accueil-cartes--missions">
                <article class="accueil-carte">
                    <span class="accueil-carte__numero" aria-hidden="true">01</span>
                    <h3>Préparer les élections</h3>
                    <p>
                        Organiser les élections locales, définir les dates du scrutin
                        et gérer la réception ainsi que la validation des listes candidates.
                    </p>
                </article>

                <article class="accueil-carte">
                    <span class="accueil-carte__numero" aria-hidden="true">02</span>
                    <h3>Accompagner les électeurs</h3>
                    <p>
                        Permettre aux électeurs d'accéder à leur espace, de suivre
                        le parcours de vote prévu et de consulter les résultats publiés.
                    </p>
                </article>

                <article class="accueil-carte">
                    <span class="accueil-carte__numero" aria-hidden="true">03</span>
                    <h3>Consulter les résultats</h3>
                    <p>
                        Présenter les résultats par liste et par territoire, avec
                        un dépouillement et des calculs réalisés par la plateforme.
                    </p>
                </article>

                <article class="accueil-carte">
                    <span class="accueil-carte__numero" aria-hidden="true">04</span>
                    <h3>Comprendre les territoires</h3>
                    <p>
                        Explorer les communes et subdivisions électorales grâce à
                        une cartographie interactive et consulter les statistiques disponibles.
                    </p>
                </article>
            </div>
        </section>

        <!-- Contexte et acteurs concernés -->
        <section class="accueil-contexte" aria-labelledby="contexte-titre">
            <div class="accueil-contexte__texte">
                <p class="accueil-surtitre">Le contexte du projet</p>
                <h2 id="contexte-titre">Une gestion centralisée, plusieurs acteurs</h2>
                <p>
                    Les opérations électorales mobilisent différents intervenants et
                    plusieurs niveaux territoriaux. France Municipale vise à réunir ces
                    opérations dans un même outil, tout en attribuant à chaque utilisateur
                    des droits adaptés à ses responsabilités.
                </p>
                <p>
                    Le périmètre géographique décrit dans le cahier des charges couvre
                    la France métropolitaine, la Corse, les cinq départements d'outre-mer
                    et Saint-Pierre-et-Miquelon. Des organisations particulières sont
                    prévues pour Paris, Marseille et Lyon.
                </p>
            </div>

            <div class="accueil-acteurs">
                <h3>Les acteurs de la plateforme</h3>
                <ul>
                    <li><span>Électeurs</span><small>Participer au vote et consulter les résultats</small></li>
                    <li><span>Candidats</span><small>Déposer une candidature et transmettre une liste</small></li>
                    <li><span>Mairies</span><small>Organiser les élections au niveau communal, Gérer les électeurs</small></li>
                    <li><span>Ministère de l'Intérieur</span><small>Administrer les données nationales et territoriales</small></li>
                    <li><span>Maintenance et tribunaux</span><small>Intervenir selon les droits prévus par le projet</small></li>
                </ul>
            </div>
        </section>

        <!-- Mode de scrutin décrit dans le cahier des charges -->
        <section class="accueil-section accueil-scrutin" aria-labelledby="scrutin-titre">
            <div class="accueil-section__entete">
                <p class="accueil-surtitre">Le mode de scrutin prévu</p>
                <h2 id="scrutin-titre">Un vote par liste candidate</h2>
                <p>
                    Dans le parcours défini pour le projet, l'électeur choisit une liste candidate
                    associée à l'élection de sa commune, puis confirme son choix.
                </p>
            </div>

            <ol class="accueil-etapes">
                <li>
                    <span class="accueil-etape__numero">1</span>
                    <div>
                        <h3>Authentification</h3>
                        <p>L'électeur se connecte à son espace personnel.</p>
                    </div>
                </li>
                <li>
                    <span class="accueil-etape__numero">2</span>
                    <div>
                        <h3>Première signature</h3>
                        <p>Une signature est demandée avant l'affichage des listes candidates.</p>
                    </div>
                </li>
                <li>
                    <span class="accueil-etape__numero">3</span>
                    <div>
                        <h3>Choix de la liste</h3>
                        <p>L'électeur sélectionne la liste pour laquelle il souhaite voter.</p>
                    </div>
                </li>
                <li>
                    <span class="accueil-etape__numero">4</span>
                    <div>
                        <h3>Confirmation du vote</h3>
                        <p>Une seconde signature est demandée avant l'enregistrement du bulletin.</p>
                    </div>
                </li>
            </ol>

            <div class="accueil-securite">
                <div class="accueil-securite__icone" aria-hidden="true">✓</div>
                <div>
                    <h3>Un vote unique et un bulletin séparé des données personnelles</h3>
                    <p>
                        Le projet prévoit un contrôle de la participation pour empêcher un second vote.
                        Les données administratives et le suivi de participation sont conservés dans
                        la base principale, tandis que les bulletins sont stockés sous forme chiffrée
                        dans une base dédiée, sans identité directement associée au choix électoral.
                    </p>
                </div>
            </div>
        </section>

        <!-- Accès aux pages déjà présentes dans le site -->
        <section class="accueil-acces" aria-labelledby="acces-titre">
            <div class="accueil-section__entete">
                <p class="accueil-surtitre">Explorer le site</p>
                <h2 id="acces-titre">Retrouvez les informations électorales</h2>
            </div>

            <div class="accueil-cartes accueil-cartes--acces">
                <a class="accueil-lien-carte" href="liste-elections">
                    <span class="accueil-lien-carte__icone" aria-hidden="true">▤</span>
                    <span>
                        <strong>Liste des élections</strong>
                        <small>Accéder aux scrutins et à leurs informations.</small>
                    </span>
                    <span class="accueil-lien-carte__fleche" aria-hidden="true">→</span>
                </a>

                <a class="accueil-lien-carte" href="carte">
                    <span class="accueil-lien-carte__icone" aria-hidden="true">⌖</span>
                    <span>
                        <strong>Carte électorale et résultats</strong>
                        <small>Explorer les territoires sur la carte interactive.</small>
                    </span>
                    <span class="accueil-lien-carte__fleche" aria-hidden="true">→</span>
                </a>

                <a class="accueil-lien-carte" href="statistiques-politiques">
                    <span class="accueil-lien-carte__icone" aria-hidden="true">▥</span>
                    <span>
                        <strong>Statistiques politiques</strong>
                        <small>Consulter les résultats par groupe et par liste.</small>
                    </span>
                    <span class="accueil-lien-carte__fleche" aria-hidden="true">→</span>
                </a>

                <a class="accueil-lien-carte" href="statistiques-participation">
                    <span class="accueil-lien-carte__icone" aria-hidden="true">◷</span>
                    <span>
                        <strong>Participation électorale</strong>
                        <small>Découvrir les données de participation et d'abstention.</small>
                    </span>
                    <span class="accueil-lien-carte__fleche" aria-hidden="true">→</span>
                </a>
            </div>
        </section>
    </main>   
    </body>
</html>
        