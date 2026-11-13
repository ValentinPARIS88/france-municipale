DROP USER IF EXISTS
'DBL'@'127.0.0.1',
'DBLogin'@'127.0.0.1',
'DBLoginPermission'@'127.0.0.1',
'DBElecteur'@'127.0.0.1',
'DBListe'@'127.0.0.1',
'DBCommune'@'127.0.0.1',
'DBElection'@'127.0.0.1';

CREATE USER
'DBL'@'127.0.0.1' IDENTIFIED BY 'LY$SVy1q12XNGY)#?]MtC6L$ddG7ZV',
'DBLogin'@'127.0.0.1' IDENTIFIED BY 'y+OCPI&wOX^r1*?)}G,werj5UdtKt<',
'DBLoginPermission'@'127.0.0.1' IDENTIFIED BY '~&KWqFw)4[:C#t>qU5dGdkh?PN>{$~',
'DBElecteur'@'127.0.0.1' IDENTIFIED BY '*S#_g&=>NW;!7ZN~;ZRPUN51ePN@@{',
'DBListe'@'127.0.0.1' IDENTIFIED BY '1piz5Par!&X}If}W&)HH{y9!.y,3~=',
'DBCommune'@'127.0.0.1' IDENTIFIED BY 'wRn.Gu*v6y(-tR4,K6XR<+_)I<q0LM',
'DBElection'@'127.0.0.1' IDENTIFIED BY '~3-]3;*CP+%S2pn;(J%eR#C$kD_ii5';


-- DBL : lecture des territoires et des informations électorales

GRANT SELECT ON france_municipale_db.prefecture TO 'DBL'@'127.0.0.1';
GRANT SELECT ON france_municipale_db.commune TO 'DBL'@'127.0.0.1';
GRANT SELECT ON france_municipale_db.commune_metropole TO 'DBL'@'127.0.0.1';
GRANT SELECT ON france_municipale_db.metropole TO 'DBL'@'127.0.0.1';
GRANT SELECT ON france_municipale_db.arrondissement TO 'DBL'@'127.0.0.1';
GRANT SELECT ON france_municipale_db.secteur TO 'DBL'@'127.0.0.1';
GRANT SELECT ON france_municipale_db.election TO 'DBL'@'127.0.0.1';
GRANT SELECT ON france_municipale_db.election_arrondissement TO 'DBL'@'127.0.0.1';
GRANT SELECT ON france_municipale_db.election_commune TO 'DBL'@'127.0.0.1';
GRANT SELECT ON france_municipale_db.election_metropole TO 'DBL'@'127.0.0.1';
GRANT SELECT ON france_municipale_db.election_secteur TO 'DBL'@'127.0.0.1';


-- DBLogin : connexion et gestion du mot de passe

GRANT SELECT (id_Compte, Nom, Prenom, Sexe, Date_Naissance, Mdp_Hash)
ON france_municipale_db.compte TO 'DBLogin'@'127.0.0.1';

GRANT INSERT (Nom, Prenom, Sexe, Date_Naissance, Mdp_Hash)
ON france_municipale_db.compte TO 'DBLogin'@'127.0.0.1';

GRANT UPDATE (Nom, Prenom, Sexe, Mdp_Hash)
ON france_municipale_db.compte TO 'DBLogin'@'127.0.0.1';


-- DBLoginPermission : gestion des rôles et des autorisations

GRANT SELECT, INSERT, UPDATE, DELETE
ON france_municipale_db.compte_maintenance TO 'DBLoginPermission'@'127.0.0.1';

GRANT SELECT, INSERT, UPDATE, DELETE
ON france_municipale_db.compte_mairie TO 'DBLoginPermission'@'127.0.0.1';

GRANT SELECT, INSERT, UPDATE, DELETE
ON france_municipale_db.compte_ministere TO 'DBLoginPermission'@'127.0.0.1';

GRANT SELECT, INSERT, UPDATE, DELETE
ON france_municipale_db.compte_prefecture TO 'DBLoginPermission'@'127.0.0.1';

GRANT SELECT, INSERT, UPDATE, DELETE
ON france_municipale_db.compte_tribunal TO 'DBLoginPermission'@'127.0.0.1';

GRANT SELECT (id_Compte)
ON france_municipale_db.compte TO 'DBLoginPermission'@'127.0.0.1';

GRANT SELECT (id_Departement)
ON france_municipale_db.prefecture TO 'DBLoginPermission'@'127.0.0.1';

