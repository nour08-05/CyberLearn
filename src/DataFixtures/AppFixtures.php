<?php

namespace App\DataFixtures;

use App\Entity\AuditLog;
use App\Entity\Badge;
use App\Entity\Category;
use App\Entity\Challenge;
use App\Entity\Course;
use App\Entity\CourseSession;
use App\Entity\Enrollment;
use App\Entity\Hint;
use App\Entity\HintUnlock;
use App\Entity\Submission;
use App\Entity\Team;
use App\Entity\User;
use App\Entity\UserBadge;
use App\Enum\BadgeRule;
use App\Enum\ChallengeStatus;
use App\Enum\Difficulty;
use App\Enum\EnrollmentStatus;
use App\Enum\Level;
use App\Enum\SessionMode;
use App\Service\FlagHasher;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

/**
 * Données de démonstration réalistes : 6 catégories, 6 cours, 15 défis solvables,
 * 14 utilisateurs, 4 équipes, réservations, soumissions et badges.
 *
 * Comptes : admin@cyberlearn.local / Admin@CyberLearn2026
 *           alice@cyberlearn.local / Alice@CyberLearn2026
 */
class AppFixtures extends Fixture
{
    private const FILES = __DIR__.'/../../fixtures/files';

    public function __construct(
        private readonly UserPasswordHasherInterface $passwordHasher,
        private readonly FlagHasher $flagHasher,
        private readonly string $uploadDir,
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        mt_srand(2026);
        $fs = new Filesystem();
        foreach (['courses', 'challenges', 'badges'] as $dir) {
            $fs->mkdir($this->uploadDir.'/'.$dir);
        }

        // ---------- Catégories ----------
        $cats = [];
        foreach ([
            ['Web', 'web', 'globe2', 'cyan', 'Vulnérabilités des applications web : injections, XSS, contrôle d\'accès, sessions.'],
            ['Cryptographie', 'cryptographie', 'key', 'violet', 'Chiffrements classiques et modernes, encodages, hachage.'],
            ['Forensics', 'forensics', 'search', 'green', 'Analyse de traces : journaux, dumps mémoire, fichiers suspects.'],
            ['Réseau', 'reseau', 'hdd-network', 'blue', 'Captures de trafic, protocoles, exfiltration.'],
            ['Stéganographie', 'steganographie', 'image', 'pink', 'Informations cachées dans des images ou du texte.'],
            ['Développement sécurisé', 'dev-securise', 'code-slash', 'orange', 'Bonnes pratiques pour écrire du code robuste.'],
        ] as [$name, $slug, $icon, $color, $desc]) {
            $c = (new Category())->setName($name)->setSlug($slug)->setIcon($icon)->setColor($color)->setDescription($desc);
            $manager->persist($c);
            $cats[$slug] = $c;
        }

        // ---------- Cours + sessions ----------
        $courses = [];
        foreach ($this->courseData() as $slug => [$title, $cat, $level, $hours, $summary, $content]) {
            $course = (new Course())->setTitle($title)->setSlug($slug)->setCategory($cats[$cat])->setLevel($level)
                ->setDurationHours($hours)->setSummary($summary)->setContent($content)->setIsPublished(true)
                ->setPublishedAt(new \DateTimeImmutable('-'.mt_rand(20, 80).' days'));
            $stored = $slug.'-'.bin2hex(random_bytes(6)).'.pdf';
            $fs->copy(self::FILES.'/courses/'.$slug.'.pdf', $this->uploadDir.'/courses/'.$stored, true);
            $course->setSupportFile($stored)->setSupportOriginalName($slug.'.pdf');
            $manager->persist($course);
            $courses[$slug] = $course;

            // une session passée, deux à venir (dont une presque pleine)
            foreach ([[-12, 20], [mt_rand(4, 10), mt_rand(0, 1) ? 6 : 15], [mt_rand(18, 40), 25]] as $i => [$days, $cap]) {
                $start = (new \DateTimeImmutable("$days days"))->setTime([9, 14, 18][$i], 0);
                $s = (new CourseSession())->setStartAt($start)->setEndAt($start->modify('+'.min($hours, 8).' hours'))
                    ->setCapacity($cap)->setMode($i % 2 ? SessionMode::ONSITE : SessionMode::ONLINE)
                    ->setLocation($i % 2 ? 'Salle B204 — Campus' : 'Visio (lien envoyé après réservation)')
                    ->setTrainer(['Dr. Nadia Benali', 'Karim Haddad', 'Sophie Laurent'][$i]);
                $course->addSession($s);
                $manager->persist($s);
            }
        }
        // un cours en brouillon pour la démo admin
        $draft = (new Course())->setTitle('Reverse engineering (à venir)')->setSlug('reverse-engineering')->setCategory($cats['forensics'])
            ->setLevel(Level::ADVANCED)->setDurationHours(12)->setSummary('Désassembler un binaire et comprendre son fonctionnement.')
            ->setContent("## Bientôt disponible\n\nCe cours est en préparation.")->setIsPublished(false);
        $manager->persist($draft);

        // ---------- Défis ----------
        $challenges = [];
        foreach ($this->challengeData() as $slug => $d) {
            $ch = (new Challenge())->setTitle($d['title'])->setSlug($slug)->setCategory($cats[$d['cat']])
                ->setCourse($d['course'] ? $courses[$d['course']] : null)->setDifficulty($d['diff'])->setPoints($d['points'])
                ->setStatement($d['statement'])->setFlagHash($this->flagHasher->hash($d['flag']))
                ->setStatus($d['status'] ?? ChallengeStatus::PUBLISHED);
            if ($d['file']) {
                $ext = pathinfo($d['file'], \PATHINFO_EXTENSION);
                $stored = bin2hex(random_bytes(12)).'.'.$ext;
                $fs->copy(self::FILES.'/challenges/'.$d['file'], $this->uploadDir.'/challenges/'.$stored, true);
                $ch->setAttachment($stored)->setAttachmentOriginalName($d['file']);
            }
            foreach ($d['hints'] as $i => [$text, $cost]) {
                $ch->addHint((new Hint())->setContent($text)->setCost($cost)->setPosition($i + 1));
            }
            $manager->persist($ch);
            $challenges[$slug] = $ch;
        }

        // ---------- Badges ----------
        $badges = [];
        foreach ([
            ['Premier flag', 'Capturer son tout premier flag.', 'flag-fill', BadgeRule::FIRST_SOLVE, 1, null],
            ['Chasseur', 'Résoudre 5 défis.', 'crosshair', BadgeRule::SOLVES_TOTAL, 5, null],
            ['Vétéran', 'Résoudre 10 défis.', 'shield-fill-check', BadgeRule::SOLVES_TOTAL, 10, null],
            ['Expert Web', 'Résoudre 3 défis Web.', 'globe2', BadgeRule::SOLVES_IN_CATEGORY, 3, 'web'],
            ['Cryptographe', 'Résoudre 3 défis de cryptographie.', 'key-fill', BadgeRule::SOLVES_IN_CATEGORY, 3, 'cryptographie'],
            ['Centurion', 'Atteindre 500 points.', 'lightning-charge-fill', BadgeRule::TOTAL_POINTS, 500, null],
            ['Élite', 'Atteindre 1 500 points.', 'gem', BadgeRule::TOTAL_POINTS, 1500, null],
            ['Premier sang', 'Être le premier à résoudre un défi.', 'droplet-fill', BadgeRule::FIRST_BLOOD, 1, null],
            ['Sans filet', 'Résoudre 5 défis sans aucun indice.', 'eye-slash-fill', BadgeRule::NO_HINT_SOLVES, 5, null],
            ['Diplômé', 'Terminer un cours à 100 %.', 'mortarboard-fill', BadgeRule::COURSE_COMPLETED, 1, null],
        ] as [$name, $desc, $icon, $rule, $th, $cat]) {
            $b = (new Badge())->setName($name)->setDescription($desc)->setIcon($icon)->setRuleType($rule)->setThreshold($th)->setCategory($cat ? $cats[$cat] : null);
            $manager->persist($b);
            $badges[] = $b;
        }
        $fs->copy(self::FILES.'/badges/elite.png', $this->uploadDir.'/badges/elite-demo.png', true);
        $badges[6]->setImage('elite-demo.png');

        // ---------- Utilisateurs ----------
        $admin = (new User())->setEmail('admin@cyberlearn.local')->setPseudo('admin')->setRoles(['ROLE_ADMIN'])->setCreatedAt(new \DateTimeImmutable('-75 days'));
        $admin->setPassword($this->passwordHasher->hashPassword($admin, 'Admin@CyberLearn2026'));
        $manager->persist($admin);

        $users = [];
        $pseudos = ['alice', 'n3o', 'tr1nity', 'b1tfl1p', 'z3r0day', 'h4ckm4n', 'crypt0queen', 'packet_sniffer', 'r00tk1t', 'sh4d0w', 'byte_bandit', 'l0gw4tch3r', 'stegosaure'];
        foreach ($pseudos as $i => $p) {
            $u = (new User())->setEmail($p === 'alice' ? 'alice@cyberlearn.local' : str_replace('_', '.', $p).'@etudiant.example')
                ->setPseudo($p)->setCreatedAt(new \DateTimeImmutable('-'.mt_rand(2, 68).' days -'.mt_rand(0, 23).' hours'));
            // mot de passe identique pour la démo (haché) — Alice a un mot de passe documenté
            $u->setPassword($this->passwordHasher->hashPassword($u, 'alice' === $p ? 'Alice@CyberLearn2026' : 'Demo@CyberLearn2026'));
            $u->setLastLoginAt(new \DateTimeImmutable('-'.mt_rand(0, 6).' days'));
            $manager->persist($u);
            $users[] = $u;
        }
        $users[12]->setIsBlocked(true); // compte bloqué pour la démo

        // ---------- Équipes ----------
        foreach ([['Root Rangers', 'On sudo, donc on est.', [1, 2, 3]], ['Les Chiffreurs', 'Tout est XOR.', [6, 4]], ['Packet Pirates', 'Ahoy, Wireshark !', [7, 11, 5]], ['Null Pointers', null, [8, 9]]] as [$name, $desc, $idx]) {
            $t = (new Team())->setName($name)->setDescription($desc)->setCaptain($users[$idx[0]]);
            foreach ($idx as $k) {
                $t->addMember($users[$k]);
            }
            $manager->persist($t);
        }
        $manager->flush();

        // ---------- Réservations ----------
        foreach ($users as $k => $u) {
            $picked = array_rand($courses, mt_rand(1, 3));
            foreach ((array) $picked as $slug) {
                $sessions = $courses[$slug]->getSessions()->toArray();
                $session = $sessions[mt_rand(0, 2)];
                $confirmed = $session->getConfirmedCount();
                $e = (new Enrollment())->setUser($u)->setSession($session)
                    ->setStatus($confirmed >= $session->getCapacity() ? EnrollmentStatus::WAITING_LIST : EnrollmentStatus::CONFIRMED)
                    ->setCreatedAt(max($u->getCreatedAt(), new \DateTimeImmutable('-'.mt_rand(1, 40).' days')));
                $session->getEnrollments()->add($e);
                $u->getEnrollments()->add($e);
                $manager->persist($e);
            }
        }
        $manager->flush();

        // session presque pleine + liste d'attente + annulations (démo des règles de réservation)
        $hot = $courses['securiser-symfony']->getSessions()->get(1)->setCapacity(5);
        foreach ($users as $k => $u) {
            $already = $u->getEnrollments()->exists(fn ($i, Enrollment $e) => $e->getCourse() === $hot->getCourse())
                || $hot->getEnrollments()->exists(fn ($i, Enrollment $e) => $e->getUser() === $u);
            if ($already || $k > 9) {
                continue;
            }
            $e = (new Enrollment())->setUser($u)->setSession($hot)
                ->setStatus($hot->isFull() ? EnrollmentStatus::WAITING_LIST : EnrollmentStatus::CONFIRMED)
                ->setCreatedAt(new \DateTimeImmutable('-'.(12 - $k).' days'));
            $hot->getEnrollments()->add($e);
            $u->getEnrollments()->add($e);
            $manager->persist($e);
        }
        $n = 0;
        foreach ($users as $u) {
            foreach ($u->getEnrollments() as $e) {
                if ($n < 3 && $e->getSession() !== $hot && EnrollmentStatus::CONFIRMED === $e->getStatus() && !$e->getSession()->isPast()) {
                    $e->setStatus(EnrollmentStatus::CANCELLED)->setCancelledAt(new \DateTimeImmutable('-1 day'));
                    ++$n;
                    break;
                }
            }
        }
        $manager->flush();

        // ---------- Soumissions (simulation chronologique) ----------
        $published = array_filter($challenges, fn (Challenge $c) => $c->isPublished());
        $skill = [0 => 9, 1 => 12, 2 => 10, 3 => 8, 4 => 11, 5 => 6, 6 => 7, 7 => 5, 8 => 4, 9 => 3, 10 => 2, 11 => 4, 12 => 1];
        $events = [];
        foreach ($users as $k => $u) {
            $list = array_values($published);
            usort($list, fn ($a, $b) => $a->getPoints() <=> $b->getPoints());
            $n = min(\count($list), $skill[$k] ?? 2);
            foreach (\array_slice($list, 0, $n) as $ch) {
                if (mt_rand(0, 9) < 2) {
                    continue; // quelques trous pour varier
                }
                $span = max(1, (int) ((time() - $u->getCreatedAt()->getTimestamp()) / 3600) - 1);
                $events[] = [$u->getCreatedAt()->modify('+'.mt_rand(1, $span).' hours'), $u, $ch];
            }
        }
        usort($events, fn ($a, $b) => $a[0] <=> $b[0]);
        foreach ($events as [$when, $u, $ch]) {
            // tentatives ratées avant la bonne
            for ($w = mt_rand(0, 3); $w > 0; --$w) {
                $manager->persist((new Submission())->setUser($u)->setChallenge($ch)->setSubmittedHash($this->flagHasher->hash('CYBER{essai_'.mt_rand().'}'))
                    ->setIsCorrect(false)->setCreatedAt($when->modify('-'.($w * 3).' minutes'))->setIpHash($this->flagHasher->hashIp('10.0.0.'.mt_rand(2, 250))));
            }
            $cost = 0;
            if (!$ch->getHints()->isEmpty() && mt_rand(0, 9) < 4) {
                $h = $ch->getHints()->first();
                $manager->persist(new HintUnlock($u, $h));
                $cost = $h->getCost();
            }
            $points = max((int) ceil($ch->getPoints() * 0.1), $ch->getPoints() - $cost);
            $first = 0 === $ch->getSolveCount();
            if ($first) {
                $points += (int) round($ch->getPoints() * 0.1);
            }
            $manager->persist((new Submission())->setUser($u)->setChallenge($ch)->setSubmittedHash($this->flagHasher->hash($this->challengeData()[$ch->getSlug()]['flag']))
                ->setIsCorrect(true)->setPointsAwarded($points)->setIsFirstBlood($first)->setCreatedAt($when)->setIpHash($this->flagHasher->hashIp('10.0.0.'.mt_rand(2, 250))));
            $ch->incrementSolveCount();
            $u->addScore($points)->setLastSolveAt($when);
        }
        $manager->flush();

        // progression des cours = défis du cours résolus
        foreach ($users as $u) {
            $solved = [];
            foreach ($events as [, $eu, $ch]) {
                if ($eu === $u) {
                    $solved[$ch->getId()] = true;
                }
            }
            foreach ($u->getEnrollments() as $e) {
                $list = array_filter($published, fn (Challenge $c) => $c->getCourse() === $e->getCourse());
                if (!$list || EnrollmentStatus::CONFIRMED !== $e->getStatus()) {
                    continue;
                }
                $done = \count(array_filter($list, fn ($c) => isset($solved[$c->getId()])));
                $e->setProgress((int) round(100 * $done / \count($list)));
                if (100 === $e->getProgress()) {
                    $e->setStatus(EnrollmentStatus::COMPLETED);
                }
            }
        }
        $manager->flush();

        // ---------- Badges mérités ----------
        $subRepo = $manager->getRepository(Submission::class);
        foreach ($users as $u) {
            $solves = $subRepo->countSolves($u);
            foreach ($badges as $b) {
                $ok = match ($b->getRuleType()) {
                    BadgeRule::FIRST_SOLVE => $solves >= 1,
                    BadgeRule::SOLVES_TOTAL => $solves >= $b->getThreshold(),
                    BadgeRule::SOLVES_IN_CATEGORY => $subRepo->countSolves($u, $b->getCategory()) >= $b->getThreshold(),
                    BadgeRule::TOTAL_POINTS => $u->getScore() >= $b->getThreshold(),
                    BadgeRule::FIRST_BLOOD => $subRepo->countFirstBloods($u) >= $b->getThreshold(),
                    BadgeRule::NO_HINT_SOLVES => $subRepo->countSolvesWithoutHint($u) >= $b->getThreshold(),
                    BadgeRule::COURSE_COMPLETED => $u->getEnrollments()->filter(fn ($e) => EnrollmentStatus::COMPLETED === $e->getStatus())->count() >= $b->getThreshold(),
                };
                if ($ok) {
                    $manager->persist(new UserBadge($u, $b, new \DateTimeImmutable('-'.mt_rand(0, 20).' days')));
                }
            }
        }

        // ---------- Journal d'audit (exemples) ----------
        $manager->persist(new AuditLog('admin.login', $admin, 'User', null, [], $this->flagHasher->hashIp('127.0.0.1')));
        $manager->persist(new AuditLog('user.block', $admin, 'User', null, ['pseudo' => $users[12]->getPseudo(), 'raison' => 'partage de flags'], $this->flagHasher->hashIp('127.0.0.1')));
        $manager->persist(new AuditLog('challenge.create', $admin, 'Challenge', null, ['label' => 'DNS exfiltration'], $this->flagHasher->hashIp('127.0.0.1')));
        $manager->flush();
    }

