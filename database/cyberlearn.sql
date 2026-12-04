-- ============================================================
-- CyberLearn : base de données de démonstration (MariaDB / MySQL)
-- Import : phpMyAdmin > créer la base "cyberlearn" (utf8mb4_unicode_ci)
--          > onglet Importer > choisir ce fichier > Exécuter
-- Comptes : admin@cyberlearn.local / Admin@CyberLearn2026
--           alice@cyberlearn.local / Alice@CyberLearn2026
-- Les flags sont hachés avec FLAG_PEPPER du fichier .env (ne pas le modifier
-- sans recharger les données avec doctrine:fixtures:load).
-- ============================================================
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS=0;

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
DROP TABLE IF EXISTS `audit_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `audit_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `action` varchar(60) NOT NULL,
  `entity_type` varchar(60) DEFAULT NULL,
  `entity_id` int(11) DEFAULT NULL,
  `details` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`details`)),
  `ip_hash` varchar(64) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `actor_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_audit_created` (`created_at`),
  KEY `IDX_F6E1C0F510DAF24A` (`actor_id`),
  CONSTRAINT `FK_F6E1C0F510DAF24A` FOREIGN KEY (`actor_id`) REFERENCES `user` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `audit_log` DISABLE KEYS */;
INSERT INTO `audit_log` VALUES
(20,'admin.login','User',NULL,'[]','fd1410482cdcc709dbaf1791c927f8bb070fb6a1e24c5d752d6c3577410e080a','2026-12-04 13:45:40',58),
(21,'user.block','User',NULL,'{\"pseudo\":\"stegosaure\",\"raison\":\"partage de flags\"}','fd1410482cdcc709dbaf1791c927f8bb070fb6a1e24c5d752d6c3577410e080a','2026-12-04 13:45:40',58),
(22,'challenge.create','Challenge',NULL,'{\"label\":\"DNS exfiltration\"}','fd1410482cdcc709dbaf1791c927f8bb070fb6a1e24c5d752d6c3577410e080a','2026-12-04 13:45:40',58);
/*!40000 ALTER TABLE `audit_log` ENABLE KEYS */;
DROP TABLE IF EXISTS `badge`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `badge` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(60) NOT NULL,
  `description` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `icon` varchar(40) NOT NULL,
  `rule_type` varchar(30) NOT NULL,
  `threshold` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UNIQ_FEF0481D5E237E06` (`name`),
  KEY `IDX_FEF0481D12469DE2` (`category_id`),
  CONSTRAINT `FK_FEF0481D12469DE2` FOREIGN KEY (`category_id`) REFERENCES `category` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=51 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `badge` DISABLE KEYS */;
INSERT INTO `badge` VALUES
(41,'Premier flag','Capturer son tout premier flag.',NULL,'flag-fill','first_solve',1,NULL),
(42,'Chasseur','Résoudre 5 défis.',NULL,'crosshair','solves_total',5,NULL),
(43,'Vétéran','Résoudre 10 défis.',NULL,'shield-fill-check','solves_total',10,NULL),
(44,'Expert Web','Résoudre 3 défis Web.',NULL,'globe2','solves_in_category',3,25),
(45,'Cryptographe','Résoudre 3 défis de cryptographie.',NULL,'key-fill','solves_in_category',3,26),
(46,'Centurion','Atteindre 500 points.',NULL,'lightning-charge-fill','total_points',500,NULL),
(47,'Élite','Atteindre 1 500 points.','elite-demo.png','gem','total_points',1500,NULL),
(48,'Premier sang','Être le premier à résoudre un défi.',NULL,'droplet-fill','first_blood',1,NULL),
(49,'Sans filet','Résoudre 5 défis sans aucun indice.',NULL,'eye-slash-fill','no_hint_solves',5,NULL),
(50,'Diplômé','Terminer un cours à 100 %.',NULL,'mortarboard-fill','course_completed',1,NULL);
/*!40000 ALTER TABLE `badge` ENABLE KEYS */;
DROP TABLE IF EXISTS `category`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `category` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(60) NOT NULL,
  `slug` varchar(80) NOT NULL,
  `description` longtext DEFAULT NULL,
  `icon` varchar(40) NOT NULL,
  `color` varchar(20) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UNIQ_64C19C15E237E06` (`name`),
  UNIQUE KEY `UNIQ_64C19C1989D9B62` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `category` DISABLE KEYS */;
INSERT INTO `category` VALUES
(25,'Web','web','Vulnérabilités des applications web : injections, XSS, contrôle d\'accès, sessions.','globe2','cyan'),
(26,'Cryptographie','cryptographie','Chiffrements classiques et modernes, encodages, hachage.','key','violet'),
(27,'Forensics','forensics','Analyse de traces : journaux, dumps mémoire, fichiers suspects.','search','green'),
(28,'Réseau','reseau','Captures de trafic, protocoles, exfiltration.','hdd-network','blue'),
(29,'Stéganographie','steganographie','Informations cachées dans des images ou du texte.','image','pink'),
(30,'Développement sécurisé','dev-securise','Bonnes pratiques pour écrire du code robuste.','code-slash','orange');
/*!40000 ALTER TABLE `category` ENABLE KEYS */;
DROP TABLE IF EXISTS `challenge`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `challenge` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(120) NOT NULL,
  `slug` varchar(140) NOT NULL,
  `statement` longtext NOT NULL,
  `difficulty` varchar(20) NOT NULL,
  `points` int(11) NOT NULL,
  `flag_hash` varchar(64) NOT NULL,
  `attachment` varchar(255) DEFAULT NULL,
  `attachment_original_name` varchar(255) DEFAULT NULL,
  `status` varchar(20) NOT NULL,
  `solve_count` int(11) NOT NULL,
  `created_at` datetime NOT NULL,
  `category_id` int(11) NOT NULL,
  `course_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UNIQ_D7098951989D9B62` (`slug`),
  KEY `IDX_D709895112469DE2` (`category_id`),
  KEY `IDX_D7098951591CC992` (`course_id`),
  CONSTRAINT `FK_D709895112469DE2` FOREIGN KEY (`category_id`) REFERENCES `category` (`id`),
  CONSTRAINT `FK_D7098951591CC992` FOREIGN KEY (`course_id`) REFERENCES `course` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=82 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `challenge` DISABLE KEYS */;
