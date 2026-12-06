<?php
/**
 * BACKEND API ENDPOINT - MEDTRACK MOBILE
 * Lokasi File: medtrack-mobile/api/medtrack_api.php
 */

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/database.php';

$STORE_ID = 1;
$action = $_GET['action'] ?? '';

try {
    // 1. GET INITIAL DATA (Dashboard, Katalog Obat, Rekap Harian, Aktivitas)
    if ($_SERVER['REQUEST_METHOD'] === 'GET' && $action === 'init') {
        $stmtStore = $pdo->prepare("SELECT id, store_name, owner_name FROM stores WHERE id = ?");
        $stmtStore->execute([$STORE_ID]);
        $store = $stmtStore->fetch();

        $stmtMeds = $pdo->prepare("
            SELECT 
                id, barcode, name, unit, stock, min_stock_threshold,
                CAST(sell_price AS UNSIGNED) AS price,
                rack_location, expired_date, days_until_expired,
                expiry_status, is_low_stock
            FROM v_medicine_inventory
            WHERE store_id = ?
            ORDER BY days_until_expired ASC, name ASC
        ");
        $stmtMeds->execute([$STORE_ID]);
        $medicines = $stmtMeds->fetchAll();

        $stmtSales = $pdo->prepare("
            SELECT 
                COALESCE(total_transactions, 0) AS total_transactions,
                COALESCE(CAST(total_omzet AS UNSIGNED), 0) AS total_omzet,
                COALESCE(CAST(total_tunai AS UNSIGNED), 0) AS total_tunai,
                COALESCE(CAST(total_qris AS UNSIGNED), 0) AS total_qris
            FROM v_daily_sales_summary
            WHERE store_id = ? AND sales_date = CURDATE()
        ");
        $stmtSales->execute([$STORE_ID]);
        $salesSummary = $stmtSales->fetch() ?: [
            'total_transactions' => 0,
            'total_omzet'        => 0,
            'total_tunai'        => 0,
            'total_qris'         => 0
        ];

        $stmtRecent = $pdo->prepare("
            SELECT 
                invoice_number, total_items,
                CAST(total_amount AS UNSIGNED) AS total_amount,
                payment_method,
                DATE_FORMAT(created_at, '%H:%i') AS tx_time
            FROM transactions
            WHERE store_id = ?
            ORDER BY id DESC
            LIMIT 5
        ");
        $stmtRecent->execute([$STORE_ID]);
        $recentTransactions = $stmtRecent->fetchAll();

        echo json_encode([
            'status'       => 'success',
            'store'        => $store,
            'medicines'    => $medicines,
            'salesSummary' => $salesSummary,
            'recentTx'     => $recentTransactions
        ]);
        exit;
    }

    // 2. POST CHECKOUT TRANSAKSI KASIR
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'checkout') {
        $payload = json_decode(file_get_contents('php://input'), true);
        $items = $payload['items'] ?? [];
        $paymentMethod = strtoupper($payload['payment_method'] ?? 'TUNAI');
        $cashReceived = (float)($payload['cash_received'] ?? 0);

        if (empty($items)) {
            throw new Exception('Keranjang belanja masih kosong.');
        }

        $pdo->beginTransaction();

        $totalItems = 0;
        $totalAmount = 0;
        $validatedItems = [];

        $stmtCheckMed = $pdo->prepare("SELECT id, name, stock, sell_price FROM medicines WHERE id = ? AND store_id = ? FOR UPDATE");

        foreach ($items as $item) {
            $medId = (int)$item['id'];
            $qty = (int)$item['qty'];

            $stmtCheckMed->execute([$medId, $STORE_ID]);
            $med = $stmtCheckMed->fetch();

            if (!$med) {
                throw new Exception("Obat dengan ID {$medId} tidak ditemukan.");
            }
            if ($med['stock'] < $qty) {
                throw new Exception("Stok {$med['name']} tidak mencukupi (Sisa: {$med['stock']}).");
            }

            $subtotal = $med['sell_price'] * $qty;
            $totalItems += $qty;
            $totalAmount += $subtotal;

            $validatedItems[] = [
                'medicine_id' => $medId,
                'qty'         => $qty,
                'unit_price'  => $med['sell_price'],
                'subtotal'    => $subtotal
            ];
        }

        if ($paymentMethod === 'QRIS') {
            $cashReceived = $totalAmount;
        }
        $cashChange = max(0, $cashReceived - $totalAmount);

        $invoiceNumber = 'INV-' . date('Ymd') . '-' . str_pad((string)random_int(1, 9999), 4, '0', STR_PAD_LEFT);

        $stmtInsertTx = $pdo->prepare("
            INSERT INTO transactions (store_id, invoice_number, total_items, total_amount, payment_method, cash_received, cash_change)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $stmtInsertTx->execute([
            $STORE_ID,
            $invoiceNumber,
            $totalItems,
            $totalAmount,
            $paymentMethod,
            $cashReceived,
            $cashChange
        ]);
        $transactionId = $pdo->lastInsertId();

        $stmtInsertItem = $pdo->prepare("
            INSERT INTO transaction_items (transaction_id, medicine_id, qty, unit_price, subtotal)
            VALUES (?, ?, ?, ?, ?)
        ");
        foreach ($validatedItems as $vItem) {
            $stmtInsertItem->execute([
                $transactionId,
                $vItem['medicine_id'],
                $vItem['qty'],
                $vItem['unit_price'],
                $vItem['subtotal']
            ]);
        }

        $pdo->commit();

        echo json_encode([
            'status'         => 'success',
            'message'        => 'Transaksi berhasil disimpan & stok terpotong otomatis.',
            'invoice_number' => $invoiceNumber,
            'total_amount'   => $totalAmount,
            'cash_change'    => $cashChange
        ]);
        exit;
    }

    // 3. POST TAMBAH STOK OBAT BARU
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'add_stock') {
        $payload = json_decode(file_get_contents('php://input'), true);

        $name = trim($payload['name'] ?? '');
        $unit = $payload['unit'] ?? 'strip';
        $stock = (int)($payload['stock'] ?? 0);
        $sellPrice = (float)($payload['sell_price'] ?? 0);
        $rackLocation = trim($payload['rack_location'] ?? 'Rak A1');
        $expiredDate = $payload['expired_date'] ?? date('Y-m-d', strtotime('+180 days'));
        $barcode = trim($payload['barcode'] ?? '');

        if ($name === '' || $stock <= 0 || $sellPrice <= 0) {
            throw new Exception('Nama obat, jumlah stok, dan harga jual wajib diisi dengan benar.');
        }

        if ($barcode === '') {
            $barcode = '899' . random_int(1000000, 9999999);
        }

        $stmtInsertMed = $pdo->prepare("
            INSERT INTO medicines (store_id, barcode, name, unit, stock, min_stock_threshold, buy_price, sell_price, rack_location, expired_date)
            VALUES (?, ?, ?, ?, ?, 10, ?, ?, ?, ?)
        ");
        $stmtInsertMed->execute([
            $STORE_ID,
            $barcode,
            $name,
            $unit,
            $stock,
            $sellPrice * 0.75,
            $sellPrice,
            $rackLocation,
            $expiredDate
        ]);

        echo json_encode([
            'status'  => 'success',
            'message' => 'Obat baru berhasil ditambahkan ke inventaris.'
        ]);
        exit;
    }

    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Aksi tidak dikenali.']);

} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    http_response_code(400);
    echo json_encode([
        'status'  => 'error',
        'message' => $e->getMessage()
    ]);
}