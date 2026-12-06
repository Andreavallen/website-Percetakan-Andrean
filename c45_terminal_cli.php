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
    $value = 0.0;

    foreach ($counts as $count) {
        $probability = $count / $total;
        $value -= $probability * log($probability, 2);
    }

    return $value;
}

function splitInfo(array $rows, string $attribute): float
{
    if ($rows === []) {
        return 0.0;
    }

    $counts = collectCounts($rows, $attribute);
    $total = count($rows);
    $value = 0.0;

    foreach ($counts as $count) {
        $probability = $count / $total;
        $value -= $probability * log($probability, 2);
    }

    return $value;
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
        if ($paymentStatus === 'unknown') {
            continue;
        }

        $amount = (float) ($row['jumlah_bayar'] ?? $row['total_harga'] ?? 0);
        $data[] = [
            'pelanggan_id' => (int)($row['pelanggan_id'] ?? 0),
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
            'jumlah_bayar' => (float)($row['jumlah_bayar'] ?? 0),
        ];
    }

    return $data;
}

function buildDecisionTree(array $rows, array $attributes, string $targetAttribute): array
{
    if ($rows === []) {
        return ['type' => 'leaf', 'label' => 'unknown', 'default_label' => 'unknown'];
    }

    $classCounts = collectCounts($rows, $targetAttribute);
    if (count($classCounts) === 1) {
        $label = array_key_first($classCounts) ?? 'unknown';
        return ['type' => 'leaf', 'label' => $label, 'default_label' => $label];
    }

    if ($attributes === []) {
        $label = majorityClass($rows, $targetAttribute);
        return ['type' => 'leaf', 'label' => $label, 'default_label' => $label];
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
        return ['type' => 'leaf', 'label' => $label, 'default_label' => $label];
    }

    $node = [
        'type' => 'node',
        'attribute' => $bestAttribute,
        'default_label' => majorityClass($rows, $targetAttribute),
        'branches' => [],
    ];

    $attributeValues = [];
    foreach ($rows as $row) {
        $attributeValues[normalizeValue($row[$bestAttribute] ?? 'unknown')] = true;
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

        $node['branches'][$value] = buildDecisionTree($subset, $remainingAttributes, $targetAttribute);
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

function formatNumber(float $value): string
{
    return number_format($value, 6, ',', '.');
}

try {
    $dataset = loadDataset();

    if ($dataset === []) {
        throw new RuntimeException('Tidak ada data yang dapat diproses dari tabel pelanggan, pesanan, dan pembayaran.');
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
    $treeText = renderTreeText($tree);

    $classSummary = collectCounts($dataset, $targetAttribute);
    arsort($classSummary);

    $classificationRows = [];
    foreach ($dataset as $index => $row) {
        $classificationRows[] = [
            'no' => $index + 1,
            'no_pesanan' => $row['no_pesanan'],
            'actual' => $row['payment_status'],
            'predicted' => classifyRow($row, $tree),
        ];
    }

    $correct = 0;
    foreach ($classificationRows as $row) {
        if ($row['actual'] === $row['predicted']) {
            $correct++;
        }
    }

    $accuracy = count($classificationRows) > 0 ? ($correct / count($classificationRows)) * 100 : 0;

    echo "========================================\n";
    echo "C4.5 MANUAL RESULT - percetakan_andrean_v2\n";
    echo "========================================\n\n";
    echo "Jumlah Data: " . count($dataset) . "\n";
    echo "Entropy Total: " . formatNumber($overallEntropy) . "\n";
    echo "Root Attribute: " . $rootAttribute . "\n";
    echo "Accuracy: " . number_format($accuracy, 2, ',', '.') . "%\n\n";

    echo "Distribusi Label Target:\n";
    foreach ($classSummary as $label => $count) {
        echo "- " . $label . ": " . $count . "\n";
    }

    echo "\nPerhitungan Atribut:\n";
    echo "Atribut | Entropy S | Information Gain | Split Information | Gain Ratio\n";
    foreach ($metrics as $metric) {
        echo $metric['attribute'] . " | "
            . formatNumber($metric['entropy']) . " | "
            . formatNumber($metric['info_gain']) . " | "
            . formatNumber($metric['split_info']) . " | "
            . formatNumber($metric['gain_ratio']) . "\n";
    }

    echo "\nDecision Tree:\n";
    echo $treeText;

    echo "\nHasil Klasifikasi (10 data pertama):\n";
    echo "No | No Pesanan | Actual | Predicted\n";
    foreach (array_slice($classificationRows, 0, 10) as $row) {
        echo $row['no'] . " | " . $row['no_pesanan'] . " | " . $row['actual'] . " | " . $row['predicted'] . "\n";
    }

    echo "\nTotal Prediksi Benar: " . $correct . " dari " . count($classificationRows) . "\n";
} catch (Throwable $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    exit(1);
}