GRANT SELECT (id_Conseil_Municipal)
ON france_municipale_db.conseil_municipal TO 'DBLoginPermission'@'127.0.0.1';


-- DBElecteur : consultation et gestion des informations de l'électeur

GRANT SELECT (id_Compte, Nom, Prenom, Sexe, Date_Naissance)
ON france_municipale_db.compte TO 'DBElecteur'@'127.0.0.1';

GRANT UPDATE (Nom, Prenom, Sexe, Date_Naissance)
ON france_municipale_db.compte TO 'DBElecteur'@'127.0.0.1';

GRANT SELECT, INSERT, UPDATE
ON france_municipale_db.compte_electeur TO 'DBElecteur'@'127.0.0.1';


-- DBListe : gestion des listes, candidats et formations politiques

GRANT SELECT, INSERT, DELETE
ON france_municipale_db.liste TO 'DBListe'@'127.0.0.1';

GRANT SELECT, DELETE
ON france_municipale_db.candidats TO 'DBListe'@'127.0.0.1';

GRANT INSERT (id_Liste, id_Compte, Numero_Place, id_Parti_Politique, id_Groupe_Politique)
ON france_municipale_db.candidats TO 'DBListe'@'127.0.0.1';

GRANT UPDATE (Numero_Place, id_Parti_Politique, id_Groupe_Politique)
ON france_municipale_db.candidats TO 'DBListe'@'127.0.0.1';

GRANT SELECT, DELETE
ON france_municipale_db.groupe_politique TO 'DBListe'@'127.0.0.1';

GRANT INSERT (Nom_Groupe_Politique, Sigle)
ON france_municipale_db.groupe_politique TO 'DBListe'@'127.0.0.1';

GRANT UPDATE (Nom_Groupe_Politique, Sigle)
ON france_municipale_db.groupe_politique TO 'DBListe'@'127.0.0.1';

GRANT SELECT, DELETE
ON france_municipale_db.parti_politique TO 'DBListe'@'127.0.0.1';

GRANT INSERT (Nom_Parti_Politique, id_Groupe_Politique, Sigle)
ON france_municipale_db.parti_politique TO 'DBListe'@'127.0.0.1';

GRANT UPDATE (Nom_Parti_Politique, id_Groupe_Politique, Sigle)
ON france_municipale_db.parti_politique TO 'DBListe'@'127.0.0.1';

GRANT SELECT, DELETE
ON france_municipale_db.liste_candidats_communes TO 'DBListe'@'127.0.0.1';

GRANT INSERT (id_Liste, id_election, Nom, Sigle, Code_INSEE_Commune, Statut_Validation)
ON france_municipale_db.liste_candidats_communes TO 'DBListe'@'127.0.0.1';

GRANT UPDATE (Nom, Sigle, Statut_Validation)
ON france_municipale_db.liste_candidats_communes TO 'DBListe'@'127.0.0.1';

GRANT SELECT, DELETE
ON france_municipale_db.liste_candidats_arrondissement TO 'DBListe'@'127.0.0.1';

GRANT INSERT (id_Liste, id_election, Nom, Sigle, Code_INSEE_Arrondissement, Statut_Validation)
ON france_municipale_db.liste_candidats_arrondissement TO 'DBListe'@'127.0.0.1';

GRANT UPDATE (Nom, Sigle, Statut_Validation)
ON france_municipale_db.liste_candidats_arrondissement TO 'DBListe'@'127.0.0.1';

GRANT SELECT, DELETE
ON france_municipale_db.liste_candidats_metropole TO 'DBListe'@'127.0.0.1';

GRANT INSERT (id_Liste, id_election, Nom, Sigle, id_Metropole, Statut_Validation)
ON france_municipale_db.liste_candidats_metropole TO 'DBListe'@'127.0.0.1';

GRANT UPDATE (Nom, Sigle, Statut_Validation)
ON france_municipale_db.liste_candidats_metropole TO 'DBListe'@'127.0.0.1';

GRANT SELECT, DELETE
ON france_municipale_db.liste_candidats_secteur TO 'DBListe'@'127.0.0.1';

GRANT INSERT (id_Liste, id_election, Nom, Sigle, Code_INSEE_Commune, Numero, Statut_Validation)
ON france_municipale_db.liste_candidats_secteur TO 'DBListe'@'127.0.0.1';

