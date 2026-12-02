<?php

namespace OpenSID\LaravelFilemanager\Services;

use OpenSID\LaravelFilemanager\Support\FilemanagerConfig;

/**
 * Cross-checks uploaded bytes against the extension they claim to be —
 * FilemanagerConfig::isExtensionAllowed()/isFilenameSafe() only look at the
 * filename, which a webshell renamed to "shell.jpg" satisfies trivially.
 *
 * Coverage:
 * 1. Images — raster signature / getimagesize() sanity + polyglot scan
 *    (valid image concealing PHP/HTML/script in EXIF or trailing bytes).
 * 2. SVG XSS — script/object/foreignObject/event-handler/javascript: etc.
 *    (kept as defence-in-depth even though 'svg' is off the default
 *    whitelist; a host that re-adds it still gets this check).
 * 3. Every other allowed extension — file-signature (magic-byte) match
 *    against KNOWN_SIGNATURES, then a polyglot script scan of the whole
 *    file. An allowed non-image extension with no known signature is
 *    rejected outright: "can't verify" is treated as "don't trust".
 *
 * The polyglot scan reads the entire file (no 4 MB cap; streamed in
 * overlapping blocks, see scanInBlocks()) and treats every `<?` as a PHP
 * open tag — `<?php`, `<?=`, `<? ` and also the space-less short-tag forms
 * `<?system(...)` / ``<?`...` `` that PHP executes when short_open_tag=On
 * (the built-in default without a php.ini) — except the legitimate XML
 * processing instructions in ALLOWED_PROCESSING_INSTRUCTIONS (`<?xml`, XMP
 * `<?xpacket`).
 *
 * A bare `<?` is only 2 literal bytes, which real compressed raster
 * formats (PNG/JPEG/WebP) turn up by pure chance often enough to reject
 * legitimate uploads — every ~1 in 30 real PNGs in testing. Every
 * short-tag form therefore additionally requires a run of
 * plausible source-code bytes right after the marker (see
 * MIN_CODE_RUN_AFTER_SHORT_TAG), which real injected PHP always has and
 * random compressed binary essentially never does.
 */
class FileContentValidator
{
    /**
     * ext => list of alternatives; each alternative is a list of
     * [byteOffset, bytes] pairs that must ALL be present for that
     * alternative to match. The file is accepted if ANY alternative
     * matches. Extensions that share a container format (OOXML = zip,
     * legacy Office = OLE2, ISO-BMFF = ftyp) share signatures. A negative
     * byteOffset counts back from the end of the file (dmg's trailer).
     */
    protected const KNOWN_SIGNATURES = [
        'pdf' => [[[0, '%PDF-']], [[3, '%PDF-']]], // 2nd form tolerates a leading UTF-8 BOM
        'doc' => [[[0, "\xD0\xCF\x11\xE0\xA1\xB1\x1A\xE1"]]],
        'xls' => [[[0, "\xD0\xCF\x11\xE0\xA1\xB1\x1A\xE1"]]],
        'docx' => [[[0, "PK\x03\x04"]], [[0, "PK\x05\x06"]], [[0, "PK\x07\x08"]]],
        'xlsx' => [[[0, "PK\x03\x04"]], [[0, "PK\x05\x06"]], [[0, "PK\x07\x08"]]],
        'zip' => [[[0, "PK\x03\x04"]], [[0, "PK\x05\x06"]], [[0, "PK\x07\x08"]]],
        'rar' => [[[0, "Rar!\x1A\x07\x00"]], [[0, "Rar!\x1A\x07\x01\x00"]]],
        'gz' => [[[0, "\x1F\x8B"]]],
        'tar' => [[[257, 'ustar']]],
        'iso' => [[[32769, 'CD001']], [[32769, 'BEA01']]], // ISO 9660 / UDF volume descriptor
        'dmg' => [[[-512, 'koly']]], // UDIF trailer
        'mp3' => [[[0, 'ID3']], [[0, "\xFF\xFB"]], [[0, "\xFF\xF3"]], [[0, "\xFF\xF2"]], [[0, "\xFF\xFA"]], [[0, "\xFF\xE3"]]],
        'mpga' => [[[0, 'ID3']], [[0, "\xFF\xFB"]], [[0, "\xFF\xF3"]], [[0, "\xFF\xF2"]], [[0, "\xFF\xFA"]], [[0, "\xFF\xE3"]]],
        'm4a' => [[[4, 'ftyp']]],
        'ac3' => [[[0, "\x0B\x77"]]],
        'aiff' => [[[0, 'FORM'], [8, 'AIFF']], [[0, 'FORM'], [8, 'AIFC']]],
        'mid' => [[[0, 'MThd']]],
        'wma' => [[[0, "\x30\x26\xB2\x75\x8E\x66\xCF\x11"]]], // ASF header GUID
        'flv' => [[[0, 'FLV']]],
        'mpeg' => [[[0, "\x00\x00\x01\xBA"]], [[0, "\x00\x00\x01\xB3"]]], // MPEG-PS pack / sequence header
        'mpg' => [[[0, "\x00\x00\x01\xBA"]], [[0, "\x00\x00\x01\xB3"]]],
        'ogg' => [[[0, 'OggS']]],
        'wav' => [[[0, 'RIFF'], [8, 'WAVE']]],
        'avi' => [[[0, 'RIFF'], [8, 'AVI ']]],
        'webm' => [[[0, "\x1A\x45\xDF\xA3"]]],
        'mp4' => [[[4, 'ftyp']]],
        'm4v' => [[[4, 'ftyp']]],
        'mov' => [[[4, 'ftyp']], [[4, 'moov']], [[4, 'free']], [[4, 'mdat']], [[4, 'wide']], [[4, 'skip']]],
    ];

