<?php
error_reporting(0);
date_default_timezone_set('Asia/Jakarta');

require_once __DIR__ . '/config/pdf_generator.php';

function sp_format_tanggal_id($rawDate)
{
    $bulan = array(
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    );
    $ts = strtotime((string) $rawDate);
    if (!$ts) {
        return (string) $rawDate;
    }
    $d = (int) date('j', $ts);
    $m = (int) date('n', $ts);
    $y = date('Y', $ts);
    $time = date('H:i', $ts);
    return $d . ' ' . $bulan[$m] . ' ' . $y . ', ' . $time . ' WIB';
}

function sp_clean_pdf_text($text)
{
    $text = str_replace(array('<br>', '<br/>', '<br />', '</p>', '</li>'), "\n", (string) $text);
    $text = strip_tags($text);
    $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $text = str_replace(array("\r\n", "\r"), "\n", $text);
    $text = preg_replace("/\n{3,}/", "\n\n", $text);
    return trim($text);
}

/**
 * Membangun objek SimplePdf untuk Laporan Hasil Diagnosa SipakarAyam
 */
function sp_build_diagnosis_pdf($data)
{
    $pdf = new SimplePdf();
    $pdf->marginLeft = 40;
    $pdf->marginRight = 40;
    $pdf->marginTop = 34;
    $pdf->marginBottom = 50;

    $printedAt = sp_format_tanggal_id(date('Y-m-d H:i:s'));
    $pdf->setFooterCallback(function ($p, $pageNo, $totalPages) use ($printedAt) {
        $fy = $p->h - 34;
        $cw = $p->getContentWidth();
        $p->setDrawColor(216, 228, 225);
        $p->setLineWidth(0.8);
        $p->drawLine($p->marginLeft, $fy - 6, $p->marginLeft + $cw, $fy - 6);

        $p->setFont('', 8);
        $p->setTextColor(100, 116, 139);
        $p->drawText($p->marginLeft, $fy, 'SipakarAyam - Kelompok 2, Fakultas Teknik Universitas Suryakancana', 'L');
        $p->drawText($p->marginLeft, $fy, 'Dicetak: ' . $printedAt . '  |  Halaman ' . $pageNo . ' dari ' . $totalPages, 'R', $cw);
    });

    $pdf->addPage();
    $cw = $pdf->getContentWidth(); // 515.28 pt
    $ml = $pdf->marginLeft;

    // ==================== HEADER BANNER ====================
    $headerH = 70;
    $pdf->setFillColor(15, 118, 110);
    $pdf->drawRect(0, 0, $pdf->w, $headerH, 'F');
    // Subtle darker left accent band
    $pdf->setFillColor(11, 79, 74);
    $pdf->drawRect(0, 0, 84, $headerH, 'F');
    // Warm amber bottom accent stripe
    $pdf->setFillColor(245, 158, 11);
    $pdf->drawRect(0, $headerH, $pdf->w, 3.5, 'F');

    // Left Logo: SipakarAyam (crisp circular white-ring badge on #0b4f4a)
    $logoApp = __DIR__ . '/gambar/admin/logo-fiks.png';
    if (file_exists($logoApp)) {
        $pdf->drawImage($logoApp, 19, 11, 48, 48, array(11, 79, 74), true);
    }

    // Right Logo: Universitas Suryakancana (crisp circular white-ring badge on #0f766e)
    $logoUnsur = __DIR__ . '/aset/tentang/logo-unsur.png';
    if (file_exists($logoUnsur)) {
        $pdf->drawImage($logoUnsur, $pdf->w - 67, 11, 48, 48, array(15, 118, 110), true);
    }

    // Header Titles
    $pdf->setFont('B', 13.5);
    $pdf->setTextColor(255, 255, 255);
    $pdf->drawText(96, 14, 'LAPORAN HASIL DIAGNOSA PENYAKIT AYAM');

    $pdf->setFont('', 9.5);
    $pdf->setTextColor(209, 250, 229);
    $pdf->drawText(96, 33, 'SipakarAyam - Sistem Pakar Diagnosa Penyakit Pada Ayam');

    $pdf->setFont('', 8.5);
    $pdf->setTextColor(253, 230, 138);
    $pdf->drawText(96, 48, 'Kelompok 2  |  Fakultas Teknik, Universitas Suryakancana');

    $pdf->y = $headerH + 14;

    // ==================== METADATA STRIP ====================
    $metaH = 26;
    $pdf->setFillColor(248, 251, 250);
    $pdf->setDrawColor(216, 228, 225);
    $pdf->setLineWidth(0.9);
    $pdf->drawRoundedRect($ml, $pdf->y, $cw, $metaH, 7, 'FD');

    $idStr = '#' . str_pad((string) $data['id_hasil'], 4, '0', STR_PAD_LEFT);
    $tglStr = sp_format_tanggal_id($data['tanggal']);

    $pdf->setFont('B', 8.5);
    $pdf->setTextColor(15, 118, 110);
    $pdf->drawText($ml + 12, $pdf->y + 8, 'ID Diagnosa:');
    $pdf->setFont('', 8.5);
    $pdf->setTextColor(30, 41, 59);
    $pdf->drawText($ml + 72, $pdf->y + 8, $idStr);

    $pdf->setFont('B', 8.5);
    $pdf->setTextColor(15, 118, 110);
    $pdf->drawText($ml + 135, $pdf->y + 8, 'Tanggal:');
    $pdf->setFont('', 8.5);
    $pdf->setTextColor(30, 41, 59);
    $pdf->drawText($ml + 178, $pdf->y + 8, $tglStr);

    $pdf->setFont('B', 8.5);
    $pdf->setTextColor(15, 118, 110);
    $pdf->drawText($ml + 358, $pdf->y + 8, 'Metode:');
    $pdf->setFont('', 8.5);
    $pdf->setTextColor(30, 41, 59);
    $pdf->drawText($ml + 398, $pdf->y + 8, 'Certainty Factor (CF)');

    $pdf->y += $metaH + 12;

    // ==================== HERO SUMMARY CARD ====================
    $utama = $data['utama'];
    $hasUtama = !empty($utama);

    $imgW = 108;
    $imgH = 78;
    $textAreaW = $cw - $imgW - 40;

    $namaUtama = $hasUtama ? trim($utama['nama']) : 'Tidak Teridentifikasi';
    $cfVal = $hasUtama ? (float) $utama['cf'] : 0.0;
    $cfPct = round($cfVal * 100, 2);
    $cfFormatted = number_format($cfVal, 4);

    $titleLines = $pdf->wrapText($namaUtama, $textAreaW, 'B', 13.5);
    $heroH = max(98, 60 + count($titleLines) * 16);

    $pdf->setFillColor(240, 253, 250);
    $pdf->setDrawColor(153, 246, 228);
    $pdf->setLineWidth(1.1);
    $pdf->drawRoundedRect($ml, $pdf->y, $cw, $heroH, 10, 'FD');

    // Left Emerald Accent Strip
    $pdf->setFillColor(15, 118, 110);
    $pdf->drawRoundedRect($ml, $pdf->y, 6, $heroH, 3, 'F');

    // Left Summary Content
    $tx = $ml + 18;
    $ty = $pdf->y + 12;
    $pdf->setFont('B', 8);
    $pdf->setTextColor(15, 118, 110);
    $pdf->drawText($tx, $ty, 'HASIL DIAGNOSA UTAMA');
    $ty += 14;

    $pdf->setFont('B', 13.5);
    $pdf->setTextColor(11, 79, 74);
    foreach ($titleLines as $ln) {
        $pdf->drawText($tx, $ty, $ln);
        $ty += 16;
    }

    $ty += 3;
    $pdf->setFont('B', 10);
    $pdf->setTextColor(4, 120, 87);
    $pdf->drawText($tx, $ty, 'Tingkat Kepastian: ' . number_format($cfPct, 2) . '%   (Nilai CF: ' . $cfFormatted . ')');
    $ty += 17;

    // Visual CF Progress Bar
    $barW = min(280, $textAreaW);
    $barH = 8;
    $pdf->setFillColor(209, 250, 229);
    $pdf->drawRoundedRect($tx, $ty, $barW, $barH, 4, 'F');
    $fillW = max(0, min($barW, $barW * max(0, min(1, $cfVal))));
    if ($fillW > 2) {
        if ($cfVal >= 0.7) {
            $pdf->setFillColor(15, 118, 110);
        } elseif ($cfVal >= 0.4) {
            $pdf->setFillColor(217, 119, 6);
        } else {
            $pdf->setFillColor(225, 29, 72);
        }
        $pdf->drawRoundedRect($tx, $ty, $fillW, $barH, 4, 'F');
    }

    // Right Disease Photo
    $photoPath = $hasUtama && !empty($utama['gambar']) ? (__DIR__ . '/gambar/penyakit/' . $utama['gambar']) : '';
    if (!$photoPath || !file_exists($photoPath)) {
        $photoPath = __DIR__ . '/gambar/noimage.png';
    }
    $imgX = $ml + $cw - $imgW - 14;
    $imgY = $pdf->y + ($heroH - $imgH) / 2;
    $pdf->setFillColor(255, 255, 255);
    $pdf->setDrawColor(204, 251, 241);
    $pdf->setLineWidth(1);
    $pdf->drawRoundedRect($imgX - 3, $imgY - 3, $imgW + 6, $imgH + 6, 7, 'FD');
    $pdf->drawImage($photoPath, $imgX, $imgY, $imgW, $imgH, array(255, 255, 255), false);

    $pdf->y += $heroH + 13;

    // Helper: Section Heading
    $drawSectionHeading = function ($title) use ($pdf, $ml) {
        $pdf->checkPageBreak(38);
        $pdf->setFillColor(15, 118, 110);
        $pdf->drawRoundedRect($ml, $pdf->y, 4, 14, 2, 'F');
        $pdf->setFont('B', 10.5);
        $pdf->setTextColor(11, 79, 74);
        $pdf->drawText($ml + 10, $pdf->y + 1, $title);
        $pdf->y += 19;
    };

    // ==================== SECTION 1: DAFTAR GEJALA ====================
    $drawSectionHeading('1. Daftar Gejala yang Dialami');

    $cols = array(32, 52, $cw - 32 - 52 - 122, 122);
    $drawGejalaHeader = function () use ($pdf, $ml, $cw, $cols) {
        $hh = 24;
        $pdf->setFillColor(15, 118, 110);
        $pdf->drawRect($ml, $pdf->y, $cw, $hh, 'F');
        $pdf->setFont('B', 9);
        $pdf->setTextColor(255, 255, 255);
        $cx = $ml;
        $pdf->drawText($cx, $pdf->y + 7, 'No', 'C', $cols[0]);
        $cx += $cols[0];
        $pdf->drawText($cx, $pdf->y + 7, 'Kode', 'C', $cols[1]);
        $cx += $cols[1];
        $pdf->drawText($cx + 8, $pdf->y + 7, 'Gejala yang Dialami (Keluhan)', 'L');
        $cx += $cols[2];
        $pdf->drawText($cx, $pdf->y + 7, 'Tingkat Keyakinan', 'C', $cols[3]);
        $pdf->y += $hh;
    };

    $drawGejalaHeader();
    $gejalaRows = $data['gejala'];
    if (empty($gejalaRows)) {
        $pdf->setFillColor(255, 255, 255);
        $pdf->setDrawColor(220, 230, 228);
        $pdf->setLineWidth(0.6);
        $pdf->drawRect($ml, $pdf->y, $cw, 24, 'FD');
        $pdf->setFont('I', 9);
        $pdf->setTextColor(100, 116, 139);
        $pdf->drawText($ml, $pdf->y + 7, 'Tidak ada data gejala yang tercatat.', 'C', $cw);
        $pdf->y += 24;
    } else {
        foreach ($gejalaRows as $idx => $gRow) {
            $gLines = $pdf->wrapText($gRow['nama'], $cols[2] - 16, '', 9);
            $kLines = $pdf->wrapText($gRow['kondisi'], $cols[3] - 12, 'B', 8.5);
            $lineCnt = max(1, count($gLines), count($kLines));
            $rh = max(20, $lineCnt * 12.5 + 8);

            if ($pdf->checkPageBreak($rh)) {
                $drawGejalaHeader();
            }

            if ($idx % 2 === 1) {
                $pdf->setFillColor(248, 251, 250);
            } else {
                $pdf->setFillColor(255, 255, 255);
            }
            $pdf->setDrawColor(220, 230, 228);
            $pdf->setLineWidth(0.6);
            $pdf->drawRect($ml, $pdf->y, $cw, $rh, 'FD');

            // Column dividers
            $vx = $ml + $cols[0];
            $pdf->drawLine($vx, $pdf->y, $vx, $pdf->y + $rh);
            $vx += $cols[1];
            $pdf->drawLine($vx, $pdf->y, $vx, $pdf->y + $rh);
            $vx += $cols[2];
            $pdf->drawLine($vx, $pdf->y, $vx, $pdf->y + $rh);

            $pdf->setFont('', 9);
            $pdf->setTextColor(30, 41, 59);
            $pdf->drawText($ml, $pdf->y + 6, (string) ($idx + 1), 'C', $cols[0]);

            $pdf->setFont('B', 9);
            $pdf->setTextColor(15, 118, 110);
            $pdf->drawText($ml + $cols[0], $pdf->y + 6, $gRow['kode'], 'C', $cols[1]);

            $pdf->setFont('', 9);
            $pdf->setTextColor(30, 41, 59);
            $ly = $pdf->y + 6;
            foreach ($gLines as $gl) {
                $pdf->drawText($ml + $cols[0] + $cols[1] + 8, $ly, $gl, 'L');
                $ly += 13;
            }

            $pdf->setFont('B', 8.5);
            $pdf->setTextColor(15, 76, 70);
            $ky = $pdf->y + 6;
            foreach ($kLines as $kl) {
                $pdf->drawText($ml + $cols[0] + $cols[1] + $cols[2], $ky, $kl, 'C', $cols[3]);
                $ky += 13;
            }

            $pdf->y += $rh;
        }
    }

    $pdf->y += 12;

    // Helper: Titled Info Box with clean pagination support
    $drawInfoCard = function ($title, $bodyText, $headRgb, $borderRgb, $bgRgb) use ($pdf, $ml, $cw) {
        $cleanBody = sp_clean_pdf_text($bodyText);
        if ($cleanBody === '') {
            $cleanBody = '-';
        }
        $lines = $pdf->wrapText($cleanBody, $cw - 24, '', 9.2);
        $lineH = 13.5;
        $headH = 22;
        $neededTotal = $headH + count($lines) * $lineH + 14;

        // If card fits on a fresh page, keep it together cleanly
        if ($neededTotal <= ($pdf->h - $pdf->marginTop - $pdf->marginBottom)) {
            $pdf->checkPageBreak($neededTotal);
            $boxH = $neededTotal;

            $pdf->setFillColor($bgRgb[0], $bgRgb[1], $bgRgb[2]);
            $pdf->setDrawColor($borderRgb[0], $borderRgb[1], $borderRgb[2]);
            $pdf->setLineWidth(0.9);
            $pdf->drawRoundedRect($ml, $pdf->y, $cw, $boxH, 8, 'FD');

            $pdf->setFillColor($headRgb[0], $headRgb[1], $headRgb[2]);
            $pdf->drawRoundedRect($ml, $pdf->y, $cw, $headH, 8, 'F');
            // Square off bottom corners of header strip
            $pdf->drawRect($ml, $pdf->y + $headH - 6, $cw, 6, 'F');

            $pdf->setFont('B', 9.2);
            $pdf->setTextColor(255, 255, 255);
            $pdf->drawText($ml + 12, $pdf->y + 6, $title);

            $ty = $pdf->y + $headH + 8;
            $pdf->setFont('', 9.2);
            $pdf->setTextColor(51, 65, 85);
            foreach ($lines as $ln) {
                $pdf->drawText($ml + 12, $ty, $ln);
                $ty += $lineH;
            }
            $pdf->y += $boxH + 11;
        } else {
            // Very long text: render header then stream lines across pages
            $pdf->checkPageBreak(60);
            $pdf->setFillColor($headRgb[0], $headRgb[1], $headRgb[2]);
            $pdf->drawRoundedRect($ml, $pdf->y, $cw, $headH, 6, 'F');
            $pdf->setFont('B', 9.5);
            $pdf->setTextColor(255, 255, 255);
            $pdf->drawText($ml + 12, $pdf->y + 7, $title);
            $pdf->y += $headH + 8;

            $pdf->setFont('', 9.5);
            $pdf->setTextColor(51, 65, 85);
            foreach ($lines as $ln) {
                $pdf->checkPageBreak($lineH + 4);
                $pdf->drawText($ml + 8, $pdf->y, $ln);
                $pdf->y += $lineH;
            }
            $pdf->y += 12;
        }
    };

    // ==================== SECTION 2: DETAIL PENYAKIT ====================
    if ($hasUtama) {
        $drawInfoCard(
            '2. Detail Penyakit',
            $utama['detail'],
            array(15, 118, 110),
            array(153, 246, 228),
            array(255, 255, 255)
        );

        // ==================== SECTION 3: SARAN PENANGANAN ====================
        $drawInfoCard(
            '3. Saran Penanganan & Pengobatan',
            $utama['saran'],
            array(217, 119, 6),
            array(253, 230, 138),
            array(255, 253, 247)
        );
    }

    // ==================== SECTION 4: KEMUNGKINAN LAIN ====================
    $lainnya = $data['lainnya'];
    $drawSectionHeading('4. Kemungkinan Penyakit Lain');

    if (empty($lainnya)) {
        $pdf->checkPageBreak(34);
        $pdf->setFillColor(248, 251, 250);
        $pdf->setDrawColor(220, 230, 228);
        $pdf->setLineWidth(0.7);
        $pdf->drawRoundedRect($ml, $pdf->y, $cw, 26, 6, 'FD');
        $pdf->setFont('I', 9);
        $pdf->setTextColor(100, 116, 139);
        $pdf->drawText($ml + 12, $pdf->y + 8, 'Tidak terdapat kemungkinan penyakit lain yang terdeteksi berdasarkan gejala terpilih.');
        $pdf->y += 38;
    } else {
        $oCols = array(32, $cw - 32 - 86 - 86, 86, 86);
        $drawLainHeader = function () use ($pdf, $ml, $cw, $oCols) {
            $hh = 22;
            $pdf->setFillColor(190, 18, 60);
            $pdf->drawRect($ml, $pdf->y, $cw, $hh, 'F');
            $pdf->setFont('B', 9);
            $pdf->setTextColor(255, 255, 255);
            $cx = $ml;
            $pdf->drawText($cx, $pdf->y + 6, 'No', 'C', $oCols[0]);
            $cx += $oCols[0];
            $pdf->drawText($cx + 8, $pdf->y + 6, 'Nama Penyakit', 'L');
            $cx += $oCols[1];
            $pdf->drawText($cx, $pdf->y + 6, 'Nilai CF', 'C', $oCols[2]);
            $cx += $oCols[2];
            $pdf->drawText($cx, $pdf->y + 6, 'Persentase', 'C', $oCols[3]);
            $pdf->y += $hh;
        };

        $pdf->checkPageBreak(46);
        $drawLainHeader();

        foreach ($lainnya as $idx => $item) {
            $rh = 19;
            if ($pdf->checkPageBreak($rh)) {
                $drawLainHeader();
            }
            if ($idx % 2 === 1) {
                $pdf->setFillColor(254, 248, 249);
            } else {
                $pdf->setFillColor(255, 255, 255);
            }
            $pdf->setDrawColor(238, 218, 222);
            $pdf->setLineWidth(0.6);
            $pdf->drawRect($ml, $pdf->y, $cw, $rh, 'FD');

            $vx = $ml + $oCols[0];
            $pdf->drawLine($vx, $pdf->y, $vx, $pdf->y + $rh);
            $vx += $oCols[1];
            $pdf->drawLine($vx, $pdf->y, $vx, $pdf->y + $rh);
            $vx += $oCols[2];
            $pdf->drawLine($vx, $pdf->y, $vx, $pdf->y + $rh);

            $pdf->setFont('', 9);
            $pdf->setTextColor(30, 41, 59);
            $pdf->drawText($ml, $pdf->y + 6, (string) ($idx + 1), 'C', $oCols[0]);
            $pdf->drawText($ml + $oCols[0] + 8, $pdf->y + 6, trim($item['nama']), 'L');

            $pdf->setFont('B', 9);
            $pdf->setTextColor(100, 116, 139);
            $pdf->drawText($ml + $oCols[0] + $oCols[1], $pdf->y + 6, number_format((float) $item['cf'], 4), 'C', $oCols[2]);

            $pdf->setTextColor(190, 18, 60);
            $pdf->drawText($ml + $oCols[0] + $oCols[1] + $oCols[2], $pdf->y + 6, number_format(round((float) $item['cf'] * 100, 2), 2) . '%', 'C', $oCols[3]);

            $pdf->y += $rh;
        }
        $pdf->y += 12;
    }

    // ==================== DISCLAIMER BOX ====================
    $discText = 'Catatan: Laporan hasil diagnosa ini dihasilkan secara otomatis oleh Sistem Pakar SipakarAyam menggunakan metode Certainty Factor berdasarkan gejala yang dipilih pengguna. Untuk kepastian klinis dan penanganan medis lanjutan, tetap disarankan berkonsultasi dengan dokter hewan terdekat.';
    $discLines = $pdf->wrapText($discText, $cw - 24, 'I', 8.2);
    $discH = count($discLines) * 11.5 + 14;
    $pdf->checkPageBreak($discH + 4);

    $pdf->setFillColor(255, 251, 235);
    $pdf->setDrawColor(253, 230, 138);
    $pdf->setLineWidth(0.8);
    $pdf->drawRoundedRect($ml, $pdf->y, $cw, $discH, 7, 'FD');

    $dy = $pdf->y + 8;
    $pdf->setFont('I', 8.3);
    $pdf->setTextColor(146, 64, 14);
    foreach ($discLines as $dl) {
        $pdf->drawText($ml + 12, $dy, $dl);
        $dy += 12;
    }

    return $pdf;
}

