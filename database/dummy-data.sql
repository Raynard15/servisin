-- Data demo tambahan Servisin untuk mengisi dashboard.
-- Jalankan SETELAH `php artisan migrate --seed` atau setelah mengimpor database/servisin.sql.
-- Bisa diimpor melalui phpMyAdmin > pilih database servisin > Import.

SET NAMES utf8mb4;

-- Mekanik demo tambahan. Tidak membuat profil duplikat saat query dijalankan ulang.
INSERT INTO mechanics (name, phone, commission_rate, is_active, created_at, updated_at)
SELECT demo.name, demo.phone, demo.commission_rate, 1, NOW(), NOW()
FROM (
    SELECT 'Rizky Mahendra' AS name, '081234567803' AS phone, 20.00 AS commission_rate
    UNION ALL SELECT 'Dian Saputra', '081234567804', 22.50
    UNION ALL SELECT 'Fajar Nugraha', '081234567805', 20.00
) AS demo
WHERE NOT EXISTS (SELECT 1 FROM mechanics m WHERE m.name = demo.name);

-- Kendaraan pelanggan demo dari beberapa merek motor.
INSERT INTO vehicles (plate_number, brand_model, vehicle_type, owner_name, owner_phone, created_at, updated_at) VALUES
('B 2458 SVC', 'Yamaha NMAX 155', 'motor', 'Nadia Putri', '081298765401', NOW(), NOW()),
('D 3456 ABC', 'Honda Beat Street', 'motor', 'Raka Firmansyah', '081298765402', NOW(), NOW()),
('F 9981 ZX', 'Suzuki Satria F150', 'motor', 'Dimas Saputra', '081298765403', NOW(), NOW()),
('B 7812 YMH', 'Yamaha Aerox 155', 'motor', 'Alya Ramadhani', '081298765404', NOW(), NOW()),
('B 6632 KWA', 'Kawasaki Ninja 250', 'motor', 'Bagas Prakoso', '081298765405', NOW(), NOW()),
('AB 4321 WXY', 'Honda Vario 160', 'motor', 'Intan Permata', '081298765406', NOW(), NOW()),
('B 7732 SVC', 'Yamaha Mio M3', 'motor', 'Arif Wibowo', '081298765407', NOW(), NOW()),
('B 1555 KWS', 'Kawasaki KLX 150', 'motor', 'Yoga Pratama', '081298765408', NOW(), NOW()),
('L 2211 HND', 'Honda CBR150R', 'motor', 'Sinta Maharani', '081298765409', NOW(), NOW()),
('B 8890 YMH', 'Yamaha Fazzio', 'motor', 'Rendi Kurniawan', '081298765410', NOW(), NOW()),
('L 4455 VSP', 'Vespa Sprint 150', 'motor', 'Maya Kartika', '081298765411', NOW(), NOW()),
('H 7712 TVS', 'TVS Ntorq 125', 'motor', 'Agung Prasetyo', '081298765412', NOW(), NOW()),
('B 9920 BNL', 'Benelli Panarea 125', 'motor', 'Niko Setiawan', '081298765413', NOW(), NOW()),
('D 6621 KTM', 'KTM Duke 200', 'motor', 'Citra Lestari', '081298765414', NOW(), NOW())
ON DUPLICATE KEY UPDATE brand_model = VALUES(brand_model), vehicle_type = VALUES(vehicle_type), owner_name = VALUES(owner_name), owner_phone = VALUES(owner_phone), updated_at = NOW();

