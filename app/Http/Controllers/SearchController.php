<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

use function Laravel\Prompts\text;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $keyword = $request->input('message');

        $n8nWebhookUrl = "https://n8n-1.saturn.petra.ac.id/webhook/search";

        // Kirim data ke n8n webhook
        $response = Http::post($n8nWebhookUrl, [
            'keyword' => $keyword
        ]);

        $results = $response->json();

        // Format hasil untuk dikirim ke chat UI
        $formatted = collect($results['products'] ?? [])->map(function ($item, $index) {
            $desc = $item['description'] ?? 'Tanpa Judul';
            $username  = $item['username'] ?? '#';
            $video_id  = $item['video_id'] ?? '#';

            $url = "https://www.tiktok.com/@{$username}/video/{$video_id}";

            return ($index + 1) . ". {$desc} - <a class=\"text-blue-500 hover:underline\" href=\"{$url}\" target=\"_blank\">{$url}</a>";;
        })->implode("\n");

        return response()->json([
            'status' => 'success',
            'reply'  => $formatted ?: "Tidak ada hasil untuk: {$keyword}"
        ]);
    }
}
