<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class InjilyLetterController extends Controller
{
    public function index(): View
    {
        $letterData = [
            'title' => 'beutifull girl',
            'subtitle' => 'from imanuel too injily',
            'background_image' => asset('images/back-injily.jpg'),
            'open_prompt' => 'tekan untuk membuka',
            'message' => 'hubungan ini tidak pasti entah teman atau  kekasih tapi yang ku tau pasti kita hanya teman , tapi bisakah saya meminta lebih dari itu? semua tergantung padamu injily , ku harap pesan ini tidak membuat kita asing , karna saya tidak ingin untuk kehilangan injily untuk ke2 kalinya, i realy love you so much.',
            'signature' => '— Imanuel',
        ];

        return view('injily-letter', compact('letterData'));
    }
}