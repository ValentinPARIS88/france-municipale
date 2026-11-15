## Charte graphique

Le site utilise une identité visuelle avec les couleurs du drapeau français : bleu,blanc rouge. Les couleurs sont pour la plus part dans `assets/css/root.css` afin de garantir une cohérence graphique sur l'ensemble du site et facilité la maintenance.

### Palette de couleurs

#### Thème clair

| Élément | Couleur | Code hexadécimal |
|---|---|---|
| bleu | Bleu marine | `#051850` |
| Bleu au survol | Bleu foncé | `#05237e` |
| Bleu clair | Bleu | `#3c6cfd` |
| rouge | Rouge | `#ec1920` |
| Rouge au survol | Rouge foncé | `#ba0209` |
| Rouge clair | Rouge corail | `#f36c65` |
| Arrière-plan | Gris clair | `#e1e1e1` |
| Fond des cartes | Gris | `#b6b4b4` |
| Fond des cartes au survol (pas utilisé pour el moment) | Gris clair | `#b9b9b9` |
| Texte | bleu | `#051850` |
| Titres | Bleu | `#002395` |
| Texte secondaire | Gris bleuté | `#6e7785` |

#### Thème sombre

| Élément | Couleur | Code hexadécimal |
|---|---|---|
| bleu | Bleu | `#002395` |
| Bleu au survol | Bleu vif | `#134aef` |
| Bleu clair | Bleu | `#537efd` |
| rouge| Rouge | `#ec1920` |
| Rouge au survol | Rouge foncé | `#ba0209` |
| Rouge clair | Rouge corail | `#f36c65` |
| Arrière-plan | Noir bleuté | `#10131a` |
| Fond des cartes | Gris bleuté foncé | `#1b202b` |
| Fond des cartes au survol (pas utilisé pour el moment) | Gris bleuté | `#252c39` |
| Titres | Bleu | `#0a39d4` |
| Texte | Gris clair | `#cccdcf` |
| Texte secondaire | Gris | `#8b919a` |

le mode dark garde la majorité des couleur français sauf le blanc remplacé par un gros foncé
pour les titre défois on utilise le rouge principale mais par déffait c'est le bleu de titre

### Couleurs fonctionnelles

Le site utilisera des couleurs dédiées aux différents états pour l'espace connecté :

- **Succès :** `#16803c`
- **Succès clair :** `#3df07c`
- **Avertissement :** `#9e640f`
- **Avertissement clair :** `#d9a82b`
- **Erreur :** `#ec1920`
- **Information :** bleu principal ou bleu clair selon le thème.

### Typographie

La police principale du site est définie dans `root.css` :

`Arial, Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif`

Les titres utilisent la couleur dédiée aux titres. Les textes courants utilisent la couleur principale du texte, adaptée automatiquement au thème sélectionné.

### Éléments graphiques

- Les boutons principaux utilisent le bleu, avec un passage au rouge au survol.
- Les cartes et panneaux utilisent les couleurs de surface du thème actif. (pas très respecté)
- Les liens changent de couleur au survol.
- Les en-têtes et pieds de page utilisent une bordure dégradée bleu, blanc et rouge.
- Les éléments interactifs disposent de transitions et d'ombres pour améliorer leur lisibilité.

### Carte interactive

La carte utilise des variables spécifiques :

| Élément | Thème clair | Thème sombre |
|---|---|---|
| Fond des communes | `#c8c8c8` | `#212121` |
| Contour des communes | `#212121` | `#c8c8c8` |
| Sélection | `#3c6cfd` | `#ba0209` |

Les couleurs de la carte sont définies à partir des variables `--couleur-path`, `--couleur-contour-path` et `--couleur-selection-carte`.

### Gestion des thèmes

Le site propose deux thèmes : clair et sombre. les variables CSS changent automatiquement selon le thème actif, ce qui permet de conserver une identité visuelle cohérente sur toutes les pages.

## utilisation de l'ia :
### Jérémy
- ia pour créé le logo de l'appli

### louis
- aide au javascript et php de ses parti (statistique politique et participation éléctorale)

### yohan
- pas d'ia 

### valentin
- pas d'ia en HTML et CSS et PHP (acceuille, header, strcuture, carte)
- aide de l'ia pour patch des bug sur javascript et pour se rensigner (recherhce) sur certaine chose du code en lui meme afin de codé lels fichier sur mes parti (carte)
- aide de l'ia pour le .htaccess
- utilisation de l'ia pour la création de l'iamge de la baniere de index.php 


## répartition du travaille :
### MVP1
#### Jérémy
- login [connexion, inscription, mots de passe oublié] (html, css & JS)
- systeme des liste des éléction en cour (html, css, js, php)
- aide au js pour louis
- un peu de responsive (css)

#### louis
- statistique politique & participation éléctorale (html, css, js, php)

#### yohan
- page de contact (html & css)
- footer (html & css) [sauf passage du logo UL de light a dark]

#### valentin
- structure et organisation de l'appli en elle meme (gitlab et création des fichier)
- organisation et répartition du travaille
- header (html, css)
- systeme de passage mode claire <--> dark (js)
- root (css)
- réaction du server apach avec les lien (.htaccess)
- contenue de la page d'acceuil (html & css)
- systeme de carte (html, css, php, js, svg)
- création, config et mise a jour de la base de donnée (sql)
- création et config des compte phpmyadmin (sql)
- responsive du site et correction des bug css (css)
- création des logo UL et logo d'app en mode dark (photoshop)

### MVP2
#### Jérémy

#### louis


#### yohan


#### valentin

### Final
#### Jérémy

#### louis


#### yohan


#### valentin
