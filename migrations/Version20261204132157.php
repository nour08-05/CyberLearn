<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261204132157 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE audit_log (id INT AUTO_INCREMENT NOT NULL, action VARCHAR(60) NOT NULL, entity_type VARCHAR(60) DEFAULT NULL, entity_id INT DEFAULT NULL, details JSON NOT NULL, ip_hash VARCHAR(64) DEFAULT NULL, created_at DATETIME NOT NULL, actor_id INT DEFAULT NULL, INDEX idx_audit_created (created_at), INDEX IDX_F6E1C0F510DAF24A (actor_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE badge (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(60) NOT NULL, description VARCHAR(255) NOT NULL, image VARCHAR(255) DEFAULT NULL, icon VARCHAR(40) NOT NULL, rule_type VARCHAR(30) NOT NULL, threshold INT NOT NULL, category_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_FEF0481D5E237E06 (name), INDEX IDX_FEF0481D12469DE2 (category_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE category (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(60) NOT NULL, slug VARCHAR(80) NOT NULL, description LONGTEXT DEFAULT NULL, icon VARCHAR(40) NOT NULL, color VARCHAR(20) NOT NULL, UNIQUE INDEX UNIQ_64C19C15E237E06 (name), UNIQUE INDEX UNIQ_64C19C1989D9B62 (slug), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE challenge (id INT AUTO_INCREMENT NOT NULL, title VARCHAR(120) NOT NULL, slug VARCHAR(140) NOT NULL, statement LONGTEXT NOT NULL, difficulty VARCHAR(20) NOT NULL, points INT NOT NULL, flag_hash VARCHAR(64) NOT NULL, attachment VARCHAR(255) DEFAULT NULL, attachment_original_name VARCHAR(255) DEFAULT NULL, status VARCHAR(20) NOT NULL, solve_count INT NOT NULL, created_at DATETIME NOT NULL, category_id INT NOT NULL, course_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_D7098951989D9B62 (slug), INDEX IDX_D709895112469DE2 (category_id), INDEX IDX_D7098951591CC992 (course_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE course (id INT AUTO_INCREMENT NOT NULL, title VARCHAR(150) NOT NULL, slug VARCHAR(170) NOT NULL, summary VARCHAR(300) NOT NULL, content LONGTEXT NOT NULL, level VARCHAR(20) NOT NULL, duration_hours INT NOT NULL, support_file VARCHAR(255) DEFAULT NULL, support_original_name VARCHAR(255) DEFAULT NULL, is_published TINYINT(1) NOT NULL, published_at DATETIME DEFAULT NULL, created_at DATETIME NOT NULL, category_id INT NOT NULL, UNIQUE INDEX UNIQ_169E6FB9989D9B62 (slug), INDEX IDX_169E6FB912469DE2 (category_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE course_session (id INT AUTO_INCREMENT NOT NULL, start_at DATETIME NOT NULL, end_at DATETIME NOT NULL, capacity INT NOT NULL, mode VARCHAR(20) NOT NULL, location VARCHAR(150) DEFAULT NULL, trainer VARCHAR(100) DEFAULT NULL, course_id INT NOT NULL, INDEX IDX_D887D038591CC992 (course_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE enrollment (id INT AUTO_INCREMENT NOT NULL, status VARCHAR(20) NOT NULL, progress INT NOT NULL, created_at DATETIME NOT NULL, cancelled_at DATETIME DEFAULT NULL, user_id INT NOT NULL, session_id INT NOT NULL, UNIQUE INDEX uniq_enrollment_user_session (user_id, session_id), INDEX IDX_DBDCD7E1A76ED395 (user_id), INDEX IDX_DBDCD7E1613FECDF (session_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE hint (id INT AUTO_INCREMENT NOT NULL, content LONGTEXT NOT NULL, cost INT NOT NULL, position INT NOT NULL, challenge_id INT NOT NULL, INDEX IDX_34C6035398A21AC6 (challenge_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE hint_unlock (id INT AUTO_INCREMENT NOT NULL, unlocked_at DATETIME NOT NULL, user_id INT NOT NULL, hint_id INT NOT NULL, UNIQUE INDEX uniq_hint_unlock (user_id, hint_id), INDEX IDX_1E62A465A76ED395 (user_id), INDEX IDX_1E62A465519161AB (hint_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE submission (id INT AUTO_INCREMENT NOT NULL, submitted_hash VARCHAR(64) NOT NULL, is_correct TINYINT(1) NOT NULL, points_awarded INT NOT NULL, is_first_blood TINYINT(1) NOT NULL, ip_hash VARCHAR(64) DEFAULT NULL, is_invalidated TINYINT(1) NOT NULL, created_at DATETIME NOT NULL, user_id INT NOT NULL, challenge_id INT NOT NULL, INDEX idx_submission_correct (is_correct), INDEX IDX_DB055AF3A76ED395 (user_id), INDEX IDX_DB055AF398A21AC6 (challenge_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE team (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(40) NOT NULL, description VARCHAR(255) DEFAULT NULL, invite_code VARCHAR(16) NOT NULL, created_at DATETIME NOT NULL, captain_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_C4E0A61F5E237E06 (name), UNIQUE INDEX UNIQ_C4E0A61F6F21F112 (invite_code), INDEX IDX_C4E0A61F3346729B (captain_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE `user` (id INT AUTO_INCREMENT NOT NULL, email VARCHAR(180) NOT NULL, pseudo VARCHAR(30) NOT NULL, roles JSON NOT NULL, password VARCHAR(255) NOT NULL, is_blocked TINYINT(1) NOT NULL, score INT NOT NULL, created_at DATETIME NOT NULL, last_login_at DATETIME DEFAULT NULL, last_solve_at DATETIME DEFAULT NULL, team_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_8D93D649E7927C74 (email), UNIQUE INDEX UNIQ_8D93D64986CC499D (pseudo), INDEX IDX_8D93D649296CD8AE (team_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE user_badge (id INT AUTO_INCREMENT NOT NULL, earned_at DATETIME NOT NULL, user_id INT NOT NULL, badge_id INT NOT NULL, UNIQUE INDEX uniq_user_badge (user_id, badge_id), INDEX IDX_1C32B345A76ED395 (user_id), INDEX IDX_1C32B345F7A2C2FC (badge_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE audit_log ADD CONSTRAINT FK_F6E1C0F510DAF24A FOREIGN KEY (actor_id) REFERENCES `user` (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE badge ADD CONSTRAINT FK_FEF0481D12469DE2 FOREIGN KEY (category_id) REFERENCES category (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE challenge ADD CONSTRAINT FK_D709895112469DE2 FOREIGN KEY (category_id) REFERENCES category (id)');
        $this->addSql('ALTER TABLE challenge ADD CONSTRAINT FK_D7098951591CC992 FOREIGN KEY (course_id) REFERENCES course (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE course ADD CONSTRAINT FK_169E6FB912469DE2 FOREIGN KEY (category_id) REFERENCES category (id)');
        $this->addSql('ALTER TABLE course_session ADD CONSTRAINT FK_D887D038591CC992 FOREIGN KEY (course_id) REFERENCES course (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE enrollment ADD CONSTRAINT FK_DBDCD7E1A76ED395 FOREIGN KEY (user_id) REFERENCES `user` (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE enrollment ADD CONSTRAINT FK_DBDCD7E1613FECDF FOREIGN KEY (session_id) REFERENCES course_session (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE hint ADD CONSTRAINT FK_34C6035398A21AC6 FOREIGN KEY (challenge_id) REFERENCES challenge (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE hint_unlock ADD CONSTRAINT FK_1E62A465A76ED395 FOREIGN KEY (user_id) REFERENCES `user` (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE hint_unlock ADD CONSTRAINT FK_1E62A465519161AB FOREIGN KEY (hint_id) REFERENCES hint (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE submission ADD CONSTRAINT FK_DB055AF3A76ED395 FOREIGN KEY (user_id) REFERENCES `user` (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE submission ADD CONSTRAINT FK_DB055AF398A21AC6 FOREIGN KEY (challenge_id) REFERENCES challenge (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE team ADD CONSTRAINT FK_C4E0A61F3346729B FOREIGN KEY (captain_id) REFERENCES `user` (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE `user` ADD CONSTRAINT FK_8D93D649296CD8AE FOREIGN KEY (team_id) REFERENCES team (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE user_badge ADD CONSTRAINT FK_1C32B345A76ED395 FOREIGN KEY (user_id) REFERENCES `user` (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE user_badge ADD CONSTRAINT FK_1C32B345F7A2C2FC FOREIGN KEY (badge_id) REFERENCES badge (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE audit_log DROP FOREIGN KEY FK_F6E1C0F510DAF24A');
        $this->addSql('ALTER TABLE badge DROP FOREIGN KEY FK_FEF0481D12469DE2');
        $this->addSql('ALTER TABLE challenge DROP FOREIGN KEY FK_D709895112469DE2');
        $this->addSql('ALTER TABLE challenge DROP FOREIGN KEY FK_D7098951591CC992');
        $this->addSql('ALTER TABLE course DROP FOREIGN KEY FK_169E6FB912469DE2');
        $this->addSql('ALTER TABLE course_session DROP FOREIGN KEY FK_D887D038591CC992');
        $this->addSql('ALTER TABLE enrollment DROP FOREIGN KEY FK_DBDCD7E1A76ED395');
        $this->addSql('ALTER TABLE enrollment DROP FOREIGN KEY FK_DBDCD7E1613FECDF');
        $this->addSql('ALTER TABLE hint DROP FOREIGN KEY FK_34C6035398A21AC6');
        $this->addSql('ALTER TABLE hint_unlock DROP FOREIGN KEY FK_1E62A465A76ED395');
        $this->addSql('ALTER TABLE hint_unlock DROP FOREIGN KEY FK_1E62A465519161AB');
        $this->addSql('ALTER TABLE submission DROP FOREIGN KEY FK_DB055AF3A76ED395');
        $this->addSql('ALTER TABLE submission DROP FOREIGN KEY FK_DB055AF398A21AC6');
        $this->addSql('ALTER TABLE team DROP FOREIGN KEY FK_C4E0A61F3346729B');
        $this->addSql('ALTER TABLE `user` DROP FOREIGN KEY FK_8D93D649296CD8AE');
        $this->addSql('ALTER TABLE user_badge DROP FOREIGN KEY FK_1C32B345A76ED395');
        $this->addSql('ALTER TABLE user_badge DROP FOREIGN KEY FK_1C32B345F7A2C2FC');
        $this->addSql('DROP TABLE audit_log');
        $this->addSql('DROP TABLE badge');
        $this->addSql('DROP TABLE category');
        $this->addSql('DROP TABLE challenge');
        $this->addSql('DROP TABLE course');
        $this->addSql('DROP TABLE course_session');
        $this->addSql('DROP TABLE enrollment');
        $this->addSql('DROP TABLE hint');
        $this->addSql('DROP TABLE hint_unlock');
        $this->addSql('DROP TABLE submission');
        $this->addSql('DROP TABLE team');
        $this->addSql('DROP TABLE `user`');
        $this->addSql('DROP TABLE user_badge');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