    /**
     * Minimum run of printable/text bytes required right after a short-tag
     * `<?` marker for it to count as embedded code rather than a chance
     * byte sequence inside compressed binary data.
     */
    protected const MIN_CODE_RUN_AFTER_SHORT_TAG = 10;

    /**
     * Content scans read the file in blocks of this size rather than
     * file_get_contents() of the whole upload.
     */
    protected const SCAN_BLOCK_BYTES = 1048576;

    /**
     * Tail of the previous block re-scanned with the next one. Far longer
     * than any marker (incl. the 10-byte code run after `<?=`), so a match
     * split across a block boundary is still found. Only markers padded
     * with more than this much whitespace (`<` + 4 KB of spaces +
     * `script`, which no browser/PHP parses as a tag anyway) could span it.
     */
    protected const SCAN_OVERLAP_BYTES = 4096;

    /**
     * Negative-lookahead body: XML processing-instruction targets that
     * legitimately follow `<?` inside images/SVG and are not PHP — the XML
     * declaration, XMP packet wrappers, and the `<?adobe-xap-filters ...?>`
     * PI older Photoshop writes into XMP. Case-insensitive via /i.
     */
    protected const ALLOWED_PROCESSING_INSTRUCTIONS = 'xml\b|xpacket\b|adobe-xap-filters\b';

    /**
     * Matches an embedded PHP open tag (any `<?` that is not an allowed XML
     * processing instruction, with or without a following space) or an
     * HTML/script document structure smuggled inside another file type.
     */
    protected const POLYGLOT_PATTERN = '/(<\s*script|<\?php|<\?(?!'.self::ALLOWED_PROCESSING_INSTRUCTIONS.')(?=[\x09\x0A\x0D\x20-\x7E]{'.self::MIN_CODE_RUN_AFTER_SHORT_TAG.',})|<!doctype\s+html|<\s*html\b|<\s*body\b)/i';

    public const REJECTED_SIGNATURE = 'signature';

    public const REJECTED_CONTENT = 'content';

    public function isValidUpload(string $localPath, string $extension): bool
    {
        return $this->rejectionReason($localPath, $extension) === null;
    }

    /**
     * Why an upload is refused: REJECTED_SIGNATURE (the bytes do not match
     * the extension), REJECTED_CONTENT (script or markup hidden in the
     * file), or null when it is acceptable.
     */
    public function rejectionReason(string $localPath, string $extension): ?string
    {
        $extension = mb_strtolower(ltrim($extension, '.'));

        if ($extension === 'svg') {
            return $this->isSafeSvg($localPath) ? null : self::REJECTED_CONTENT;
        }

        if (in_array($extension, config('filemanager.extensions.image', []), true)) {
            // getimagesize() has no reliable .ico decoder across PHP builds;
            // every other raster type must parse as an image.
            if ($extension === 'ico') {
                if (! $this->hasIcoSignature($localPath)) {
                    return self::REJECTED_SIGNATURE;
                }
            } elseif (@getimagesize($localPath) === false || $this->exceedsPixelLimit($localPath)) {
                return self::REJECTED_SIGNATURE;
            }

            return $this->isFreeOfEmbeddedScript($localPath) ? null : self::REJECTED_CONTENT;
        }

        // Non-image allowed type: signature must verify, then no polyglot.
        if (! $this->matchesKnownSignature($localPath, $extension)) {
            return self::REJECTED_SIGNATURE;
        }

        return $this->isFreeOfEmbeddedScript($localPath) ? null : self::REJECTED_CONTENT;
    }

    /**
     * ICONDIR header: reserved 0, then type 1 (icon) or 2 (cursor).
     */
    protected function hasIcoSignature(string $localPath): bool
    {
        $handle = @fopen($localPath, 'rb');
        if ($handle === false) {
            return false;
        }

        $header = fread($handle, 4);
        fclose($handle);

        return $header === "\x00\x00\x01\x00" || $header === "\x00\x00\x02\x00";
    }

