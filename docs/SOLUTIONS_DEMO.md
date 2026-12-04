# Solutions des défis (réservé à l'équipe — pour la démo)

> Ne pas publier ce fichier si le dépôt devient public. Les flags ne sont stockés en base que sous forme de HMAC.

| Défi | Fichier | Méthode | Flag |
|---|---|---|---|
| Robots indiscrets | robots.txt | lire les commentaires | `CYBER{r0b0ts_txt_n_3st_p4s_un_v3rr0u}` |
| Source oubliée | page_source.txt | commentaire HTML | `CYBER{v13w_s0urc3_4lw4ys}` |
| JWT bavard | requete_http.txt | décoder la 2e partie du JWT (Base64URL) | `CYBER{jwt_p4yl04d_n0t_s3cr3t}` |
| Injection au guichet | access.log | chercher `UNION`, lire la ligne debug | `CYBER{S3cr3t_Adm1n_2026}` |
| César au Colisée | message_intercepte.txt | décalage de 3 vers l'arrière | `CYBER{c3s4r_n_3st_p4s_un_ch1ffr3m3nt}` |
| Base64 en cascade | blob.txt | décoder Base64 4 fois | `CYBER{3nc0d4g3_!=_ch1ffr3m3nt}` |
| XOR mystère | chiffre_xor.txt | XOR avec la clé 0x5A | `CYBER{x0r_4v3c_un3_s3ul3_cl3}` |
| Hash à casser | hash.txt | MD5 de « sunshine » | `CYBER{sunshine}` |
| Strings attached | memdump_hexdump.txt | 2e flag (le 1er est un leurre) | `CYBER{str1ngs_r3v34l_s3cr3ts}` |
| Journal d'intrusion | auth.log | `Accepted password for backup` | `CYBER{backup_203.0.113.66}` |
| Capture en clair | capture_http.txt | décoder `Authorization: Basic` | `CYBER{b4s1c_4uth_3n_cl41r}` |
| DNS exfiltration | dns_queries.log | concaténer les morceaux hex des requêtes TXT | `CYBER{dn5_tunn3l_3xf1ltr4t10n}` |
| Métadonnées trahies | photo_vacances.png | chunk tEXt « Comment » (`strings`) | `CYBER{m3t4d0nn33s_b4v4rd3s}` |
| Pixels bavards | pixels.png | LSB du canal rouge | `CYBER{l5b_st3g4n0_m4st3r}` |
| Texte invisible | note_reunion.txt | U+200B = 0, U+200C = 1 | `CYBER{z3r0_w1dth_h1dd3n}` |
| Crackme (brouillon) | — | défi non publié (démo admin) | `CYBER{r3v3rs3_c0m1ng_s00n}` |

## Scénario de démo conseillé (10 min)

1. **Visiteur** : accueil animé, catalogue, filtres instantanés, classement en direct.
2. **Alice** : réserver une session (« Développer une application Symfony sécurisée » a une session presque pleine → liste d'attente), télécharger le support, résoudre *Capture en clair* (confettis + badge), débloquer un indice.
3. **Attaques qui échouent** :
   - XSS : pseudo ou énoncé `<script>alert(1)</script>` → affiché en texte, CSP visible dans la console ;
   - SQLi : recherche `' OR 1=1 --` dans les filtres admin → aucun effet ;
   - CSRF : renvoyer un formulaire sans jeton → refus ;
   - IDOR : `/cours/reservation/<id d'un autre>/annuler` → 403 ; télécharger un support sans réservation → 403 ;
   - Brute force : 6 flags faux en 1 minute → blocage ;
   - Upload : envoyer `shell.php` comme fichier de défi → « Extension non autorisée ».
4. **Admin** : tableau de bord et graphiques, créer un défi avec fichier + indices, invalider une soumission, bloquer un compte, montrer le journal d'audit.
