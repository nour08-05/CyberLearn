<?php

namespace App\Service;

use Doctrine\DBAL\Connection;

/** Statistiques du tableau de bord admin (requêtes SQL paramétrées en lecture seule). */
final class StatsService
{
    public function __construct(private readonly Connection $db)
    {
    }

    /** @return array<string, int> */
    public function kpis(): array
    {
        $one = fn (string $sql, array $p = []) => (int) $this->db->fetchOne($sql, $p);

        return [
            'learners' => $one("SELECT COUNT(*) FROM `user` WHERE roles NOT LIKE '%ROLE_ADMIN%'"),
            'active7' => $one('SELECT COUNT(DISTINCT user_id) FROM submission WHERE created_at >= :d', ['d' => (new \DateTimeImmutable('-7 days'))->format('Y-m-d H:i:s')]),
            'courses' => $one('SELECT COUNT(*) FROM course WHERE is_published = 1'),
            'challenges' => $one("SELECT COUNT(*) FROM challenge WHERE status = 'published'"),
            'enrollments' => $one("SELECT COUNT(*) FROM enrollment WHERE status IN ('confirmed','completed')"),
            'waiting' => $one("SELECT COUNT(*) FROM enrollment WHERE status = 'waiting_list'"),
            'submissions' => $one('SELECT COUNT(*) FROM submission'),
            'solves' => $one('SELECT COUNT(*) FROM submission WHERE is_correct = 1 AND is_invalidated = 0'),
            'teams' => $one('SELECT COUNT(*) FROM team'),
            'fillRate' => $one("SELECT COALESCE(ROUND(100 * SUM(x.n) / NULLIF(SUM(x.cap),0)),0) FROM (SELECT cs.capacity cap, (SELECT COUNT(*) FROM enrollment e WHERE e.session_id = cs.id AND e.status IN ('confirmed','completed')) n FROM course_session cs WHERE cs.start_at > NOW()) x"),
        ];
    }

    /** Inscriptions et réservations par semaine sur les 10 dernières semaines */
    public function weekly(int $weeks = 10): array
    {
        $labels = [];
        $users = [];
        $bookings = [];
        $start = new \DateTimeImmutable(sprintf('monday this week -%d weeks', $weeks - 1));
        for ($i = 0; $i < $weeks; ++$i) {
            $from = $start->modify("+$i weeks");
            $to = $from->modify('+1 week');
            $p = ['f' => $from->format('Y-m-d 00:00:00'), 't' => $to->format('Y-m-d 00:00:00')];
            $labels[] = $from->format('d/m');
            $users[] = (int) $this->db->fetchOne('SELECT COUNT(*) FROM `user` WHERE created_at >= :f AND created_at < :t', $p);
            $bookings[] = (int) $this->db->fetchOne('SELECT COUNT(*) FROM enrollment WHERE created_at >= :f AND created_at < :t', $p);
        }

        return ['labels' => $labels, 'users' => $users, 'bookings' => $bookings];
    }

    /** Taux de réussite par catégorie (soumissions correctes / tentatives) */
    public function successByCategory(): array
    {
        $rows = $this->db->fetchAllAssociative(
            'SELECT cat.name, COUNT(s.id) AS attempts, SUM(CASE WHEN s.is_correct = 1 THEN 1 ELSE 0 END) AS ok
             FROM category cat
             LEFT JOIN challenge c ON c.category_id = cat.id
             LEFT JOIN submission s ON s.challenge_id = c.id
             GROUP BY cat.id, cat.name ORDER BY cat.name'
        );

        return [
            'labels' => array_column($rows, 'name'),
            'rates' => array_map(fn ($r) => $r['attempts'] > 0 ? round(100 * $r['ok'] / $r['attempts'], 1) : 0, $rows),
            'attempts' => array_map('intval', array_column($rows, 'attempts')),
        ];
    }

    /** Indices débloqués par défi */
    public function hintUsage(int $limit = 8): array
    {
        $rows = $this->db->fetchAllAssociative(
            'SELECT c.title, COUNT(hu.id) AS n FROM challenge c
             JOIN hint h ON h.challenge_id = c.id
             LEFT JOIN hint_unlock hu ON hu.hint_id = h.id
             GROUP BY c.id, c.title HAVING n > 0 ORDER BY n DESC LIMIT '.(int) $limit
        );

        return ['labels' => array_column($rows, 'title'), 'values' => array_map('intval', array_column($rows, 'n'))];
    }

    /** Répartition des réservations par statut */
    public function enrollmentStatus(): array
    {
        return $this->db->fetchAllKeyValue('SELECT status, COUNT(*) FROM enrollment GROUP BY status');
    }
}
