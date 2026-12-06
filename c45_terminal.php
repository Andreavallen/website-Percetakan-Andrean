<?php

declare(strict_types=1);

require_once __DIR__ . '/config/db.php';

function normalizeValue($value): string
{
    $value = trim((string) $value);
    return $value === '' ? 'unknown' : $value;
}

function collectCounts(array $rows, string $attribute): array
{
    $counts = [];

    foreach ($rows as $row) {
        $key = normalizeValue($row[$attribute] ?? 'unknown');
        $counts[$key] = ($counts[$key] ?? 0) + 1;
    }

    return $counts;
}

function majorityClass(array $rows, string $targetAttribute): string
{
    $counts = collectCounts($rows, $targetAttribute);

    if ($counts === []) {
        return 'unknown';
    }

    arsort($counts);
    $firstKey = array_key_first($counts);

    return $firstKey ?? 'unknown';
}

function entropy(array $rows, string $targetAttribute): float
{
    if ($rows === []) {
        return 0.0;
    }

    $counts = collectCounts($rows, $targetAttribute);
    $total = count($rows);
    $entropyValue = 0.0;

    foreach ($counts as $count) {
        $probability = $count / $total;
        $entropyValue -= $probability * log($probability, 2);
    }

    return $entropyValue;
}

function splitInfo(array $rows, string $attribute): float
{
    if ($rows === []) {
        return 0.0;
    }

    $counts = collectCounts($rows, $attribute);
    $total = count($rows);
    $splitValue = 0.0;

    foreach ($counts as $count) {
        $probability = $count / $total;
        $splitValue -= $probability * log($probability, 2);
    }

    return $splitValue;
}

function computeGainAndRatio(array $rows, string $attribute, string $targetAttribute): array
{
    $totalEntropy = entropy($rows, $targetAttribute);
    $attributeCounts = collectCounts($rows, $attribute);
    $total = count($rows);
    $weightedEntropy = 0.0;

    foreach ($attributeCounts as $value => $count) {
        $subset = array_values(array_filter(
            $rows,
            function ($row) use ($attribute, $value): bool {
                return normalizeValue($row[$attribute] ?? 'unknown') === normalizeValue($value);
            }
        ));

        $subsetSize = count($subset);
        if ($subsetSize > 0) {
            $weightedEntropy += ($subsetSize / $total) * entropy($subset, $targetAttribute);
        }
    }

    $gain = $totalEntropy - $weightedEntropy;
    $split = splitInfo($rows, $attribute);
    $gainRatio = $split > 0 ? $gain / $split : 0.0;

    return [
        'info_gain' => $gain,
        'split_info' => $split,
        'gain_ratio' => $gainRatio,
    ];
}

function amountBucket(float $amount): string
{
    if ($amount >= 1000000) {
        return 'sangat_tinggi';
    }

    if ($amount >= 500000) {
        return 'tinggi';
    }

    if ($amount >= 100000) {
        return 'sedang';
    }

    return 'rendah';
}

