<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

const PUBLIC_TEXT_IMAGE_RENDERER_VERSION = '4';
const PUBLIC_TEXT_IMAGE_WIDTH = 360;
const PUBLIC_TEXT_IMAGE_MAX_HEIGHT = 2000;

final class PublicTextImageRenderException extends RuntimeException {}

/** @return array{clean:string,night:string} */
function public_text_image_urls(string $key, string $text): array
{
    if (trim($text) === '') {
        return ['clean' => '', 'night' => ''];
    }
    $base = rtrim((string) config('upload_url'), '/');
    $directory = rtrim((string) config('upload_dir'), '/') . '/public-text/';
    $urls = [];
    foreach (['clean', 'night'] as $look) {
        $filename = public_text_image_filename($key, $text, $look);
        if (!is_file($directory . $filename)) {
            foreach (['3', '2'] as $version) {
                $previous = public_text_image_filename($key, $text, $look, $version);
                if (is_file($directory . $previous)) {
                    $filename = $previous;
                    break;
                }
            }
        }
        $urls[$look] = $base . '/public-text/' . $filename;
    }
    return $urls;
}

function public_text_image_filename(string $key, string $text, string $look, string $version = PUBLIC_TEXT_IMAGE_RENDERER_VERSION): string
{
    $hash = hash('sha256', $version . "\n" . $key . "\n" . $look . "\n" . $text);
    return $key . '-' . $look . '-' . substr($hash, 0, 16) . '.png';
}

/** @param array{credits:string,imprint:string,routeHint:string} $texts */
function generate_public_text_images(array $texts): array
{
    if (!function_exists('imagecreatetruecolor') || !function_exists('imagettfbbox') || !function_exists('imagettftext')) {
        throw new PublicTextImageRenderException('GD mit FreeType-Unterstützung ist auf dem Server nicht verfügbar.');
    }

    [$font, $fontBold] = public_text_image_fonts();
    if (!is_readable($font) || !is_readable($fontBold)) {
        throw new PublicTextImageRenderException('Eine lokale Schriftart für die Bilddarstellung fehlt.');
    }

    $directory = rtrim((string) config('upload_dir'), '/') . '/public-text';
    if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
        throw new PublicTextImageRenderException('Das Verzeichnis für die Bilddarstellung konnte nicht erstellt werden.');
    }

    $published = [];
    $temporaries = [];
    try {
        foreach (['credits' => $texts['credits'], 'imprint' => $texts['imprint']] as $key => $text) {
            if (trim($text) === '') {
                continue;
            }
            foreach (['clean', 'night'] as $look) {
                $filename = public_text_image_filename($key, $text, $look);
                $temporary = $directory . '/.' . bin2hex(random_bytes(8)) . '.tmp';
                render_public_text_image($temporary, public_text_html_to_blocks($text), $look, $font, $fontBold);
                $temporaries[] = $temporary;
                $published[] = [$temporary, $directory . '/' . $filename, public_text_image_urls($key, $text)[$look]];
            }
        }
        foreach ($published as [$temporary, $destination]) {
            if (!@rename($temporary, $destination)) {
                throw new PublicTextImageRenderException('Eine Bilddatei konnte nicht veröffentlicht werden.');
            }
        }
    } catch (Throwable $error) {
        foreach ($temporaries as $temporary) {
            if (is_file($temporary)) {
                @unlink($temporary);
            }
        }
        if ($error instanceof PublicTextImageRenderException) {
            throw $error;
        }
        throw new PublicTextImageRenderException('Die Bildvarianten konnten nicht erstellt werden: ' . $error->getMessage(), 0, $error);
    }

    return [
        'credits' => public_text_image_urls('credits', $texts['credits']),
        'imprint' => public_text_image_urls('imprint', $texts['imprint']),
    ];
}