// ==================== DIRECT HTTP ENTRYPOINT ====================
if (php_sapi_name() !== 'cli' && basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'])) {
    include __DIR__ . '/config/koneksi.php';

    $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
    if ($id <= 0) {
        header('HTTP/1.1 400 Bad Request');
        echo 'ID diagnosa tidak valid.';
        exit;
    }

    $qHasil = mysqli_query($conn, "SELECT * FROM hasil WHERE id_hasil = " . $id . " LIMIT 1");
    $rHasil = $qHasil ? mysqli_fetch_assoc($qHasil) : null;
    if (!$rHasil) {
        header('HTTP/1.1 404 Not Found');
        echo 'Data hasil diagnosa tidak ditemukan.';
        exit;
    }

    // Load kondisi lookup
    $arkondisi = array();
    $qKondisi = mysqli_query($conn, "SELECT * FROM kondisi ORDER BY id+0");
    if ($qKondisi) {
        while ($rk = mysqli_fetch_assoc($qKondisi)) {
            $arkondisi[$rk['id']] = $rk['kondisi'];
        }
    }

    // Load penyakit lookup
    $arpenyakitDb = array();
    $qPenyakit = mysqli_query($conn, "SELECT * FROM penyakit ORDER BY kode_penyakit+0");
    if ($qPenyakit) {
        while ($rp = mysqli_fetch_assoc($qPenyakit)) {
            $arpenyakitDb[$rp['kode_penyakit']] = $rp;
        }
    }

    // Load gejala lookup
    $argejalaDb = array();
    $qGejala = mysqli_query($conn, "SELECT * FROM gejala ORDER BY kode_gejala+0");
    if ($qGejala) {
        while ($rg = mysqli_fetch_assoc($qGejala)) {
            $argejalaDb[$rg['kode_gejala']] = $rg['nama_gejala'];
        }
    }

    $arpenyakit = @unserialize($rHasil['penyakit']);
    $argejala = @unserialize($rHasil['gejala']);
    if (!is_array($arpenyakit)) $arpenyakit = array();
    if (!is_array($argejala)) $argejala = array();

    $gejalaList = array();
    foreach ($argejala as $kodeG => $idKondisi) {
        $gejalaList[] = array(
            'kode' => 'G' . str_pad((string) $kodeG, 3, '0', STR_PAD_LEFT),
            'nama' => isset($argejalaDb[$kodeG]) ? $argejalaDb[$kodeG] : ('Gejala #' . $kodeG),
            'kondisi' => isset($arkondisi[$idKondisi]) ? $arkondisi[$idKondisi] : '-'
        );
    }

    $utama = null;
    $lainnya = array();
    $rank = 0;
    foreach ($arpenyakit as $kodeP => $nilaiCf) {
        $rank++;
        $pInfo = isset($arpenyakitDb[$kodeP]) ? $arpenyakitDb[$kodeP] : null;
        $entry = array(
            'kode' => $kodeP,
            'nama' => $pInfo ? $pInfo['nama_penyakit'] : ('Penyakit #' . $kodeP),
            'cf' => $nilaiCf,
            'detail' => $pInfo ? $pInfo['det_penyakit'] : '',
            'saran' => $pInfo ? $pInfo['srn_penyakit'] : '',
            'gambar' => $pInfo ? $pInfo['gambar'] : ''
        );
        if ($rank === 1) {
            $utama = $entry;
        } else {
            $lainnya[] = $entry;
        }
    }

    $pdf = sp_build_diagnosis_pdf(array(
        'id_hasil' => $rHasil['id_hasil'],
        'tanggal' => $rHasil['tanggal'],
        'gejala' => $gejalaList,
        'utama' => $utama,
        'lainnya' => $lainnya
    ));

    $download = isset($_GET['download']) && $_GET['download'] == '1';
    $filename = 'Laporan_Diagnosa_SipakarAyam_' . $id . '.pdf';
    $pdf->output($filename, $download);
}
?>
