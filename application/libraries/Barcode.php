<?php

require_once APPPATH . 'libraries/barcode/Barcode128.php';

class Barcode
{
    public function generate($code)
    {
        $b128 = new Barcode128();
        return $b128->getBarcodeImage($code);
    }

    public function getContentType()
    {
        return 'image/png';
    }
}