INSERT INTO `challenge` VALUES
(66,'Robots indiscrets','robots-indiscrets','Le fichier `robots.txt` indique aux moteurs de recherche ce qu\'ils ne doivent pas indexer… mais il est lisible par tout le monde.\n\nAnalysez celui de la boutique et retrouvez le flag.','easy',50,'17b4ca656d3131820a809fe9018c432f99eb1706f85a20ea9752f5ce88a70d19','caa99bc5d62defd239dd759c.txt','robots.txt','published',11,'2026-12-04 13:45:33',25,29),
(67,'Source oubliée','source-oubliee','Un développeur pressé a mis en ligne la page de connexion de l\'intranet RH. Voici son code source.\n\nTrouvez ce qu\'il a oublié de retirer.','easy',50,'4284cd9f4aef1810595fac06f45e07c1103a09f63c1676bdd1192c62e3a9c8ac','23e5559c914bccf22b0b1bde.txt','page_source.txt','published',10,'2026-12-04 13:45:33',25,29),
(68,'JWT bavard','jwt-bavard','Nous avons intercepté une requête vers l\'API d\'une boutique. Le jeton d\'authentification semble contenir plus d\'informations que nécessaire.\n\nUn JWT est-il chiffré ?','medium',150,'30f8876cbe0481e6c65a1276e3c338de0bb45b394a839e93480c9e35527842d0','3aff0c2f93ddcd6cb680bc11.txt','requete_http.txt','published',5,'2026-12-04 13:45:33',25,29),
(69,'Injection au guichet','injection-au-guichet','Le site e-commerce a été attaqué le 12 novembre. Analysez le journal Apache : quelle donnée l\'attaquant a-t-il exfiltrée ?\n\nLe flag est la valeur récupérée.','hard',250,'d2fe102b02a7398c1a9a0e32d09a2076457a604bef38f95910b8b5b0ea5f1e3f','1f3d81572bd78e8767a11132.log','access.log','published',1,'2026-12-04 13:45:33',25,29),
(70,'César au Colisée','cesar-au-colisee','Un message d\'une légion romaine a été intercepté. Les Romains n\'avaient pas d\'ordinateur… mais vous, si.','easy',50,'d5dc162ee80643fe80d966c2ff79316e795730d319ea1375973a9d20cc762587','fc7eab51e369f3cd250870be.txt','message_intercepte.txt','published',9,'2026-12-04 13:45:33',26,30),
(71,'Base64 en cascade','base64-en-cascade','« J\'ai chiffré le mot de passe quatre fois, il est donc ultra sécurisé ! »\n\nProuvez-lui le contraire.','easy',100,'6d455eb81fcd7e61e1c49805eb4b90328f0a38091b32044b89176d37a07d36e4','0e61090881c1b623aa44300b.txt','blob.txt','published',9,'2026-12-04 13:45:33',26,30),
(72,'XOR mystère','xor-mystere','Ce message hexadécimal a été chiffré par XOR avec une clé d\'**un seul octet**. Vous savez que tous les flags commencent par `CYBER{`.','medium',200,'690022f176cc0bdc83b0b3b37db74fbcaff3d87b82387519a7cd45c1f6e00795','93aec85897c41ce819c6b516.txt','chiffre_xor.txt','published',3,'2026-12-04 13:45:33',26,30),
(73,'Hash à casser','hash-a-casser','Une base de données a fuité. Le mot de passe de j.martin est stocké en MD5 sans sel. Retrouvez-le.\n\n*Pourquoi MD5 est-il un mauvais choix pour des mots de passe ?*','medium',150,'0cc471a742dbd1745b38f30a28c970e92e140954d0d171a5b11076fda7e41ac8','a7febe7f819a69b7bb4ca853.txt','hash.txt','published',4,'2026-12-04 13:45:33',26,30),
(74,'Strings attached','strings-attached','Voici le hexdump d\'un extrait de mémoire. Un flag s\'y cache… attention aux leurres.','easy',100,'7a415bcce1e60e611627bcbbcb5f038eddaec651043b25957717a61ea1328e19','f17c60c9651843a801a334db.txt','memdump_hexdump.txt','published',8,'2026-12-04 13:45:33',27,31),
(75,'Journal d\'intrusion','journal-intrusion','Un serveur a subi une attaque par force brute SSH. Quel compte a été compromis, et depuis quelle adresse IP ?\n\nFormat : `CYBER{compte_ip}`','medium',200,'0e5aaefd35a3b5ffd5764b6e04834a0b63b6b40537fc247624f46ae8580b2c85','5ac17cc1eb55f2d906db47eb.log','auth.log','published',2,'2026-12-04 13:45:33',27,31),
(76,'Capture en clair','capture-en-clair','Un administrateur s\'est connecté à l\'interface d\'administration… en HTTP. Retrouvez son mot de passe : c\'est le flag.','easy',100,'93285b1128a6885fcf9760bbf1b4a7e3edd59dabe9bd89f7dab79cc6b52bfa4d','bd19028bc022dbb427a6c979.txt','capture_http.txt','published',5,'2026-12-04 13:45:33',28,32),
(77,'DNS exfiltration','dns-exfiltration','Le poste 10.0.0.42 fait des requêtes DNS étranges vers un domaine inconnu. Des données sortent-elles du réseau ?','hard',300,'2465e8c149c4f01cff1888e318b7d157f924654c36c939a8a19dd9ff5fa3e22b','7b230f3a5144c165177bcd60.log','dns_queries.log','published',0,'2026-12-04 13:45:33',28,32),
(78,'Métadonnées trahies','metadonnees-trahies','Une photo publiée sur un réseau social en dit parfois plus que prévu.','easy',100,'d529e4e03c6237b138740fcad3336d42ebadcb40b0afbe5b88f0c8ac6beffa8e','2da83acb4b4a4f183c943a1b.png','photo_vacances.png','published',6,'2026-12-04 13:45:33',29,33),
(79,'Pixels bavards','pixels-bavards','Cette image a l\'air banale. Pourtant, chaque pixel cache un secret dans son canal rouge.','hard',250,'18e1091c5a29d3be26abf1673a74fab4b1c25dda66b9e22d6cfa36dfafe75a31','4bef2c02930ec241e006b7b0.png','pixels.png','published',0,'2026-12-04 13:45:33',29,33),
(80,'Texte invisible','texte-invisible','Ce compte rendu de réunion pèse bien plus lourd qu\'il ne devrait…','insane',300,'76b89de59fa192547b636d601d68c1a9d4494c35dca7b336f437a1e92bc45be3','5d00d77106c641440b8f6d69.txt','note_reunion.txt','published',0,'2026-12-04 13:45:33',29,33),
(81,'Crackme (brouillon)','brouillon-reverse','Défi en préparation (visible uniquement par l\'admin).','hard',300,'1ea858300dd89a8edcc32d58c450f8a5f4af0cdb90d381ed77023c354f38f083',NULL,NULL,'draft',0,'2026-12-04 13:45:33',27,NULL);
/*!40000 ALTER TABLE `challenge` ENABLE KEYS */;
DROP TABLE IF EXISTS `course`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `course` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(150) NOT NULL,
  `slug` varchar(170) NOT NULL,
  `summary` varchar(300) NOT NULL,
  `content` longtext NOT NULL,
  `level` varchar(20) NOT NULL,
  `duration_hours` int(11) NOT NULL,
  `support_file` varchar(255) DEFAULT NULL,
  `support_original_name` varchar(255) DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL,
  `published_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `category_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UNIQ_169E6FB9989D9B62` (`slug`),
  KEY `IDX_169E6FB912469DE2` (`category_id`),
  CONSTRAINT `FK_169E6FB912469DE2` FOREIGN KEY (`category_id`) REFERENCES `category` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=36 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `course` DISABLE KEYS */;
INSERT INTO `course` VALUES
(29,'Sécurité Web : l\'OWASP Top 10','securite-web-owasp','Comprendre et exploiter les vulnérabilités web les plus courantes pour mieux s\'en protéger.','## Objectifs\n\n- Comprendre le modèle requête / réponse HTTP\n- Identifier les failles de l\'**OWASP Top 10**\n- Savoir les corriger côté code\n\n## 1. Les injections\n\nUne injection SQL survient quand une donnée utilisateur est **concaténée** dans une requête :\n\n```php\n// VULNÉRABLE\n$sql = \"SELECT * FROM produit WHERE id = \" . $_GET[\'id\'];\n\n// SÉCURISÉ (requête préparée)\n$stmt = $pdo->prepare(\'SELECT * FROM produit WHERE id = :id\');\n$stmt->execute([\'id\' => $_GET[\'id\']]);\n```\n\n## 2. Cross-Site Scripting (XSS)\n\nToute donnée affichée doit être **échappée**. Twig le fait par défaut ; le filtre `|raw` est à proscrire sur une donnée utilisateur. Une **Content-Security-Policy** limite les dégâts en cas d\'oubli.\n\n## 3. CSRF\n\nUn site tiers peut faire envoyer un formulaire par votre navigateur. Parade : un **jeton CSRF** unique par session et par formulaire.\n\n## 4. Contrôle d\'accès (IDOR)\n\nChanger `/facture/12` en `/facture/13` ne doit jamais donner accès à la facture d\'un autre. Vérifiez **toujours** le propriétaire côté serveur.\n\n> Mettez ces notions en pratique avec les défis Web liés à ce cours.','beginner',8,'securite-web-owasp-f8eefc81f5a4.pdf','securite-web-owasp.pdf',1,'2026-11-01 13:45:33','2026-12-04 13:45:33',25),
(30,'Cryptographie : les fondamentaux','cryptographie-fondamentaux','Encodage, chiffrement, hachage : savoir faire la différence et reconnaître les erreurs classiques.','## Encodage ≠ chiffrement\n\n**Base64** ou l\'hexadécimal transforment une donnée sans clé : n\'importe qui peut les inverser.\n\n## Chiffrement symétrique\n\nUne même clé chiffre et déchiffre (AES). Le **XOR** avec une clé courte est vulnérable à l\'attaque par texte clair connu.\n\n## Hachage\n\nUn hash est à sens unique. Pour les mots de passe, utilisez un algorithme **lent et salé** (bcrypt, argon2id), jamais MD5 ou SHA-1 seuls.\n\n## Chiffrements historiques\n\nLe chiffre de **César** décale chaque lettre d\'un nombre fixe : 25 essais suffisent à le casser.','beginner',6,'cryptographie-fondamentaux-16f606388401.pdf','cryptographie-fondamentaux.pdf',1,'2026-11-13 13:45:33','2026-12-04 13:45:33',26),
(31,'Forensics : analyser des traces','forensics-analyse-logs','Lire des journaux système et web, retrouver le fil d\'une attaque et extraire des preuves.','## Les journaux essentiels\n\n| Fichier | Contenu |\n|---|---|\n| `access.log` | requêtes HTTP (Apache / Nginx) |\n| `auth.log` | connexions SSH, sudo |\n| `syslog` | événements système |\n\n## Méthode\n\n1. Délimiter la fenêtre de temps\n2. Repérer les anomalies (erreurs 500, rafales d\'échecs)\n3. Corréler les adresses IP\n4. Conserver les preuves (empreinte SHA-256 des fichiers)\n\n## Outils\n\n`grep`, `strings`, `xxd`, `exiftool`, `awk`.','intermediate',7,'forensics-analyse-logs-85ac67309bd1.pdf','forensics-analyse-logs.pdf',1,'2026-09-18 13:45:33','2026-12-04 13:45:33',27),
(32,'Réseau : analyser le trafic','reseau-analyse-trafic','Lire une capture réseau, repérer les secrets en clair et les canaux d\'exfiltration.','## Pourquoi HTTPS ?\n\nEn HTTP, tout transite **en clair** : en-têtes, cookies, identifiants `Authorization: Basic` (simple Base64).\n\n## DNS\n\nLe DNS est rarement filtré : un attaquant peut y cacher des données dans des sous-domaines (*DNS tunneling*).\n\n## Wireshark : filtres utiles\n\n```\nhttp.request.method == \"POST\"\ndns.qry.name contains \"evil\"\ntcp.port == 22\n```','intermediate',6,'reseau-analyse-trafic-1bb86c4f7972.pdf','reseau-analyse-trafic.pdf',1,'2026-11-05 13:45:33','2026-12-04 13:45:33',28),
(33,'Stéganographie : cacher l\'invisible','steganographie-intro','Métadonnées, bits de poids faible et caractères invisibles : où se cachent les messages secrets.','## Trois familles de techniques\n\n- **Métadonnées** : champs EXIF, chunks `tEXt` d\'un PNG\n- **LSB** : le bit de poids faible de chaque pixel porte un bit du message\n- **Texte** : caractères de largeur nulle (U+200B, U+200C)\n\n## Outils\n\n`exiftool`, `zsteg`, `stegsolve`, et un peu de Python.','intermediate',4,'steganographie-intro-db656dd6e658.pdf','steganographie-intro.pdf',1,'2026-09-17 13:45:33','2026-12-04 13:45:33',29),
(34,'Développer une application Symfony sécurisée','securiser-symfony','Appliquer concrètement les protections XSS, SQLi, CSRF, IDOR et brute force dans Symfony.','## Ce que fait Symfony pour vous\n\n- Twig échappe les variables par défaut\n- Doctrine utilise des requêtes préparées\n- Les formulaires embarquent un jeton CSRF\n\n## Ce que vous devez faire\n\n- Contrôler l\'accès avec `access_control` et des **Voters**\n- Limiter les tentatives (`login_throttling`, RateLimiter)\n- Stocker les uploads **hors de `public/`** et les servir via un contrôleur\n- Ajouter une **CSP** (NelmioSecurityBundle)\n- Passer en `APP_ENV=prod` en production\n\n> CyberLearn applique chacune de ces mesures : explorez son code source !','advanced',10,'securiser-symfony-e71e76c7b6aa.pdf','securiser-symfony.pdf',1,'2026-10-02 13:45:33','2026-12-04 13:45:33',30),
(35,'Reverse engineering (à venir)','reverse-engineering','Désassembler un binaire et comprendre son fonctionnement.','## Bientôt disponible\n\nCe cours est en préparation.','advanced',12,NULL,NULL,0,NULL,'2026-12-04 13:45:33',27);
/*!40000 ALTER TABLE `course` ENABLE KEYS */;
DROP TABLE IF EXISTS `course_session`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `course_session` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `start_at` datetime NOT NULL,
  `end_at` datetime NOT NULL,
  `capacity` int(11) NOT NULL,
  `mode` varchar(20) NOT NULL,
  `location` varchar(150) DEFAULT NULL,
  `trainer` varchar(100) DEFAULT NULL,
  `course_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_D887D038591CC992` (`course_id`),
  CONSTRAINT `FK_D887D038591CC992` FOREIGN KEY (`course_id`) REFERENCES `course` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=91 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `course_session` DISABLE KEYS */;
