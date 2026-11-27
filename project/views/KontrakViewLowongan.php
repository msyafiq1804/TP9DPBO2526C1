<?php

interface KontrakViewLowongan {
    public function renderDaftar(string $rowsHtml, int $totalData): string;
    public function renderForm(string $title, string $action, array $data = []): string;
}