-- Katalog jasa dan sparepart. Harga adalah angka contoh dalam rupiah.
INSERT INTO catalog_items (code, type, name, unit, cost_price, selling_price, stock, min_stock, is_active, created_at, updated_at) VALUES
('SRV-TUNE', 'service', 'Tune up motor', 'jasa', 0, 75000, 0, 0, 1, NOW(), NOW()),
('SRV-REM', 'service', 'Servis rem', 'jasa', 0, 45000, 0, 0, 1, NOW(), NOW()),
('SRV-CVT', 'service', 'Servis CVT', 'jasa', 0, 95000, 0, 0, 1, NOW(), NOW()),
('SRV-INJEKSI', 'service', 'Servis sistem injeksi', 'jasa', 0, 85000, 0, 0, 1, NOW(), NOW()),
('SRV-RANTAI', 'service', 'Setel dan lumasi rantai', 'jasa', 0, 30000, 0, 0, 1, NOW(), NOW()),
('SRV-BAN', 'service', 'Jasa ganti ban', 'jasa', 0, 35000, 0, 0, 1, NOW(), NOW()),
('SRV-AKI', 'service', 'Pemeriksaan aki dan kelistrikan', 'jasa', 0, 20000, 0, 0, 1, NOW(), NOW()),
('SRV-OVERHAUL', 'service', 'Servis besar mesin', 'jasa', 0, 250000, 0, 0, 1, NOW(), NOW()),
('PRT-OLI-YAM', 'part', 'Oli mesin Yamalube 10W-40', 'botol', 48000, 65000, 18, 5, 1, NOW(), NOW()),
('PRT-BUSI', 'part', 'Busi motor harian', 'pcs', 12000, 18000, 24, 6, 1, NOW(), NOW()),
('PRT-KAMPAS-REM', 'part', 'Kampas rem depan', 'set', 52000, 72000, 4, 5, 1, NOW(), NOW()),
('PRT-VBELT', 'part', 'V-belt skuter matik', 'pcs', 125000, 160000, 7, 3, 1, NOW(), NOW()),
('PRT-ROLLER', 'part', 'Roller CVT', 'set', 62000, 85000, 9, 3, 1, NOW(), NOW()),
('PRT-AKI-MTR', 'part', 'Aki motor MF', 'pcs', 150000, 185000, 3, 4, 1, NOW(), NOW()),
('PRT-FILTER-UDARA', 'part', 'Filter udara motor', 'pcs', 26000, 38000, 8, 3, 1, NOW(), NOW()),
('PRT-RANTAI-SET', 'part', 'Rantai dan gear set', 'set', 118000, 145000, 2, 3, 1, NOW(), NOW()),
('PRT-FILTER-OLI', 'part', 'Filter oli mesin', 'pcs', 24000, 35000, 12, 4, 1, NOW(), NOW()),
('PRT-BAN-MTR-14', 'part', 'Ban motor ring 14', 'pcs', 270000, 320000, 5, 2, 1, NOW(), NOW()),
('PRT-LAMPU-H4', 'part', 'Lampu depan H4', 'pcs', 16000, 25000, 10, 3, 1, NOW(), NOW()),
('PRT-COOLANT', 'part', 'Coolant radiator', 'botol', 30000, 45000, 6, 2, 1, NOW(), NOW()),
('PRT-OLI-AHM', 'part', 'Oli mesin AHM 10W-30', 'botol', 41000, 57000, 15, 4, 1, NOW(), NOW()),
('PRT-OLI-SHELL', 'part', 'Oli mesin Shell Advance', 'botol', 50000, 68000, 11, 4, 1, NOW(), NOW()),
('PRT-BUSI-NGK', 'part', 'Busi NGK iridium', 'pcs', 45000, 62000, 5, 3, 1, NOW(), NOW()),
('PRT-AKI-GS', 'part', 'Aki motor GS MF', 'pcs', 160000, 198000, 4, 3, 1, NOW(), NOW()),
('PRT-BAN-MICHELIN', 'part', 'Ban Michelin City Grip', 'pcs', 390000, 455000, 2, 2, 1, NOW(), NOW()),
('PRT-VBELT-DAI', 'part', 'V-belt Daytona skuter matik', 'pcs', 138000, 178000, 3, 2, 1, NOW(), NOW())
ON DUPLICATE KEY UPDATE type = VALUES(type), name = VALUES(name), unit = VALUES(unit), cost_price = VALUES(cost_price), selling_price = VALUES(selling_price), min_stock = VALUES(min_stock), is_active = VALUES(is_active), updated_at = NOW();

-- Catat stok awal katalog demo yang belum memiliki riwayat pergerakan.
INSERT INTO inventory_movements (catalog_item_id, user_id, work_order_id, type, quantity, stock_before, stock_after, note, created_at, updated_at)
SELECT c.id, NULL, NULL, 'in', c.stock, 0, c.stock, 'Stok awal data demo.', NOW(), NOW()
FROM catalog_items c
WHERE c.type = 'part' AND c.stock > 0
  AND NOT EXISTS (SELECT 1 FROM inventory_movements im WHERE im.catalog_item_id = c.id);

-- Contoh WO dengan beberapa status agar ringkasan dashboard terisi.
INSERT INTO work_orders (wo_number, vehicle_id, mechanic_id, cashier_id, complaint, odometer, status, payment_status, payment_method, total_service, total_part, grand_total, mechanic_commission, completed_at, created_at, updated_at)
SELECT d.wo_number, v.id, m.id, u.id, d.complaint, d.odometer, d.status, d.payment_status, d.payment_method, d.total_service, d.total_part, d.grand_total, 0,
       IF(d.status = 'selesai', NOW(), NULL), NOW(), NOW()