    protected function isSafeSvg(string $localPath): bool
    {
        $pattern = '/(<\s*script|<\s*object|<\s*iframe|<\s*embed|<\s*foreignObject|<\s*meta|<\s*link|<\s*form|<\s*base|<\s*applet|<\s*style|<\s*set\b|<\s*animate|<!entity|<!doctype|javascript\s*:|data\s*:\s*text\/html|\b(on[a-zA-Z]+)\s*=|xlink\s*:\s*href|xmlns\s*:\s*script|<\?(?!'.self::ALLOWED_PROCESSING_INSTRUCTIONS.'))/i';

        $hasSvgRoot = false;
        $clean = $this->scanInBlocks($localPath, function (string $window) use ($pattern, &$hasSvgRoot): bool {
            $hasSvgRoot = $hasSvgRoot || str_contains($window, '<svg');

            // !== 0, not === 1: a PCRE error (false) must fail closed.
            return preg_match($pattern, $window) !== 0;
        });

        return $clean === true && $hasSvgRoot;
    }

    /**
     * Feeds the file to $matches in SCAN_BLOCK_BYTES windows, each prefixed
     * with the last SCAN_OVERLAP_BYTES of the previous window so a marker
     * straddling a block boundary is still seen whole. Peak memory is one
     * window instead of the whole upload (up to max_upload_size, read twice
     * on some paths before).
     *
     * @param  callable(string): bool  $matches  true = forbidden content found
     * @return bool|null true = clean, false = match found, null = unreadable
     */
    protected function scanInBlocks(string $localPath, callable $matches): ?bool
    {
        $handle = @fopen($localPath, 'rb');
        if ($handle === false) {
            return null;
        }

        try {
            $carry = '';

            while (! feof($handle)) {
                $block = fread($handle, self::SCAN_BLOCK_BYTES);
                if ($block === false) {
                    return null;
                }

                if ($block === '' && $carry !== '') {
                    break;
                }

                $window = $carry.$block;

                if ($matches($window)) {
                    return false;
                }

                $carry = substr($window, -self::SCAN_OVERLAP_BYTES);
            }

            return true;
        } finally {
            fclose($handle);
        }
    }

    protected function isSafeRasterImage(string $localPath, bool $checkImageSize): bool
    {
        if ($checkImageSize && (@getimagesize($localPath) === false || $this->exceedsPixelLimit($localPath))) {
            return false;
        }

        return $this->isFreeOfEmbeddedScript($localPath);
    }

    /**
     * Decompression-bomb guard: true when the image header declares more
     * pixels than config('filemanager.max_image_pixels'). Reads only the
     * header (getimagesize), never decodes the bitmap, so it is safe to
     * run on hostile input before GD ever touches it — GD running out of
     * memory is a fatal error that `catch (\Throwable)` cannot stop.
     * Files getimagesize() can't parse return false here; whether they are
     * acceptable at all is decided elsewhere.
     */
    public function exceedsPixelLimit(string $localPath): bool
    {
        $limit = (new FilemanagerConfig)->maxImagePixels();

        if ($limit <= 0) {
            return false;
        }

        $size = @getimagesize($localPath);

        if ($size === false) {
            return false;
        }

        return (int) $size[0] * (int) $size[1] > $limit;
    }

    /**
     * True when the file does not contain a PHP open tag or HTML/script
     * document structure anywhere in its bytes.
     */
    protected function isFreeOfEmbeddedScript(string $localPath): bool
    {
        return $this->scanInBlocks(
            $localPath,
            // !== 0, not === 1: a PCRE error (false) must fail closed.
            fn (string $window): bool => preg_match(self::POLYGLOT_PATTERN, $window) !== 0,
        ) === true;
    }

    /**
     * True when either the extension has no signature we know how to check
     * AND it is an image (handled elsewhere), or the file's leading bytes
     * match one of the known signatures for that extension. A non-image
     * allowed extension absent from KNOWN_SIGNATURES returns false — it
     * cannot be verified, so it is not accepted.
     */
    protected function matchesKnownSignature(string $localPath, string $extension): bool
    {
        $signatures = self::KNOWN_SIGNATURES[$extension] ?? null;

        if ($signatures === null) {
            return false;
        }

        $handle = @fopen($localPath, 'rb');
        if ($handle === false) {
            return false;
        }

        try {
            foreach ($signatures as $alternative) {
                $allPresent = true;

                foreach ($alternative as [$offset, $needle]) {
                    if ($this->readAt($handle, $offset, strlen($needle)) !== $needle) {
                        $allPresent = false;
                        break;
                    }
                }

                if ($allPresent) {
                    return true;
                }
            }

            return false;
        } finally {
            fclose($handle);
        }
    }

    /**
     * Reads $length bytes at $offset (negative = from the end of the file),
     * or null when the file is too short to hold them.
     *
     * @param  resource  $handle
     */
    protected function readAt($handle, int $offset, int $length): ?string
    {
        $seeked = $offset < 0 ? fseek($handle, $offset, SEEK_END) : fseek($handle, $offset);

        if ($seeked !== 0) {
            return null;
        }

        $bytes = fread($handle, $length);

        return $bytes === false ? null : $bytes;
    }
}