function loadDataset(): array
{
    global $conn;

    $query = "
        SELECT
            p.id AS pesanan_id,
            p.no_pesanan,
            p.status AS order_status,
            p.total_harga,
            p.payment_method,
            p.payment_bank,
            c.id AS pelanggan_id,
            c.nama_perusahaan,
            c.tipe_pelanggan,
            c.status AS customer_status,
            pm.id AS pembayaran_id,
            pm.jumlah_bayar,
            pm.metode_pembayaran,
            pm.status AS payment_status,
            pm.bank AS pembayaran_bank,
            pm.tanggal_pembayaran
        FROM pesanan p
        INNER JOIN pelanggan c ON c.id = p.pelanggan_id
        LEFT JOIN pembayaran pm ON pm.pesanan_id = p.id
        ORDER BY p.id ASC, pm.id ASC
    ";

    $result = $conn->query($query);
    if ($result === false) {
        throw new RuntimeException('Query data gagal: ' . $conn->error);
    }

    $data = [];

    while ($row = $result->fetch_assoc()) {
        $paymentStatus = normalizeValue($row['payment_status'] ?? '');
        if ($paymentStatus === 'unknown' || $paymentStatus === '') {
            continue;
        }

        $amount = (float) ($row['jumlah_bayar'] ?? $row['total_harga'] ?? 0);

        $data[] = [
            'pelanggan_id' => (int) ($row['pelanggan_id'] ?? 0),
            'nama_perusahaan' => normalizeValue($row['nama_perusahaan'] ?? ''),
            'customer_type' => normalizeValue($row['tipe_pelanggan'] ?? ''),
            'customer_status' => normalizeValue($row['customer_status'] ?? ''),
            'order_status' => normalizeValue($row['order_status'] ?? ''),
            'payment_method' => normalizeValue($row['metode_pembayaran'] ?? $row['payment_method'] ?? ''),
            'payment_bank' => normalizeValue($row['pembayaran_bank'] ?? $row['payment_bank'] ?? ''),
            'amount_bucket' => amountBucket($amount),
            'payment_status' => $paymentStatus,
            'no_pesanan' => normalizeValue($row['no_pesanan'] ?? ''),
            'total_harga' => $amount,
            'jumlah_bayar' => (float) ($row['jumlah_bayar'] ?? 0),
        ];
    }

    return $data;
}

function buildDecisionTree(array $rows, array $attributes, string $targetAttribute, int $depth = 0): array
{
    if ($rows === []) {
        return [
            'type' => 'leaf',
            'label' => 'unknown',
            'default_label' => 'unknown',
        ];
    }

    $classCounts = collectCounts($rows, $targetAttribute);
    if (count($classCounts) === 1) {
        $label = array_key_first($classCounts) ?? 'unknown';
        return [
            'type' => 'leaf',
            'label' => $label,
            'default_label' => $label,
        ];
    }

    if ($attributes === []) {
        $label = majorityClass($rows, $targetAttribute);
        return [
            'type' => 'leaf',
            'label' => $label,
            'default_label' => $label,
        ];
    }

    $bestAttribute = null;
    $bestMetrics = null;

    foreach ($attributes as $attribute) {
        $metrics = computeGainAndRatio($rows, $attribute, $targetAttribute);

        if ($bestMetrics === null || $metrics['gain_ratio'] > $bestMetrics['gain_ratio'] || (
            $metrics['gain_ratio'] === $bestMetrics['gain_ratio'] &&
            $metrics['info_gain'] > $bestMetrics['info_gain']
        )) {
            $bestAttribute = $attribute;
            $bestMetrics = $metrics;
        }
    }

    if ($bestAttribute === null || $bestMetrics['gain_ratio'] <= 0) {
        $label = majorityClass($rows, $targetAttribute);
        return [
            'type' => 'leaf',
            'label' => $label,
            'default_label' => $label,
        ];
    }

    $node = [
        'type' => 'node',
        'attribute' => $bestAttribute,
        'default_label' => majorityClass($rows, $targetAttribute),
        'branches' => [],
    ];

    $attributeValues = [];
    foreach ($rows as $row) {
        $value = normalizeValue($row[$bestAttribute] ?? 'unknown');
        $attributeValues[$value] = true;
    }

    foreach (array_keys($attributeValues) as $value) {
        $subset = array_values(array_filter(
            $rows,
            function ($row) use ($bestAttribute, $value): bool {
                return normalizeValue($row[$bestAttribute] ?? 'unknown') === normalizeValue($value);
            }
        ));

        $remainingAttributes = array_values(array_filter(
            $attributes,
            function ($attribute) use ($bestAttribute): bool {
                return $attribute !== $bestAttribute;
            }
        ));

        $node['branches'][$value] = buildDecisionTree($subset, $remainingAttributes, $targetAttribute, $depth + 1);
    }

    return $node;
}

function classifyRow(array $row, array $tree): string
{
    if (($tree['type'] ?? 'leaf') === 'leaf') {
        return $tree['label'] ?? 'unknown';
    }

    $attribute = $tree['attribute'] ?? '';
    $value = normalizeValue($row[$attribute] ?? 'unknown');

    if (isset($tree['branches'][$value])) {
        return classifyRow($row, $tree['branches'][$value]);
    }

    return $tree['default_label'] ?? 'unknown';
}