GRANT UPDATE (Nom, Sigle, Statut_Validation)
ON france_municipale_db.liste_candidats_secteur TO 'DBListe'@'127.0.0.1';


-- DBCommune : gestion des données territoriales

GRANT SELECT ON france_municipale_db.prefecture TO 'DBCommune'@'127.0.0.1';
GRANT SELECT ON france_municipale_db.commune TO 'DBCommune'@'127.0.0.1';
GRANT SELECT ON france_municipale_db.commune_metropole TO 'DBCommune'@'127.0.0.1';
GRANT SELECT ON france_municipale_db.metropole TO 'DBCommune'@'127.0.0.1';
GRANT SELECT ON france_municipale_db.arrondissement TO 'DBCommune'@'127.0.0.1';
GRANT SELECT ON france_municipale_db.secteur TO 'DBCommune'@'127.0.0.1';
GRANT SELECT ON france_municipale_db.conseil_municipal TO 'DBCommune'@'127.0.0.1';

GRANT INSERT (id_Departement, Nom_Departement, Nom_Region)
ON france_municipale_db.prefecture TO 'DBCommune'@'127.0.0.1';

GRANT UPDATE (Nom_Departement, Nom_Region)
ON france_municipale_db.prefecture TO 'DBCommune'@'127.0.0.1';

GRANT INSERT (Code_INSEE_Commune, Nom, Population, id_Departement, Nb_Sieges, id_Conseil_Municipal)
ON france_municipale_db.commune TO 'DBCommune'@'127.0.0.1';

GRANT UPDATE (Nom, Population, id_Departement, Nb_Sieges)
ON france_municipale_db.commune TO 'DBCommune'@'127.0.0.1';

GRANT INSERT (Code_INSEE_Commune, id_Metropole)
ON france_municipale_db.commune_metropole TO 'DBCommune'@'127.0.0.1';

GRANT UPDATE (id_Metropole)
ON france_municipale_db.commune_metropole TO 'DBCommune'@'127.0.0.1';

GRANT DELETE
ON france_municipale_db.commune_metropole TO 'DBCommune'@'127.0.0.1';

GRANT INSERT (Nom_Metropole, Nb_Sieges, id_Conseil_Municipal)
ON france_municipale_db.metropole TO 'DBCommune'@'127.0.0.1';

GRANT UPDATE (Nom_Metropole, Nb_Sieges)
ON france_municipale_db.metropole TO 'DBCommune'@'127.0.0.1';

GRANT INSERT (Code_INSEE_Commune, Code_INSEE_Arrondissement, Population, Nb_Sieges, id_Conseil_Municipal)
ON france_municipale_db.arrondissement TO 'DBCommune'@'127.0.0.1';

GRANT UPDATE (Population, Nb_Sieges)
ON france_municipale_db.arrondissement TO 'DBCommune'@'127.0.0.1';

GRANT DELETE
ON france_municipale_db.arrondissement TO 'DBCommune'@'127.0.0.1';

GRANT INSERT (Code_INSEE_Commune, Numero, Population, Nb_Sieges, id_Conseil_Municipal)
ON france_municipale_db.secteur TO 'DBCommune'@'127.0.0.1';

GRANT UPDATE (Population, Nb_Sieges)
ON france_municipale_db.secteur TO 'DBCommune'@'127.0.0.1';

GRANT DELETE
ON france_municipale_db.secteur TO 'DBCommune'@'127.0.0.1';

GRANT INSERT
ON france_municipale_db.conseil_municipal TO 'DBCommune'@'127.0.0.1';


-- DBElection : gestion des élections et des résultats

GRANT SELECT ON france_municipale_db.prefecture TO 'DBElection'@'127.0.0.1';
GRANT SELECT ON france_municipale_db.commune TO 'DBElection'@'127.0.0.1';
GRANT SELECT ON france_municipale_db.commune_metropole TO 'DBElection'@'127.0.0.1';
GRANT SELECT ON france_municipale_db.metropole TO 'DBElection'@'127.0.0.1';
GRANT SELECT ON france_municipale_db.arrondissement TO 'DBElection'@'127.0.0.1';
GRANT SELECT ON france_municipale_db.secteur TO 'DBElection'@'127.0.0.1';
GRANT SELECT ON france_municipale_db.conseil_municipal TO 'DBElection'@'127.0.0.1';

GRANT SELECT (id_Compte)
ON france_municipale_db.compte TO 'DBElection'@'127.0.0.1';

