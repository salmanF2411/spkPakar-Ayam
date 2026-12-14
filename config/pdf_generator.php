<?php
/**
 * SimplePdf - Standalone Pure-PHP PDF 1.4 Generator (Zero External Dependencies)
 * Supports A4 layout, Helvetica/Bold/Italic/Courier with exact AFM metrics,
 * word wrapping, rounded rectangles, multi-page headers/footers, and GD image embedding.
 */
class SimplePdf
{
    public $w = 595.28; // A4 width in pt
    public $h = 841.89; // A4 height in pt
    public $marginLeft = 40;
    public $marginRight = 40;
    public $marginTop = 36;
    public $marginBottom = 48;

    public $x = 40;
    public $y = 36;

    protected $pages = array();
    protected $currentPage = -1;
    protected $images = array(); // key => [w, h, data, name, objId]
    protected $footerCallback = null;
    protected $fontFamily = 'Helvetica';
    protected $fontStyle = '';
    protected $fontSize = 10;

    // Standard Adobe AFM widths (units per 1000 em) for Helvetica & Helvetica-Bold (ASCII 32..126 + common Latin-1)
    protected static $widthsRegular = array(
        32=>278,33=>278,34=>355,35=>556,36=>556,37=>889,38=>667,39=>191,40=>333,41=>333,42=>389,43=>584,
        44=>278,45=>333,46=>278,47=>278,48=>556,49=>556,50=>556,51=>556,52=>556,53=>556,54=>556,55=>556,
        56=>556,57=>556,58=>278,59=>278,60=>584,61=>584,62=>584,63=>556,64=>1015,65=>667,66=>667,67=>722,
        68=>722,69=>667,70=>611,71=>778,72=>722,73=>278,74=>500,75=>667,76=>556,77=>833,78=>722,79=>778,
        80=>667,81=>778,82=>722,83=>667,84=>611,85=>722,86=>667,87=>944,88=>667,89=>667,90=>611,91=>278,
        92=>278,93=>278,94=>469,95=>556,96=>333,97=>556,98=>556,99=>500,100=>556,101=>556,102=>278,103=>556,
        104=>556,105=>222,106=>222,107=>500,108=>222,109=>833,110=>556,111=>556,112=>556,113=>556,114=>333,
        115=>500,116=>278,117=>556,118=>500,119=>722,120=>500,121=>500,122=>500,123=>334,124=>260,125=>334,
        126=>584,150=>556,151=>1000,169=>737,183=>278
    );

    protected static $widthsBold = array(
        32=>278,33=>333,34=>474,35=>556,36=>556,37=>889,38=>722,39=>238,40=>333,41=>333,42=>389,43=>584,
        44=>278,45=>333,46=>278,47=>278,48=>556,49=>556,50=>556,51=>556,52=>556,53=>556,54=>556,55=>556,
        56=>556,57=>556,58=>333,59=>333,60=>584,61=>584,62=>584,63=>611,64=>975,65=>722,66=>722,67=>722,
        68=>722,69=>667,70=>611,71=>778,72=>722,73=>278,74=>556,75=>722,76=>611,77=>833,78=>722,79=>778,
        80=>667,81=>778,82=>722,83=>667,84=>611,85=>722,86=>667,87=>944,88=>667,89=>667,90=>611,91=>333,
        92=>278,93=>333,94=>584,95=>556,96=>333,97=>556,98=>611,99=>556,100=>611,101=>556,102=>333,103=>611,
        104=>611,105=>278,106=>278,107=>556,108=>278,109=>889,110=>611,111=>611,112=>611,113=>611,114=>389,
        115=>556,116=>333,117=>611,118=>556,119=>778,120=>556,121=>556,122=>500,123=>389,124=>280,125=>389,
        126=>584,150=>556,151=>1000,169=>737,183=>278
    );

    public function getContentWidth()
    {
        return $this->w - $this->marginLeft - $this->marginRight;
    }

    public function setFooterCallback($cb)
    {
        $this->footerCallback = $cb;
    }