FROM (
    SELECT 'WO-DEMO-0002' AS wo_number, 'B 2458 SVC' AS plate_number, 'Andi Pratama' AS mechanic_name, 'Ganti oli berkala' AS complaint, 8200 AS odometer, 'antre' AS status, 'unpaid' AS payment_status, NULL AS payment_method, 25000.00 AS total_service, 65000.00 AS total_part, 90000.00 AS grand_total
    UNION ALL SELECT 'WO-DEMO-0003', 'D 3456 ABC', 'Budi Santoso', 'Mesin terasa kurang halus', 15400, 'dikerjakan', 'unpaid', NULL, 75000, 18000, 93000
    UNION ALL SELECT 'WO-DEMO-0004', 'F 9981 ZX', 'Rizky Mahendra', 'Rem depan kurang pakem', 22100, 'menunggu_part', 'unpaid', NULL, 45000, 72000, 117000
    UNION ALL SELECT 'WO-DEMO-0005', 'B 7812 YMH', 'Dian Saputra', 'CVT bergetar dan akselerasi berat', 12700, 'selesai', 'paid', 'cash', 95000, 245000, 340000
    UNION ALL SELECT 'WO-DEMO-0006', 'B 6632 KWA', 'Fajar Nugraha', 'Motor sulit dinyalakan', 18300, 'selesai', 'paid', 'cash', 75000, 185000, 260000
    UNION ALL SELECT 'WO-DEMO-0007', 'AB 4321 WXY', 'Budi Santoso', 'Lampu indikator injeksi menyala', 9600, 'antre', 'unpaid', NULL, 85000, 38000, 123000
    UNION ALL SELECT 'WO-DEMO-0008', 'B 7732 SVC', 'Andi Pratama', 'Rem belakang berbunyi', 30600, 'dikerjakan', 'unpaid', NULL, 45000, 72000, 117000
    UNION ALL SELECT 'WO-DEMO-0009', 'B 1555 KWS', 'Rizky Mahendra', 'Rantai kendor dan bunyi', 11900, 'batal', 'unpaid', NULL, 30000, 145000, 175000
) AS d
JOIN vehicles v ON v.plate_number = d.plate_number
JOIN mechanics m ON m.name = d.mechanic_name
JOIN users u ON u.email = 'kasir@servisin.test'
ON DUPLICATE KEY UPDATE vehicle_id = VALUES(vehicle_id), mechanic_id = VALUES(mechanic_id), cashier_id = VALUES(cashier_id), complaint = VALUES(complaint), odometer = VALUES(odometer), status = VALUES(status), payment_status = VALUES(payment_status), payment_method = VALUES(payment_method), total_service = VALUES(total_service), total_part = VALUES(total_part), grand_total = VALUES(grand_total), completed_at = VALUES(completed_at), updated_at = NOW();

-- Rincian jasa/sparepart untuk WO demo. Pengecekan NOT EXISTS mencegah baris ganda saat diimpor ulang.
INSERT INTO work_order_items (work_order_id, catalog_item_id, item_type, qty, unit_price, cost_price_snapshot, subtotal, created_at, updated_at)
SELECT w.id, c.id, c.type, d.qty, c.selling_price, c.cost_price, c.selling_price * d.qty, NOW(), NOW()
FROM (
    SELECT 'WO-DEMO-0002' AS wo_number, 'SRV-OLI' AS code, 1 AS qty
    UNION ALL SELECT 'WO-DEMO-0002', 'PRT-OLI-YAM', 1
    UNION ALL SELECT 'WO-DEMO-0003', 'SRV-TUNE', 1
    UNION ALL SELECT 'WO-DEMO-0003', 'PRT-BUSI', 1
    UNION ALL SELECT 'WO-DEMO-0004', 'SRV-REM', 1
    UNION ALL SELECT 'WO-DEMO-0004', 'PRT-KAMPAS-REM', 1
    UNION ALL SELECT 'WO-DEMO-0005', 'SRV-CVT', 1
    UNION ALL SELECT 'WO-DEMO-0005', 'PRT-VBELT', 1
    UNION ALL SELECT 'WO-DEMO-0005', 'PRT-ROLLER', 1
    UNION ALL SELECT 'WO-DEMO-0006', 'SRV-TUNE', 1
    UNION ALL SELECT 'WO-DEMO-0006', 'PRT-AKI-MTR', 1
    UNION ALL SELECT 'WO-DEMO-0007', 'SRV-INJEKSI', 1
    UNION ALL SELECT 'WO-DEMO-0007', 'PRT-FILTER-UDARA', 1
    UNION ALL SELECT 'WO-DEMO-0008', 'SRV-REM', 1
    UNION ALL SELECT 'WO-DEMO-0008', 'PRT-KAMPAS-REM', 1
    UNION ALL SELECT 'WO-DEMO-0009', 'SRV-RANTAI', 1
    UNION ALL SELECT 'WO-DEMO-0009', 'PRT-RANTAI-SET', 1
) AS d
JOIN work_orders w ON w.wo_number = d.wo_number
JOIN catalog_items c ON c.code = d.code
WHERE NOT EXISTS (SELECT 1 FROM work_order_items i WHERE i.work_order_id = w.id AND i.catalog_item_id = c.id);

-- Pembayaran tunai contoh untuk WO yang sudah selesai.
INSERT INTO payments (work_order_id, order_id, payment_method, amount, paid_amount, change_amount, status, paid_at, created_at, updated_at)
SELECT w.id, d.order_id, 'cash', d.amount, d.amount, 0, 'settlement', NOW(), NOW(), NOW()
FROM (
    SELECT 'WO-DEMO-0005' AS wo_number, 'PAY-DEMO-0005' AS order_id, 340000.00 AS amount
    UNION ALL SELECT 'WO-DEMO-0006', 'PAY-DEMO-0006', 260000.00
) AS d
JOIN work_orders w ON w.wo_number = d.wo_number
ON DUPLICATE KEY UPDATE work_order_id = VALUES(work_order_id), amount = VALUES(amount), paid_amount = VALUES(paid_amount), change_amount = VALUES(change_amount), status = VALUES(status), paid_at = VALUES(paid_at), updated_at = NOW();
