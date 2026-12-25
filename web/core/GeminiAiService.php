<?php

class GeminiAiService
{
    public static function getSettings(): array
    {
        $row = Database::fetchOne('SELECT * FROM `ai_settings` ORDER BY `id` ASC LIMIT 1');
        if (!$row) {
            return [
                'id' => 0,
                'gemini_api_key_1' => '',
                'gemini_api_key_2' => '',
                'gemini_model' => 'gemini-2.5-flash-lite',
                'fallback_local' => 1,
            ];
        }
        return $row;
    }

    public static function callGeminiSingle(string $apiKey, string $model, string $prompt, bool $expectJson = true): array
    {
        $apiKey = trim($apiKey);
        $model = trim($model) ?: 'gemini-2.5-flash-lite';
        if ($apiKey === '') {
            return ['ok' => false, 'http_code' => 0, 'text' => '', 'error' => 'API key kosong'];
        }

        $url = sprintf(
            'https://generativelanguage.googleapis.com/v1beta/models/%s:generateContent?key=%s',
            rawurlencode($model),
            rawurlencode($apiKey)
        );

        $genConfig = ['temperature' => 0.1];
        if ($expectJson) {
            $genConfig['responseMimeType'] = 'application/json';
        }

        $payload = [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $prompt],
                    ],
                ],
            ],
            'generationConfig' => $genConfig,
        ];

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT => 45,
        ]);

        $raw = curl_exec($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr = curl_error($ch);
        curl_close($ch);

        if ($raw === false || $curlErr !== '') {
            return ['ok' => false, 'http_code' => $httpCode, 'text' => '', 'error' => 'Koneksi gagal: ' . $curlErr];
        }

        $decoded = json_decode($raw, true);
        if ($httpCode < 200 || $httpCode >= 300) {
            $errMsg = $decoded['error']['message'] ?? ("HTTP {$httpCode}");
            return ['ok' => false, 'http_code' => $httpCode, 'text' => '', 'error' => "HTTP {$httpCode}: {$errMsg}"];
        }

        $text = $decoded['candidates'][0]['content']['parts'][0]['text'] ?? '';
        if ($text === '') {
            return ['ok' => false, 'http_code' => $httpCode, 'text' => '', 'error' => 'Respon Gemini kosong'];
        }

        return ['ok' => true, 'http_code' => $httpCode, 'text' => $text, 'error' => ''];
    }

    /**
     * Try API Key 1 first; automatically failover to API Key 2 if Key 1 fails.
     */
    public static function callWithFailover(string $prompt, bool $expectJson = true): array
    {
        $cfg = self::getSettings();
        $key1 = trim((string) ($cfg['gemini_api_key_1'] ?? ''));
        $key2 = trim((string) ($cfg['gemini_api_key_2'] ?? ''));
        $model = trim((string) ($cfg['gemini_model'] ?? 'gemini-2.5-flash-lite')) ?: 'gemini-2.5-flash-lite';

        if ($key1 === '' && $key2 === '') {
            return [
                'ok' => false,
                'used_key' => null,
                'failover' => false,
                'errors' => ['Belum ada API Key Gemini yang diatur di menu Admin → Profile & Settings.'],
            ];
        }

        $errors = [];

        // Attempt 1: Primary API Key
        if ($key1 !== '') {
            $res1 = self::callGeminiSingle($key1, $model, $prompt, $expectJson);
            if ($res1['ok']) {
                return [
                    'ok' => true,
                    'used_key' => 'Gemini API 1',
                    'failover' => false,
                    'text' => $res1['text'],
                    'errors' => [],
                ];
            }
            $errors[] = 'API Key 1 gagal (' . $res1['error'] . ')';
        }

        // Attempt 2: Failover API Key
        if ($key2 !== '') {
            $res2 = self::callGeminiSingle($key2, $model, $prompt, $expectJson);
            if ($res2['ok']) {
                return [
                    'ok' => true,
                    'used_key' => $key1 !== '' ? 'Gemini API 2 (Failover)' : 'Gemini API 2',
                    'failover' => $key1 !== '',
                    'text' => $res2['text'],
                    'errors' => $errors,
                ];
            }
            $errors[] = 'API Key 2 gagal (' . $res2['error'] . ')';
        }

        return [
            'ok' => false,
            'used_key' => null,
            'failover' => false,
            'errors' => $errors,
        ];
    }

    public static function testKey(string $apiKey, string $model): array
    {
        $res = self::callGeminiSingle($apiKey, $model, 'Balas hanya dengan kata: OK', false);
        return [
            'ok' => $res['ok'],
            'http_code' => $res['http_code'],
            'message' => $res['ok'] ? ('Terhubung! Respon model: ' . trim(mb_substr($res['text'], 0, 50))) : $res['error'],
        ];
    }

    private static function autoNilaiLocal(string $jawaban, ?string $kunci, int $bobot): array
    {
        $jClean = strtolower(strip_tags(trim($jawaban)));
        $kClean = strtolower(strip_tags(trim((string) $kunci)));

        if ($jClean === '') {
            return ['nilai' => 0, 'alasan' => 'Tidak dijawab.'];
        }
        if ($kClean === '') {
            return ['nilai' => 0, 'alasan' => 'Kunci jawaban kosong (perlu dinilai manual atau aktifkan AI).'];
        }

        similar_text($jClean, $kClean, $pctChar);
        $stopWords = ['yang', 'dan', 'di', 'ke', 'dari', 'adalah', 'ini', 'itu', 'dengan', 'untuk', 'pada', 'atau', 'juga', 'tidak', 'bisa', 'ada', 'karena', 'jika', 'maka', 'oleh', 'dalam', 'sudah', 'akan', 'dapat', 'sebagai'];
        $kataKunci = array_diff(array_unique(preg_split('/\s+/', $kClean)), $stopWords);
        $kataKunci = array_filter($kataKunci, fn($k) => strlen($k) > 2);

        $cocok = 0;
        foreach ($kataKunci as $kata) {
            if (str_contains($jClean, $kata)) $cocok++;
        }
        $pctKata = count($kataKunci) > 0 ? ($cocok / count($kataKunci)) * 100 : 0;
        $skor = ($pctChar * 0.4) + ($pctKata * 0.6);
        $nilai = (int) round(($skor / 100) * $bobot);
        $nilai = max(0, min($bobot, $nilai));

        return [
            'nilai' => $nilai,
            'alasan' => 'Fallback lokal (kemiripan teks & kata kunci ' . round($skor) . '%).',
        ];
    }

    /**
     * Grade ALL essay answers of 1 student on 1 exam in 1 SINGLE Gemini API request (with 2-key failover).
     */
    public static function gradeStudentEssay(string $kode, int $siswaId): array
    {
        $rows = Database::fetchAll(
            "SELECT es.id, es.detail_ujian_id, es.jawaban, de.soal, de.kunci_jawaban, de.bobot
             FROM essay_siswa es
             INNER JOIN detail_essay de ON de.id = es.detail_ujian_id
             WHERE es.kode = ? AND es.siswa_id = ?
             ORDER BY es.id ASC",
            [$kode, $siswaId]
        );

        if (empty($rows)) {
            return ['ok' => false, 'message' => 'Siswa belum memiliki data jawaban essai pada ujian ini.'];
        }

        $answered = [];
        $byId = [];
        $totalNilai = 0;

        foreach ($rows as $r) {
            $id = (int) $r['id'];
            $bobot = max(1, (int) ($r['bobot'] ?: 10));
            $jwb = trim(strip_tags((string) ($r['jawaban'] ?? '')));

            $byId[$id] = [
                'id' => $id,
                'soal' => trim(strip_tags((string) $r['soal'])),
                'kunci_jawaban' => trim(strip_tags((string) ($r['kunci_jawaban'] ?? ''))),
                'bobot' => $bobot,
                'jawaban' => $jwb,
            ];

            if ($jwb === '') {
                Database::query(
                    'UPDATE `essay_siswa` SET `nilai` = 0, `catatan_ai` = ? WHERE `id` = ?',
                    ['Tidak dijawab.', $id]
                );
            } else {
                $answered[] = $byId[$id];
            }
        }

        if (empty($answered)) {
            return [
                'ok' => true,
                'used_key' => 'Tanpa API (semua kosong)',
                'failover' => false,
                'total_nilai' => 0,
                'graded_count' => count($rows),
                'message' => 'Semua soal tidak dijawab, nilai diset 0.',
            ];
        }

        // Build 1 single structured prompt containing ALL answered questions for this 1 student
        $itemsPayload = [];
        foreach ($answered as $idx => $item) {
            $itemsPayload[] = [
                'id' => $item['id'],
                'no' => $idx + 1,
                'soal' => $item['soal'],
                'kunci_jawaban' => $item['kunci_jawaban'] !== '' ? $item['kunci_jawaban'] : '(Tidak ada kunci, nilai berdasarkan kebenaran akademis terhadap soal)',
                'bobot_maksimal' => $item['bobot'],
                'jawaban_siswa' => $item['jawaban'],
            ];
        }

        $prompt = "Anda adalah guru penilai ujian essai yang objektif dan adil.\n"
            . "Tugas: Nilai setiap jawaban siswa di bawah ini berdasarkan makna/substansi (pahami sinonim & parafrase, jangan hanya cocok kata persis).\n"
            . "Aturan ketat:\n"
            . "1. Nilai berupa bilangan bulat dari 0 sampai bobot_maksimal masing-masing soal.\n"
            . "2. Jawaban benar sempurna = bobot_maksimal; sebagian benar = proporsional; salah/tidak relevan = 0.\n"
            . "3. Berikan 'alasan' singkat (1 kalimat Bahasa Indonesia) untuk setiap soal.\n"
            . "4. WAJIB balas HANYA berupa JSON array valid dengan format persis: [{\"id\": <id>, \"nilai\": <int>, \"alasan\": \"<kalimat singkat>\"}]\n\n"
            . "Data Soal & Jawaban Siswa:\n"
            . json_encode($itemsPayload, JSON_UNESCAPED_UNICODE);

        $aiRes = self::callWithFailover($prompt, true);

        if ($aiRes['ok']) {
            $rawText = trim($aiRes['text']);
            // Strip possible markdown code fences defensively
            $rawText = preg_replace('/^```(?:json)?\s*|\s*```$/i', '', $rawText);
            $parsed = json_decode($rawText, true);

            if (is_array($parsed)) {
                // Handle case where model wraps array inside an object key
                if (!isset($parsed[0]) && count($parsed) === 1) {
                    $firstVal = reset($parsed);
                    if (is_array($firstVal)) {
                        $parsed = $firstVal;
                    }
                }

                $updatedIds = [];
                foreach ($parsed as $entry) {
                    if (!is_array($entry) || !isset($entry['id'])) continue;
                    $eid = (int) $entry['id'];
                    if (!isset($byId[$eid])) continue;

                    $maxBobot = $byId[$eid]['bobot'];
                    $nilai = (int) round((float) ($entry['nilai'] ?? 0));
                    $nilai = max(0, min($maxBobot, $nilai));
                    $alasan = trim((string) ($entry['alasan'] ?? 'Dinilai otomatis oleh AI.'));
                    $catatan = '[' . $aiRes['used_key'] . '] ' . mb_substr($alasan, 0, 240);

                    Database::query(
                        'UPDATE `essay_siswa` SET `nilai` = ?, `catatan_ai` = ? WHERE `id` = ?',
                        [$nilai, $catatan, $eid]
                    );
                    $totalNilai += $nilai;
                    $updatedIds[$eid] = true;
                }

                if (!empty($updatedIds)) {
                    return [
                        'ok' => true,
                        'used_key' => $aiRes['used_key'],
                        'failover' => $aiRes['failover'],
                        'total_nilai' => $totalNilai,
                        'graded_count' => count($updatedIds),
                        'warnings' => $aiRes['errors'],
                        'message' => 'Berhasil dinilai menggunakan ' . $aiRes['used_key'],
                    ];
                }
            }

            $aiRes['errors'][] = 'Format JSON dari Gemini tidak dapat dibaca.';
        }

        // Both API keys failed (or unparseable) -> check fallback_local setting
        $cfg = self::getSettings();
        if ((int) ($cfg['fallback_local'] ?? 1) === 1) {
            foreach ($answered as $item) {
                $loc = self::autoNilaiLocal($item['jawaban'], $item['kunci_jawaban'], $item['bobot']);
                Database::query(
                    'UPDATE `essay_siswa` SET `nilai` = ?, `catatan_ai` = ? WHERE `id` = ?',
                    [$loc['nilai'], $loc['alasan'], $item['id']]
                );
                $totalNilai += $loc['nilai'];
            }
            return [
                'ok' => true,
                'used_key' => 'Fallback Lokal',
                'failover' => true,
                'total_nilai' => $totalNilai,
                'graded_count' => count($answered),
                'warnings' => $aiRes['errors'],
                'message' => 'Gemini gagal (' . implode('; ', $aiRes['errors']) . '), otomatis menggunakan penilaian lokal.',
            ];
        }

        return [
            'ok' => false,
            'used_key' => null,
            'failover' => false,
            'errors' => $aiRes['errors'],
            'message' => implode(' | ', $aiRes['errors']),
        ];
    }

    /**
     * Grade ALL essay questions (tipe_soal = 15) inside a Campuran exam for 1 student in 1 SINGLE Gemini API request.
     */
    public static function gradeStudentCampuranEssay(string $kode, int $siswaId): array
    {
        $rows = Database::fetchAll(
            "SELECT ps.id, ps.detail_ujian_id, ps.jawaban, du.soal, du.jawaban AS kunci_jawaban, du.bobot
             FROM pg_siswa ps
             INNER JOIN detail_ujian du ON du.id = ps.detail_ujian_id
             WHERE ps.kode = ? AND ps.siswa_id = ? AND du.tipe_soal = 15
             ORDER BY ps.id ASC",
            [$kode, $siswaId]
        );

        if (empty($rows)) {
            return ['ok' => false, 'message' => 'Tidak ada soal essai pada ujian campuran ini untuk siswa tersebut.'];
        }

        $answered = [];
        $byId = [];
        $totalNilai = 0;

        foreach ($rows as $r) {
            $id = (int) $r['id'];
            $bobot = max(1, (int) ($r['bobot'] ?: 10));
            $jwb = trim(strip_tags((string) ($r['jawaban'] ?? '')));

            $byId[$id] = [
                'id' => $id,
                'soal' => trim(strip_tags((string) $r['soal'])),
                'kunci_jawaban' => trim(strip_tags((string) ($r['kunci_jawaban'] ?? ''))),
                'bobot' => $bobot,
                'jawaban' => $jwb,
            ];

            if ($jwb === '') {
                Database::query(
                    'UPDATE `pg_siswa` SET `nilai_essay` = 0, `catatan_ai` = ? WHERE `id` = ?',
                    ['Tidak dijawab.', $id]
                );
            } else {
                $answered[] = $byId[$id];
            }
        }

        if (empty($answered)) {
            return [
                'ok' => true,
                'used_key' => 'Tanpa API (semua kosong)',
                'failover' => false,
                'total_nilai' => 0,
                'graded_count' => count($rows),
                'message' => 'Semua soal essai tidak dijawab, nilai diset 0.',
            ];
        }

        $itemsPayload = [];
        foreach ($answered as $idx => $item) {
            $itemsPayload[] = [
                'id' => $item['id'],
                'no' => $idx + 1,
                'soal' => $item['soal'],
                'kunci_jawaban' => $item['kunci_jawaban'] !== '' ? $item['kunci_jawaban'] : '(Tidak ada kunci, nilai berdasarkan kebenaran akademis terhadap soal)',
                'bobot_maksimal' => $item['bobot'],
                'jawaban_siswa' => $item['jawaban'],
            ];
        }

        $prompt = "Anda adalah guru penilai ujian essai yang objektif dan adil.\n"
            . "Tugas: Nilai setiap jawaban essai siswa di bawah ini berdasarkan makna/substansi (pahami sinonim & parafrase).\n"
            . "Aturan ketat:\n"
            . "1. Nilai berupa bilangan bulat dari 0 sampai bobot_maksimal masing-masing soal.\n"
            . "2. Jawaban benar sempurna = bobot_maksimal; sebagian benar = proporsional; salah/tidak relevan = 0.\n"
            . "3. Berikan 'alasan' singkat (1 kalimat Bahasa Indonesia) untuk setiap soal.\n"
            . "4. WAJIB balas HANYA berupa JSON array valid: [{\"id\": <id>, \"nilai\": <int>, \"alasan\": \"<kalimat singkat>\"}]\n\n"
            . "Data Soal & Jawaban Siswa:\n"
            . json_encode($itemsPayload, JSON_UNESCAPED_UNICODE);

        $aiRes = self::callWithFailover($prompt, true);

        if ($aiRes['ok']) {
            $rawText = preg_replace('/^```(?:json)?\s*|\s*```$/i', '', trim($aiRes['text']));
            $parsed = json_decode($rawText, true);
            if (is_array($parsed)) {
                if (!isset($parsed[0]) && count($parsed) === 1 && is_array(reset($parsed))) {
                    $parsed = reset($parsed);
                }
                $updated = 0;
                foreach ($parsed as $entry) {
                    if (!is_array($entry) || !isset($entry['id'])) continue;
                    $eid = (int) $entry['id'];
                    if (!isset($byId[$eid])) continue;

                    $maxBobot = $byId[$eid]['bobot'];
                    $nilai = max(0, min($maxBobot, (int) round((float) ($entry['nilai'] ?? 0))));
                    $alasan = trim((string) ($entry['alasan'] ?? 'Dinilai otomatis oleh AI.'));
                    $catatan = '[' . $aiRes['used_key'] . '] ' . mb_substr($alasan, 0, 240);

                    Database::query(
                        'UPDATE `pg_siswa` SET `nilai_essay` = ?, `catatan_ai` = ? WHERE `id` = ?',
                        [$nilai, $catatan, $eid]
                    );
                    $totalNilai += $nilai;
                    $updated++;
                }
                if ($updated > 0) {
                    return [
                        'ok' => true,
                        'used_key' => $aiRes['used_key'],
                        'failover' => $aiRes['failover'],
                        'total_nilai' => $totalNilai,
                        'graded_count' => $updated,
                        'warnings' => $aiRes['errors'],
                        'message' => 'Berhasil dinilai menggunakan ' . $aiRes['used_key'],
                    ];
                }
            }
            $aiRes['errors'][] = 'Format JSON dari Gemini tidak dapat dibaca.';
        }

        $cfg = self::getSettings();
        if ((int) ($cfg['fallback_local'] ?? 1) === 1) {
            foreach ($answered as $item) {
                $loc = self::autoNilaiLocal($item['jawaban'], $item['kunci_jawaban'], $item['bobot']);
                Database::query(
                    'UPDATE `pg_siswa` SET `nilai_essay` = ?, `catatan_ai` = ? WHERE `id` = ?',
                    [$loc['nilai'], $loc['alasan'], $item['id']]
                );
                $totalNilai += $loc['nilai'];
            }
            return [
                'ok' => true,
                'used_key' => 'Fallback Lokal',
                'failover' => true,
                'total_nilai' => $totalNilai,
                'graded_count' => count($answered),
                'warnings' => $aiRes['errors'],
                'message' => 'Gemini gagal (' . implode('; ', $aiRes['errors']) . '), otomatis menggunakan penilaian lokal.',
            ];
        }

        return [
            'ok' => false,
            'used_key' => null,
            'failover' => false,
            'errors' => $aiRes['errors'],
            'message' => implode(' | ', $aiRes['errors']),
        ];
    }
}
