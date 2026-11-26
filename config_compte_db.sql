DROP USER IF EXISTS
'DBL'@'127.0.0.1',
'DBLogin'@'127.0.0.1',
'DBLoginPermission'@'127.0.0.1',
'DBElecteur'@'127.0.0.1',
'DBListe'@'127.0.0.1',
'DBCommune'@'127.0.0.1',
'DBElection'@'127.0.0.1',
'DBCarte'@'127.0.0.1',
'DBElections'@'127.0.0.1',
'DBTerritoire'@'127.0.0.1';

-- =====================================================
-- CREATION DES 4 UTILISATEURS MYSQL
-- Base : france_municipale_db
-- Hote : 127.0.0.1
-- =====================================================

CREATE USER IF NOT EXISTS 'DBLogin'@'127.0.0.1'
IDENTIFIED BY 'LY$SVy1q12XNGY)#?]MtC6L$ddG7ZV';

CREATE USER IF NOT EXISTS 'DBCarte'@'127.0.0.1'
IDENTIFIED BY 'y+OCPI&wOX^r1*?)}G,werj5UdtKt<';

CREATE USER IF NOT EXISTS 'DBElections'@'127.0.0.1'
IDENTIFIED BY '~&KWqFw)4[:C#t>qU5dGdkh?PN>{$~';

CREATE USER IF NOT EXISTS 'DBTerritoire'@'127.0.0.1'
IDENTIFIED BY '1piz5Par!&X}If}W&)HH{y9!.y,3~=';


-- =====================================================
-- 1. COMPTES ET PERMISSIONS
-- =====================================================

GRANT SELECT, INSERT, UPDATE, DELETE
ON france_municipale_db.compte
TO 'DBLogin'@'127.0.0.1';

GRANT SELECT, INSERT, UPDATE, DELETE
ON france_municipale_db.compte_electeur
TO 'DBLogin'@'127.0.0.1';

GRANT SELECT, INSERT, UPDATE, DELETE
ON france_municipale_db.compte_maintenance
TO 'DBLogin'@'127.0.0.1';

GRANT SELECT, INSERT, UPDATE, DELETE
ON france_municipale_db.compte_mairie
TO 'DBLogin'@'127.0.0.1';

GRANT SELECT, INSERT, UPDATE, DELETE
ON france_municipale_db.compte_ministere
TO 'DBLogin'@'127.0.0.1';

GRANT SELECT, INSERT, UPDATE, DELETE
ON france_municipale_db.compte_tribunal
TO 'DBLogin'@'127.0.0.1';


-- =====================================================
-- 2. CARTES ET STATISTIQUES
-- LECTURE UNIQUEMENT
-- =====================================================

GRANT SELECT
ON france_municipale_db.commune
TO 'DBCarte'@'127.0.0.1';

GRANT SELECT
ON france_municipale_db.arrondissement
TO 'DBCarte'@'127.0.0.1';

GRANT SELECT
ON france_municipale_db.secteur
TO 'DBCarte'@'127.0.0.1';

GRANT SELECT
ON france_municipale_db.metropole
TO 'DBCarte'@'127.0.0.1';

GRANT SELECT
ON france_municipale_db.commune_metropole
TO 'DBCarte'@'127.0.0.1';

GRANT SELECT
ON france_municipale_db.conseil_municipal
TO 'DBCarte'@'127.0.0.1';

GRANT SELECT
ON france_municipale_db.nouveau_conseil_municipal
TO 'DBCarte'@'127.0.0.1';

GRANT SELECT
ON france_municipale_db.compte_electeur
TO 'DBCarte'@'127.0.0.1';

GRANT SELECT (id_Compte, Sexe)
ON france_municipale_db.compte
TO 'DBCarte'@'127.0.0.1';

GRANT SELECT
ON france_municipale_db.election
TO 'DBCarte'@'127.0.0.1';

GRANT SELECT
ON france_municipale_db.election_commune
TO 'DBCarte'@'127.0.0.1';

GRANT SELECT
ON france_municipale_db.election_arrondissement
TO 'DBCarte'@'127.0.0.1';

GRANT SELECT
ON france_municipale_db.election_metropole
TO 'DBCarte'@'127.0.0.1';

GRANT SELECT
ON france_municipale_db.election_secteur
TO 'DBCarte'@'127.0.0.1';

GRANT SELECT
ON france_municipale_db.liste_candidats_communes
TO 'DBCarte'@'127.0.0.1';

GRANT SELECT
ON france_municipale_db.liste_candidats_arrondissement
TO 'DBCarte'@'127.0.0.1';

