<?php

namespace App\Services;

use Mews\Purifier\Facades\Purifier;

class HtmlSanitizer
{
    public function sanitize(?string $html): string
    {
        if (!$html) {
            return '';
        }

        return Purifier::clean($html, [
            'HTML.Allowed' =>
                'p,br,strong,b,em,i,u,h2,h3,h4,ul,ol,li,a[href|target|rel],blockquote'
        ]);
    }
}