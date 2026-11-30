<?php

class Barcode128
{
    private $charSetA = [];
    private $charSetB = [];
    private $codeSet = [];
    private $startCode = 104; // Start Code B
    private $stopCode = 106;

    public function __construct()
    {
        // Mapping karakter (0–127) ke kode Code128
        for ($i = 0; $i <= 95; $i++) {
            $this->charSetB[chr($i)] = $i;
        }
    }

    public function getBarcodeImage($text)
    {
        $widthPerBar = 2;
        $height = 60;

        $code = [];
        $checksum = $this->startCode;
        $code[] = $this->startCode;

        for ($i = 0; $i < strlen($text); $i++) {
            $val = $this->charSetB[$text[$i]];
            $code[] = $val;
            $checksum += ($val * ($i + 1));
        }

        $checksum %= 103;
        $code[] = $checksum;
        $code[] = $this->stopCode;

        $pattern = $this->codePatterns();

        // Hitung total width
        $totalWidth = 0;
        foreach ($code as $c) {
            $bars = $pattern[$c];
            for ($j = 0; $j < strlen($bars); $j++) {
                $totalWidth += $bars[$j] * $widthPerBar;
            }
        }

        $im = imagecreate($totalWidth, $height);
        $white = imagecolorallocate($im, 255, 255, 255);
        $black = imagecolorallocate($im, 0, 0, 0);

        // Gambar barcode
        $x = 0;
        foreach ($code as $c) {
            $bars = $pattern[$c];
            for ($j = 0; $j < strlen($bars); $j++) {
                $w = $bars[$j] * $widthPerBar;
                if ($j % 2 == 0) {
                    imagefilledrectangle($im, $x, 0, $x + $w - 1, $height, $black);
                }
                $x += $w;
            }
        }

        ob_start();
        imagepng($im);
        imagedestroy($im);
        return ob_get_clean();
    }

    private function codePatterns()
    {
        return [
            "212222", "222122", "222221", "121223", "121322", "131222", "122213", "122312", "132212", "221213", // 0-9
            "221312", "231212", "112232", "122132", "122231", "113222", "123122", "123221", "223211", "221132", // 10-19
            "221231", "213212", "223112", "312131", "311222", "321122", "321221", "312212", "322112", "322211", // 20-29
            "212123", "212321", "232121", "111323", "131123", "131321", "112313", "132113", "132311", "211313", // 30-39
            "231113", "231311", "112133", "112331", "132131", "113123", "113321", "133121", "313121", "211331", // 40-49
            "231131", "213113", "213311", "213131", "311123", "311321", "331121", "312113", "312311", "332111", // 50-59
            "314111", "221411", "431111", "111224", "111422", "121124", "121421", "141122", "141221", "112214", // 60-69
            "112412", "122114", "122411", "142112", "142211", "241211", "221114", "413111", "241112", "134111", // 70-79
            "111242", "121142", "121241", "114212", "124112", "124211", "411212", "421112", "421211", "212141", // 80-89
            "214121", "412121", "111143", "111341", "131141", "114113", "114311", "411113", "411311", "113141", // 90-99
            "114131", "311141", "411131", "211412", "211214", "211232", "2331112" // 100–106
        ];
    }
}
