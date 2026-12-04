<?php

namespace App\Twig;

use League\CommonMark\CommonMarkConverter;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerInterface;
use Symfony\Component\PropertyAccess\PropertyAccess;
use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;
use Twig\TwigFunction;

final class AppExtension extends AbstractExtension
{
    private const MONTHS = ['janv.', 'févr.', 'mars', 'avr.', 'mai', 'juin', 'juil.', 'août', 'sept.', 'oct.', 'nov.', 'déc.'];
    private const DAYS = ['dim.', 'lun.', 'mar.', 'mer.', 'jeu.', 'ven.', 'sam.'];

    public function __construct(
        private readonly HtmlSanitizerInterface $appMarkdownSanitizer,
    ) {
    }

    public function getFilters(): array
    {
        return [
            // Markdown -> HTML : html_input=escape + sanitizer => aucun script ne passe (XSS)
            new TwigFilter('markdown', [$this, 'markdown'], ['is_safe' => ['html']]),
            new TwigFilter('date_fr', [$this, 'dateFr']),
            new TwigFilter('ago', [$this, 'ago']),
        ];
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('prop', [$this, 'prop']),
        ];
    }

    public function markdown(?string $text): string
    {
        $converter = new CommonMarkConverter(['html_input' => 'escape', 'allow_unsafe_links' => false]);

        return $this->appMarkdownSanitizer->sanitize($converter->convert((string) $text)->getContent());
    }

    public function dateFr(?\DateTimeInterface $d, bool $withTime = true, bool $withDay = false): string
    {
        if (!$d) {
            return '—';
        }
        $s = ($withDay ? self::DAYS[(int) $d->format('w')].' ' : '').$d->format('j').' '.self::MONTHS[(int) $d->format('n') - 1].' '.$d->format('Y');

        return $withTime ? $s.' à '.$d->format('H\hi') : $s;
    }

    public function ago(?\DateTimeInterface $d): string
    {
        if (!$d) {
            return '—';
        }
        $diff = time() - $d->getTimestamp();

        return match (true) {
            $diff < 60 => "à l'instant",
            $diff < 3600 => sprintf('il y a %d min', intdiv($diff, 60)),
            $diff < 86400 => sprintf('il y a %d h', intdiv($diff, 3600)),
            $diff < 2592000 => sprintf('il y a %d j', intdiv($diff, 86400)),
            default => $this->dateFr($d, false),
        };
    }

    /** Lit une propriété imbriquée ("category.name") pour les tableaux d'admin génériques */
    public function prop(object $entity, string $path): mixed
    {
        $accessor = PropertyAccess::createPropertyAccessorBuilder()->disableExceptionOnInvalidPropertyPath()->getPropertyAccessor();

        return $accessor->isReadable($entity, $path) ? $accessor->getValue($entity, $path) : null;
    }
}
