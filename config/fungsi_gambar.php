<?php
if (!function_exists('sp_fix_post_images')) {
    function sp_fix_post_images($html) {
        if (empty($html)) {
            return $html;
        }

        static $dirMaps = null;
        if ($dirMaps === null) {
            $dirMaps = array('posting' => array(), 'penyakit' => array());
            foreach (array_keys($dirMaps) as $folder) {
                $dir = __DIR__ . '/../gambar/' . $folder;
                if (is_dir($dir)) {
                    foreach (scandir($dir) as $file) {
                        if ($file === '.' || $file === '..') {
                            continue;
                        }
                        $dirMaps[$folder][strtolower($file)] = $file;
                    }
                }
            }
        }

        // Ganti URL blogspot lama dengan gambar lokal penyakit yang sesuai
        $externalReplacements = array(
            'http://2.bp.blogspot.com/-e09xbOgRdMw/VLY3bPYfGDI/AAAAAAAAA6U/topaT8LifFY/s1600/PENYAKIT%2BINFECTIOUS%2BBRONCHITIS.jpg' => 'gambar/penyakit/09IB.jpg',
            'http://4.bp.blogspot.com/-1sXRCdpQ0nU/VEpdB0hqJfI/AAAAAAAAAbA/ol8Th1y7Bh8/s1600/1.jpeg' => 'gambar/penyakit/12%20Marek.jpg',
            'http://4.bp.blogspot.com/-VwOPG9dVGoE/VEhnNbVUf9I/AAAAAAAAAaU/kmzYfATF9Nk/s1600/wqwqw.jpeg' => 'gambar/penyakit/13EDS.jpg',
        );

        foreach ($externalReplacements as $oldUrl => $localPath) {
            $html = str_replace($oldUrl, $localPath, $html);
        }

        // Ubah URL absolut lama (misal http://localhost/spkayam/gambar/posting/...) menjadi path relatif lokal yang valid
        $html = preg_replace_callback(
            '#(src|href)=("|\')(?:https?://[^"\']+/)?gambar/(posting|penyakit)/([^"\']+)\2#i',
            function ($matches) use ($dirMaps) {
                $attr = $matches[1];
                $quote = $matches[2];
                $folder = strtolower($matches[3]);
                $rawName = urldecode($matches[4]);
                $key = strtolower($rawName);
                $actualName = isset($dirMaps[$folder][$key]) ? $dirMaps[$folder][$key] : $rawName;
                $encodedPath = 'gambar/' . $folder . '/' . rawurlencode($actualName);
                return $attr . '=' . $quote . $encodedPath . $quote;
            },
            $html
        );

        // Upgrade sisa URL blogspot eksternal ke HTTPS
        $html = preg_replace('#http://([0-9]+\.bp\.blogspot\.com/)#i', 'https://$1', $html);

        // Tambahkan fallback aman agar gambar yang gagal dimuat tidak menampilkan ikon rusak
        $html = preg_replace_callback(
            '#<img\b([^>]*?)(/?)>#i',
            function ($matches) {
                $attrs = $matches[1];
                $close = $matches[2];
                if (stripos($attrs, 'onerror=') === false) {
                    $attrs .= ' onerror="var p=this.closest(\'p\');if(p&&p.textContent.trim()===\'\'){p.style.display=\'none\';}else{this.style.display=\'none\';}"';
                }
                return '<img' . $attrs . $close . '>';
            },
            $html
        );

        return $html;
    }
}
?>