INSERT INTO `course_session` VALUES
(73,'2026-11-22 09:00:00','2026-11-22 17:00:00',20,'online','Visio (lien envoyé après réservation)','Dr. Nadia Benali',29),
(74,'2026-12-14 14:00:00','2026-12-14 22:00:00',15,'onsite','Salle B204 — Campus','Karim Haddad',29),
(75,'2026-12-23 18:00:00','2026-12-24 02:00:00',25,'online','Visio (lien envoyé après réservation)','Sophie Laurent',29),
(76,'2026-11-22 09:00:00','2026-11-22 15:00:00',20,'online','Visio (lien envoyé après réservation)','Dr. Nadia Benali',30),
(77,'2026-12-12 14:00:00','2026-12-12 20:00:00',6,'onsite','Salle B204 — Campus','Karim Haddad',30),
(78,'2026-12-24 18:00:00','2026-12-25 00:00:00',25,'online','Visio (lien envoyé après réservation)','Sophie Laurent',30),
(79,'2026-11-22 09:00:00','2026-11-22 16:00:00',20,'online','Visio (lien envoyé après réservation)','Dr. Nadia Benali',31),
(80,'2026-12-10 14:00:00','2026-12-10 21:00:00',6,'onsite','Salle B204 — Campus','Karim Haddad',31),
(81,'2027-01-07 18:00:00','2027-01-08 01:00:00',25,'online','Visio (lien envoyé après réservation)','Sophie Laurent',31),
(82,'2026-11-22 09:00:00','2026-11-22 15:00:00',20,'online','Visio (lien envoyé après réservation)','Dr. Nadia Benali',32),
(83,'2026-12-13 14:00:00','2026-12-13 20:00:00',15,'onsite','Salle B204 — Campus','Karim Haddad',32),
(84,'2026-12-22 18:00:00','2026-12-23 00:00:00',25,'online','Visio (lien envoyé après réservation)','Sophie Laurent',32),
(85,'2026-11-22 09:00:00','2026-11-22 13:00:00',20,'online','Visio (lien envoyé après réservation)','Dr. Nadia Benali',33),
(86,'2026-12-11 14:00:00','2026-12-11 18:00:00',15,'onsite','Salle B204 — Campus','Karim Haddad',33),
(87,'2027-01-09 18:00:00','2027-01-09 22:00:00',25,'online','Visio (lien envoyé après réservation)','Sophie Laurent',33),
(88,'2026-11-22 09:00:00','2026-11-22 17:00:00',20,'online','Visio (lien envoyé après réservation)','Dr. Nadia Benali',34),
(89,'2026-12-11 14:00:00','2026-12-11 22:00:00',5,'onsite','Salle B204 — Campus','Karim Haddad',34),
(90,'2026-12-26 18:00:00','2026-12-27 02:00:00',25,'online','Visio (lien envoyé après réservation)','Sophie Laurent',34);
/*!40000 ALTER TABLE `course_session` ENABLE KEYS */;
DROP TABLE IF EXISTS `doctrine_migration_versions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `doctrine_migration_versions` (
  `version` varchar(191) NOT NULL,
  `executed_at` datetime DEFAULT NULL,
  `execution_time` int(11) DEFAULT NULL,
  PRIMARY KEY (`version`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `doctrine_migration_versions` DISABLE KEYS */;
INSERT INTO `doctrine_migration_versions` VALUES
('DoctrineMigrations\\Version20261204132157','2026-12-04 13:21:57',202);
/*!40000 ALTER TABLE `doctrine_migration_versions` ENABLE KEYS */;
DROP TABLE IF EXISTS `enrollment`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `enrollment` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `status` varchar(20) NOT NULL,
  `progress` int(11) NOT NULL,
  `created_at` datetime NOT NULL,
  `cancelled_at` datetime DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `session_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_enrollment_user_session` (`user_id`,`session_id`),
  KEY `IDX_DBDCD7E1A76ED395` (`user_id`),
  KEY `IDX_DBDCD7E1613FECDF` (`session_id`),
  CONSTRAINT `FK_DBDCD7E1613FECDF` FOREIGN KEY (`session_id`) REFERENCES `course_session` (`id`) ON DELETE CASCADE,
  CONSTRAINT `FK_DBDCD7E1A76ED395` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=157 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `enrollment` DISABLE KEYS */;
INSERT INTO `enrollment` VALUES
(125,'cancelled',0,'2026-11-04 13:45:39','2026-12-03 13:45:39',59,75),
(126,'cancelled',0,'2026-11-10 13:45:39','2026-12-03 13:45:39',60,81),
(127,'confirmed',33,'2026-11-14 13:45:39',NULL,60,85),
(128,'confirmed',75,'2026-11-25 13:45:39',NULL,61,73),
(129,'confirmed',50,'2026-11-23 13:45:39',NULL,61,82),
(130,'cancelled',0,'2026-11-28 13:45:39','2026-12-03 13:45:39',61,86),
(131,'confirmed',50,'2026-11-15 13:45:39',NULL,62,79),
(132,'confirmed',33,'2026-11-17 13:45:39',NULL,62,85),
(133,'completed',100,'2026-11-15 06:45:35',NULL,64,76),
(134,'confirmed',0,'2026-11-15 06:45:35',NULL,64,89),
(135,'confirmed',50,'2026-11-29 01:45:36',NULL,66,81),
(136,'confirmed',0,'2026-11-30 13:45:39',NULL,66,89),
(137,'confirmed',50,'2026-11-08 08:45:36',NULL,63,82),
(138,'confirmed',33,'2026-11-08 08:45:36',NULL,63,87),
(139,'confirmed',0,'2026-11-30 13:45:39',NULL,63,90),
(140,'confirmed',0,'2026-11-21 04:45:37',NULL,65,89),
(141,'confirmed',25,'2026-11-03 13:45:39',NULL,67,73),
(142,'confirmed',0,'2026-11-04 13:45:39',NULL,67,82),
(143,'confirmed',0,'2026-10-29 13:45:39',NULL,68,83),
(144,'confirmed',50,'2026-11-21 13:45:39',NULL,69,73),
(145,'confirmed',0,'2026-11-29 13:45:39',NULL,69,81),
(146,'confirmed',0,'2026-11-17 13:45:39',NULL,69,88),
(147,'confirmed',0,'2026-11-01 13:45:39',NULL,70,79),
(148,'confirmed',25,'2026-12-02 13:45:39',NULL,71,75),
(149,'confirmed',0,'2026-11-18 13:45:39',NULL,71,78),
(150,'confirmed',0,'2026-12-02 13:45:39',NULL,71,83),
(151,'confirmed',0,'2026-11-22 13:45:39',NULL,59,89),
(152,'confirmed',0,'2026-11-23 13:45:39',NULL,60,89),
(153,'waiting_list',0,'2026-11-24 13:45:39',NULL,61,89),
(154,'waiting_list',0,'2026-11-25 13:45:39',NULL,62,89),
(155,'waiting_list',0,'2026-11-30 13:45:39',NULL,67,89),
(156,'waiting_list',0,'2026-12-01 13:45:39',NULL,68,89);
/*!40000 ALTER TABLE `enrollment` ENABLE KEYS */;
DROP TABLE IF EXISTS `hint`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `hint` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `content` longtext NOT NULL,
  `cost` int(11) NOT NULL,
  `position` int(11) NOT NULL,
  `challenge_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_34C6035398A21AC6` (`challenge_id`),
  CONSTRAINT `FK_34C6035398A21AC6` FOREIGN KEY (`challenge_id`) REFERENCES `challenge` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=112 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `hint` DISABLE KEYS */;
INSERT INTO `hint` VALUES
(90,'Lisez aussi les commentaires (lignes commençant par #).',10,1,66),
(91,'Les commentaires HTML ne s\'affichent pas dans la page, mais sont bien envoyés au navigateur.',10,1,67),
(92,'Un JWT est composé de 3 parties séparées par des points, encodées en Base64URL.',20,1,68),
(93,'Décodez la 2e partie (le payload).',40,2,68),
(94,'Cherchez le mot-clé UNION.',30,1,69),
(95,'Une ligne de débogage contient la réponse du serveur.',60,2,69),
(96,'Le décalage est petit (moins de 5).',10,1,70),
(97,'Le signe = en fin de chaîne est typique d\'un encodage bien connu.',15,1,71),
(98,'XOR est réversible : clé = chiffré XOR clair.',30,1,72),
(99,'Premier octet chiffré XOR 0x43 (« C »).',50,2,72),
(100,'Ce mot de passe figure dans toutes les listes de mots de passe courants (rockyou).',30,1,73),
(101,'La colonne de droite montre les caractères ASCII imprimables.',15,1,74),
(102,'Le premier flag trouvé est un piège.',25,2,74),
(103,'Cherchez « Accepted password ».',30,1,75),
(104,'Regardez l\'en-tête Authorization.',20,1,76),
(105,'Ne gardez que les requêtes TXT vers evil-cdn.example.',40,1,77),
(106,'Les morceaux sont numérotés et encodés en hexadécimal.',60,2,77),
(107,'exiftool ou la commande strings suffisent.',20,1,78),
(108,'LSB = Least Significant Bit.',40,1,79),
(109,'Lisez les bits ligne par ligne, 8 bits = 1 caractère, jusqu\'à l\'octet nul.',70,2,79),
(110,'Affichez les octets du fichier (xxd).',40,1,80),
(111,'U+200B = 0, U+200C = 1.',80,2,80);
/*!40000 ALTER TABLE `hint` ENABLE KEYS */;
DROP TABLE IF EXISTS `hint_unlock`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `hint_unlock` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `unlocked_at` datetime NOT NULL,
  `user_id` int(11) NOT NULL,
  `hint_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_hint_unlock` (`user_id`,`hint_id`),
  KEY `IDX_1E62A465A76ED395` (`user_id`),
  KEY `IDX_1E62A465519161AB` (`hint_id`),
  CONSTRAINT `FK_1E62A465519161AB` FOREIGN KEY (`hint_id`) REFERENCES `hint` (`id`) ON DELETE CASCADE,
  CONSTRAINT `FK_1E62A465A76ED395` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=156 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `hint_unlock` DISABLE KEYS */;
INSERT INTO `hint_unlock` VALUES
(125,'2026-12-04 13:45:39',62,107),
(126,'2026-12-04 13:45:39',59,101),
(127,'2026-12-04 13:45:39',67,96),
(128,'2026-12-04 13:45:39',59,100),
(129,'2026-12-04 13:45:39',63,90),
(130,'2026-12-04 13:45:39',62,92),
(131,'2026-12-04 13:45:39',59,97),
(132,'2026-12-04 13:45:39',71,90),
(133,'2026-12-04 13:45:39',61,98),
(134,'2026-12-04 13:45:39',70,90),
(135,'2026-12-04 13:45:39',61,104),
(136,'2026-12-04 13:45:39',60,107),
(137,'2026-12-04 13:45:39',63,101),
(138,'2026-12-04 13:45:39',64,100),
(139,'2026-12-04 13:45:39',64,104),
(140,'2026-12-04 13:45:39',61,100),
(141,'2026-12-04 13:45:39',64,97),
(142,'2026-12-04 13:45:39',61,107),
(143,'2026-12-04 13:45:39',62,101),
(144,'2026-12-04 13:45:39',61,101),
(145,'2026-12-04 13:45:39',60,92),
(146,'2026-12-04 13:45:39',64,90),
(147,'2026-12-04 13:45:39',60,94),
(148,'2026-12-04 13:45:39',68,96),
(149,'2026-12-04 13:45:39',64,101),
(150,'2026-12-04 13:45:39',60,103),
(151,'2026-12-04 13:45:39',66,91),
(152,'2026-12-04 13:45:39',64,91),
(153,'2026-12-04 13:45:39',66,104),
(154,'2026-12-04 13:45:39',61,92),
(155,'2026-12-04 13:45:39',65,97);
/*!40000 ALTER TABLE `hint_unlock` ENABLE KEYS */;
DROP TABLE IF EXISTS `messenger_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `messenger_messages` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `body` longtext NOT NULL,
  `headers` longtext NOT NULL,
  `queue_name` varchar(190) NOT NULL,
  `created_at` datetime NOT NULL,
  `available_at` datetime NOT NULL,
  `delivered_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750` (`queue_name`,`available_at`,`delivered_at`,`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `messenger_messages` DISABLE KEYS */;
/*!40000 ALTER TABLE `messenger_messages` ENABLE KEYS */;
DROP TABLE IF EXISTS `submission`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `submission` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `submitted_hash` varchar(64) NOT NULL,
  `is_correct` tinyint(1) NOT NULL,
  `points_awarded` int(11) NOT NULL,
  `is_first_blood` tinyint(1) NOT NULL,
  `ip_hash` varchar(64) DEFAULT NULL,
  `is_invalidated` tinyint(1) NOT NULL,
  `created_at` datetime NOT NULL,
  `user_id` int(11) NOT NULL,
  `challenge_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_submission_correct` (`is_correct`),
  KEY `IDX_DB055AF3A76ED395` (`user_id`),
  KEY `IDX_DB055AF398A21AC6` (`challenge_id`),
  CONSTRAINT `FK_DB055AF398A21AC6` FOREIGN KEY (`challenge_id`) REFERENCES `challenge` (`id`) ON DELETE CASCADE,
  CONSTRAINT `FK_DB055AF3A76ED395` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=994 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `submission` DISABLE KEYS */;
INSERT INTO `submission` VALUES
(798,'cc0bfc2aa02b54a9773db242f56bc0e3bea25c1e23830ceb5ce3c413adce951b',0,0,0,'959a2881c46d788f802e1f6130d2ade667c0cbf98f74963729a5f01d815ce878',0,'2026-10-21 14:39:35',62,66),
(799,'460a7e938ea90d5af5d653cfae37e6382777c34e8949fbd6e634f0d8235cd692',0,0,0,'1ace7d80ef03ff25a101b891cb14de15c3a2fa006f779937fb0e64c0752c0b66',0,'2026-10-21 14:42:35',62,66),
(800,'17b4ca656d3131820a809fe9018c432f99eb1706f85a20ea9752f5ce88a70d19',1,55,1,'c9ae1b10a31e5b632db2812adcb0bad69dcc6a069ce5ed384bed9e8e08c38d6d',0,'2026-10-21 14:45:35',62,66),
(801,'3fce21590f32b4c89e533f2ff54b59ebe9d3d4fbc26e9ede3f17572cebb32d08',0,0,0,'f57b42448e4117815c1bd1d5bc8f01b082a4c4d4a4b27cf24e3e14f9c1827fa7',0,'2026-10-22 01:36:35',62,78),
(802,'a100fb320dde7909b3e10a2a67fe182eb9a147197fb56ba48a451051741ec1c4',0,0,0,'18d74e5e5dddc8b7a68f6a2b462290c01b60ad70ffd6d28b0a59e0d098724952',0,'2026-10-22 01:39:35',62,78),
(803,'d269e35cfcc35f31251ab07e2a777f38cc7230e8fd735815011cc158bd6a6ab1',0,0,0,'d0af7ba6f8815e7bdf840c2cf4f1f55767076b17cdf15f6155551ac2f891f17e',0,'2026-10-22 01:42:35',62,78),
(804,'d529e4e03c6237b138740fcad3336d42ebadcb40b0afbe5b88f0c8ac6beffa8e',1,90,1,'ac501074b4503ec7025941c854bec9e96f484af844054bd013879b70adb15550',0,'2026-10-22 01:45:35',62,78),
(805,'465d5b9119202362300837b50ca02ff7b56c6e6d13dad123767e25c4ba8bd00f',0,0,0,'feffd4a41d87cda5799b91e7251b399f7afe49416e8b5c81f385256ae2681c6c',0,'2026-10-24 16:39:34',59,74),
(806,'1eaa9f1ed70ca3b1d25968cfa02609b7fb891fed830bf6381222f5ca5b19dcfd',0,0,0,'efd4c2bb2fc979c86078a6464736143a69ab56e1d53124a3af581f8e07b0d10d',0,'2026-10-24 16:42:34',59,74),
(807,'7a415bcce1e60e611627bcbbcb5f038eddaec651043b25957717a61ea1328e19',1,95,1,'68fa2ff51dcd0dbf067496d0e51cfa2f5c3dec9f0c3d350847bf7c248c6d12ab',0,'2026-10-24 16:45:34',59,74),
(808,'d5dc162ee80643fe80d966c2ff79316e795730d319ea1375973a9d20cc762587',1,55,1,'e713d1c5a5f56c003c89cf29ddac6b916d4e0d927fde2f3fc2db0d19f353fb8c',0,'2026-10-24 22:45:35',62,70),
(809,'c7e69541847911a7a412caff9eb03d0d61467b9883c01587c358c690d791d255',0,0,0,'4d7930d3ae5b9c7413c64eb2628d4204922a94ea796d5d62df23d4fc992dc919',0,'2026-10-27 01:42:37',67,70),
(810,'d5dc162ee80643fe80d966c2ff79316e795730d319ea1375973a9d20cc762587',1,40,0,'21869bf49bdfb290c5bf9f7c605ab02aa5eda14e76a6bf17f393ef35ca049df9',0,'2026-10-27 01:45:37',67,70),
(811,'13c16db987728928b6bcdc50541dff1d000d1f1ef509042e1cb14140164921d9',0,0,0,'5387c4dff16b5d597e39b165b19d6eb38debaa83b232b5ba383ef2142aa73f3e',0,'2026-10-28 16:36:38',70,71),
(812,'4721f3c1aff12c1e4cfd76047db3777dc4f85c21b117bbdc58550faebcb7e3e2',0,0,0,'68fa2ff51dcd0dbf067496d0e51cfa2f5c3dec9f0c3d350847bf7c248c6d12ab',0,'2026-10-28 16:39:38',70,71),
(813,'b99138f73114f0047061c111ef846cfec41cc2dbade1c55f51ae973090df3074',0,0,0,'e85ebc2df8cd982a7a3c26bab419c141b9ed53365ef38cf07cd2f35265f76ec9',0,'2026-10-28 16:42:38',70,71),
(814,'6d455eb81fcd7e61e1c49805eb4b90328f0a38091b32044b89176d37a07d36e4',1,110,1,'93a6d5ff06bc2452dc29768691340734961b38d0c940cd10f09791ec00d46c67',0,'2026-10-28 16:45:38',70,71),
(815,'7fff9c6144a555fecdc296c278141e1e7845daef1701110485d1dbf1d2e8167c',0,0,0,'7abc6f7022ff4bb6a72bfe329c4c83e07b6edafae1361f3a82bab1edc43a0a18',0,'2026-10-28 18:42:37',67,71),
(816,'6d455eb81fcd7e61e1c49805eb4b90328f0a38091b32044b89176d37a07d36e4',1,100,0,'e8f5818c143b3b2a7141207c36f914828a97b0a8e35f37928be7d1d1380b08a3',0,'2026-10-28 18:45:37',67,71),
(817,'907e853f352c2700ade8c1fefc4c44e1be24f6138b21e7a909d7ec65451c6169',0,0,0,'dfb917f29de6bee934529c15a69a69668607623760e6d03b5c04888b9b383743',0,'2026-10-31 05:39:34',59,73),
(818,'2f628a41de0f595d01b5ba9e1b31691915cb43b1b729b4b75df43a75b0012d19',0,0,0,'6c3c02b0bb6888ba59619fd13fcb6a1cbb483e23e8f6ac626a3322c02a27b6b9',0,'2026-10-31 05:42:34',59,73),
(819,'0cc471a742dbd1745b38f30a28c970e92e140954d0d171a5b11076fda7e41ac8',1,135,1,'a7ca4f78e39e3385d9f615520359977a1924c449683f9fb26bd1c9cb0f8f8bc8',0,'2026-10-31 05:45:34',59,73),
(820,'aed723afdfacd3cddc00b82178dfa5bde7859167af41cddfc6b973404f14e502',0,0,0,'fa653ff037f4fc45ddfce3f8f8622e1f72c53b3ac1ed5f9394296ecab60045bc',0,'2026-10-31 12:36:34',59,67),
(821,'fff4ec23c070dcb8ccb189ec32cef51bfaa0e965ea7d0529c85ea00684c242a4',0,0,0,'13e6de956fd96e07c95ed42db09452342e0fe994f92a19f5cc2c24d9315154b3',0,'2026-10-31 12:39:34',59,67),
(822,'9f06ccb2b2dab7c198019d6434f04b972c6bbf62e7d7fe4500fd5c2104526408',0,0,0,'e9cbd0798f15d4155ed40961dafd52e79aef26d925f0fc4574a3b0cc672dd43f',0,'2026-10-31 12:42:34',59,67),
(823,'4284cd9f4aef1810595fac06f45e07c1103a09f63c1676bdd1192c62e3a9c8ac',1,55,1,'f854f2e705efc63e53ae36f5cbeb2b76c8429b058f92cf3a5712cdadd86c82f5',0,'2026-10-31 12:45:34',59,67),
(824,'1d9a68f9f1273b48e550ca9abc5aa8fff3d67a18d1f6d8db58a0dd87d56454fa',0,0,0,'561840e027e4fc58601d37221612e6aecc5231ef89d5d1e6519ed89579502709',0,'2026-11-03 21:36:38',69,67),
(825,'c59d104647786b16b7cb155ea417be2c733ded5c91b1e1afa1c57009f0e600c3',0,0,0,'29caedddd434965efafb65c56fa6b78122e13a68315cf74a8e069078025df03f',0,'2026-11-03 21:39:38',69,67),
(826,'a8f3be6196a427459e95fd22ce0da8cf966d3ebc02462667d7a4ee913d9916f4',0,0,0,'1ace7d80ef03ff25a101b891cb14de15c3a2fa006f779937fb0e64c0752c0b66',0,'2026-11-03 21:42:38',69,67),
(827,'4284cd9f4aef1810595fac06f45e07c1103a09f63c1676bdd1192c62e3a9c8ac',1,50,0,'14e8c209d67c188ec92a5f07a5cbcb12f39caf8cf84d136ff6503464217e1101',0,'2026-11-03 21:45:38',69,67),
(828,'53a300b87f756ac41cb6d5e5785e5a56c4e291e4d9a529f1c2d215b46763298f',0,0,0,'00e19f07458610a5ae7f7d7f8ffbdbfe2340e7262e0d7eb3ebd3c698a141381a',0,'2026-11-04 01:39:34',59,66),
(829,'596f64f0a02eaea0cea9a408d66fa3e1d659179149c71e49b554cd43fc28718a',0,0,0,'88168ba423cc528edc3035030deb44e2134380cf58376110f35f64bb2f738043',0,'2026-11-04 01:42:34',59,66),
(830,'17b4ca656d3131820a809fe9018c432f99eb1706f85a20ea9752f5ce88a70d19',1,50,0,'cf99e0a61d42248e6efb0ef4f4eb05a5100329f5f32c69cd62ce2abac49d9448',0,'2026-11-04 01:45:34',59,66),
(831,'4aa71711e12638ae57f56fbccc6322a6497a3d9b28b0e1536df4730a3d7c5aee',0,0,0,'06a91d9e6c69053c68acba464b4733fee35bbd7da0ca6d2d1ee066d3b7a8239a',0,'2026-11-07 12:42:38',69,66),
(832,'17b4ca656d3131820a809fe9018c432f99eb1706f85a20ea9752f5ce88a70d19',1,50,0,'efd4c2bb2fc979c86078a6464736143a69ab56e1d53124a3af581f8e07b0d10d',0,'2026-11-07 12:45:38',69,66),
(833,'4aee3ff8521c7b0e1a9e9fd4b4576f88795fa60f9d9b8de6916492c809b62422',0,0,0,'d0af7ba6f8815e7bdf840c2cf4f1f55767076b17cdf15f6155551ac2f891f17e',0,'2026-11-08 16:42:36',63,66),
(834,'17b4ca656d3131820a809fe9018c432f99eb1706f85a20ea9752f5ce88a70d19',1,40,0,'9d0f0d366f25c5306ffd3a177fa6926a77f111ee30920e5774e6912e2e33115c',0,'2026-11-08 16:45:36',63,66),
(835,'e7b60148dea591a1a74959a13cb8a2531bc69fe8bd216feb9d1981d36a27b50f',0,0,0,'b3ccee153124be18197f80ee638dbd0c678e3c6a709250e44854ce812ec3a8d0',0,'2026-11-08 20:36:34',60,67),
(836,'d760463c8c785f54f038ac5a8fc3670c272e8b8c0e75e3bad74f8e1d78ee23a0',0,0,0,'a11c86a316d06b57d5736cc448c668c110143ff240d6000f1205e56266e669b8',0,'2026-11-08 20:39:34',60,67),
(837,'b93d0f6b9af6d5ea132b6e31234913ec418b20183996d3b35817ea6adc9d5cd9',0,0,0,'8318fbdfe46c5831d236ce3746085b1b189a671ddb46fbb9f2c6a8760f7decad',0,'2026-11-08 20:42:34',60,67),
(838,'4284cd9f4aef1810595fac06f45e07c1103a09f63c1676bdd1192c62e3a9c8ac',1,50,0,'6c34f8f3c984ec68802dc785154f16c48d02377848294df1adcf2d2f5ed38d6e',0,'2026-11-08 20:45:34',60,67),
(839,'700f45ea3def516f7e39a4018345473093f07f02a6a16ac0eaac121d04c08687',0,0,0,'6ad7a228120157201d564ca0a45889f888f6872f913c093b794d1ad7a8005dd7',0,'2026-11-09 07:39:35',62,68),
(840,'3cef8b483849835bbb0f49a9391f99b54184040547baf33a10fffcc962cead7e',0,0,0,'29cad446a378fc10a19ddbad2c2182130c1a9a2bacc01c0bdc684319428ab51d',0,'2026-11-09 07:42:35',62,68),
(841,'30f8876cbe0481e6c65a1276e3c338de0bb45b394a839e93480c9e35527842d0',1,145,1,'dfed60d6fc88324d098a8e0d9553d899978a87566d480d59a9e83cc0cd453302',0,'2026-11-09 07:45:35',62,68),
(842,'0ce349c3bf12e4689e53d3e681e150c75a917f0454e0d577b68eabefefd5c118',0,0,0,'a7ca4f78e39e3385d9f615520359977a1924c449683f9fb26bd1c9cb0f8f8bc8',0,'2026-11-09 15:39:35',62,67),
(843,'817e617568daee2e216f7a7fb7255b804bbe9caa08cef422f3c4368b921e37aa',0,0,0,'21dd9a8091a075a4729920b2dbfb6a6477681482cd1909c475eb9183c8d0d576',0,'2026-11-09 15:42:35',62,67),
(844,'4284cd9f4aef1810595fac06f45e07c1103a09f63c1676bdd1192c62e3a9c8ac',1,50,0,'6f1c58c36ecf9c04528ba2c0d3798787f64a79d5c9f68229c45a4c7185c66f0d',0,'2026-11-09 15:45:35',62,67),
(845,'9d0f1d11874cfe45e3fb7a1aafc9bd97419609ae7b969a8deec83ad0c5083990',0,0,0,'18d74e5e5dddc8b7a68f6a2b462290c01b60ad70ffd6d28b0a59e0d098724952',0,'2026-11-09 16:42:36',63,78),
(846,'d529e4e03c6237b138740fcad3336d42ebadcb40b0afbe5b88f0c8ac6beffa8e',1,100,0,'a52b69f48058c19ff90b7b0c3806cfa9efd5b166de646abca6ae88a304a6a641',0,'2026-11-09 16:45:36',63,78),
(847,'281f283c4b94bf8962f4bcb17c8ef469902ff24fa776af825e3f517d1aabb537',0,0,0,'c506b88327eed74f9f1b24fada62c3ac0eaac0ccf095e54d04697f0d916eb88b',0,'2026-11-10 00:42:38',70,70),
(848,'d5dc162ee80643fe80d966c2ff79316e795730d319ea1375973a9d20cc762587',1,50,0,'7c6c80ccf09af7e67a038d876ebb7e20678b9d29dc2680cac9ccf37615fc771f',0,'2026-11-10 00:45:38',70,70),
(849,'9fa876ba49146e95bd5dd01bf007b7bc7218d468eed7889a5f5269d19b82e520',0,0,0,'cf1f464009cdfdead517cb7d0df5d8901fdcdb06d7658eca84ef4ea4bac33ae6',0,'2026-11-10 18:36:34',59,71),
(850,'37eeb852209958c58e931e368d6f1e41e815ebc7c7486ad16424c80c4b1d942e',0,0,0,'978e74cccd370908019d673b13e2c65723fc2cfca7ea7ba4e929e62fb361f76e',0,'2026-11-10 18:39:34',59,71),
(851,'8e20865fce824a22bc0973cb3db095d55ef1bd44d24f6b07ad8b17f5f4fd8818',0,0,0,'1a0c3a06f22f7c9b7082b788926c42c27d7da264fe144d795c90c63e99962ad0',0,'2026-11-10 18:42:34',59,71),
(852,'6d455eb81fcd7e61e1c49805eb4b90328f0a38091b32044b89176d37a07d36e4',1,85,0,'99fc38457a21143868ec499aa6c8602d247524c125ce0000494390b150b948f5',0,'2026-11-10 18:45:34',59,71),
(853,'17b4ca656d3131820a809fe9018c432f99eb1706f85a20ea9752f5ce88a70d19',1,50,0,'13ad9bbb9e2cb97019397300fea1a63ffeca25b5b2e9947bea624ab3f831bc5a',0,'2026-11-12 07:45:34',60,66),
(854,'417d07fad78440f73ca582c7c59a5a8bcebc8e88756919cdda26d2eee5cac682',0,0,0,'0cb63241d57777d557d01600c042bc1dbda74fc62befc6c436674ebb71b0b58d',0,'2026-11-12 18:42:39',71,66),
(855,'17b4ca656d3131820a809fe9018c432f99eb1706f85a20ea9752f5ce88a70d19',1,40,0,'fa653ff037f4fc45ddfce3f8f8622e1f72c53b3ac1ed5f9394296ecab60045bc',0,'2026-11-12 18:45:39',71,66),
(856,'6d455eb81fcd7e61e1c49805eb4b90328f0a38091b32044b89176d37a07d36e4',1,100,0,'bf4065b2b12d493e2330c92c15350c4925f5e0bed09387df819ae5b79495847b',0,'2026-11-12 21:45:35',61,71),
(857,'aab742a676926488c61ac09d76df4f7ca1f2655d558dd0e391de6c5302582cf3',0,0,0,'b36e88fb459459609ecdb654d1740df8949105fac128b7292d3df85efe1e920f',0,'2026-11-13 11:36:35',61,72),
(858,'150dac85236fcb2c412b383a7e81cf816ef3bdb4d948c4b951cc0d5b13fb1f0f',0,0,0,'efd4c2bb2fc979c86078a6464736143a69ab56e1d53124a3af581f8e07b0d10d',0,'2026-11-13 11:39:35',61,72),
(859,'cf8ec08f7ec9925c82f25682460a0177dac6dec3c6205ed91a2bf572a15551b5',0,0,0,'b1ca6ddbea10b603d3cdb99adae2b653ccacafb1018c46463f562d2cbe37f91a',0,'2026-11-13 11:42:35',61,72),
(860,'690022f176cc0bdc83b0b3b37db74fbcaff3d87b82387519a7cd45c1f6e00795',1,190,1,'054e1a05f65480461871b1b686967358c11852ab5af9014d38955470c0a492b2',0,'2026-11-13 11:45:35',61,72),
(861,'e4a81b34e81c713c88e1dc3df95cc49c966c57b2b83052d7e391bcacbf08d9e7',0,0,0,'a7bd2e8487c721a1ae7893ca7bcc8855ed0a3917310051cb5f065b435efe0e63',0,'2026-11-15 06:39:38',70,66),
(862,'03a5980c7c7b485ae019f660b8290006cacd093c5a1b1ba76515d69386b90a56',0,0,0,'dabd6fb5b71f820588a1b2f059ed19bfca84d721909b0b69ed30040095988ee1',0,'2026-11-15 06:42:38',70,66),
(863,'17b4ca656d3131820a809fe9018c432f99eb1706f85a20ea9752f5ce88a70d19',1,40,0,'13e6de956fd96e07c95ed42db09452342e0fe994f92a19f5cc2c24d9315154b3',0,'2026-11-15 06:45:38',70,66),
(864,'7a415bcce1e60e611627bcbbcb5f038eddaec651043b25957717a61ea1328e19',1,100,0,'830a50ff8b594deb103db7af3125151175404312fbe7a782779a55a081b4497d',0,'2026-11-15 07:45:34',60,74),
(865,'f899581ed637a331885f98a82dbf2df0d576a9ae17fefba0fe2fa91185f94a5f',0,0,0,'e8f5818c143b3b2a7141207c36f914828a97b0a8e35f37928be7d1d1380b08a3',0,'2026-11-15 13:36:35',61,76),
(866,'9e6cede6483414d5cc62c61cea31019922ce885f629e84fc6cb621c7efa4978f',0,0,0,'fa653ff037f4fc45ddfce3f8f8622e1f72c53b3ac1ed5f9394296ecab60045bc',0,'2026-11-15 13:39:35',61,76),
(867,'098c8b74966c125a52a1c22e45ea24c881ede04eb1545454d3d0338b08c4c0c0',0,0,0,'d655fed17fbf98f9cb16cc0719c8c2d20115050a3b113971b94d7021b156967a',0,'2026-11-15 13:42:35',61,76),
(868,'93285b1128a6885fcf9760bbf1b4a7e3edd59dabe9bd89f7dab79cc6b52bfa4d',1,90,1,'fc08b378a8db9c0fb5968bd72e27b688fd67b630d1b60646fad601c6f9ac81da',0,'2026-11-15 13:45:35',61,76),
(869,'595a433c35d1aa458baf787c4c87bf1ec86dddf3ed341c8a1f466c5404a00c5f',0,0,0,'1d55e508d38e1363f149432145c53c83896f9ade388d484142042dadc189d27e',0,'2026-11-16 07:36:34',60,78),
(870,'e83696c5253b54b7dd8ae9c4ddaf140601dc4e35e14f56efa81951a57276d334',0,0,0,'5907ba689f7934583b7ec5a76078cc92f76e22e61188ca474d8246525c8b2727',0,'2026-11-16 07:39:34',60,78),
(871,'7195e93e525e388f3a05d1696ab11259afa36582bef2879de26d88eb6e711626',0,0,0,'5b5156e11e13863e27de6a8ccb52fef16666deb05d5b42abdcda2cba3c7a9790',0,'2026-11-16 07:42:34',60,78),
(872,'d529e4e03c6237b138740fcad3336d42ebadcb40b0afbe5b88f0c8ac6beffa8e',1,80,0,'ca8bfc1988425d827f1e63dcbeb414a05c7721b3f128bcd58d3f73c10d8ed24a',0,'2026-11-16 07:45:34',60,78),
(873,'2242378eda6b92c3b18c9f3a1ebe6cecec91ed4cc29e3bf31d932d79cecd359c',0,0,0,'f16c1e2e6692b6417b8b0e8b45a3a049a52daea9993a02d9e9bb8b1ab0d30c52',0,'2026-11-16 08:36:36',63,74),
(874,'4b23a7dd53292bb2fd9e8633677563426f578f96cc457c30b5d9d754b4c72a0e',0,0,0,'1b7151be9f83968cb5efa24822c0119b2036684151cfcb5cb038007efeb66679',0,'2026-11-16 08:39:36',63,74),
(875,'d2da1df0c1c651fae11bdbcc1e2cb2e52995ea05b60edc7ccf64ef10e6455f99',0,0,0,'56f014eda2f945ba39621b2b18593fb9fc34ff7ca27592016e93cf4aa0c4d442',0,'2026-11-16 08:42:36',63,74),
(876,'7a415bcce1e60e611627bcbbcb5f038eddaec651043b25957717a61ea1328e19',1,85,0,'65a9da628938951eaa2cccbb29d05ca4bc3670f15e0de719d4943e70baa5d4f0',0,'2026-11-16 08:45:36',63,74),
(877,'4284cd9f4aef1810595fac06f45e07c1103a09f63c1676bdd1192c62e3a9c8ac',1,50,0,'a11c86a316d06b57d5736cc448c668c110143ff240d6000f1205e56266e669b8',0,'2026-11-16 18:45:37',68,67),
(878,'a1c239a381651157ba2be5fe40260276de2530eac40fe4e4cedc2fc8cfe07f82',0,0,0,'5cea525f02a44dbd7014c44fca96b8d3a9561c483b7378a1b1f2a9954ce9eed1',0,'2026-11-16 21:39:35',64,73),
(879,'950aa860261dd24e65c2fc8ece624fca9247466de13ee7ad571a9717b05d1ff4',0,0,0,'9ac46caaae7eec3838e57636ce4bfbf574ea37656288684723e08061fab6b1d2',0,'2026-11-16 21:42:35',64,73),
(880,'0cc471a742dbd1745b38f30a28c970e92e140954d0d171a5b11076fda7e41ac8',1,120,0,'6ad7a228120157201d564ca0a45889f888f6872f913c093b794d1ad7a8005dd7',0,'2026-11-16 21:45:35',64,73),
(881,'93285b1128a6885fcf9760bbf1b4a7e3edd59dabe9bd89f7dab79cc6b52bfa4d',1,80,0,'4b7cc2d5ac5ade7a34b401b314825b057c28fb603f6678364e82a4096e215347',0,'2026-11-17 03:45:35',64,76),
(882,'d5dc162ee80643fe80d966c2ff79316e795730d319ea1375973a9d20cc762587',1,50,0,'b2aadde93d05b391f284b306fab8984fc4ad83801afe1c16461baea5795e37ab',0,'2026-11-17 05:45:35',64,70),
(883,'d169fec98e350f6e93d1ccd7ae4524698db5f18e73b834f8c7c73e9f1244a154',0,0,0,'f89e5224694fd3cb2635284cb34e1cf9d58f5b3f88b3a6f6b35c450114fd3edc',0,'2026-11-17 14:39:37',67,67),
(884,'b122d1db09bf533b30a1980b7a7da03e4ad2c682634295783677cd14f9c5b97d',0,0,0,'a30cb3bca0fc364b87fb7543648ed7ba88456151cf24c0fb2b7efd1656d6fbff',0,'2026-11-17 14:42:37',67,67),
(885,'4284cd9f4aef1810595fac06f45e07c1103a09f63c1676bdd1192c62e3a9c8ac',1,50,0,'1d4145def85ce498fb0600070176990664b8138757009b8d957c1f3a4c38dfe4',0,'2026-11-17 14:45:37',67,67),
(886,'6fd00eb9753d27a28f8f3f81ac43131957ee5613918fcf42d0ab38b740b0c0ac',0,0,0,'830a50ff8b594deb103db7af3125151175404312fbe7a782779a55a081b4497d',0,'2026-11-18 00:36:35',64,78),
(887,'d6e6251d00e7b5b020d5dfc7b485384b7e9e3a10e4d72dd8ded55e9ad48c2669',0,0,0,'65fb5c2aa038109625101dab72db275c22bc9e41b8069c1276a335cf0f34c05a',0,'2026-11-18 00:39:35',64,78),
(888,'6ccf60ed8684ffe5103c4386c263d7c759deea83d34cfd8cf7af8e2a9f49044d',0,0,0,'27faeae79ec4bdd37bfbbef06546f726e669e9b998b887f5d13187e55cdff4c5',0,'2026-11-18 00:42:35',64,78),
(889,'d529e4e03c6237b138740fcad3336d42ebadcb40b0afbe5b88f0c8ac6beffa8e',1,100,0,'80ba71d9067945eb7d8b0d8e1f3c3f45210f6cbf02691ca815a1b43094870750',0,'2026-11-18 00:45:35',64,78),
(890,'0cc471a742dbd1745b38f30a28c970e92e140954d0d171a5b11076fda7e41ac8',1,120,0,'8318fbdfe46c5831d236ce3746085b1b189a671ddb46fbb9f2c6a8760f7decad',0,'2026-11-18 19:45:35',61,73),
(891,'6d02238521a5fc2e39a704668abf9a8e65437cc8e29a8dfde29bbfbae1ae0a3f',0,0,0,'ed3184b9ae476a81e723382ac192e9f6d720ecd6e13c7663e1b92fe2ba1e1b30',0,'2026-11-18 23:39:35',64,71),
(892,'841995ff0d139fc9c4209a53d62d63d4a53d8443233740ebe191a0d175357563',0,0,0,'6c34f8f3c984ec68802dc785154f16c48d02377848294df1adcf2d2f5ed38d6e',0,'2026-11-18 23:42:35',64,71),
(893,'6d455eb81fcd7e61e1c49805eb4b90328f0a38091b32044b89176d37a07d36e4',1,85,0,'45281cb6242e4ff3e4592033cfd5a4b80bf7dd04b3e71caaf0c7636ffec5b37a',0,'2026-11-18 23:45:35',64,71),
(894,'de9c3ca8b44c861b82265df600ffbd0e3a874c4417a593e6b2eb47452aeb3fc3',0,0,0,'dc4ec8a8aaf68703b5706f058cd98792fc06b7046bed52b6c6c68ef77fbb42c5',0,'2026-11-19 04:42:35',61,66),
(895,'17b4ca656d3131820a809fe9018c432f99eb1706f85a20ea9752f5ce88a70d19',1,50,0,'561840e027e4fc58601d37221612e6aecc5231ef89d5d1e6519ed89579502709',0,'2026-11-19 04:45:35',61,66),
(896,'0d30a9046e4692bb3ec7cbbfd1d3ed67964116da8f4bb1ae6c754fe365b2a2ef',0,0,0,'50ce6e08003b16eaf7b7bf34900ff307239565d7f9df5674659cd077b974ffd8',0,'2026-11-19 16:39:35',64,75),
(897,'3977b104f1e2e5a678ba7798c490f3db4919199055250a084f68732891f6eaeb',0,0,0,'dfed60d6fc88324d098a8e0d9553d899978a87566d480d59a9e83cc0cd453302',0,'2026-11-19 16:42:35',64,75),
(898,'0e5aaefd35a3b5ffd5764b6e04834a0b63b6b40537fc247624f46ae8580b2c85',1,220,1,'561840e027e4fc58601d37221612e6aecc5231ef89d5d1e6519ed89579502709',0,'2026-11-19 16:45:35',64,75),
(899,'08a0407d49946d600786cdf2d7da4b5d1e181a6fd6a9913063a46f7a17792ba6',0,0,0,'3a340ffc537702831a1ab43016a85f89d4993d8f0a01cbdadd7f8f0782a62595',0,'2026-11-20 04:39:34',59,78),
(900,'e0c139a087d459f8d4964f9d2ae595201127b38b0ae92e10a1b82d1c35e4f9a4',0,0,0,'cf99e0a61d42248e6efb0ef4f4eb05a5100329f5f32c69cd62ce2abac49d9448',0,'2026-11-20 04:42:34',59,78),
(901,'d529e4e03c6237b138740fcad3336d42ebadcb40b0afbe5b88f0c8ac6beffa8e',1,100,0,'2d7063a208a2a9ab87c8195edffa0e1d5b626128f1e554dd21d27a2922d19ffe',0,'2026-11-20 04:45:34',59,78),
(902,'93285b1128a6885fcf9760bbf1b4a7e3edd59dabe9bd89f7dab79cc6b52bfa4d',1,100,0,'a2547bf64acd5dcffc1a1b14d5b944d7c8141f20adef11f404be21877281ef55',0,'2026-11-20 15:45:35',62,76),
(903,'0145f7900f34501ae396a645d40c5920eb8134c5dc2e76f381592019580b796a',0,0,0,'dcf057ffc54e9ba0158a04ef8723a34326df0ae94834922b0af367fb73179050',0,'2026-11-21 17:36:34',59,70),
(904,'8fe9b8dbc9fc05981ee05578a297f32f231e5a0e9f8b9a86d66cef7412027f70',0,0,0,'e316048dcfba256af945bc8cce7d3bb4fcc7c097f9d2bca005275939cb7cb6e5',0,'2026-11-21 17:39:34',59,70),
(905,'41cb6d08a90d7dbd0deb68a5eb0b063948ff2c35eca20b46c8cc24774195bd78',0,0,0,'b62b239b0b32fbbef32efabd4b7544bb5543ba5dc4d4ab4b4e73a5068b4d784e',0,'2026-11-21 17:42:34',59,70),
(906,'d5dc162ee80643fe80d966c2ff79316e795730d319ea1375973a9d20cc762587',1,50,0,'b8fc765af956c91c264eed22632702895e2d0a8efa784c04fa7d09e121fc98f4',0,'2026-11-21 17:45:34',59,70),
(907,'885090f5e94ff4f2bf489474bae5fca54c1c3edc92020530fd8ce4ebb0b0deb5',0,0,0,'21dd9a8091a075a4729920b2dbfb6a6477681482cd1909c475eb9183c8d0d576',0,'2026-11-22 04:39:34',59,68),
(908,'1b596467e1eaccf5780ef5695bf387ad9bec2705493ac14608eccc55f72a90a3',0,0,0,'b2aadde93d05b391f284b306fab8984fc4ad83801afe1c16461baea5795e37ab',0,'2026-11-22 04:42:34',59,68),
(909,'30f8876cbe0481e6c65a1276e3c338de0bb45b394a839e93480c9e35527842d0',1,150,0,'a30cb3bca0fc364b87fb7543648ed7ba88456151cf24c0fb2b7efd1656d6fbff',0,'2026-11-22 04:45:34',59,68),
(910,'28642723853357c5066bd4e2197220121094350f8c96b8cc54cb71e951d9a469',0,0,0,'405434f0269a908fac58c1b1464ee7a5b301cd781c20d1e40e697c51580aaa79',0,'2026-11-22 08:42:35',61,78),
(911,'d529e4e03c6237b138740fcad3336d42ebadcb40b0afbe5b88f0c8ac6beffa8e',1,80,0,'a21a3d77e36266a03c39d3408bd9eca32c39a56f064bc10db128f5e46fa05760',0,'2026-11-22 08:45:35',61,78),
(912,'1dd82691685066af7a9995b77ba1a5f160bd8a49417c1d27f6dc088c7b3f5a15',0,0,0,'dcf057ffc54e9ba0158a04ef8723a34326df0ae94834922b0af367fb73179050',0,'2026-11-22 14:36:35',62,74),
(913,'496f2fd699522064f7a04db7bb004f71bdf24ca8b90162e4c55715ce5bd5bbd7',0,0,0,'06a91d9e6c69053c68acba464b4733fee35bbd7da0ca6d2d1ee066d3b7a8239a',0,'2026-11-22 14:39:35',62,74),
(914,'d791298ef8fbdde6ad5decd19cf760e649ba48d2f6859e9273ad548e2a77c855',0,0,0,'5387c4dff16b5d597e39b165b19d6eb38debaa83b232b5ba383ef2142aa73f3e',0,'2026-11-22 14:42:35',62,74),
(915,'7a415bcce1e60e611627bcbbcb5f038eddaec651043b25957717a61ea1328e19',1,85,0,'65a9da628938951eaa2cccbb29d05ca4bc3670f15e0de719d4943e70baa5d4f0',0,'2026-11-22 14:45:35',62,74),
(916,'c2f91b19860f57e59c22ec5d3e595dd8ea1cc41ab51677f62bf655b200d73e52',0,0,0,'21869bf49bdfb290c5bf9f7c605ab02aa5eda14e76a6bf17f393ef35ca049df9',0,'2026-11-22 19:42:35',61,74),
(917,'7a415bcce1e60e611627bcbbcb5f038eddaec651043b25957717a61ea1328e19',1,85,0,'003efc8e9a639d9a06b087350ee9e0b028519c2d194730e04621771730eba8b4',0,'2026-11-22 19:45:35',61,74),
(918,'4284cd9f4aef1810595fac06f45e07c1103a09f63c1676bdd1192c62e3a9c8ac',1,50,0,'2d2631271fd7861fc0632fb332f593fae3ddf9eb749c71b0e715f69422a22d57',0,'2026-11-23 08:45:35',61,67),
(919,'23d5b407b205ea3cd4142ede5cb1c94082e6e543df40d3d4b8d41448594d79be',0,0,0,'a882d23f51025169ff5fd6e07feb6961639f65b97201ac59d8f4b2e74a766550',0,'2026-11-23 14:39:34',60,68),
(920,'c5464f8ef175e4f85ce9a969fab36bc63a458902f7bce3c2af430205ba3afc1a',0,0,0,'0c983531eca3f34589056412a22144c067c097c0aea0d8f1f956a3aca36295c0',0,'2026-11-23 14:42:34',60,68),
(921,'30f8876cbe0481e6c65a1276e3c338de0bb45b394a839e93480c9e35527842d0',1,130,0,'4506237dbf68702bf5b69ae00211256647e7a2d90a6dec8d14515f7dfe7cdcfd',0,'2026-11-23 14:45:34',60,68),
(922,'0fe71bb3ad25ac97a636d2cfd247ba58c6aeb877ce12898fbd13c312a0e490c6',0,0,0,'90faac1dd2ce922566c94c4243b22096424cb585dce25ec47db18dc4e013ed35',0,'2026-11-23 14:36:35',64,66),
(923,'86c5677508e0ebed0f1cba763f9c60737eb25c9a1e759a1184684802d6e64925',0,0,0,'c0ca68ed1420599db2d4fa39a50901d15df1c0da8c0560da1ab5610f66fe36b3',0,'2026-11-23 14:39:35',64,66),
(924,'d799c4d92781e858be46fac782a5c071ec609e9029aaaf22a4bb5a90c49fbce3',0,0,0,'5cea525f02a44dbd7014c44fca96b8d3a9561c483b7378a1b1f2a9954ce9eed1',0,'2026-11-23 14:42:35',64,66),
(925,'17b4ca656d3131820a809fe9018c432f99eb1706f85a20ea9752f5ce88a70d19',1,40,0,'e316048dcfba256af945bc8cce7d3bb4fcc7c097f9d2bca005275939cb7cb6e5',0,'2026-11-23 14:45:35',64,66),
(926,'de82e46bb2fb123cf63d2d66750cec938a6e4fb3b49b24ff7b473ab8a5ee99ff',0,0,0,'a9d516ad96427ba5b78f932b5f422a0f4e20c0d752821268e640c0f6bf15e9e5',0,'2026-11-24 09:39:36',63,70),
(927,'8f8ee137ffc2f9adba0d39fc50923969344a68625d1b1e9dc06ec4e38346af81',0,0,0,'b1ca6ddbea10b603d3cdb99adae2b653ccacafb1018c46463f562d2cbe37f91a',0,'2026-11-24 09:42:36',63,70),
(928,'d5dc162ee80643fe80d966c2ff79316e795730d319ea1375973a9d20cc762587',1,50,0,'dfed60d6fc88324d098a8e0d9553d899978a87566d480d59a9e83cc0cd453302',0,'2026-11-24 09:45:36',63,70),
(929,'4284cd9f4aef1810595fac06f45e07c1103a09f63c1676bdd1192c62e3a9c8ac',1,50,0,'4506237dbf68702bf5b69ae00211256647e7a2d90a6dec8d14515f7dfe7cdcfd',0,'2026-11-24 11:45:37',65,67),
(930,'4181d343f71cfd70d9d619f59027219c7cfc1750f69bafa6a10dd799197c6bfd',0,0,0,'3c87ffa9440ffae850828416edbedeeb44ebfdcad2d579acd13338d5fdc694ef',0,'2026-11-24 13:39:35',61,70),
(931,'9a40e3bc4bfd55a549176a68a8db53224861d27049a2f44f9084977ebf0b86f3',0,0,0,'1ed00bdb0fd3b711211e5f3b7e6642d5be66633d47a0d3b1de1c7e8e213be263',0,'2026-11-24 13:42:35',61,70),
(932,'d5dc162ee80643fe80d966c2ff79316e795730d319ea1375973a9d20cc762587',1,50,0,'3ca16678600b27f5d43060573c217cd1d93cc65a242b49546cd7dc037dd0c7c0',0,'2026-11-24 13:45:35',61,70),
(933,'b7eb45a091b1683e09697e79d203994de768c271936ef634ee30f78bac841a76',0,0,0,'444da1be4bec731ac53bbbbf107271a8db9fba323218dd7c8eff7de68d1a8ea3',0,'2026-11-24 22:42:34',60,69),
(934,'d2fe102b02a7398c1a9a0e32d09a2076457a604bef38f95910b8b5b0ea5f1e3f',1,245,1,'2dfe02aefe5d928eb22f8165a379ff1575ee0e3367bfdd91dba484a685e9bdef',0,'2026-11-24 22:45:34',60,69),
(935,'5ebb7a58e5f8c86363fc262f3a92c5f590302ea049986693b510f8275107308c',0,0,0,'fb2ec6358dc710cbe5e24cd33e60974d2283254f36bbb0628ecb0ad53f009c3d',0,'2026-11-25 14:39:37',68,66),
(936,'381e1120a5d93e6a25d1d88f1ab7aae2010a99b582c0611d6f0767fdad05a088',0,0,0,'dc4ec8a8aaf68703b5706f058cd98792fc06b7046bed52b6c6c68ef77fbb42c5',0,'2026-11-25 14:42:37',68,66),
(937,'17b4ca656d3131820a809fe9018c432f99eb1706f85a20ea9752f5ce88a70d19',1,50,0,'b8fc765af956c91c264eed22632702895e2d0a8efa784c04fa7d09e121fc98f4',0,'2026-11-25 14:45:37',68,66),
(938,'0c5db645586ab2a963c8d035feb64a66ee18db0e34efe668f6440da180e3e68b',0,0,0,'d0af7ba6f8815e7bdf840c2cf4f1f55767076b17cdf15f6155551ac2f891f17e',0,'2026-11-26 19:36:37',68,70),
(939,'23d81b1fee4bdd0b53eaf3cd75fdbc239612ff6fc65c2be9451b17309d6261db',0,0,0,'f16c1e2e6692b6417b8b0e8b45a3a049a52daea9993a02d9e9bb8b1ab0d30c52',0,'2026-11-26 19:39:37',68,70),
(940,'b742474aa4862afabde2bdf9fd32feee182b7f9d941fb157d63eb130a3c5836f',0,0,0,'8bd11a4c6fd4daf6f94f260e01ab7625aaa692c7aa2d3d540509ce737508823a',0,'2026-11-26 19:42:37',68,70),
(941,'d5dc162ee80643fe80d966c2ff79316e795730d319ea1375973a9d20cc762587',1,40,0,'3cc535ca26ffd2c1fdaab660ad8ecbea9572c1618262501d395b72de6b5b7c6d',0,'2026-11-26 19:45:37',68,70),
(942,'614a74252b4cc7978898e8ba4e0475ee65af8e2f1377d494513decf046eb1c7b',0,0,0,'1972e9bb0905cd741722a0b68fab6c5d6342127724b35b8357aebdd4b02f86af',0,'2026-11-27 01:36:36',63,76),
(943,'ead0c37e4e3a991abcabfa51e3272821cc92b45c16c8c3718d1a66f0984e44e7',0,0,0,'b3ccee153124be18197f80ee638dbd0c678e3c6a709250e44854ce812ec3a8d0',0,'2026-11-27 01:39:36',63,76),
(944,'5776e76ca12a334083b667e346d48cca19277de46597791e314642f40cd13476',0,0,0,'f1621237f203459e17c1b9ee528bb3b50d191fdaab9809167ea3dbe40035db31',0,'2026-11-27 01:42:36',63,76),
(945,'93285b1128a6885fcf9760bbf1b4a7e3edd59dabe9bd89f7dab79cc6b52bfa4d',1,100,0,'21869bf49bdfb290c5bf9f7c605ab02aa5eda14e76a6bf17f393ef35ca049df9',0,'2026-11-27 01:45:36',63,76),
(946,'5b93332d655694c40f780b9a11ac7ac2a8aa3c80ad96e183506075e9bf79774c',0,0,0,'9342dc67f544ab4e51fe50deb2331c8e7e8209d457ed501b9bb26bd92c37e6eb',0,'2026-11-27 04:39:35',64,74),
(947,'43a2f991fb8bb9a60df2f86480e86c510b033ed3fba2b0d39c3c38d7bed12157',0,0,0,'8d84342353fa73bc532ab869362910ccf786522c6757b7423fe308b764b933e4',0,'2026-11-27 04:42:35',64,74),
(948,'7a415bcce1e60e611627bcbbcb5f038eddaec651043b25957717a61ea1328e19',1,85,0,'e1c0f21b9ebabc9a8388b6db1679252f24aeba00a80c856754fa09f11eb1df11',0,'2026-11-27 04:45:35',64,74),
(949,'e2ad7b50483ead432ab1859eb515af6c2f7a836d0a898b989424a1e62f0e962a',0,0,0,'b3ccee153124be18197f80ee638dbd0c678e3c6a709250e44854ce812ec3a8d0',0,'2026-11-27 05:42:34',60,73),
(950,'0cc471a742dbd1745b38f30a28c970e92e140954d0d171a5b11076fda7e41ac8',1,150,0,'4897c3f19c46521e2234bd7ac306ca7f7c5440eabf0dd6f1d27cced729114e34',0,'2026-11-27 05:45:34',60,73),
(951,'fcc5533d80afbde6828a699e237d530a75097a0ccaacc138a1eac0496d1aa4fc',0,0,0,'e7f7d8bfb5b0fd1ce4f5acc19ea1cf5c2d894cbd5cd4260b61db6e7f5e85df8e',0,'2026-11-27 20:42:35',64,72),
(952,'690022f176cc0bdc83b0b3b37db74fbcaff3d87b82387519a7cd45c1f6e00795',1,200,0,'c8945ed04cdd5b1c3f9c5372daffb4ed3000e3c101aa67491c531969b05c28a4',0,'2026-11-27 20:45:35',64,72),
(953,'7becebd5a13d66ff5eafedf8169d9e34238f3c96afd811627134fad51da7bb86',0,0,0,'dabd6fb5b71f820588a1b2f059ed19bfca84d721909b0b69ed30040095988ee1',0,'2026-11-27 21:39:34',60,71),
(954,'bb8837dd6dcd494525f333b39e0d20c81cc57352ac082a079cdc4ddef6ca1f87',0,0,0,'5cea525f02a44dbd7014c44fca96b8d3a9561c483b7378a1b1f2a9954ce9eed1',0,'2026-11-27 21:42:34',60,71),
(955,'6d455eb81fcd7e61e1c49805eb4b90328f0a38091b32044b89176d37a07d36e4',1,100,0,'50ce6e08003b16eaf7b7bf34900ff307239565d7f9df5674659cd077b974ffd8',0,'2026-11-27 21:45:34',60,71),
(956,'0e5aaefd35a3b5ffd5764b6e04834a0b63b6b40537fc247624f46ae8580b2c85',1,170,0,'5a840b522b9e1621108094e9dc07e5170cab4060894725b0d285663ea3583724',0,'2026-11-28 14:45:34',60,75),
(957,'feea8f22cd5b926f50964477d33713d0d3b6a21131970d63ff134c5a5fd73b3a',0,0,0,'e713d1c5a5f56c003c89cf29ddac6b916d4e0d927fde2f3fc2db0d19f353fb8c',0,'2026-11-29 14:39:37',65,74),
(958,'78cc4e2640a59238c2da81fc6f7879da6593658af1b9176a9173b904b883c5b5',0,0,0,'b36e88fb459459609ecdb654d1740df8949105fac128b7292d3df85efe1e920f',0,'2026-11-29 14:42:37',65,74),
(959,'7a415bcce1e60e611627bcbbcb5f038eddaec651043b25957717a61ea1328e19',1,100,0,'00e19f07458610a5ae7f7d7f8ffbdbfe2340e7262e0d7eb3ebd3c698a141381a',0,'2026-11-29 14:45:37',65,74),
(960,'283d4ff6af2f22705c1311a3d65c5de38493542c445a1a4f5fbd01b18a00cf97',0,0,0,'0188df53dce2ce08b2f9160be765929cd1df360394469367d077debd9cbe25d3',0,'2026-11-29 19:36:36',66,67),
(961,'3b98d49c4b7fc509dd6b391cc17dd3ce3c79b2df951ebae5358732f555a4bbf2',0,0,0,'29caedddd434965efafb65c56fa6b78122e13a68315cf74a8e069078025df03f',0,'2026-11-29 19:39:36',66,67),
(962,'fa3583e996b7f9a3f568141e0c6ed18cc657892d08e25e71781de63f09f4e31b',0,0,0,'efd4c2bb2fc979c86078a6464736143a69ab56e1d53124a3af581f8e07b0d10d',0,'2026-11-29 19:42:36',66,67),
(963,'4284cd9f4aef1810595fac06f45e07c1103a09f63c1676bdd1192c62e3a9c8ac',1,40,0,'91e36abd8ae1a39872b19ee4a9b4c5b9d21fb3f7da1843b5eb4d3ea0c44d9703',0,'2026-11-29 19:45:36',66,67),
(964,'e8c64699957b0685a6ff7044dc29012772c4f356d994a840b0b3205c9eb8332f',0,0,0,'d3f3e111ab330206d68469834c9ccee315a9b1b37badb1fefd5d6e68cbacb2ac',0,'2026-11-30 07:39:35',64,67),
(965,'00357c138feef3adfaf507ad4e516c2ebf5eefbc29810abf0b73f96a285a0ace',0,0,0,'8168523f503ab8fc2063242c8fae5f4b55c92b4e49d325cc0b770d029cdf68f8',0,'2026-11-30 07:42:35',64,67),
(966,'4284cd9f4aef1810595fac06f45e07c1103a09f63c1676bdd1192c62e3a9c8ac',1,40,0,'2f9741899246435be24c95e300e75672715f4f9cde9435e92bd56d3a7c3ec7ab',0,'2026-11-30 07:45:35',64,67),
(967,'3e7eb225115c816cd697d73040b98c286a65176ca0eecb0e389f1d51e1548299',0,0,0,'2a5ddbc6d2d5a6589dbc4420ce42e9300025935ecda58cede0db335a2ab4676f',0,'2026-11-30 08:36:36',63,71),
(968,'f687cc05aa8b8d81ec018ec1e50e4ffcc706b5accc5f3a44857f013408aab1dd',0,0,0,'830a50ff8b594deb103db7af3125151175404312fbe7a782779a55a081b4497d',0,'2026-11-30 08:39:36',63,71),
(969,'6730d0c79404da11583d1e1df66dc714f0308fb6c88657ed66b4e47ae3ec8d91',0,0,0,'9342dc67f544ab4e51fe50deb2331c8e7e8209d457ed501b9bb26bd92c37e6eb',0,'2026-11-30 08:42:36',63,71),
(970,'6d455eb81fcd7e61e1c49805eb4b90328f0a38091b32044b89176d37a07d36e4',1,100,0,'e713d1c5a5f56c003c89cf29ddac6b916d4e0d927fde2f3fc2db0d19f353fb8c',0,'2026-11-30 08:45:36',63,71),
(971,'68020384711702ecca34489d84bb2cd45da68f6582a08629dfdefb209b72b27b',0,0,0,'04f084fd8488b1eca75a6536b9029934e5d4a054100baf9af66ab9e5bd55c782',0,'2026-11-30 15:36:36',66,76),
(972,'484e3b9596c0aa1239a9cdeda11408c10ca4c0437714b23e84a94e731a657fed',0,0,0,'5cea525f02a44dbd7014c44fca96b8d3a9561c483b7378a1b1f2a9954ce9eed1',0,'2026-11-30 15:39:36',66,76),
(973,'17111c919dc552b542f127b417169a5f6d0fac86add3ec30469e1da33e21b48a',0,0,0,'2a5ddbc6d2d5a6589dbc4420ce42e9300025935ecda58cede0db335a2ab4676f',0,'2026-11-30 15:42:36',66,76),
(974,'93285b1128a6885fcf9760bbf1b4a7e3edd59dabe9bd89f7dab79cc6b52bfa4d',1,80,0,'a30cb3bca0fc364b87fb7543648ed7ba88456151cf24c0fb2b7efd1656d6fbff',0,'2026-11-30 15:45:36',66,76),
(975,'17b4ca656d3131820a809fe9018c432f99eb1706f85a20ea9752f5ce88a70d19',1,50,0,'498c62ada76440bed5a1a3ff5e89c3c3e7c08d96793c76676c4396898fe426a8',0,'2026-11-30 20:45:37',65,66),
(976,'6546e0c73944ae213a593c6bb43525dda708d7f54a3ea5e57f66c903ce3a975f',0,0,0,'f89e5224694fd3cb2635284cb34e1cf9d58f5b3f88b3a6f6b35c450114fd3edc',0,'2026-12-01 02:39:36',66,71),
(977,'d018226a2e968d563d3a25ec03e12533dab57a2d0abf0aef4f9581864c7d7338',0,0,0,'9f1e6b9c0e5417e5cdc8fe3e9f15d952be8a98c7c6964174fc3470eda9a957bd',0,'2026-12-01 02:42:36',66,71),
(978,'6d455eb81fcd7e61e1c49805eb4b90328f0a38091b32044b89176d37a07d36e4',1,100,0,'0b0f4aa2bd7c75a64a6dfbe6cc3eb70ca2bcfac0616775cbb728f668c81b9509',0,'2026-12-01 02:45:36',66,71),
(979,'23a47dfe3b9e542555cdff1874e5bd39cc4b116646bb9256bfa30d062f25f0a3',0,0,0,'4d7930d3ae5b9c7413c64eb2628d4204922a94ea796d5d62df23d4fc992dc919',0,'2026-12-01 10:36:36',66,74),
(980,'e8edf87e73694072f12b09d8f662c33588fc58ea8ea28ea14aba9548febaa444',0,0,0,'0b0f4aa2bd7c75a64a6dfbe6cc3eb70ca2bcfac0616775cbb728f668c81b9509',0,'2026-12-01 10:39:36',66,74),
(981,'de365d59721bb9b7fe0d97a6b7c7e7ce29d37a4a51074b231c9fed4fa1afc7de',0,0,0,'6b1bcc76a1c467986f6c6d92fe5b6a81e18cc7f7eadb5aad192dbcea6f82eeba',0,'2026-12-01 10:42:36',66,74),
(982,'7a415bcce1e60e611627bcbbcb5f038eddaec651043b25957717a61ea1328e19',1,100,0,'3c87ffa9440ffae850828416edbedeeb44ebfdcad2d579acd13338d5fdc694ef',0,'2026-12-01 10:45:36',66,74),
(983,'6fc60e072136980054b3f88044379a2d0f25816129efdd95b95522255d52c45f',0,0,0,'e00907dafccd9a14c54b33168bd1e09584d0d903a0ae8c92d7465063cbde420f',0,'2026-12-01 11:42:34',60,72),
(984,'690022f176cc0bdc83b0b3b37db74fbcaff3d87b82387519a7cd45c1f6e00795',1,200,0,'75edaf3f72db12ec616dd7b20ee5af59b0f70eff59f76dae5330663d7b39da10',0,'2026-12-01 11:45:34',60,72),
(985,'d5dc162ee80643fe80d966c2ff79316e795730d319ea1375973a9d20cc762587',1,50,0,'31741daadf4b4ef8bf475c3dde79c8304582c35a0189053de5143b891977c615',0,'2026-12-01 18:45:36',66,70),
(986,'30f8876cbe0481e6c65a1276e3c338de0bb45b394a839e93480c9e35527842d0',1,130,0,'725cb604a661f92dfe389ec7e4dca6bcbff0315af545f7c578139b37d7ae4ef4',0,'2026-12-02 07:45:35',61,68),
(987,'76e709236ea7cad35d361c834b90eae6f22c796f51262933cf4aeb592df53c31',0,0,0,'8168523f503ab8fc2063242c8fae5f4b55c92b4e49d325cc0b770d029cdf68f8',0,'2026-12-02 18:36:35',64,68),
(988,'e8ef2e5718e813e1e790d08469a4607ac6acee8a3d4561c08f5de506e610b5f5',0,0,0,'2d7063a208a2a9ab87c8195edffa0e1d5b626128f1e554dd21d27a2922d19ffe',0,'2026-12-02 18:39:35',64,68),
(989,'737aa1dca4219ca11eb227821bff9f480e98747bd2128a6716996467e1e8f0f6',0,0,0,'e85ebc2df8cd982a7a3c26bab419c141b9ed53365ef38cf07cd2f35265f76ec9',0,'2026-12-02 18:42:35',64,68),
(990,'30f8876cbe0481e6c65a1276e3c338de0bb45b394a839e93480c9e35527842d0',1,150,0,'0f6b9e8a325e000b3179e734d926741101c65871ca35d9d9627133679f8cb997',0,'2026-12-02 18:45:35',64,68),
(991,'ae531671af5adc35eebe707d5cd65665435218557f44c68a5ceaeee6400ef860',0,0,0,'7abc6f7022ff4bb6a72bfe329c4c83e07b6edafae1361f3a82bab1edc43a0a18',0,'2026-12-04 05:39:37',65,71),
(992,'aaece0ab59321097add2e22e3ed7274017a37cc04fe523a5bdaa0decd1cd6d71',0,0,0,'e8f5818c143b3b2a7141207c36f914828a97b0a8e35f37928be7d1d1380b08a3',0,'2026-12-04 05:42:37',65,71),
(993,'6d455eb81fcd7e61e1c49805eb4b90328f0a38091b32044b89176d37a07d36e4',1,85,0,'0b87d3cea5005f11812524fc48445832f53a715b83d0eed11c95b60bc17270b2',0,'2026-12-04 05:45:37',65,71);
/*!40000 ALTER TABLE `submission` ENABLE KEYS */;
DROP TABLE IF EXISTS `team`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `team` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(40) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `invite_code` varchar(16) NOT NULL,
  `created_at` datetime NOT NULL,
  `captain_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UNIQ_C4E0A61F5E237E06` (`name`),
  UNIQUE KEY `UNIQ_C4E0A61F6F21F112` (`invite_code`),
  KEY `IDX_C4E0A61F3346729B` (`captain_id`),
  CONSTRAINT `FK_C4E0A61F3346729B` FOREIGN KEY (`captain_id`) REFERENCES `user` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `team` DISABLE KEYS */;
INSERT INTO `team` VALUES
(18,'Root Rangers','On sudo, donc on est.','3B4982FC','2026-12-04 13:45:39',60),
(19,'Les Chiffreurs','Tout est XOR.','B91FB2AD','2026-12-04 13:45:39',63),
(20,'Packet Pirates','Ahoy, Wireshark !','702A4D60','2026-12-04 13:45:39',65),
(21,'Null Pointers',NULL,'164C026E','2026-12-04 13:45:39',67);
/*!40000 ALTER TABLE `team` ENABLE KEYS */;
DROP TABLE IF EXISTS `user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `user` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(180) NOT NULL,
  `pseudo` varchar(30) NOT NULL,
  `roles` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`roles`)),
  `password` varchar(255) NOT NULL,
  `is_blocked` tinyint(1) NOT NULL,
  `score` int(11) NOT NULL,
  `created_at` datetime NOT NULL,
  `last_login_at` datetime DEFAULT NULL,
  `last_solve_at` datetime DEFAULT NULL,
  `team_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UNIQ_8D93D649E7927C74` (`email`),
  UNIQUE KEY `UNIQ_8D93D64986CC499D` (`pseudo`),
  KEY `IDX_8D93D649296CD8AE` (`team_id`),
  CONSTRAINT `FK_8D93D649296CD8AE` FOREIGN KEY (`team_id`) REFERENCES `team` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=72 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `user` DISABLE KEYS */;
