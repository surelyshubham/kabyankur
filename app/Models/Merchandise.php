<?php
declare(strict_types=1);

/**
 * Merchandise Products & Orders Model
 */
class Merchandise
{
    public static function allProducts(bool $activeOnly = false): array
    {
        $pdo = Database::getInstance()->getConnection();
        $sql = 'SELECT * FROM merchandise_products';
        if ($activeOnly) {
            $sql .= ' WHERE is_active = 1';
        }
        $sql .= ' ORDER BY sort_order ASC, id ASC';
        return $pdo->query($sql)->fetchAll();
    }

    public static function findProduct(int $id): ?array
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare('SELECT * FROM merchandise_products WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function uploadImage(?array $file): ?string
    {
        if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return null;
        }
        $ext = strtolower(pathinfo((string)$file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            return null;
        }
        $dir = PUBLIC_PATH . '/uploads/merchandise';
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        $filename = 'merch_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        if (move_uploaded_file($file['tmp_name'], $dir . '/' . $filename)) {
            return base_url('uploads/merchandise/' . $filename);
        }
        return null;
    }

    public static function getVariationPrices(array $prod): array
    {
        $basePrice = (float)($prod['price'] ?? 0);
        $sizes = json_decode((string)($prod['sizes_json'] ?? '[]'), true);
        if (!is_array($sizes) || empty($sizes)) {
            $sizes = ['Standard'];
        }
        $rawMap = json_decode((string)($prod['size_prices_json'] ?? '[]'), true);
        if (!is_array($rawMap)) {
            $rawMap = [];
        }
        $result = [];
        foreach ($sizes as $sz) {
            $label = trim((string)$sz);
            if ($label === '') continue;
            $result[$label] = isset($rawMap[$label]) ? max(0, (float)$rawMap[$label]) : $basePrice;
        }
        return $result;
    }

    public static function formatPriceDisplay(array $prod): string
    {
        $min = (float)($prod['price'] ?? 0);
        $max = isset($prod['max_price']) && $prod['max_price'] !== null ? (float)$prod['max_price'] : $min;
        if ($max > $min) {
            return '₹' . number_format($min, 0) . ' – ₹' . number_format($max, 0);
        }
        return '₹' . number_format($min, 0);
    }

