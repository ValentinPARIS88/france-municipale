CREATE USER IF NOT EXISTS 'DBVote'@'127.0.0.1'
IDENTIFIED BY 'Or=$eaE(9vDd<@Cez%~FvN].*7D[AT';

CREATE USER IF NOT EXISTS 'DBDepouillement'@'127.0.0.1'
IDENTIFIED BY 'F6#BaGDp)J;-v!*Uibt2kP+3_n2J#$';


GRANT INSERT ON france_municipale_vote.*
TO 'DBVote'@'127.0.0.1';

GRANT SELECT ON france_municipale_vote.*
TO 'DBDepouillement'@'127.0.0.1';