INSERT INTO `user` VALUES
(58,'admin@cyberlearn.local','admin','[\"ROLE_ADMIN\"]','$2y$13$RQT9Ks2tJUpwAech0gmMpuPi698jomTyztWS5B5fmzF/7w3pDS4V6',0,0,'2026-09-20 13:45:33',NULL,NULL,NULL),
(59,'alice@cyberlearn.local','alice','[]','$2y$13$c37eY9c8N4/SotI0VsbkputU75I2OBppHgeDxuiZUMF3ePyNji0vm',0,720,'2026-10-18 04:45:34','2026-12-01 13:45:34','2026-11-22 04:45:34',NULL),
(60,'n3o@etudiant.example','n3o','[]','$2y$13$fWS8mzq82YnXpHkEwYYHy.MeShB0GlIFIziQ2Hwq4afhDukx4gsWO',0,1275,'2026-11-07 04:45:34','2026-11-30 13:45:35','2026-12-01 11:45:34',18),
(61,'tr1nity@etudiant.example','tr1nity','[]','$2y$13$CRaMeCfpJBgk1B/ZIL0MsOemeBH9mnQbFLhHIwkGuICIHEXIusF5S',0,945,'2026-11-05 21:45:35','2026-12-02 13:45:35','2026-12-02 07:45:35',18),
(62,'b1tfl1p@etudiant.example','b1tfl1p','[]','$2y$13$V0NDkLWbAtjv.5.UYzIB/uiB6BiiONmgr3pTlz1yGBtppz/jqC0Kq',0,580,'2026-10-20 11:45:35','2026-12-02 13:45:35','2026-11-22 14:45:35',18),
(63,'crypt0queen@etudiant.example','crypt0queen','[]','$2y$13$IXI9uF3A4F8x.wme6/VK8Oi1kZ0aiqgjpxufayipn9wMyO1vabsKG',0,475,'2026-11-08 08:45:36','2026-11-29 13:45:37','2026-11-30 08:45:36',19),
(64,'z3r0day@etudiant.example','z3r0day','[]','$2y$13$40/E5Vz.OftxmyMKdM.6xuVoD.BSnyx4vj/2V.9Er22/JKP19AE/W',0,1170,'2026-11-15 06:45:35','2026-12-04 13:45:36','2026-12-02 18:45:35',19),
(65,'packet.sniffer@etudiant.example','packet_sniffer','[]','$2y$13$817MDdHb5QjZ9zjQTOgsxet6krp/fnTC2JUplae154XmBEXjRPky6',0,285,'2026-11-21 04:45:37','2026-11-29 13:45:37','2026-12-04 05:45:37',20),
(66,'h4ckm4n@etudiant.example','h4ckm4n','[]','$2y$13$M4s0TqUEgQRR.dzcge.34OFgAaUKd2DHcFpR89uR0JZ1L6lFThqoe',0,370,'2026-11-29 01:45:36','2026-12-01 13:45:36','2026-12-01 18:45:36',20),
(67,'r00tk1t@etudiant.example','r00tk1t','[]','$2y$13$OaH8XvfW0bMYRtTAlTe4zOv2ofbI21Ph4uGIYN1VzGKWXlk.VETQm',0,190,'2026-09-27 21:45:37','2026-12-01 13:45:37','2026-11-17 14:45:37',21),
(68,'sh4d0w@etudiant.example','sh4d0w','[]','$2y$13$5QYJdBu4.qxCK1L4hsOksO/b37mkWt0u8LJjbltng2snRAVenuv9O',0,140,'2026-10-27 01:45:37','2026-12-04 13:45:38','2026-11-26 19:45:37',21),
(69,'byte.bandit@etudiant.example','byte_bandit','[]','$2y$13$0mfLlJFS.ma20B2pu6L2xeDNCUV7oVIDMM0ympdnIDmFzXNQGUrf2',0,100,'2026-10-18 04:45:38','2026-12-01 13:45:38','2026-11-07 12:45:38',NULL),
(70,'l0gw4tch3r@etudiant.example','l0gw4tch3r','[]','$2y$13$V4fe7HaVIGFHjq5rdKRK5u5UVbrDNYDxQsb46fh9N3D9.MjgHBJ9G',0,200,'2026-10-25 10:45:38','2026-11-30 13:45:39','2026-11-15 06:45:38',20),
(71,'stegosaure@etudiant.example','stegosaure','[]','$2y$13$Qtj/QY3r9LlWBQz5qeNlJuBW3p2SdGk93seXQ.382p6aJkPAmQtQ2',1,40,'2026-10-28 05:45:39','2026-11-29 13:45:39','2026-11-12 18:45:39',NULL);
/*!40000 ALTER TABLE `user` ENABLE KEYS */;
DROP TABLE IF EXISTS `user_badge`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_badge` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `earned_at` datetime NOT NULL,
  `user_id` int(11) NOT NULL,
  `badge_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_user_badge` (`user_id`,`badge_id`),
  KEY `IDX_1C32B345A76ED395` (`user_id`),
  KEY `IDX_1C32B345F7A2C2FC` (`badge_id`),
  CONSTRAINT `FK_1C32B345A76ED395` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE CASCADE,
  CONSTRAINT `FK_1C32B345F7A2C2FC` FOREIGN KEY (`badge_id`) REFERENCES `badge` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=235 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `user_badge` DISABLE KEYS */;
INSERT INTO `user_badge` VALUES
(188,'2026-11-25 13:45:40',59,41),
(189,'2026-11-23 13:45:40',59,42),
(190,'2026-11-20 13:45:40',59,44),
(191,'2026-11-27 13:45:40',59,45),
(192,'2026-11-17 13:45:40',59,46),
(193,'2026-11-17 13:45:40',59,48),
(194,'2026-11-29 13:45:40',59,49),
(195,'2026-12-03 13:45:40',60,41),
(196,'2026-11-15 13:45:40',60,42),
(197,'2026-11-19 13:45:40',60,43),
(198,'2026-11-22 13:45:40',60,44),
(199,'2026-11-18 13:45:40',60,45),
(200,'2026-11-15 13:45:40',60,46),
(201,'2026-11-21 13:45:40',60,48),
(202,'2026-11-18 13:45:40',60,49),
(203,'2026-11-23 13:45:40',61,41),
(204,'2026-11-17 13:45:40',61,42),
(205,'2026-11-24 13:45:40',61,43),
(206,'2026-11-27 13:45:40',61,44),
(207,'2026-11-27 13:45:40',61,45),
(208,'2026-11-28 13:45:40',61,46),
(209,'2026-11-19 13:45:40',61,48),
(210,'2026-12-02 13:45:40',62,41),
(211,'2026-11-17 13:45:40',62,42),
(212,'2026-11-24 13:45:40',62,44),
(213,'2026-11-29 13:45:40',62,46),
(214,'2026-11-28 13:45:40',62,48),
(215,'2026-11-21 13:45:40',64,41),
(216,'2026-12-03 13:45:40',64,42),
(217,'2026-11-17 13:45:40',64,43),
(218,'2026-12-04 13:45:40',64,44),
(219,'2026-11-17 13:45:40',64,45),
(220,'2026-11-24 13:45:40',64,46),
(221,'2026-11-25 13:45:40',64,48),
(222,'2026-11-14 13:45:40',64,49),
(223,'2026-11-14 13:45:40',64,50),
(224,'2026-11-25 13:45:40',66,41),
(225,'2026-11-29 13:45:40',66,42),
(226,'2026-11-30 13:45:40',63,41),
(227,'2026-11-27 13:45:40',63,42),
(228,'2026-11-26 13:45:40',65,41),
(229,'2026-11-23 13:45:40',67,41),
(230,'2026-12-01 13:45:40',68,41),
(231,'2026-11-26 13:45:40',69,41),
(232,'2026-11-17 13:45:40',70,41),
(233,'2026-11-24 13:45:40',70,48),
(234,'2026-11-14 13:45:40',71,41);
/*!40000 ALTER TABLE `user_badge` ENABLE KEYS */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;


SET FOREIGN_KEY_CHECKS=1;