    public function addPage()
    {
        $this->pages[] = '';
        $this->currentPage = count($this->pages) - 1;
        $this->x = $this->marginLeft;
        $this->y = $this->marginTop;
    }

    public function getPageCount()
    {
        return count($this->pages);
    }

    public function checkPageBreak($neededHeight)
    {
        if ($this->y + $neededHeight > ($this->h - $this->marginBottom)) {
            $this->addPage();
            return true;
        }
        return false;
    }

    protected function out($cmd)
    {
        $this->pages[$this->currentPage] .= $cmd . "\n";
    }

    protected function py($y)
    {
        return $this->h - $y;
    }

    protected function rgb($r, $g, $b)
    {
        return sprintf('%.3F %.3F %.3F', $r / 255, $g / 255, $b / 255);
    }

    public function setFillColor($r, $g, $b)
    {
        $this->out($this->rgb($r, $g, $b) . ' rg');
    }

    public function setDrawColor($r, $g, $b)
    {
        $this->out($this->rgb($r, $g, $b) . ' RG');
    }

    public function setTextColor($r, $g, $b)
    {
        $this->out($this->rgb($r, $g, $b) . ' rg');
    }

    public function setLineWidth($w)
    {
        $this->out(sprintf('%.2F w', $w));
    }

    public function setFont($style = '', $size = 10)
    {
        $this->fontStyle = strtoupper($style);
        $this->fontSize = $size;
    }

    protected function fontKey()
    {
        if ($this->fontStyle === 'B') return 'F2';
        if ($this->fontStyle === 'I') return 'F3';
        if ($this->fontStyle === 'BI') return 'F4';
        return 'F1';
    }

