<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class LandingPopup extends Model
{
    use HasFactory;

    protected $fillable = [
        'badge_text',
        'title',
        'description',
        'image_path',
        'link_url',
        'cta_text',
        'status',
    ];

    public function getImageUrlAttribute(): ?string
    {
        if (empty($this->image_path)) {
            return null;
        }

        if (str_starts_with($this->image_path, 'http://') || str_starts_with($this->image_path, 'https://')) {
            return $this->image_path;
        }

        if (Storage::disk('public')->exists($this->image_path)) {
            return asset('storage/'.ltrim($this->image_path, '/'));
        }

        return asset($this->image_path);
    }

    public function getSafeLinkUrlAttribute(): ?string
    {
        $url = trim((string) ($this->link_url ?? ''));
        if ($url === '') {
            return null;
        }

        if (preg_match('/^(https?:\/\/|\/|#|tel:|mailto:)/i', $url)) {
            return $url;
        }

        return null;
    }

    public function getIsExternalLinkAttribute(): bool
    {
        $url = $this->safe_link_url;

        return $url !== null && (str_starts_with($url, 'http://') || str_starts_with($url, 'https://'));
    }

    public function getHasDescriptionAttribute(): bool
    {
        return $this->renderDescription() !== null;
    }

    public function renderDescription(bool $stripLinks = false): ?string
    {
        return static::sanitizeRichHtml($this->description, $stripLinks);
    }

    public function getHasContentAttribute(): bool
    {
        return ! empty($this->image_url)
            || ! empty(trim((string) $this->title))
            || $this->has_description;
    }

    /**
     * Sanitize rich text HTML from the popup editor while preserving safe text styling.
     */
    public static function sanitizeRichHtml(?string $html, bool $stripLinks = false): ?string
    {
        $raw = trim((string) $html);
        if ($raw === '') {
            return null;
        }

        $plainCheck = html_entity_decode(strip_tags($raw), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $plainCheck = trim(str_replace("\xc2\xa0", ' ', $plainCheck));
        if ($plainCheck === '') {
            return null;
        }

        if (! preg_match('/<[a-z][\s\S]*>/i', $raw)) {
            return nl2br(e($raw));
        }

        $doc = new \DOMDocument('1.0', 'UTF-8');
        $previousErrorSetting = libxml_use_internal_errors(true);
        $wrapped = '<?xml encoding="utf-8" ?><div id="popup-rich-root">'.$raw.'</div>';
        $doc->loadHTML($wrapped, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($previousErrorSetting);

        $root = $doc->getElementById('popup-rich-root');
        if (! $root) {
            return nl2br(e($plainCheck));
        }

        static::sanitizeDomChildren($root, $doc, $stripLinks);

        $output = '';
        foreach ($root->childNodes as $child) {
            $output .= $doc->saveHTML($child);
        }

        $output = trim($output);

        return $output !== '' ? $output : null;
    }

    private static function sanitizeDomChildren(\DOMNode $parent, \DOMDocument $doc, bool $stripLinks): void
    {
        $allowedTags = ['p', 'br', 'strong', 'b', 'em', 'i', 'u', 's', 'del', 'h1', 'h2', 'h3', 'h4', 'ul', 'ol', 'li', 'blockquote', 'span', 'div', 'a'];
        $dropWithContent = ['script', 'style', 'iframe', 'object', 'embed', 'svg', 'noscript'];

        $children = [];
        foreach ($parent->childNodes as $child) {
            $children[] = $child;
        }

        foreach ($children as $node) {
            if ($node instanceof \DOMText) {
                continue;
            }

            if (! $node instanceof \DOMElement) {
                $parent->removeChild($node);

                continue;
            }

            $tag = strtolower($node->tagName);

            if (in_array($tag, $dropWithContent, true)) {
                $parent->removeChild($node);

                continue;
            }

            static::sanitizeDomChildren($node, $doc, $stripLinks);

            if (! in_array($tag, $allowedTags, true) || ($tag === 'a' && $stripLinks)) {
                $replacement = $tag === 'a' && $stripLinks ? $doc->createElement('span') : null;
                if ($replacement) {
                    static::filterElementAttributes($node, $replacement, 'span');
                    while ($node->firstChild) {
                        $replacement->appendChild($node->firstChild);
                    }
                    $parent->replaceChild($replacement, $node);
                } else {
                    while ($node->firstChild) {
                        $parent->insertBefore($node->firstChild, $node);
                    }
                    $parent->removeChild($node);
                }

                continue;
            }

            $cleanEl = $doc->createElement($tag);
            static::filterElementAttributes($node, $cleanEl, $tag);
            while ($node->firstChild) {
                $cleanEl->appendChild($node->firstChild);
            }
            $parent->replaceChild($cleanEl, $node);
        }
    }

    private static function filterElementAttributes(\DOMElement $source, \DOMElement $target, string $tag): void
    {
        if ($source->hasAttribute('class')) {
            $classes = preg_split('/\s+/', trim($source->getAttribute('class'))) ?: [];
            $safeClasses = array_values(array_filter($classes, function ($cls) {
                return (bool) preg_match('/^ql-(align-(left|center|right|justify)|size-(small|large|huge)|indent-[1-8]|badge-(blue|emerald|amber|rose|dark))$/', $cls);
            }));
            if (! empty($safeClasses)) {
                $target->setAttribute('class', implode(' ', $safeClasses));
            }
        }

        if ($source->hasAttribute('style')) {
            $safeStyles = static::filterInlineStyles($source->getAttribute('style'));
            if ($safeStyles !== '') {
                $target->setAttribute('style', $safeStyles);
            }
        }

        if ($tag === 'a' && $source->hasAttribute('href')) {
            $href = trim($source->getAttribute('href'));
            if (preg_match('/^(https?:\/\/|\/|#|tel:|mailto:)/i', $href)) {
                $target->setAttribute('href', $href);
                if (str_starts_with(strtolower($href), 'http://') || str_starts_with(strtolower($href), 'https://')) {
                    $target->setAttribute('target', '_blank');
                    $target->setAttribute('rel', 'noopener noreferrer');
                }
            }
        }
    }

    private static function filterInlineStyles(string $style): string
    {
        $allowedProps = ['color', 'background-color', 'font-size', 'font-weight', 'font-style', 'text-decoration', 'text-align'];
        $safe = [];

        foreach (explode(';', $style) as $declaration) {
            if (! str_contains($declaration, ':')) {
                continue;
            }
            [$prop, $val] = explode(':', $declaration, 2);
            $prop = strtolower(trim($prop));
            $val = trim($val);

            if (! in_array($prop, $allowedProps, true) || $val === '') {
                continue;
            }

            if (preg_match('/(url\s*\(|expression\s*\(|javascript:|vbscript:|[<>])/i', $val)) {
                continue;
            }

            if (preg_match('/^[#a-zA-Z0-9\s.,()%+-]+$/', $val)) {
                $safe[] = $prop.': '.$val;
            }
        }

        return implode('; ', $safe);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }
}
