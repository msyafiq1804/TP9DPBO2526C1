<?php

class ViewKandidat implements KontrakView {
    public function renderDaftar(string $rowsHtml, int $totalData): string {
        $html = file_get_contents('template/skin.html');
        $html = str_replace('{{TABLE_ROWS}}', $rowsHtml, $html);
        $html = str_replace('{{TOTAL_DATA}}', (string)$totalData, $html);
        return $html;
    }

    public function renderForm(string $title, string $action, array $data = []): string {
        $html = file_get_contents('template/form.html');
        $html = str_replace('{{FORM_TITLE}}', htmlspecialchars($title), $html);
        $html = str_replace('{{ACTION}}', htmlspecialchars($action), $html);
        $html = str_replace('{{ID}}', htmlspecialchars((string)($data['id'] ?? '')), $html);
        $html = str_replace('{{NAMA}}', htmlspecialchars($data['nama'] ?? ''), $html);
        $html = str_replace('{{POSISI}}', htmlspecialchars($data['posisi'] ?? ''), $html);
        $html = str_replace('{{DOMISILI}}', htmlspecialchars($data['domisili'] ?? ''), $html);
        $html = str_replace('{{SKOR_TES}}', htmlspecialchars((string)($data['skorTes'] ?? '')), $html);
        $html = str_replace('{{PENGALAMAN_TAHUN}}', htmlspecialchars((string)($data['pengalamanTahun'] ?? '')), $html);
        return $html;
    }
}