/** @return list<array{type:string,text:string,url:string|null}> */
function public_text_html_to_blocks(string $html): array
{
    $blocks = [];
    if (trim($html) === '') {
        return $blocks;
    }
    if (!class_exists('DOMDocument') || !class_exists('DOMElement') || !function_exists('libxml_use_internal_errors')) {
        return public_text_html_to_blocks_without_dom($html);
    }

    $document = new DOMDocument();
    $previous = libxml_use_internal_errors(true);
    $document->loadHTML('<?xml encoding="utf-8" ?><body>' . $html . '</body>', LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
    libxml_clear_errors();
    libxml_use_internal_errors($previous);

    $body = $document->getElementsByTagName('body')->item(0);
    if (!$body) {
        return $blocks;
    }

    $walk = function (DOMNode $node) use (&$blocks, &$walk): void {
        if ($node instanceof DOMText) {
            if (trim($node->textContent) !== '') {
                public_text_append_lines($blocks, html_entity_decode($node->textContent, ENT_QUOTES | ENT_HTML5, 'UTF-8'), 'paragraph');
            }
            return;
        }
        if (!$node instanceof DOMElement) {
            return;
        }

        $tag = strtolower($node->tagName);
        if (in_array($tag, ['h1', 'h2', 'h3', 'h4', 'h5', 'h6'], true)) {
            public_text_append_lines($blocks, html_entity_decode(public_text_node_text($node), ENT_QUOTES | ENT_HTML5, 'UTF-8'), 'heading');
            return;
        }
        if ($tag === 'li') {
            public_text_append_lines($blocks, html_entity_decode(public_text_node_text($node), ENT_QUOTES | ENT_HTML5, 'UTF-8'), 'list');
            return;
        }
        if ($tag === 'a') {
            $text = html_entity_decode(public_text_node_text($node), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $url = trim($node->getAttribute('href'));
            public_text_append_lines($blocks, $text, 'link', filter_var($url, FILTER_VALIDATE_URL) !== false ? $url : null);
            return;
        }
        if ($tag === 'br') {
            $blocks[] = ['type' => 'break', 'text' => '', 'url' => null];
            return;
        }
        foreach ($node->childNodes as $child) {
            $walk($child);
        }
    };
    $walk($body);
    return $blocks;
}

function public_text_node_text(DOMNode $node): string
{
    if ($node instanceof DOMText) {
        return $node->textContent;
    }
    if ($node instanceof DOMElement && strtolower($node->tagName) === 'br') {
        return "\n";
    }
    $text = '';
    foreach ($node->childNodes as $child) {
        $text .= public_text_node_text($child);
    }
    return $text;
}

/** @param list<array{type:string,text:string,url:string|null}> $blocks */
function public_text_append_lines(array &$blocks, string $text, string $type, ?string $url = null): void
{
    $lines = preg_split('/\r\n|\r|\n/', $text);
    foreach ($lines as $index => $line) {
        if ($index > 0) {
            $blocks[] = ['type' => 'break', 'text' => '', 'url' => null];
        }
        $line = trim(preg_replace('/[ \t]+/u', ' ', $line));
        if ($line !== '') {
            $blocks[] = ['type' => $type, 'text' => $line, 'url' => $url];
        }
    }
}

/** @return list<array{type:string,text:string,url:string|null}> */
function public_text_html_to_blocks_without_dom(string $html): array
{
    $html = preg_replace_callback(
        '/<a\b[^>]*href=(["\'])(.*?)\1[^>]*>(.*?)<\/a>/is',
        static function (array $match): string {
            $label = trim(strip_tags(html_entity_decode($match[3], ENT_QUOTES | ENT_HTML5, 'UTF-8')));
            $url = trim(html_entity_decode($match[2], ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            return $label . ($url !== '' ? ' (' . $url . ')' : '');
        },
        $html
    ) ?? $html;
    $html = preg_replace('/<br\s*\/?>|<\/(?:p|li|h[1-6])\s*>/i', "\n", $html) ?? $html;
    $plain = trim(html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    $blocks = [];
    if ($plain !== '') {
        public_text_append_lines($blocks, $plain, 'paragraph');
    }
    return $blocks;
}

function public_text_remove_trailing_emoji(string $text): string
{
    $cleaned = preg_replace('/(?:[ \t]*[\x{1F000}-\x{1FAFF}\x{2600}-\x{27BF}\x{200D}\x{FE0E}\x{FE0F}])+[ \t]*$/u', '', $text);
    if ($cleaned === null) {
        throw new PublicTextImageRenderException('Der Bildtext enthält ungültige Zeichen.');
    }
    return $cleaned;
}

/** @param list<array{type:string,text:string,url:string|null}> $blocks */
function render_public_text_image(
    string $destination,
    array $blocks,
    string $look,
    string $font,
    string $fontBold
): void {
    $width = PUBLIC_TEXT_IMAGE_WIDTH;
    $padding = 22;
    $contentWidth = $width - ($padding * 2);
    $fontSize = 12;
    $headingSize = 15;
    $lineHeight = 18;
    $headingLineHeight = 22;
    $gap = 8;

    $lines = [];
    foreach ($blocks as $block) {
        if ($block['type'] === 'break') {
            $last = count($lines) - 1;
            if ($last >= 0 && $lines[$last]['type'] === 'gap') {
                array_pop($lines);
            } else {
                $lines[] = ['text' => '', 'type' => 'blank', 'size' => $fontSize];
            }
            continue;
        }
        $text = public_text_remove_trailing_emoji($block['text']);
        if ($text === '') {
            continue;
        }
        if ($block['type'] === 'link' && $block['url'] !== null) {
            $text .= ' (' . $block['url'] . ')';
        }
        if ($block['type'] === 'heading') {
            $lines = array_merge($lines, wrap_public_text_line($text, $headingSize, $fontBold, $contentWidth));
            $lines[] = ['text' => '', 'type' => 'heading-gap', 'size' => $headingSize];
        } elseif ($block['type'] === 'list') {
            $lines = array_merge($lines, wrap_public_text_line('• ' . $text, $fontSize, $font, $contentWidth - 8));
        } else {
            $lines = array_merge($lines, wrap_public_text_line($text, $fontSize, $font, $contentWidth));
        }
        $lines[] = ['text' => '', 'type' => 'gap', 'size' => $fontSize];
    }

    $height = $padding * 2;
    foreach ($lines as $line) {
        $height += $line['type'] === 'heading-gap' ? 4 : ($line['type'] === 'gap' ? $gap : ($line['size'] > $fontSize ? $headingLineHeight : $lineHeight));
    }
    $height = max(120, min(PUBLIC_TEXT_IMAGE_MAX_HEIGHT, $height));

    $image = imagecreatetruecolor($width, $height);
    if (!$image) {
        throw new PublicTextImageRenderException('Das PNG-Bild konnte nicht im Speicher erstellt werden.');
    }
    $background = $look === 'night' ? imagecolorallocate($image, 11, 15, 23) : imagecolorallocate($image, 242, 242, 247);
    $foreground = $look === 'night' ? imagecolorallocate($image, 234, 240, 255) : imagecolorallocate($image, 28, 28, 30);
    $muted = $look === 'night' ? imagecolorallocate($image, 154, 167, 196) : imagecolorallocate($image, 95, 95, 100);
    imagefilledrectangle($image, 0, 0, $width, $height, $background);

    $y = $padding;
    foreach ($lines as $line) {
        if ($line['type'] === 'gap') {
            $y += $gap;
            continue;
        }
        if ($line['type'] === 'heading-gap') {
            $y += 4;
            continue;
        }
        if ($line['type'] === 'blank') {
            $y += $lineHeight;
            continue;
        }
        $isHeading = $line['size'] === $headingSize;
        imagettftext(
            $image,
            $line['size'],
            0,
            $padding,
            $y + $line['size'],
            $isHeading ? $foreground : $foreground,
            $isHeading ? $fontBold : $font,
            $line['text']
        );
        $y += $isHeading ? $headingLineHeight : $lineHeight;
    }

    if (!imagepng($image, $destination, 6)) {
        imagedestroy($image);
        throw new PublicTextImageRenderException('Das PNG-Bild konnte nicht gespeichert werden.');
    }
    imagedestroy($image);
}

/** @return list<array{text:string,type:string,size:int}> */
function wrap_public_text_line(string $text, int $size, string $font, int $width): array
{
    $text = preg_replace('/\s+/u', ' ', trim($text)) ?? '';
    if ($text === '') {
        return [];
    }
    $lines = [];
    $current = '';
    foreach (preg_split('/\s+/u', $text) as $word) {
        $candidate = $current === '' ? $word : $current . ' ' . $word;
        if (public_text_text_width($candidate, $size, $font) <= $width) {
            $current = $candidate;
            continue;
        }
        if ($current !== '') {
            $lines[] = ['text' => $current, 'type' => 'text', 'size' => $size];
            $current = '';
        }
        if (public_text_text_width($word, $size, $font) <= $width) {
            $current = $word;
            continue;
        }
        foreach (preg_split('//u', $word, -1, PREG_SPLIT_NO_EMPTY) as $character) {
            $candidate = $current . $character;
            if (public_text_text_width($candidate, $size, $font) > $width && $current !== '') {
                $lines[] = ['text' => $current, 'type' => 'text', 'size' => $size];
                $current = $character;
            } else {
                $current = $candidate;
            }
        }
    }
    if ($current !== '') {
        $lines[] = ['text' => $current, 'type' => 'text', 'size' => $size];
    }
    return $lines;
}

function public_text_text_width(string $text, int $size, string $font): int
{
    $box = imagettfbbox($size, 0, $font, $text);
    if ($box === false) {
        return 0;
    }
    return (int) abs($box[2] - $box[0]);
}

/** @return array{0:string,1:string} */
function public_text_image_fonts(): array
{
    $regularCandidates = [
        '/System/Library/Fonts/Supplemental/Arial.ttf',
        '/Library/Fonts/Arial.ttf',
        '/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf',
        '/usr/share/fonts/truetype/liberation2/LiberationSans-Regular.ttf',
        '/usr/share/fonts/truetype/liberation/LiberationSans-Regular.ttf',
        '/usr/local/share/fonts/dejavu/DejaVuSans.ttf',
    ];
    $boldCandidates = [
        '/System/Library/Fonts/Supplemental/Arial Bold.ttf',
        '/Library/Fonts/Arial Bold.ttf',
        '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf',
        '/usr/share/fonts/truetype/liberation2/LiberationSans-Bold.ttf',
        '/usr/share/fonts/truetype/liberation/LiberationSans-Bold.ttf',
        '/usr/local/share/fonts/dejavu/DejaVuSans-Bold.ttf',
    ];
    foreach ($regularCandidates as $regular) {
        foreach ($boldCandidates as $bold) {
            if (is_readable($regular) && is_readable($bold)) {
                return [$regular, $bold];
            }
        }
    }
    foreach ($regularCandidates as $regular) {
        if (is_readable($regular)) {
            return [$regular, $regular];
        }
    }
    return ['', ''];
}
