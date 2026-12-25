<?php

class AiGradingController
{
    private function checkOwnerOrAdmin(Ujian $ujian): void
    {
        if (session()->get('role') === 2 && (int) $ujian->guru_id !== (int) session()->get('id')) {
            abort(403, 'Anda tidak memiliki akses ke ujian ini.');
        }
    }

    // ==================== ADMIN SETTINGS ====================

    public function save_settings(Request $request)
    {
        $key1 = trim((string) $request->input('gemini_api_key_1', ''));
        $key2 = trim((string) $request->input('gemini_api_key_2', ''));
        $model = trim((string) $request->input('gemini_model', 'gemini-2.5-flash-lite'));
        $customModel = trim((string) $request->input('gemini_model_custom', ''));
        if ($model === '__custom__' && $customModel !== '') {
            $model = $customModel;
        }
        if ($model === '') {
            $model = 'gemini-2.5-flash-lite';
        }
        $fallback = (int) $request->input('fallback_local', 1) ? 1 : 0;

        $existing = Database::fetchOne('SELECT id FROM `ai_settings` ORDER BY id ASC LIMIT 1');
        if ($existing) {
            Database::query(
                'UPDATE `ai_settings` SET `gemini_api_key_1` = ?, `gemini_api_key_2` = ?, `gemini_model` = ?, `fallback_local` = ?, `updated_at` = NOW() WHERE `id` = ?',
                [$key1 !== '' ? $key1 : null, $key2 !== '' ? $key2 : null, $model, $fallback, $existing['id']]
            );
        } else {
            Database::insert('ai_settings', [
                'gemini_api_key_1' => $key1 !== '' ? $key1 : null,
                'gemini_api_key_2' => $key2 !== '' ? $key2 : null,
                'gemini_model' => $model,
                'fallback_local' => $fallback,
            ]);
        }

        return redirect('/admin/profile')->with('pesan', swal_msg('Berhasil!', 'Pengaturan Gemini AI Auto-Grading disimpan!', 'success'));
    }

    public function test_api(Request $request)
    {
        $which = (string) $request->input('which', '1');
        $cfg = GeminiAiService::getSettings();
        $model = trim((string) $request->input('model', $cfg['gemini_model'] ?? 'gemini-2.5-flash-lite'));
        if ($model === '__custom__') {
            $model = trim((string) $request->input('custom_model', $cfg['gemini_model'] ?? 'gemini-2.5-flash-lite'));
        }
        $inputKey = trim((string) $request->input('api_key', ''));
        if ($inputKey === '') {
            $inputKey = $which === '2'
                ? trim((string) ($cfg['gemini_api_key_2'] ?? ''))
                : trim((string) ($cfg['gemini_api_key_1'] ?? ''));
        }

        $res = GeminiAiService::testKey($inputKey, $model);
        return json_response($res);
    }

    // ==================== GRADING ENDPOINTS (1 SISWA = 1 REQUEST) ====================

    public function grade_student(Request $request, $kode, $siswa_id)
    {
        $ujian = Ujian::firstWhere('kode', $kode);
        if (!$ujian || !in_array((int) $ujian->jenis, [1, 14], true)) {
            return json_response(['ok' => false, 'message' => 'Ujian essai/campuran tidak ditemukan'], 404);
        }
        $this->checkOwnerOrAdmin($ujian);

        $result = ((int) $ujian->jenis === 14)
            ? GeminiAiService::gradeStudentCampuranEssay($kode, (int) $siswa_id)
            : GeminiAiService::gradeStudentEssay($kode, (int) $siswa_id);
        return json_response($result, $result['ok'] ? 200 : 422);
    }

    public function list_gradable_students($kode)
    {
        $ujian = Ujian::firstWhere('kode', $kode);
        if (!$ujian || !in_array((int) $ujian->jenis, [1, 14], true)) {
            return json_response(['ok' => false, 'message' => 'Ujian essai/campuran tidak ditemukan'], 404);
        }
        $this->checkOwnerOrAdmin($ujian);

        $rows = Database::fetchAll(
            "SELECT w.siswa_id, s.nama_siswa, s.nis
             FROM waktu_ujian w
             INNER JOIN siswa s ON s.id = w.siswa_id
             WHERE w.kode = ? AND w.selesai IS NOT NULL
             ORDER BY s.nama_siswa ASC",
            [$kode]
        );

        return json_response([
            'ok' => true,
            'students' => $rows,
        ]);
    }
}