    public static function saveProduct(array $data, ?array $imageFile = null): int
    {
        $pdo = Database::getInstance()->getConnection();
        $id = (int)($data['id'] ?? 0);
        $uploadedUrl = self::uploadImage($imageFile);
        $imageUrl = $uploadedUrl ?: sanitize($data['image_url'] ?? '');

        $basePrice = max(0, (float)($data['price'] ?? 0));
        $labelsIn = $data['size_labels'] ?? [];
        $pricesIn = $data['size_prices'] ?? [];

        $sizes = [];
        $sizePrices = [];
        if (is_array($labelsIn) && !empty($labelsIn)) {
            foreach ($labelsIn as $idx => $rawLabel) {
                $label = trim(sanitize((string)$rawLabel));
                if ($label === '') continue;
                $pVal = isset($pricesIn[$idx]) && $pricesIn[$idx] !== '' ? max(0, (float)$pricesIn[$idx]) : $basePrice;
                if (!isset($sizePrices[$label])) {
                    $sizes[] = $label;
                }
                $sizePrices[$label] = $pVal;
            }
        }

        if (empty($sizes)) {
            $sizesRaw = trim((string)($data['sizes_csv'] ?? '24",26",28",30",32",34"'));
            $sizes = array_values(array_filter(array_map('trim', explode(',', $sizesRaw))));
            if (empty($sizes)) {
                $sizes = ['Standard'];
            }
            foreach ($sizes as $sz) {
                $sizePrices[$sz] = $basePrice;
            }
        }

        $minPrice = min($sizePrices);
        $maxPriceVal = max($sizePrices);
        $maxPrice = ($maxPriceVal > $minPrice) ? $maxPriceVal : null;

        $sizesJson = json_encode($sizes, JSON_UNESCAPED_UNICODE);
        $sizePricesJson = json_encode($sizePrices, JSON_UNESCAPED_UNICODE);

        $nameEn = sanitize($data['name_en'] ?? '');
        $nameBn = sanitize($data['name_bn'] ?? '');
        $slug = sanitize($data['slug'] ?? '');
        if ($slug === '') {
            $base = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $nameEn ?: 'product'), '-'));
            $slug = ($base ?: 'merch') . '-' . substr(bin2hex(random_bytes(3)), 0, 5);
        }

        if ($id > 0) {
            $existing = self::findProduct($id);
            if ($imageUrl === '' && $existing) {
                $imageUrl = (string)($existing['image_url'] ?? '');
            }
            $stmt = $pdo->prepare('
                UPDATE merchandise_products
                SET name_bn = ?, name_en = ?, description_bn = ?, description_en = ?,
                    category = ?, price = ?, max_price = ?, delivery_charge = ?, image_url = ?,
                    sizes_json = ?, size_prices_json = ?, sort_order = ?, is_active = ?
                WHERE id = ?
            ');
            $stmt->execute([
                $nameBn,
                $nameEn,
                sanitize($data['description_bn'] ?? ''),
                sanitize($data['description_en'] ?? ''),
                in_array($data['category'] ?? 'tshirt', ['tshirt', 'uttoriyo', 'bundle', 'other'], true) ? $data['category'] : 'tshirt',
                $minPrice,
                $maxPrice,
                0.00,
                $imageUrl ?: null,
                $sizesJson,
                $sizePricesJson,
                (int)($data['sort_order'] ?? 0),
                isset($data['is_active']) ? (int)$data['is_active'] : 1,
                $id,
            ]);
            return $id;
        }

        $stmt = $pdo->prepare('
            INSERT INTO merchandise_products
                (slug, name_bn, name_en, description_bn, description_en, category, price, max_price, delivery_charge, image_url, sizes_json, size_prices_json, is_active, sort_order)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1, ?)
        ');
        $stmt->execute([
            $slug,
            $nameBn,
            $nameEn,
            sanitize($data['description_bn'] ?? ''),
            sanitize($data['description_en'] ?? ''),
            in_array($data['category'] ?? 'tshirt', ['tshirt', 'uttoriyo', 'bundle', 'other'], true) ? $data['category'] : 'tshirt',
            $minPrice,
            $maxPrice,
            0.00,
            $imageUrl ?: null,
            $sizesJson,
            $sizePricesJson,
            (int)($data['sort_order'] ?? 0),
        ]);
        return (int)$pdo->lastInsertId();
    }

    public static function toggleProduct(int $id): void
    {
        $pdo = Database::getInstance()->getConnection();
        $pdo->prepare('UPDATE merchandise_products SET is_active = 1 - is_active WHERE id = ?')->execute([$id]);
    }

    /**
     * Create an order from selected items:
     * $selections = [['product_id' => 1, 'size_label' => 'M', 'quantity' => 1], ...]
     */
    public static function createOrder(array $meta, array $selections): ?array
    {
        $pdo = Database::getInstance()->getConnection();
        $items = [];
        $subtotal = 0.0;
        $deliveryCharge = 0.0;

        foreach ($selections as $sel) {
            $pid = (int)($sel['product_id'] ?? 0);
            $qty = max(1, (int)($sel['quantity'] ?? 1));
            $size = sanitize($sel['size_label'] ?? 'Standard') ?: 'Standard';
            $prod = self::findProduct($pid);
            if (!$prod || !(int)$prod['is_active']) {
                continue;
            }
            $varPrices = self::getVariationPrices($prod);
            $unitPrice = isset($varPrices[$size]) ? (float)$varPrices[$size] : (float)$prod['price'];
            $lineTotal = $unitPrice * $qty;
            $subtotal += $lineTotal;
            $deliveryCharge = 0.0;
            $items[] = [
                'product_id' => $pid,
                'product_name_bn' => $prod['name_bn'],
                'product_name_en' => $prod['name_en'],
                'size_label' => $size,
                'quantity' => $qty,
                'unit_price' => $unitPrice,
                'line_total' => $lineTotal,
            ];
        }

        if (empty($items)) {
            return null;
        }

        $total = $subtotal + $deliveryCharge;
        $orderNo = 'ORD-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
        $cfOrderId = 'CFM_' . $orderNo;

        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare('
                INSERT INTO merchandise_orders
                    (order_no, student_id, user_id, order_source, subtotal, delivery_charge, total_amount,
                     payment_method, payment_status, cashfree_order_id, shipping_address, phone_whatsapp, order_status)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ');
            $stmt->execute([
                $orderNo,
                !empty($meta['student_id']) ? (int)$meta['student_id'] : null,
                !empty($meta['user_id']) ? (int)$meta['user_id'] : null,
                ($meta['order_source'] ?? 'portal') === 'admission' ? 'admission' : 'portal',
                $subtotal,
                $deliveryCharge,
                $total,
                in_array($meta['payment_method'] ?? 'cashfree', ['cashfree', 'manual', 'invoice'], true) ? ($meta['payment_method'] ?? 'cashfree') : 'cashfree',
                'pending',
                $cfOrderId,
                sanitize($meta['shipping_address'] ?? ''),
                sanitize($meta['phone_whatsapp'] ?? ''),
                'pending',
            ]);
            $orderId = (int)$pdo->lastInsertId();

            $stmtItem = $pdo->prepare('
                INSERT INTO merchandise_order_items
                    (order_id, product_id, product_name_bn, product_name_en, size_label, quantity, unit_price, line_total)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ');
            foreach ($items as $it) {
                $stmtItem->execute([
                    $orderId,
                    $it['product_id'],
                    $it['product_name_bn'],
                    $it['product_name_en'],
                    $it['size_label'],
                    $it['quantity'],
                    $it['unit_price'],
                    $it['line_total'],
                ]);
            }

            $pdo->commit();
            return [
                'id' => $orderId,
                'order_no' => $orderNo,
                'cashfree_order_id' => $cfOrderId,
                'subtotal' => $subtotal,
                'delivery_charge' => $deliveryCharge,
                'total_amount' => $total,
                'items' => $items,
            ];
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function studentOrders(int $studentId): array
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare('SELECT * FROM merchandise_orders WHERE student_id = ? ORDER BY created_at DESC');
        $stmt->execute([$studentId]);
        $orders = $stmt->fetchAll();
        return self::attachItems($orders);
    }

    public static function allOrders(): array
    {
        $pdo = Database::getInstance()->getConnection();
        $orders = $pdo->query('
            SELECT o.*, s.student_id AS student_code, s.name_bn AS student_name_bn, s.name_en AS student_name_en
            FROM merchandise_orders o
            LEFT JOIN students s ON s.id = o.student_id
            ORDER BY o.created_at DESC
        ')->fetchAll();
        return self::attachItems($orders);
    }

    private static function attachItems(array $orders): array
    {
        if (empty($orders)) {
            return [];
        }
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare('SELECT * FROM merchandise_order_items WHERE order_id = ? ORDER BY id ASC');
        foreach ($orders as &$ord) {
            $stmt->execute([(int)$ord['id']]);
            $ord['items'] = $stmt->fetchAll();
        }
        return $orders;
    }

    public static function markPaidByCashfree(string $cfOrderId, string $ref = ''): void
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare("
            UPDATE merchandise_orders
            SET payment_status = 'paid',
                payment_ref = COALESCE(NULLIF(?, ''), payment_ref),
                order_status = IF(order_status = 'pending', 'confirmed', order_status)
            WHERE cashfree_order_id = ? OR order_no = ?
        ");
        $stmt->execute([$ref, $cfOrderId, $cfOrderId]);
    }

    public static function updateFulfillment(int $orderId, array $data): void
    {
        $pdo = Database::getInstance()->getConnection();
        $rawUrl = trim((string)($data['tracking_url'] ?? ''));
        $trackingUrl = ($rawUrl !== '' && preg_match('#^https?://#i', $rawUrl)) ? sanitize($rawUrl) : null;
        $stmt = $pdo->prepare('
            UPDATE merchandise_orders
            SET order_status = ?,
                payment_status = ?,
                courier_name = ?,
                tracking_number = ?,
                tracking_url = ?,
                admin_notes = ?
            WHERE id = ?
        ');
        $stmt->execute([
            in_array($data['order_status'] ?? 'pending', ['pending', 'confirmed', 'dispatched', 'delivered', 'cancelled'], true) ? $data['order_status'] : 'pending',
            in_array($data['payment_status'] ?? 'pending', ['pending', 'paid', 'failed'], true) ? $data['payment_status'] : 'pending',
            sanitize($data['courier_name'] ?? ''),
            sanitize($data['tracking_number'] ?? ''),
            $trackingUrl,
            sanitize($data['admin_notes'] ?? ''),
            $orderId,
        ]);
    }
}