    public static function toWinAnsi($text)
    {
        $text = html_entity_decode((string) $text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = str_replace(
            array("\xe2\x80\x93", "\xe2\x80\x94", "\xe2\x80\x98", "\xe2\x80\x99", "\xe2\x80\x9c", "\xe2\x80\x9d", "\xc2\xa0", "\xe2\x80\xa2"),
            array('-', '-', "'", "'", '"', '"', ' ', '-'),
            $text
        );
        if (function_exists('iconv')) {
            $conv = @iconv('UTF-8', 'Windows-1252//TRANSLIT//IGNORE', $text);
            if ($conv !== false) {
                return $conv;
            }
        }
        return preg_replace('/[^\x20-\x7E\xA0-\xFF\r\n]/', '', $text);
    }

    protected static function escapePdfStr($s)
    {
        return str_replace(array('\\', '(', ')'), array('\\\\', '\\(', '\\)'), $s);
    }

    public function getStringWidth($text, $style = null, $size = null)
    {
        $st = $style !== null ? strtoupper($style) : $this->fontStyle;
        $sz = $size !== null ? $size : $this->fontSize;
        $tbl = ($st === 'B' || $st === 'BI') ? self::$widthsBold : self::$widthsRegular;
        $s = self::toWinAnsi($text);
        $len = strlen($s);
        $w = 0;
        for ($i = 0; $i < $len; $i++) {
            $ord = ord($s[$i]);
            $w += isset($tbl[$ord]) ? $tbl[$ord] : 556;
        }
        return ($w * $sz) / 1000.0;
    }

    public function wrapText($text, $maxWidth, $style = null, $size = null)
    {
        $text = str_replace(array("\r\n", "\r"), "\n", (string) $text);
        $paragraphs = explode("\n", $text);
        $result = array();

        foreach ($paragraphs as $para) {
            $para = trim($para);
            if ($para === '') {
                $result[] = '';
                continue;
            }
            $words = preg_split('/\s+/', $para);
            $line = '';
            foreach ($words as $word) {
                $candidate = ($line === '') ? $word : ($line . ' ' . $word);
                if ($this->getStringWidth($candidate, $style, $size) <= $maxWidth) {
                    $line = $candidate;
                } else {
                    if ($line !== '') {
                        $result[] = $line;
                        $line = $word;
                    } else {
                        // Force-split overly long single token
                        $chunk = '';
                        $chars = preg_split('//u', $word, -1, PREG_SPLIT_NO_EMPTY);
                        foreach ($chars as $ch) {
                            if ($this->getStringWidth($chunk . $ch, $style, $size) <= $maxWidth) {
                                $chunk .= $ch;
                            } else {
                                if ($chunk !== '') $result[] = $chunk;
                                $chunk = $ch;
                            }
                        }
                        $line = $chunk;
                    }
                }
            }
            if ($line !== '') {
                $result[] = $line;
            }
        }
        return $result;
    }

    public function drawRect($x, $y, $w, $h, $style = 'F')
    {
        $op = 'S';
        if ($style === 'F') $op = 'f';
        elseif ($style === 'FD' || $style === 'DF') $op = 'B';
        $this->out(sprintf('%.2F %.2F %.2F %.2F re %s', $x, $this->py($y + $h), $w, $h, $op));
    }

    public function drawRoundedRect($x, $y, $w, $h, $r, $style = 'FD')
    {
        $k = 0.55228475; // cubic Bezier approximation for quarter-circle
        $r = min($r, $w / 2, $h / 2);
        $kr = $r * $k;
        $x0 = $x;
        $x1 = $x + $w;
        $yTop = $this->py($y);
        $yBot = $this->py($y + $h);

        $op = 'S';
        if ($style === 'F') $op = 'f';
        elseif ($style === 'FD' || $style === 'DF') $op = 'B';

        $path = sprintf('%.2F %.2F m ', $x0 + $r, $yTop);
        $path .= sprintf('%.2F %.2F l ', $x1 - $r, $yTop);
        $path .= sprintf('%.2F %.2F %.2F %.2F %.2F %.2F c ', $x1 - $r + $kr, $yTop, $x1, $yTop - $r + $kr, $x1, $yTop - $r);
        $path .= sprintf('%.2F %.2F l ', $x1, $yBot + $r);
        $path .= sprintf('%.2F %.2F %.2F %.2F %.2F %.2F c ', $x1, $yBot + $r - $kr, $x1 - $r + $kr, $yBot, $x1 - $r, $yBot);
        $path .= sprintf('%.2F %.2F l ', $x0 + $r, $yBot);
        $path .= sprintf('%.2F %.2F %.2F %.2F %.2F %.2F c ', $x0 + $r - $kr, $yBot, $x0, $yBot + $r - $kr, $x0, $yBot + $r);
        $path .= sprintf('%.2F %.2F l ', $x0, $yTop - $r);
        $path .= sprintf('%.2F %.2F %.2F %.2F %.2F %.2F c ', $x0, $yTop - $r + $kr, $x0 + $r - $kr, $yTop, $x0 + $r, $yTop);
        $path .= 'h ' . $op;
        $this->out($path);
    }

    public function drawLine($x1, $y1, $x2, $y2)
    {
        $this->out(sprintf('%.2F %.2F m %.2F %.2F l S', $x1, $this->py($y1), $x2, $this->py($y2)));
    }

    public function drawText($x, $y, $text, $align = 'L', $boxW = 0)
    {
        $s = self::toWinAnsi($text);
        if ($s === '') return;
        $tx = $x;
        if ($align === 'C' && $boxW > 0) {
            $tw = $this->getStringWidth($text);
            $tx = $x + ($boxW - $tw) / 2;
        } elseif ($align === 'R' && $boxW > 0) {
            $tw = $this->getStringWidth($text);
            $tx = $x + $boxW - $tw;
        }
        // Baseline offset (~0.78 of font size from top y)
        $ty = $this->py($y + $this->fontSize * 0.78);
        $this->out(sprintf(
            'BT /%s %.2F Tf %.2F %.2F Td (%s) Tj ET',
            $this->fontKey(),
            $this->fontSize,
            $tx,
            $ty,
            self::escapePdfStr($s)
        ));
    }

    /**
     * Embeds any GD-supported image (PNG/JPG/GIF/WebP) as a crisp JPEG stream.
     * $bgRgb flattens PNG transparency cleanly onto the target background color.
     */
    public function drawImage($filePath, $x, $y, $w, $h = 0, $bgRgb = array(255, 255, 255), $circular = false)
    {
        if (!file_exists($filePath) || !function_exists('imagecreatefromstring')) {
            return false;
        }
        $key = md5($filePath . '|' . implode(',', $bgRgb) . '|' . ($circular ? '1' : '0'));
        if (!isset($this->images[$key])) {
            $raw = @file_get_contents($filePath);
            if ($raw === false) return false;
            $src = @imagecreatefromstring($raw);
            if (!$src) return false;

            $sw = imagesx($src);
            $sh = imagesy($src);
            $maxDim = 700;
            $scale = min(1.0, $maxDim / max($sw, $sh));
            $dw = max(1, (int) round($sw * $scale));
            $dh = max(1, (int) round($sh * $scale));

            $dst = imagecreatetruecolor($dw, $dh);
            $bg = imagecolorallocate($dst, $bgRgb[0], $bgRgb[1], $bgRgb[2]);
            imagefill($dst, 0, 0, $bg);
            imagealphablending($dst, true);
            imagecopyresampled($dst, $src, 0, 0, 0, 0, $dw, $dh, $sw, $sh);
            imagedestroy($src);

            if ($circular) {
                $r = min($dw, $dh) / 2.0;
                $cx = $dw / 2.0;
                $cy = $dh / 2.0;
                $ringW = max(2.0, $r * 0.08);
                $white = imagecolorallocate($dst, 255, 255, 255);
                // Re-composite logo slightly inset inside a crisp white circular badge on $bgRgb
                $badge = imagecreatetruecolor($dw, $dh);
                $badgeBg = imagecolorallocate($badge, $bgRgb[0], $bgRgb[1], $bgRgb[2]);
                $badgeWhite = imagecolorallocate($badge, 255, 255, 255);
                imagefill($badge, 0, 0, $badgeBg);
                imagefilledellipse($badge, (int) round($cx), (int) round($cy), $dw - 2, $dh - 2, $badgeWhite);
                $inset = (int) round($ringW);
                $innerW = max(1, $dw - $inset * 2);
                $innerH = max(1, $dh - $inset * 2);
                $src2 = @imagecreatefromstring($raw);
                if ($src2) {
                    imagealphablending($badge, true);
                    imagecopyresampled($badge, $src2, $inset, $inset, 0, 0, $innerW, $innerH, imagesx($src2), imagesy($src2));
                    imagedestroy($src2);
                }
                imagedestroy($dst);
                $dst = $badge;
            }

            ob_start();
            imagejpeg($dst, null, 92);
            $jpegData = ob_get_clean();
            imagedestroy($dst);

            $idx = count($this->images) + 1;
            $this->images[$key] = array(
                'w' => $dw,
                'h' => $dh,
                'data' => $jpegData,
                'name' => 'Im' . $idx,
                'objId' => 0
            );
        }

        $info = $this->images[$key];
        if ($h <= 0) {
            $h = $w * ($info['h'] / $info['w']);
        }
        $this->out(sprintf(
            'q %.2F 0 0 %.2F %.2F %.2F cm /%s Do Q',
            $w,
            $h,
            $x,
            $this->py($y + $h),
            $info['name']
        ));
        return true;
    }

    public function buildBinary()
    {
        $totalPages = count($this->pages);
        if ($this->footerCallback !== null) {
            $savedPage = $this->currentPage;
            for ($p = 0; $p < $totalPages; $p++) {
                $this->currentPage = $p;
                call_user_func($this->footerCallback, $this, $p + 1, $totalPages);
            }
            $this->currentPage = $savedPage;
        }

        $objects = array();
        $addObj = function ($content) use (&$objects) {
            $objects[] = $content;
            return count($objects);
        };

        // 1: Catalog, 2: Pages (placeholders filled after pages created)
        $catalogId = $addObj('');
        $pagesId = $addObj('');

        // Fonts (Standard Type1 WinAnsi)
        $f1 = $addObj('<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>');
        $f2 = $addObj('<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>');
        $f3 = $addObj('<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Oblique /Encoding /WinAnsiEncoding >>');
        $f4 = $addObj('<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-BoldOblique /Encoding /WinAnsiEncoding >>');

        // Image XObjects
        $xobjRes = '';
        foreach ($this->images as $k => &$img) {
            $len = strlen($img['data']);
            $img['objId'] = $addObj(
                sprintf(
                    "<< /Type /XObject /Subtype /Image /Width %d /Height %d /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /DCTDecode /Length %d >>\nstream\n%s\nendstream",
                    $img['w'],
                    $img['h'],
                    $len,
                    $img['data']
                )
            );
            $xobjRes .= sprintf('/%s %d 0 R ', $img['name'], $img['objId']);
        }
        unset($img);

        $resources = sprintf(
            '<< /Font << /F1 %d 0 R /F2 %d 0 R /F3 %d 0 R /F4 %d 0 R >> %s >>',
            $f1,
            $f2,
            $f3,
            $f4,
            $xobjRes !== '' ? '/XObject << ' . $xobjRes . '>>' : ''
        );

        // Page objects & content streams
        $pageIds = array();
        foreach ($this->pages as $streamRaw) {
            if (function_exists('gzcompress')) {
                $compressed = gzcompress($streamRaw);
                $contentId = $addObj(
                    sprintf("<< /Filter /FlateDecode /Length %d >>\nstream\n%s\nendstream", strlen($compressed), $compressed)
                );
            } else {
                $contentId = $addObj(
                    sprintf("<< /Length %d >>\nstream\n%s\nendstream", strlen($streamRaw), $streamRaw)
                );
            }
            $pageId = $addObj(
                sprintf(
                    '<< /Type /Page /Parent %d 0 R /MediaBox [0 0 %.2F %.2F] /Resources %s /Contents %d 0 R >>',
                    $pagesId,
                    $this->w,
                    $this->h,
                    $resources,
                    $contentId
                )
            );
            $pageIds[] = $pageId;
        }

        $kids = implode(' ', array_map(function ($id) { return $id . ' 0 R'; }, $pageIds));
        $objects[$pagesId - 1] = sprintf('<< /Type /Pages /Kids [%s] /Count %d >>', $kids, count($pageIds));
        $objects[$catalogId - 1] = sprintf('<< /Type /Catalog /Pages %d 0 R >>', $pagesId);

        // Serialize PDF 1.4 binary with exact byte offsets
        $pdf = "%PDF-1.4\n%\xE2\xE3\xCF\xD3\n";
        $offsets = array(0);
        foreach ($objects as $idx => $body) {
            $offsets[] = strlen($pdf);
            $pdf .= ($idx + 1) . " 0 obj\n" . $body . "\nendobj\n";
        }
        $xrefPos = strlen($pdf);
        $count = count($objects) + 1;
        $pdf .= "xref\n0 " . $count . "\n";
        $pdf .= "0000000000 65535 f \n";
        for ($i = 1; $i < $count; $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }
        $pdf .= sprintf("trailer\n<< /Size %d /Root %d 0 R >>\nstartxref\n%d\n%%%%EOF\n", $count, $catalogId, $xrefPos);

        return $pdf;
    }

    public function output($filename = 'document.pdf', $download = false)
    {
        $binary = $this->buildBinary();
        while (ob_get_level() > 0) {
            @ob_end_clean();
        }
        $disposition = $download ? 'attachment' : 'inline';
        header('Content-Type: application/pdf');
        header('Content-Disposition: ' . $disposition . '; filename="' . $filename . '"');
        header('Content-Length: ' . strlen($binary));
        header('Cache-Control: private, max-age=0, must-revalidate');
        header('Pragma: public');
        echo $binary;
        exit;
    }
}
?>
