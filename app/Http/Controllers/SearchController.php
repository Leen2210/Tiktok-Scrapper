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

        \Log::info('Mengirim ke n8n', ['keyword' => $keyword]);

        // Kirim data ke n8n webhook
        $response = Http::post($n8nWebhookUrl, [
            'keyword' => $keyword,
            'sessionId' => session()->getId()
        ]);
        \Log::info('Respons dari n8n', ['body' => $response->body()]);

        $results = $response->json();

        \Log::info($results);


        // Format hasil untuk dikirim ke chat UI
        $formatted = collect($results['products'] ?? [])->map(function ($item, $index) {
            if (isset($item['response'])) {
                return $item['response'];
            }

            if (isset($item['hashtag'])) {
                $hashtag = ltrim($item['hashtag'], '#');
                $url = "https://www.tiktok.com/tag/{$hashtag}";
                return ($index + 1) . ". #" . $hashtag . " - <a class=\"text-blue-500 hover:underline\" href=\"{$url}\" target=\"_blank\">{$url}</a>";
            }
            
            $desc = $item['description'] ?? 'Tanpa Judul';
            $username = $item['username'] ?? '#';
            $video_id = $item['video_id'] ?? '#';

            $url = "https://www.tiktok.com/@{$username}/video/{$video_id}";

            return ($index + 1) . ". {$desc} - <a class=\"text-blue-500 hover:underline\" href=\"{$url}\" target=\"_blank\">{$url}</a>";
            ;
        })->implode("\n");

        \Log::info($formatted);

        return response()->json([
            'status' => 'success',
            'reply' => $formatted ?: "Tidak ada hasil untuk: {$keyword}"
        ]);
    }
}