GRANT UPDATE (Nb_Sieges)
ON france_municipale_db.commune TO 'DBElection'@'127.0.0.1';

GRANT UPDATE (Nb_Sieges)
ON france_municipale_db.metropole TO 'DBElection'@'127.0.0.1';

GRANT UPDATE (Nb_Sieges)
ON france_municipale_db.arrondissement TO 'DBElection'@'127.0.0.1';

GRANT UPDATE (Nb_Sieges)
ON france_municipale_db.secteur TO 'DBElection'@'127.0.0.1';

GRANT SELECT, INSERT
ON france_municipale_db.election TO 'DBElection'@'127.0.0.1';

GRANT UPDATE (Date_Debut_Election_Tour_1, Date_Fin_Election_Tour_1, Date_Debut_Election_Tour_2, Date_Fin_Election_Tour_2, Raison_Election, Second_Tour)
ON france_municipale_db.election TO 'DBElection'@'127.0.0.1';

GRANT SELECT, INSERT
ON france_municipale_db.election_arrondissement TO 'DBElection'@'127.0.0.1';

GRANT UPDATE (Code_INSEE_Arrondissement)
ON france_municipale_db.election_arrondissement TO 'DBElection'@'127.0.0.1';

GRANT SELECT, INSERT
ON france_municipale_db.election_commune TO 'DBElection'@'127.0.0.1';

GRANT UPDATE (Code_INSEE_Commune)
ON france_municipale_db.election_commune TO 'DBElection'@'127.0.0.1';

GRANT SELECT, INSERT
ON france_municipale_db.election_metropole TO 'DBElection'@'127.0.0.1';

GRANT UPDATE (id_Metropole)
ON france_municipale_db.election_metropole TO 'DBElection'@'127.0.0.1';

GRANT SELECT, INSERT
ON france_municipale_db.election_secteur TO 'DBElection'@'127.0.0.1';

GRANT UPDATE (Code_INSEE_Commune, Numero)
ON france_municipale_db.election_secteur TO 'DBElection'@'127.0.0.1';

GRANT SELECT ON france_municipale_db.liste TO 'DBElection'@'127.0.0.1';
GRANT SELECT ON france_municipale_db.candidats TO 'DBElection'@'127.0.0.1';
GRANT SELECT ON france_municipale_db.groupe_politique TO 'DBElection'@'127.0.0.1';
GRANT SELECT ON france_municipale_db.parti_politique TO 'DBElection'@'127.0.0.1';
GRANT SELECT ON france_municipale_db.election TO 'DBElection'@'127.0.0.1';
GRANT SELECT ON france_municipale_db.election_arrondissement TO 'DBElection'@'127.0.0.1';
GRANT SELECT ON france_municipale_db.election_commune TO 'DBElection'@'127.0.0.1';
GRANT SELECT ON france_municipale_db.election_metropole TO 'DBElection'@'127.0.0.1';
GRANT SELECT ON france_municipale_db.election_secteur TO 'DBElection'@'127.0.0.1';

GRANT SELECT ON france_municipale_db.liste_candidats_communes TO 'DBElection'@'127.0.0.1';
GRANT UPDATE (Nombre_Votes_Tour_1, Nombre_Votes_Tour_2)
ON france_municipale_db.liste_candidats_communes TO 'DBElection'@'127.0.0.1';

GRANT SELECT ON france_municipale_db.liste_candidats_arrondissement TO 'DBElection'@'127.0.0.1';
GRANT UPDATE (Nombre_Votes_Tour_1, Nombre_Votes_Tour_2)
ON france_municipale_db.liste_candidats_arrondissement TO 'DBElection'@'127.0.0.1';

GRANT SELECT ON france_municipale_db.liste_candidats_metropole TO 'DBElection'@'127.0.0.1';
GRANT UPDATE (Nombre_Votes_Tour_1, Nombre_Votes_Tour_2)
ON france_municipale_db.liste_candidats_metropole TO 'DBElection'@'127.0.0.1';

GRANT SELECT ON france_municipale_db.liste_candidats_secteur TO 'DBElection'@'127.0.0.1';
GRANT UPDATE (Nombre_Votes_Tour_1, Nombre_Votes_Tour_2)
ON france_municipale_db.liste_candidats_secteur TO 'DBElection'@'127.0.0.1';

GRANT SELECT, INSERT, UPDATE
ON france_municipale_db.nouveau_conseil_municipal TO 'DBElection'@'127.0.0.1';