    /** @return array<string, array{0: string, 1: string, 2: Level, 3: int, 4: string, 5: string}> */
    private function courseData(): array
    {
        return [
            'securite-web-owasp' => ['Sécurité Web : l\'OWASP Top 10', 'web', Level::BEGINNER, 8,
                'Comprendre et exploiter les vulnérabilités web les plus courantes pour mieux s\'en protéger.',
                "## Objectifs\n\n- Comprendre le modèle requête / réponse HTTP\n- Identifier les failles de l'**OWASP Top 10**\n- Savoir les corriger côté code\n\n## 1. Les injections\n\nUne injection SQL survient quand une donnée utilisateur est **concaténée** dans une requête :\n\n```php\n// VULNÉRABLE\n\$sql = \"SELECT * FROM produit WHERE id = \" . \$_GET['id'];\n\n// SÉCURISÉ (requête préparée)\n\$stmt = \$pdo->prepare('SELECT * FROM produit WHERE id = :id');\n\$stmt->execute(['id' => \$_GET['id']]);\n```\n\n## 2. Cross-Site Scripting (XSS)\n\nToute donnée affichée doit être **échappée**. Twig le fait par défaut ; le filtre `|raw` est à proscrire sur une donnée utilisateur. Une **Content-Security-Policy** limite les dégâts en cas d'oubli.\n\n## 3. CSRF\n\nUn site tiers peut faire envoyer un formulaire par votre navigateur. Parade : un **jeton CSRF** unique par session et par formulaire.\n\n## 4. Contrôle d'accès (IDOR)\n\nChanger `/facture/12` en `/facture/13` ne doit jamais donner accès à la facture d'un autre. Vérifiez **toujours** le propriétaire côté serveur.\n\n> Mettez ces notions en pratique avec les défis Web liés à ce cours."],
            'cryptographie-fondamentaux' => ['Cryptographie : les fondamentaux', 'cryptographie', Level::BEGINNER, 6,
                'Encodage, chiffrement, hachage : savoir faire la différence et reconnaître les erreurs classiques.',
                "## Encodage ≠ chiffrement\n\n**Base64** ou l'hexadécimal transforment une donnée sans clé : n'importe qui peut les inverser.\n\n## Chiffrement symétrique\n\nUne même clé chiffre et déchiffre (AES). Le **XOR** avec une clé courte est vulnérable à l'attaque par texte clair connu.\n\n## Hachage\n\nUn hash est à sens unique. Pour les mots de passe, utilisez un algorithme **lent et salé** (bcrypt, argon2id), jamais MD5 ou SHA-1 seuls.\n\n## Chiffrements historiques\n\nLe chiffre de **César** décale chaque lettre d'un nombre fixe : 25 essais suffisent à le casser."],
            'forensics-analyse-logs' => ['Forensics : analyser des traces', 'forensics', Level::INTERMEDIATE, 7,
                'Lire des journaux système et web, retrouver le fil d\'une attaque et extraire des preuves.',
                "## Les journaux essentiels\n\n| Fichier | Contenu |\n|---|---|\n| `access.log` | requêtes HTTP (Apache / Nginx) |\n| `auth.log` | connexions SSH, sudo |\n| `syslog` | événements système |\n\n## Méthode\n\n1. Délimiter la fenêtre de temps\n2. Repérer les anomalies (erreurs 500, rafales d'échecs)\n3. Corréler les adresses IP\n4. Conserver les preuves (empreinte SHA-256 des fichiers)\n\n## Outils\n\n`grep`, `strings`, `xxd`, `exiftool`, `awk`."],
            'reseau-analyse-trafic' => ['Réseau : analyser le trafic', 'reseau', Level::INTERMEDIATE, 6,
                'Lire une capture réseau, repérer les secrets en clair et les canaux d\'exfiltration.',
                "## Pourquoi HTTPS ?\n\nEn HTTP, tout transite **en clair** : en-têtes, cookies, identifiants `Authorization: Basic` (simple Base64).\n\n## DNS\n\nLe DNS est rarement filtré : un attaquant peut y cacher des données dans des sous-domaines (*DNS tunneling*).\n\n## Wireshark : filtres utiles\n\n```\nhttp.request.method == \"POST\"\ndns.qry.name contains \"evil\"\ntcp.port == 22\n```"],
            'steganographie-intro' => ['Stéganographie : cacher l\'invisible', 'steganographie', Level::INTERMEDIATE, 4,
                'Métadonnées, bits de poids faible et caractères invisibles : où se cachent les messages secrets.',
                "## Trois familles de techniques\n\n- **Métadonnées** : champs EXIF, chunks `tEXt` d'un PNG\n- **LSB** : le bit de poids faible de chaque pixel porte un bit du message\n- **Texte** : caractères de largeur nulle (U+200B, U+200C)\n\n## Outils\n\n`exiftool`, `zsteg`, `stegsolve`, et un peu de Python."],
            'securiser-symfony' => ['Développer une application Symfony sécurisée', 'dev-securise', Level::ADVANCED, 10,
                'Appliquer concrètement les protections XSS, SQLi, CSRF, IDOR et brute force dans Symfony.',
                "## Ce que fait Symfony pour vous\n\n- Twig échappe les variables par défaut\n- Doctrine utilise des requêtes préparées\n- Les formulaires embarquent un jeton CSRF\n\n## Ce que vous devez faire\n\n- Contrôler l'accès avec `access_control` et des **Voters**\n- Limiter les tentatives (`login_throttling`, RateLimiter)\n- Stocker les uploads **hors de `public/`** et les servir via un contrôleur\n- Ajouter une **CSP** (NelmioSecurityBundle)\n- Passer en `APP_ENV=prod` en production\n\n> CyberLearn applique chacune de ces mesures : explorez son code source !"],
        ];
    }

