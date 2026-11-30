<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;
use Illuminate\Support\Str;

/**
 * Ambil pasangan tanya-jawab dari isi artikel untuk data terstruktur schema.org FAQPage.
 *
 * Aturannya sederhana dan sesuai cara Google membaca "People also ask":
 *   - pertanyaan = subjudul <h2>/<h3> yang diakhiri tanda tanya
 *   - jawaban    = teks setelah subjudul itu sampai subjudul berikutnya (paragraf, list, kutipan)
 * Karena diambil dari isi artikel, tanya-jawab di JSON-LD selalu sama dengan yang tampil di halaman
 * (syarat Google: FAQ di data terstruktur harus terlihat oleh pengunjung).
 */
class BlogFaq
{
    /** Minimal pasangan tanya-jawab agar FAQPage dicetak. */
    public const MIN_ITEMS = 2;
    private const MAX_ITEMS = 10;
    private const MAX_ANSWER_CHARS = 1000;

    /** @return array<int, array{question: string, answer: string}> */
    public static function extract(?string $html): array
    {
        if (blank($html) || !preg_match('/<h[23][^>]*>[^<]*\?/i', $html)) {
            return [];
        }

        $doc = new DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);
        $doc->loadHTML('<?xml encoding="UTF-8"?><div id="__faq">' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = $doc->getElementById('__faq');
        if (!$root) {
            return [];
        }

        $items = [];
        $question = null;
        $answer = [];

        $flush = function () use (&$items, &$question, &$answer) {
            $text = self::clean(implode(' ', $answer));
            if ($question !== null && $text !== '') {
                $items[] = ['question' => $question, 'answer' => Str::limit($text, self::MAX_ANSWER_CHARS)];
            }
            $question = null;
            $answer = [];
        };

        foreach (self::blocks($root) as $node) {
            $tag = $node instanceof DOMElement ? strtolower($node->nodeName) : '#text';

            if (in_array($tag, ['h2', 'h3'], true)) {
                $flush();
                $heading = self::clean($node->textContent);
                if (preg_match('/[?？]\s*$/u', $heading)) {
                    $question = $heading;
                }
                continue;
            }

            if ($question !== null && in_array($tag, ['p', 'ul', 'ol', 'blockquote', 'pre', '#text'], true)) {
                // List dibaca per butir agar jawaban tetap rapi ("a; b; c").
                $answer[] = in_array($tag, ['ul', 'ol'], true)
                    ? implode('; ', array_map(fn ($li) => self::clean($li->textContent), iterator_to_array($node->getElementsByTagName('li'))))
                    : $node->textContent;
            }
        }
        $flush();

        // Pertanyaan ganda (judul sama) cukup sekali.
        $items = collect($items)->unique(fn ($i) => mb_strtolower($i['question']))->take(self::MAX_ITEMS)->values()->all();

        return count($items) >= self::MIN_ITEMS ? $items : [];
    }

    /** JSON-LD FAQPage, atau null bila tanya-jawab kurang dari MIN_ITEMS. */
    public static function jsonLd(?string $html): ?array
    {
        $items = self::extract($html);
        if ($items === []) {
            return null;
        }

        return [
            '@context'   => 'https://schema.org',
            '@type'      => 'FAQPage',
            'mainEntity' => array_map(fn ($i) => [
                '@type'          => 'Question',
                'name'           => $i['question'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $i['answer']],
            ], $items),
        ];
    }

    /**
     * Urutan blok tingkat atas. Pembungkus (div/section) ditelusuri ke dalam agar subjudul di dalamnya tetap terbaca.
     *
     * @return iterable<DOMNode>
     */
    private static function blocks(DOMNode $parent): iterable
    {
        foreach (iterator_to_array($parent->childNodes) as $node) {
            if ($node instanceof DOMElement && in_array(strtolower($node->nodeName), ['div', 'section', 'article'], true)) {
                yield from self::blocks($node);
            } elseif ($node instanceof DOMElement || ($node->nodeType === XML_TEXT_NODE && trim($node->textContent) !== '')) {
                yield $node;
            }
        }
    }

    private static function clean(string $text): string
    {
        return trim(preg_replace('/\s+/u', ' ', html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8')));
    }
}
