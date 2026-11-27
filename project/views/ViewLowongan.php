<?php

class ViewLowongan implements KontrakViewLowongan {
    public function renderDaftar(string $rowsHtml, int $totalData): string {
        $html = file_get_contents('template/skin_lowongan.html');
        $html = str_replace('{{TABLE_ROWS}}', $rowsHtml, $html);
        $html = str_replace('{{TOTAL_DATA}}', (string)$totalData, $html);
        return $html;
    }

    public function renderForm(string $title, string $action, array $data = []): string {
        $html = file_get_contents('template/form_lowongan.html');
        $status = $data['status'] ?? 'Dibuka';

        $html = str_replace('{{FORM_TITLE}}', htmlspecialchars($title), $html);
        $html = str_replace('{{ACTION}}', htmlspecialchars($action), $html);
        $html = str_replace('{{ID}}', htmlspecialchars((string)($data['id'] ?? '')), $html);
        $html = str_replace('{{JUDUL_POSISI}}', htmlspecialchars($data['judul_posisi'] ?? ''), $html);
        $html = str_replace('{{DEPARTEMEN}}', htmlspecialchars($data['departemen'] ?? ''), $html);
        $html = str_replace('{{LOKASI}}', htmlspecialchars($data['lokasi'] ?? ''), $html);
        $html = str_replace('{{KUOTA}}', htmlspecialchars((string)($data['kuota'] ?? 1)), $html);
        $html = str_replace('{{STATUS_DIBUKA}}', ($status === 'Dibuka') ? 'selected' : '', $html);
        $html = str_replace('{{STATUS_DITUTUP}}', ($status === 'Ditutup') ? 'selected' : '', $html);
        return $html;
    }
}