function renderTreeText(array $node, int $depth = 0): string
{
    $indent = str_repeat('  ', $depth);

    if (($node['type'] ?? 'leaf') === 'leaf') {
        return $indent . '-> ' . ($node['label'] ?? 'unknown') . PHP_EOL;
    }

    $lines = [$indent . ($node['attribute'] ?? 'unknown')];

    foreach ($node['branches'] as $value => $child) {
        $lines[] = $indent . '  [' . $value . ']';
        $lines[] = renderTreeText($child, $depth + 2);
    }

    return implode(PHP_EOL, $lines);
}

function renderTableRows(array $data, array $tree): array
{
    $rows = [];

    foreach ($data as $index => $row) {
        $actual = $row['payment_status'];
        $predicted = classifyRow($row, $tree);

        $rows[] = [
            'no' => $index + 1,
            'no_pesanan' => $row['no_pesanan'],
            'customer_type' => $row['customer_type'],
            'customer_status' => $row['customer_status'],
            'order_status' => $row['order_status'],
            'payment_method' => $row['payment_method'],
            'payment_bank' => $row['payment_bank'],
            'amount_bucket' => $row['amount_bucket'],
            'actual' => $actual,
            'predicted' => $predicted,
        ];
    }

    return $rows;
}

try {
    $dataset = loadDataset();

    if ($dataset === []) {
        throw new RuntimeException('Tidak ada data pembayaran yang bisa diproses. Periksa isi tabel pembayaran.');
    }

    $attributes = [
        'customer_type',
        'customer_status',
        'order_status',
        'payment_method',
        'payment_bank',
        'amount_bucket',
    ];

    $targetAttribute = 'payment_status';

    $overallEntropy = entropy($dataset, $targetAttribute);

    $metrics = [];
    foreach ($attributes as $attribute) {
        $calc = computeGainAndRatio($dataset, $attribute, $targetAttribute);
        $metrics[] = [
            'attribute' => $attribute,
            'entropy' => $overallEntropy,
            'info_gain' => $calc['info_gain'],
            'split_info' => $calc['split_info'],
            'gain_ratio' => $calc['gain_ratio'],
        ];
    }

    usort($metrics, function (array $a, array $b): int {
        if ($a['gain_ratio'] === $b['gain_ratio']) {
            if ($a['info_gain'] === $b['info_gain']) {
                return strcmp($a['attribute'], $b['attribute']);
            }

            return $b['info_gain'] <=> $a['info_gain'];
        }

        return $b['gain_ratio'] <=> $a['gain_ratio'];
    });

    $rootAttribute = $metrics[0]['attribute'] ?? 'Tidak ada';
    $tree = buildDecisionTree($dataset, $attributes, $targetAttribute);
    $classificationRows = renderTableRows($dataset, $tree);

    $totalRows = count($classificationRows);
    $correctCount = 0;
    foreach ($classificationRows as $row) {
        if ($row['actual'] === $row['predicted']) {
            $correctCount++;
        }
    }

    $accuracy = $totalRows > 0 ? ($correctCount / $totalRows) * 100 : 0.0;
    $treeText = renderTreeText($tree);

    $summaryClasses = collectCounts($dataset, $targetAttribute);
    arsort($summaryClasses);

    $classSummary = [];
    foreach ($summaryClasses as $label => $count) {
        $classSummary[] = ['label' => $label, 'count' => $count];
    }
} catch (Throwable $e) {
    $errorMessage = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>C4.5 Terminal</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 24px;
            background: #f4f7fb;
            color: #1f2933;
        }

        h1, h2, h3 {
            color: #102a43;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            background: #ffffff;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 6px 16px rgba(0,0,0,0.08);
        }

        .info-box {
            background: #eef6ff;
            border-left: 5px solid #2563eb;
            padding: 12px 16px;
            margin-bottom: 20px;
            border-radius: 8px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 8px;
            margin-bottom: 24px;
        }

        th, td {
            border: 1px solid #d9e2ec;
            padding: 8px 10px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #e6edf7;
        }

        pre {
            background: #0f172a;
            color: #e2e8f0;
            padding: 16px;
            border-radius: 8px;
            overflow-x: auto;
            white-space: pre-wrap;
            word-break: break-word;
        }

        .badge {
            display: inline-block;
            background: #dbeafe;
            color: #1d4ed8;
            padding: 4px 8px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: bold;
        }

        .pill {
            display: inline-block;
            margin: 4px;
            padding: 6px 10px;
            border-radius: 999px;
            background: #dcfce7;
            color: #166534;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>C4.5 Terminal</h1>

        <?php if (isset($errorMessage)): ?>
            <div class="info-box" style="background: #fef2f2; border-left-color: #dc2626;">
                <strong>Terjadi kesalahan:</strong> <?= htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php else: ?>
            <div class="info-box">
                <strong>Dataset:</strong> <?= htmlspecialchars((string) $totalRows, ENT_QUOTES, 'UTF-8') ?> record pembayaran diproses dari tabel pelanggan, pesanan, dan pembayaran.
            </div>

            <h2>Ringkasan Data</h2>
            <table>
                <tr>
                    <th>Jumlah Data</th>
                    <th>Entropy Total</th>
                    <th>Root Attribute</th>
                    <th>Accuracy</th>
                </tr>
                <tr>
                    <td><?= htmlspecialchars((string) $totalRows, ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= number_format($overallEntropy, 6, ',', '.') ?></td>
                    <td><span class="badge"><?= htmlspecialchars($rootAttribute, ENT_QUOTES, 'UTF-8') ?></span></td>
                    <td><?= number_format($accuracy, 2, ',', '.') ?>%</td>
                </tr>
            </table>

            <h2>Distribusi Label Target</h2>
            <div>
                <?php foreach ($classSummary as $item): ?>
                    <span class="pill"><?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?>: <?= htmlspecialchars((string) $item['count'], ENT_QUOTES, 'UTF-8') ?></span>
                <?php endforeach; ?>
            </div>

            <h2>Perhitungan Entropy, Information Gain, Split Information, dan Gain Ratio</h2>
            <table>
                <tr>
                    <th>Atribut</th>
                    <th>Entropy S</th>
                    <th>Information Gain</th>
                    <th>Split Information</th>
                    <th>Gain Ratio</th>
                </tr>
                <?php foreach ($metrics as $metric): ?>
                    <tr>
                        <td><?= htmlspecialchars($metric['attribute'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= number_format($metric['entropy'], 6, ',', '.') ?></td>
                        <td><?= number_format($metric['info_gain'], 6, ',', '.') ?></td>
                        <td><?= number_format($metric['split_info'], 6, ',', '.') ?></td>
                        <td><?= number_format($metric['gain_ratio'], 6, ',', '.') ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>

            <h2>Decision Tree</h2>
            <pre><?= htmlspecialchars($treeText, ENT_QUOTES, 'UTF-8') ?></pre>

            <h2>Hasil Klasifikasi</h2>
            <table>
                <tr>
                    <th>No</th>
                    <th>No Pesanan</th>
                    <th>Tipe Pelanggan</th>
                    <th>Status Pelanggan</th>
                    <th>Status Pesanan</th>
                    <th>Metode Pembayaran</th>
                    <th>Bank</th>
                    <th>Jumlah Bayar</th>
                    <th>Actual</th>
                    <th>Prediksi</th>
                </tr>
                <?php foreach (array_slice($classificationRows, 0, 50) as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars((string) $row['no'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($row['no_pesanan'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($row['customer_type'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($row['customer_status'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($row['order_status'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($row['payment_method'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($row['payment_bank'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= number_format($row['amount_bucket'] === 'rendah' ? 0 : 0, 0, ',', '.') ?></td>
                        <td><?= htmlspecialchars($row['actual'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($row['predicted'], ENT_QUOTES, 'UTF-8') ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>
