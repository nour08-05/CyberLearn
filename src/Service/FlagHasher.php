<?php

namespace App\Service;

/**
 * Normalise et hache les flags avec HMAC-SHA256.
 * La clé (FLAG_PEPPER) est hors de la base : une fuite de la table ne suffit pas
 * à retrouver les flags par dictionnaire.
 */
final class FlagHasher
{
    public const MAX_LENGTH = 200;

    public function __construct(private readonly string $flagPepper)
    {
    }

    public function normalize(string $flag): string
    {
        // supprime espaces de début/fin et caractères invisibles (zero-width, BOM)
        $flag = preg_replace('/[\x{200B}-\x{200D}\x{FEFF}]/u', '', $flag) ?? '';

        return mb_substr(trim($flag), 0, self::MAX_LENGTH);
    }

    public function hash(string $flag): string
    {
        return hash_hmac('sha256', $this->normalize($flag), $this->flagPepper);
    }

    /** Comparaison en temps constant (évite les attaques temporelles) */
    public function verify(string $submitted, string $expectedHash): bool
    {
        return hash_equals($expectedHash, $this->hash($submitted));
    }

    public function hashIp(?string $ip): ?string
    {
        return null === $ip ? null : hash_hmac('sha256', $ip, $this->flagPepper.'|ip');
    }
}