GRANT SELECT
ON france_municipale_db.liste_candidats_metropole
TO 'DBCarte'@'127.0.0.1';

GRANT SELECT
ON france_municipale_db.liste_candidats_secteur
TO 'DBCarte'@'127.0.0.1';

GRANT SELECT
ON france_municipale_db.candidats
TO 'DBCarte'@'127.0.0.1';

GRANT SELECT
ON france_municipale_db.parti_politique
TO 'DBCarte'@'127.0.0.1';

GRANT SELECT
ON france_municipale_db.groupe_politique
TO 'DBCarte'@'127.0.0.1';


-- =====================================================
-- 3. GESTION DES ELECTIONS, PARTIS, GROUPES ET LISTES
-- =====================================================

GRANT SELECT, INSERT, UPDATE, DELETE
ON france_municipale_db.election
TO 'DBElections'@'127.0.0.1';

GRANT SELECT, INSERT, UPDATE, DELETE
ON france_municipale_db.election_commune
TO 'DBElections'@'127.0.0.1';

GRANT SELECT, INSERT, UPDATE, DELETE
ON france_municipale_db.election_arrondissement
TO 'DBElections'@'127.0.0.1';

GRANT SELECT, INSERT, UPDATE, DELETE
ON france_municipale_db.election_metropole
TO 'DBElections'@'127.0.0.1';

GRANT SELECT, INSERT, UPDATE, DELETE
ON france_municipale_db.election_secteur
TO 'DBElections'@'127.0.0.1';

GRANT SELECT, INSERT, UPDATE, DELETE
ON france_municipale_db.liste
TO 'DBElections'@'127.0.0.1';

GRANT SELECT, INSERT, UPDATE, DELETE
ON france_municipale_db.candidats
TO 'DBElections'@'127.0.0.1';

GRANT SELECT, INSERT, UPDATE, DELETE
ON france_municipale_db.liste_candidats_communes
TO 'DBElections'@'127.0.0.1';

GRANT SELECT, INSERT, UPDATE, DELETE
ON france_municipale_db.liste_candidats_arrondissement
TO 'DBElections'@'127.0.0.1';

GRANT SELECT, INSERT, UPDATE, DELETE
ON france_municipale_db.liste_candidats_metropole
TO 'DBElections'@'127.0.0.1';

GRANT SELECT, INSERT, UPDATE, DELETE
ON france_municipale_db.liste_candidats_secteur
TO 'DBElections'@'127.0.0.1';

GRANT SELECT, INSERT, UPDATE, DELETE
ON france_municipale_db.parti_politique
TO 'DBElections'@'127.0.0.1';

GRANT SELECT, INSERT, UPDATE, DELETE
ON france_municipale_db.groupe_politique
TO 'DBElections'@'127.0.0.1';

GRANT SELECT
ON france_municipale_db.compte_electeur
TO 'DBElections'@'127.0.0.1';

GRANT SELECT (id_Compte, Nom, Prenom, Sexe)
ON france_municipale_db.compte
TO 'DBElections'@'127.0.0.1';


-- =====================================================
-- 4. GESTION TERRITORIALE
-- =====================================================

GRANT SELECT, INSERT, UPDATE, DELETE
ON france_municipale_db.commune
TO 'DBTerritoire'@'127.0.0.1';

GRANT SELECT, INSERT, UPDATE, DELETE
ON france_municipale_db.arrondissement
TO 'DBTerritoire'@'127.0.0.1';

GRANT SELECT, INSERT, UPDATE, DELETE
ON france_municipale_db.secteur
TO 'DBTerritoire'@'127.0.0.1';

GRANT SELECT, INSERT, UPDATE, DELETE
ON france_municipale_db.metropole
TO 'DBTerritoire'@'127.0.0.1';

GRANT SELECT, INSERT, UPDATE, DELETE
ON france_municipale_db.commune_metropole
TO 'DBTerritoire'@'127.0.0.1';

GRANT SELECT, INSERT, UPDATE, DELETE
ON france_municipale_db.conseil_municipal
TO 'DBTerritoire'@'127.0.0.1';

GRANT SELECT, INSERT, UPDATE, DELETE
ON france_municipale_db.nouveau_conseil_municipal
TO 'DBTerritoire'@'127.0.0.1';

GRANT SELECT
ON france_municipale_db.election_commune
TO 'DBTerritoire'@'127.0.0.1';

GRANT SELECT
ON france_municipale_db.election_arrondissement
TO 'DBTerritoire'@'127.0.0.1';

GRANT SELECT
ON france_municipale_db.election_secteur
TO 'DBTerritoire'@'127.0.0.1';