<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\YoutubeVideo;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    public function index(Request $request)
    {
        $query = YoutubeVideo::with('language')
            ->withCount('subtitles')
            ->orderBy('order');

        if ($request->query('category') === 'Special') {
            $query->where('category', 'Special');
        } elseif ($request->query('exclude_special')) {
            $query->where(function ($q) {
                $q->whereNull('category')->orWhere('category', '!=', 'Special');
            });
        }

        return $query->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'language_id' => 'required|exists:languages,id',
            'title' => 'required|string|max:255',
            'youtube_video_id' => 'required|string|max:50',
            'category' => 'nullable|string|max:100',
            'is_premium' => 'boolean',
            'is_free' => 'boolean',
            'is_active' => 'boolean',
            'order' => 'integer',
        ]);

        $data['thumbnail_url'] = "https://img.youtube.com/vi/{$data['youtube_video_id']}/0.jpg";

        return YoutubeVideo::create($data);
    }

    public function show(YoutubeVideo $video)
    {
        return $video->load(['language', 'subtitles']);
    }

    public function update(Request $request, YoutubeVideo $video)
    {
        $data = $request->validate([
            'language_id' => 'sometimes|required|exists:languages,id',
            'title' => 'sometimes|required|string|max:255',
            'youtube_video_id' => 'sometimes|required|string|max:50',
            'category' => 'nullable|string|max:100',
            'is_premium' => 'boolean',
            'is_free' => 'boolean',
            'is_active' => 'boolean',
            'order' => 'integer',
        ]);

        if (isset($data['youtube_video_id'])) {
            $data['thumbnail_url'] = "https://img.youtube.com/vi/{$data['youtube_video_id']}/0.jpg";
        }

        $video->update($data);
        return $video;
    }

    public function destroy(YoutubeVideo $video)
    {
        $video->delete();
        return response()->json(['message' => 'Deleted']);
    }

    public function importSubtitles(Request $request, string $id)
    {
        $video = YoutubeVideo::findOrFail($id);
        $youtubeVideoId = $video->youtube_video_id;

        // Mirror mapping for videos whose subtitles are hosted on official mirror uploads
        $mirrorMap = [
            'r_4UK9cj4eA' => 'ur7dJSWriuM',
            'xpdTXkUa6sA' => 'CrQZo00ppbI',
            'xTMOY9TNXOc' => '8jDT1RU-Rmc',
            'MZDTuwMq4C8' => 'ZIFID0-gNzU',
            '0RaVy5k9DFk' => 'XUVAswKLkUw',
            'Yk5u4FGWJpY' => 'F6IZ2j7EjeQ',
            'OJPCMpjEZ_E' => 'uC3h2TlP7xM',
            'UPgeOf7Ztjw' => 'KCEgKg9ZSxk',
            '_Dlqh6vUmko' => 'YNMnmQ0Yhz4',
            'Zqg_ft2CSk4' => 'HN7aN8VRezo',
            '0iHTqxttRQM' => '3vNSOeGEmjM',
            'QRl7Qw5ecFQ' => 'Brd7boWgpDU',
            'FIg-P_8kL7A' => 'rTRQ4L7pnrw',
            'L8sOk9rDckA' => 'SHuTdmKFnq8',
            '6b6o4QAvvwQ' => 'BPYNON-Rcag',
            'PqYlXERUT_o' => 'wmcM2ZDh5yY',
            '5dEsX3DmXlQ' => 'l_lExn8bzSc',
            'dzbF1D84YSk' => 'Mq5l-RQAYmA',
            'RhR8HtUbotw' => 'pMKYh3OLYzQ',
            'jUbDqie4p3E' => 'oKHmjQ41Pro',
            'G5R5a3e6SsM' => 'u9GfnppSvFo',
            'Fsy2AQYlvS8' => 'B5EYRVU6GK8',
            'vPJvf9-RklY' => 'OYekMfyetxA',
            'NBPBSLr5j5E' => '7HvJtDtMh0Y',
            'Gm4VfyGL5ic' => '3ova8-S26TQ',
            'aDL839zsgew' => '-ueH64BfRv4',
            'q-eevdVUVWQ' => 'fuOnuIt6zvk',
            'fLeFdWfmxWg' => 'TYiI43Ezffc',
            'zaPQFLFyCPU' => 'V51oRjiFx4g',
            'xbZ_OYloyrc' => 'xHmbXUEiNMg',
            'chfdisOVDP8' => 'SV58PTJZ0QQ',
            'iPVsf30l1_E' => '-N1vcuWJRXU',
            'k65lzGUI1M0' => 'n63T04dYlBk',
            'Kvk-9ZjG8Ug' => 'pjYd7a6VUAE',
            'Cnc5FPFtUgc' => '727qTwYDuvc',
            'wMEbaeg69sE' => 'ew4EJKLoEIk',
            'O1kR9d634kw' => '12YZYdKjhCE',
            'wQChpA7E_5I' => 'i6QdJHVCIto',
            'wFzUSfYoF2k' => 'e8rb1Kg7pxE',
            'PcYeA9Oq72s' => 'wPMMgj9Czp4',
            'J9Ob7-nYrMg' => 'QtG9K95qkBw',
            'p98hJp5hMik' => 'ycS7IitArmc',
            '3FMy7WU-Pks' => 'X0-OZmsdUR4',
            '0l2hHqxS-0M' => 'I2m4fLZra_g',
            'c7fiabuDXsU' => 'KJXgdlpCbSw',
            'Zi5gxoLPzoI' => 'upDW5LtmRZ4',
            'GEujzPuIPuQ' => 'avkBtGQZuYM',
            '5OwWxywYKwA' => '7_QJli1w8Uc',
            'zEptl74X_D4' => '-UbAtCKI7a4',
            'rNidIGmVryg' => 'ljgKzvevRmw',
            'fCWbfGNFAUE' => 'HRmtPPPcu5A',
            '_8kbpEkI8mI' => 'XvdJs2O2dHM',
            'BQxogrYUxkU' => 'OH-GbdjcBtA',
            'u0ea-KdSEGc' => 'z-4znxzEzWE',
            'h0gEdRfGom4' => 'rM5xG7XdFjo',
            '3_TAFkmlenM' => 'qVotlF-eKfk',
            '5r44MKbHyAU' => '1CmNvKmHCpI',
            'Jb3TurcsmsA' => 'sf0B0HOJH2Q',
            'EpWECX_ZGAY' => 'CH_p818e9Fk',
            'AeWnfxzHbEk' => 'aj2kUV0lCho',
            'L6QE6Vp7Oa4' => 'J3w-UX18l6s',
            'Ivb_Nnop4xs' => 'nypCTvsWu8g',
            'xxzQDuyjWj4' => 'H2Ya4EyMiDA',
            'uZT3McCJHzQ' => 'NsSc32yYsk4',
            '6rXG_fPTbl8' => 'Vhif2JMvK1g',
            '6M-NQKRdNuM' => 'HFCSuHqHP4k',
            'ntv3dJv8wqQ' => 'M8jT8spkNgY',
            'butrsoKNPz4' => 'JhWVwNnCJQM',
            'KrzPe8NrRd4' => 'DuKe1UKUcFY',
            'cRmeK1tKuiY' => 'cdTy_vMX2hY',
            'fH49JET37eY' => 'Q_2bluqkdr8',
            '6MEIPR3f4u0' => 'uPclTtUCiLs',
            'OTwmuzD-n2w' => 'aYzSVIhLeug',
            'dsQkLDtVy4Q' => 'eeZGOX-gSHo',
            'TsjC5a7AwYU' => 'norU70wLKx8',
            'LZPqtScwpJQ' => 'blMjvOF07mY',
            'Mto6kv1Vv9k' => 'h8ip28IAQvY',
            'EKYp-MiXXUs' => '2hCqnbo8vEs',
            '5AQjsPpNDsw' => 'LVCKwgPduVw',
            'PYbU9cRrtFc' => '5SCimpKsK5E',
            'bxQEtrhjuXo' => 'DgpZs-VMLaM',
            'gMc0jRygktg' => '7YYIiVbkALo',
            'fEif1GIWhFg' => '8NvN8o_z5Jk',
            'wXZxTkGD_YQ' => 'qLHaEEm-SV4',
            'UGCfxQCA93w' => 'w8NB2jQAnas',
            '0h77QfCMaBM' => 'sj_--Pvy_tE',
            'i8Vpn_L9X0Q' => 'sUR7GwvRR3k',
        ];
        $fetchId = $mirrorMap[$youtubeVideoId] ?? $youtubeVideoId;

        // Time offset adjustment for mirror videos with intro bumpers (in seconds)
        $mirrorOffsetMap = [
            '6rXG_fPTbl8' => -3.105,
            'fEif1GIWhFg' => 11.2,
            // Caption mirror sUR7GwvRR3k berjalan ~2.62s lebih lewat daripada audio video rasmi
            'i8Vpn_L9X0Q' => -2.62,
        ];
        $timeOffset = $mirrorOffsetMap[$youtubeVideoId] ?? 0.0;

        // Use a fixed filename to avoid Windows shell % variable expansion
        $tmpDir  = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'yt_subs_' . uniqid();
        mkdir($tmpDir, 0755, true);
        $outFile = $tmpDir . DIRECTORY_SEPARATOR . 'subtitle';

        try {
            // yt-dlp: download subtitles in json3 format (supports both auto-generated and manual subtitles)
            $cmd = sprintf(
                'python -m yt_dlp --skip-download --write-auto-sub --write-sub --sub-langs en --sub-format json3 --output %s %s 2>&1',
                escapeshellarg($outFile),
                escapeshellarg('https://www.youtube.com/watch?v=' . $fetchId)
            );

            $output = shell_exec($cmd);

            // Find the json3 file (e.g. subtitle.en.json3)
            $files = glob($tmpDir . DIRECTORY_SEPARATOR . '*.json3');
            if (empty($files)) {
                array_map('unlink', glob($tmpDir . DIRECTORY_SEPARATOR . '*'));
                rmdir($tmpDir);
                return response()->json([
                    'message' => 'Gagal mengimport: Tiada sari kata dijumpai. ' . substr($output ?? '', 0, 300)
                ], 400);
            }

            $data = json_decode(file_get_contents($files[0]), true);
            array_map('unlink', glob($tmpDir . DIRECTORY_SEPARATOR . '*'));
            rmdir($tmpDir);

            if (!$data || !isset($data['events'])) {
                return response()->json(['message' => 'Format sari kata tidak sah.'], 400);
            }

            // Check if events have sub-word offsets (auto-captions) or full-line events (manual subtitles)
            $hasWordOffsets = false;
            foreach ($data['events'] as $event) {
                if (!isset($event['segs'])) continue;
                foreach ($event['segs'] as $seg) {
                    if (isset($seg['tOffsetMs'])) {
                        $hasWordOffsets = true;
                        break 2;
                    }
                }
            }

            $subtitleLines = [];

            if (!$hasWordOffsets) {
                // ---------------------------------------------------------------
                // MANUAL SUBTITLES: events already contain clean phrases with
                // tStartMs and dDurationMs precisely aligned on YouTube
                // ---------------------------------------------------------------
                foreach ($data['events'] as $event) {
                    if (!isset($event['segs'])) continue;
                    $startMs = (int)($event['tStartMs'] ?? 0);
                    $durMs   = (int)($event['dDurationMs'] ?? 0);
                    $endMs   = $startMs + $durMs;
                    $textParts = [];
                    foreach ($event['segs'] as $seg) {
                        $utf8 = $seg['utf8'] ?? '';
                        if ($utf8 !== "\n" && trim($utf8) !== '') {
                            $textParts[] = $utf8;
                        }
                    }
                    $text = trim(preg_replace('/\s+/', ' ', implode('', $textParts)));
                    $text = trim(preg_replace('/\[.*?\]/', '', $text));
                    if (!empty($text)) {
                        $subtitleLines[] = [
                            'start_time' => round($startMs / 1000, 3),
                            'end_time'   => round(max($endMs, $startMs + 400) / 1000, 3),
                            'text'       => $text,
                        ];
                    }
                }
            } else {
                // ---------------------------------------------------------------
                // WORD-LEVEL TIMING (AUTO-CAPTIONS)
                // json3 segs contain tOffsetMs (ms relative to event tStartMs).
                // Extract every word with its ABSOLUTE timestamp so subtitles
                // are perfectly aligned — no manual timing adjustment needed.
                // ---------------------------------------------------------------
                $allWords = [];
                foreach ($data['events'] as $event) {
                    if (!isset($event['segs'])) continue;
                    $eventStartMs = (int)($event['tStartMs'] ?? 0);

                    foreach ($event['segs'] as $seg) {
                        $utf8 = $seg['utf8'] ?? '';
                        $trimmed = trim($utf8);
                        if ($utf8 === "\n" || $trimmed === '' || preg_match('/^(>>\s*)?\[.*\]$/i', $trimmed) || $trimmed === '>>') continue;
                        $cleanedUtf8 = preg_replace('/^(>>\s*)+/', '', $utf8);
                        if (trim($cleanedUtf8) === '') continue;
                        // Ensure words from different events are separated by a space
                        // (some segs already start with space, some don't)
                        $allWords[] = [
                            'text'    => $cleanedUtf8,
                            'time_ms' => $eventStartMs + (int)($seg['tOffsetMs'] ?? 0),
                        ];
                    }
                }

                // Sort by absolute timestamp (rolling-window CC events can overlap)
                usort($allWords, fn($a, $b) => $a['time_ms'] <=> $b['time_ms']);

                // Deduplicate: same word within 150 ms = rolling-window duplicate
                $uniqueWords = [];
                $prevTime    = -9999;
                $prevText    = '';
                foreach ($allWords as $w) {
                    $t = trim($w['text']);
                    if ($t === $prevText && abs($w['time_ms'] - $prevTime) < 150) continue;
                    $uniqueWords[] = $w;
                    $prevTime = $w['time_ms'];
                    $prevText = $t;
                }

                // ---------------------------------------------------------------
                // GROUP WORDS INTO CLEAN SENTENCES (non-overlapping)
                // Sentence boundary: punctuation (.!?) OR line >90 chars
                //                    OR silence gap >1500 ms to next word
                // ---------------------------------------------------------------
                $currentText     = '';
                $sentenceStartMs = null;
                $total           = count($uniqueWords);

                foreach ($uniqueWords as $i => $word) {
                    if ($sentenceStartMs === null) {
                        $sentenceStartMs = $word['time_ms'];
                    }
                    // Insert space if current text is non-empty and next word doesn't begin with space or punctuation
                    $wordText = $word['text'];
                    if ($currentText !== '' && !str_starts_with($wordText, ' ') && !preg_match('/^[,.:!?]/', $wordText)) {
                        $wordText = ' ' . $wordText;
                    }
                    $currentText .= $wordText;

                    $isLast      = ($i === $total - 1);
                    $endsPunct   = (bool) preg_match('/[.!?]$/', rtrim($word['text']));
                    $isTooLong   = mb_strlen(trim($currentText)) > 120;

                    // Long silence gap → treat as sentence break
                    $silenceBreak = false;
                    if (!$isLast) {
                        $silenceBreak = ($uniqueWords[$i + 1]['time_ms'] - $word['time_ms']) > 1500;
                    }

                    if ($endsPunct || $isLast || $isTooLong || $silenceBreak) {
                        $text = trim(preg_replace('/\s+/', ' ', $currentText));

                        if (!empty($text) && $text !== 'Mhm.') {
                            // End = last word + 1.8 s, strictly capped at (next word − 100 ms)
                            $endMs = $word['time_ms'] + 1800;
                            if (!$isLast) {
                                $endMs = min($endMs, $uniqueWords[$i + 1]['time_ms'] - 100);
                            }
                            $endMs = max($endMs, $sentenceStartMs + 400); // min 0.4 s

                            $subtitleLines[] = [
                                'start_time' => round($sentenceStartMs / 1000, 3),
                                'end_time'   => round($endMs / 1000, 3),
                                'text'       => $text,
                            ];
                        }

                        $currentText     = '';
                        $sentenceStartMs = null;
                    }
                }
            }

            if (empty($subtitleLines)) {
                return response()->json(['message' => 'Tiada baris sari kata dijumpai.'], 400);
            }

            // Apply mirror offset if applicable (e.g. intro bumper difference)
            if ($timeOffset != 0.0) {
                foreach ($subtitleLines as &$line) {
                    $line['start_time'] = round(max(0.0, $line['start_time'] + $timeOffset), 3);
                    $line['end_time']   = round(max($line['start_time'] + 0.3, $line['end_time'] + $timeOffset), 3);
                }
                unset($line);
            }

            // Final pass: guarantee zero overlaps (handles floating-point edge cases)
            for ($i = 0; $i < count($subtitleLines) - 1; $i++) {
                if ($subtitleLines[$i]['end_time'] >= $subtitleLines[$i + 1]['start_time']) {
                    $subtitleLines[$i]['end_time'] = round($subtitleLines[$i + 1]['start_time'] - 0.001, 3);
                }
            }

            // Persist inside a transaction for atomicity
            \DB::transaction(function () use ($video, $subtitleLines) {
                $video->subtitles()->delete();
                $order = 1;
                foreach ($subtitleLines as $line) {
                    $video->subtitles()->create([
                        'start_time'  => $line['start_time'],
                        'end_time'    => $line['end_time'],
                        'target_text' => $line['text'],
                        'source_text' => $line['text'], // Admin fills BM translation
                        'order'       => $order++,
                    ]);
                }
            });

            return response()->json([
                'message'         => 'Sari kata berjaya diimport & diselaraskan secara automatik! Sila isi terjemahan BM.',
                'subtitles_count' => count($subtitleLines),
            ]);

        } catch (\Exception $e) {
            if (is_dir($tmpDir)) {
                array_map('unlink', glob($tmpDir . DIRECTORY_SEPARATOR . '*'));
                rmdir($tmpDir);
            }
            return response()->json(['message' => 'Ralat mengimport: ' . $e->getMessage()], 500);
        }
    }

    public function updateSubtitles(Request $request, YoutubeVideo $video)
    {
        $request->validate([
            'subtitles' => 'required|array',
            'subtitles.*.id' => 'required|exists:video_subtitles,id',
            'subtitles.*.target_text' => 'required|string',
            'subtitles.*.source_text' => 'required|string',
            'subtitles.*.start_time' => 'required|numeric',
            'subtitles.*.end_time' => 'required|numeric',
        ]);

        foreach ($request->subtitles as $sub) {
            $video->subtitles()->where('id', $sub['id'])->update([
                'target_text' => $sub['target_text'],
                'source_text' => $sub['source_text'],
                'start_time' => $sub['start_time'],
                'end_time' => $sub['end_time'],
            ]);
        }

        return response()->json(['message' => 'Subtitles updated successfully']);
    }
}