    /** @return array<string, array<string, mixed>> */
    private function challengeData(): array
    {
        return [
            'robots-indiscrets' => ['title' => 'Robots indiscrets', 'cat' => 'web', 'course' => 'securite-web-owasp', 'diff' => Difficulty::EASY, 'points' => 50, 'file' => 'robots.txt',
                'flag' => 'CYBER{r0b0ts_txt_n_3st_p4s_un_v3rr0u}',
                'statement' => "Le fichier `robots.txt` indique aux moteurs de recherche ce qu'ils ne doivent pas indexer… mais il est lisible par tout le monde.\n\nAnalysez celui de la boutique et retrouvez le flag.",
                'hints' => [['Lisez aussi les commentaires (lignes commençant par #).', 10]]],
            'source-oubliee' => ['title' => 'Source oubliée', 'cat' => 'web', 'course' => 'securite-web-owasp', 'diff' => Difficulty::EASY, 'points' => 50, 'file' => 'page_source.txt',
                'flag' => 'CYBER{v13w_s0urc3_4lw4ys}',
                'statement' => "Un développeur pressé a mis en ligne la page de connexion de l'intranet RH. Voici son code source.\n\nTrouvez ce qu'il a oublié de retirer.",
                'hints' => [['Les commentaires HTML ne s\'affichent pas dans la page, mais sont bien envoyés au navigateur.', 10]]],
            'jwt-bavard' => ['title' => 'JWT bavard', 'cat' => 'web', 'course' => 'securite-web-owasp', 'diff' => Difficulty::MEDIUM, 'points' => 150, 'file' => 'requete_http.txt',
                'flag' => 'CYBER{jwt_p4yl04d_n0t_s3cr3t}',
                'statement' => "Nous avons intercepté une requête vers l'API d'une boutique. Le jeton d'authentification semble contenir plus d'informations que nécessaire.\n\nUn JWT est-il chiffré ?",
                'hints' => [['Un JWT est composé de 3 parties séparées par des points, encodées en Base64URL.', 20], ['Décodez la 2e partie (le payload).', 40]]],
            'injection-au-guichet' => ['title' => 'Injection au guichet', 'cat' => 'web', 'course' => 'securite-web-owasp', 'diff' => Difficulty::HARD, 'points' => 250, 'file' => 'access.log',
                'flag' => 'CYBER{S3cr3t_Adm1n_2026}',
                'statement' => "Le site e-commerce a été attaqué le 12 novembre. Analysez le journal Apache : quelle donnée l'attaquant a-t-il exfiltrée ?\n\nLe flag est la valeur récupérée.",
                'hints' => [['Cherchez le mot-clé UNION.', 30], ['Une ligne de débogage contient la réponse du serveur.', 60]]],
            'cesar-au-colisee' => ['title' => 'César au Colisée', 'cat' => 'cryptographie', 'course' => 'cryptographie-fondamentaux', 'diff' => Difficulty::EASY, 'points' => 50, 'file' => 'message_intercepte.txt',
                'flag' => 'CYBER{c3s4r_n_3st_p4s_un_ch1ffr3m3nt}',
                'statement' => "Un message d'une légion romaine a été intercepté. Les Romains n'avaient pas d'ordinateur… mais vous, si.",
                'hints' => [['Le décalage est petit (moins de 5).', 10]]],
            'base64-en-cascade' => ['title' => 'Base64 en cascade', 'cat' => 'cryptographie', 'course' => 'cryptographie-fondamentaux', 'diff' => Difficulty::EASY, 'points' => 100, 'file' => 'blob.txt',
                'flag' => 'CYBER{3nc0d4g3_!=_ch1ffr3m3nt}',
                'statement' => "« J'ai chiffré le mot de passe quatre fois, il est donc ultra sécurisé ! »\n\nProuvez-lui le contraire.",
                'hints' => [['Le signe = en fin de chaîne est typique d\'un encodage bien connu.', 15]]],
            'xor-mystere' => ['title' => 'XOR mystère', 'cat' => 'cryptographie', 'course' => 'cryptographie-fondamentaux', 'diff' => Difficulty::MEDIUM, 'points' => 200, 'file' => 'chiffre_xor.txt',
                'flag' => 'CYBER{x0r_4v3c_un3_s3ul3_cl3}',
                'statement' => "Ce message hexadécimal a été chiffré par XOR avec une clé d'**un seul octet**. Vous savez que tous les flags commencent par `CYBER{`.",
                'hints' => [['XOR est réversible : clé = chiffré XOR clair.', 30], ['Premier octet chiffré XOR 0x43 (« C »).', 50]]],
            'hash-a-casser' => ['title' => 'Hash à casser', 'cat' => 'cryptographie', 'course' => 'cryptographie-fondamentaux', 'diff' => Difficulty::MEDIUM, 'points' => 150, 'file' => 'hash.txt',
                'flag' => 'CYBER{sunshine}',
                'statement' => "Une base de données a fuité. Le mot de passe de j.martin est stocké en MD5 sans sel. Retrouvez-le.\n\n*Pourquoi MD5 est-il un mauvais choix pour des mots de passe ?*",
                'hints' => [['Ce mot de passe figure dans toutes les listes de mots de passe courants (rockyou).', 30]]],
            'strings-attached' => ['title' => 'Strings attached', 'cat' => 'forensics', 'course' => 'forensics-analyse-logs', 'diff' => Difficulty::EASY, 'points' => 100, 'file' => 'memdump_hexdump.txt',
                'flag' => 'CYBER{str1ngs_r3v34l_s3cr3ts}',
                'statement' => "Voici le hexdump d'un extrait de mémoire. Un flag s'y cache… attention aux leurres.",
                'hints' => [['La colonne de droite montre les caractères ASCII imprimables.', 15], ['Le premier flag trouvé est un piège.', 25]]],
            'journal-intrusion' => ['title' => 'Journal d\'intrusion', 'cat' => 'forensics', 'course' => 'forensics-analyse-logs', 'diff' => Difficulty::MEDIUM, 'points' => 200, 'file' => 'auth.log',
                'flag' => 'CYBER{backup_203.0.113.66}',
                'statement' => "Un serveur a subi une attaque par force brute SSH. Quel compte a été compromis, et depuis quelle adresse IP ?\n\nFormat : `CYBER{compte_ip}`",
                'hints' => [['Cherchez « Accepted password ».', 30]]],
            'capture-en-clair' => ['title' => 'Capture en clair', 'cat' => 'reseau', 'course' => 'reseau-analyse-trafic', 'diff' => Difficulty::EASY, 'points' => 100, 'file' => 'capture_http.txt',
                'flag' => 'CYBER{b4s1c_4uth_3n_cl41r}',
                'statement' => "Un administrateur s'est connecté à l'interface d'administration… en HTTP. Retrouvez son mot de passe : c'est le flag.",
                'hints' => [['Regardez l\'en-tête Authorization.', 20]]],
            'dns-exfiltration' => ['title' => 'DNS exfiltration', 'cat' => 'reseau', 'course' => 'reseau-analyse-trafic', 'diff' => Difficulty::HARD, 'points' => 300, 'file' => 'dns_queries.log',
                'flag' => 'CYBER{dn5_tunn3l_3xf1ltr4t10n}',
                'statement' => "Le poste 10.0.0.42 fait des requêtes DNS étranges vers un domaine inconnu. Des données sortent-elles du réseau ?",
                'hints' => [['Ne gardez que les requêtes TXT vers evil-cdn.example.', 40], ['Les morceaux sont numérotés et encodés en hexadécimal.', 60]]],
            'metadonnees-trahies' => ['title' => 'Métadonnées trahies', 'cat' => 'steganographie', 'course' => 'steganographie-intro', 'diff' => Difficulty::EASY, 'points' => 100, 'file' => 'photo_vacances.png',
                'flag' => 'CYBER{m3t4d0nn33s_b4v4rd3s}',
                'statement' => "Une photo publiée sur un réseau social en dit parfois plus que prévu.",
                'hints' => [['exiftool ou la commande strings suffisent.', 20]]],
            'pixels-bavards' => ['title' => 'Pixels bavards', 'cat' => 'steganographie', 'course' => 'steganographie-intro', 'diff' => Difficulty::HARD, 'points' => 250, 'file' => 'pixels.png',
                'flag' => 'CYBER{l5b_st3g4n0_m4st3r}',
                'statement' => "Cette image a l'air banale. Pourtant, chaque pixel cache un secret dans son canal rouge.",
                'hints' => [['LSB = Least Significant Bit.', 40], ['Lisez les bits ligne par ligne, 8 bits = 1 caractère, jusqu\'à l\'octet nul.', 70]]],
            'texte-invisible' => ['title' => 'Texte invisible', 'cat' => 'steganographie', 'course' => 'steganographie-intro', 'diff' => Difficulty::INSANE, 'points' => 300, 'file' => 'note_reunion.txt',
                'flag' => 'CYBER{z3r0_w1dth_h1dd3n}',
                'statement' => "Ce compte rendu de réunion pèse bien plus lourd qu'il ne devrait…",
                'hints' => [['Affichez les octets du fichier (xxd).', 40], ['U+200B = 0, U+200C = 1.', 80]]],
            'brouillon-reverse' => ['title' => 'Crackme (brouillon)', 'cat' => 'forensics', 'course' => null, 'diff' => Difficulty::HARD, 'points' => 300, 'file' => null,
                'flag' => 'CYBER{r3v3rs3_c0m1ng_s00n}', 'status' => ChallengeStatus::DRAFT,
                'statement' => "Défi en préparation (visible uniquement par l'admin).", 'hints' => []],
        ];
    }
}
