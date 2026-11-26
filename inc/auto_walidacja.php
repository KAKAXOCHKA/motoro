<?php
function waliduj_auto($p, $pdo, &$bledy) {
    $d = [
        'marka_id' => (int)($p['marka_id'] ?? 0),
        'model'    => trim($p['model'] ?? ''),
        'rok'      => (int)($p['rok'] ?? 0),
        'przebieg' => $p['przebieg'] ?? '',
        'moc_km'   => $p['moc_km'] ?? '',
        'cena'     => $p['cena'] ?? '',
        'paliwo'   => $p['paliwo'] ?? '',
        'skrzynia' => $p['skrzynia'] ?? '',
        'opis'     => trim($p['opis'] ?? ''),
    ];
    $s = $pdo->prepare('SELECT COUNT(*) FROM marki WHERE id = ?');
    $s->execute([$d['marka_id']]);
    if (!$s->fetchColumn()) $bledy[] = 'Wybierz markę.';
    if ($d['model'] === '' || mb_strlen($d['model']) > 80) $bledy[] = 'Podaj model (maks. 80 znaków).';
    if ($d['rok'] < 1980 || $d['rok'] > (int)date('Y') + 1) $bledy[] = 'Nieprawidłowy rok produkcji.';
    if (!is_numeric($d['przebieg']) || $d['przebieg'] < 0) $bledy[] = 'Nieprawidłowy przebieg.';
    if ($d['moc_km'] !== '' && (!is_numeric($d['moc_km']) || $d['moc_km'] < 0)) $bledy[] = 'Nieprawidłowa moc.';
    if (!is_numeric($d['cena']) || $d['cena'] <= 0) $bledy[] = 'Cena musi być większa od zera.';
    if (!in_array($d['paliwo'], ['Benzyna','Diesel','Hybryda','Elektryczny'])) $bledy[] = 'Wybierz paliwo.';
    if (!in_array($d['skrzynia'], ['Manualna','Automatyczna'])) $bledy[] = 'Wybierz skrzynię biegów.';
    if (mb_strlen($d['opis']) > 2000) $bledy[] = 'Opis jest za długi.';
    $d['moc_km'] = $d['moc_km'] === '' ? null : (int)$d['moc_km'];
    return $d;
}
