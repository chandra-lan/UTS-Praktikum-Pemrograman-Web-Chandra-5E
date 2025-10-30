<?php
require_once 'config.php';
requireLogin();

$conn = getDBConnection();
$message = '';
$messageType = '';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    try {
        $stmt = $conn->prepare("DELETE FROM products WHERE id = ? AND created_by = ?");
        $stmt->execute([$id, $_SESSION['user_id']]);
        $message = 'Produk berhasil dihapus!';
        $messageType = 'success';
    } catch(PDOException $e) {
        $message = 'Gagal menghapus produk: ' . $e->getMessage();
        $messageType = 'error';
    }
}

// Handle Add/Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $product_code = htmlspecialchars($_POST['product_code']);
    $product_name = htmlspecialchars($_POST['product_name']);
    $category = htmlspecialchars($_POST['category']);
    $quantity = (int)$_POST['quantity'];
    $unit = htmlspecialchars($_POST['unit']);
    $price = (float)$_POST['price'];
    $description = htmlspecialchars($_POST['description']);
    
    try {
        if ($id > 0) {
            // Update
            $stmt = $conn->prepare("
                UPDATE products 
                SET product_code = ?, product_name = ?, category = ?, quantity = ?, unit = ?, price = ?, description = ? 
                WHERE id = ? AND created_by = ?
            ");
            $stmt->execute([$product_code, $product_name, $category, $quantity, $unit, $price, $description, $id, $_SESSION['user_id']]);
            $message = 'Produk berhasil diupdate!';
        } else {
            // Insert
            $stmt = $conn->prepare("
                INSERT INTO products (product_code, product_name, category, quantity, unit, price, description, created_by) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$product_code, $product_name, $category, $quantity, $unit, $price, $description, $_SESSION['user_id']]);
            $message = 'Produk berhasil ditambahkan!';
        }
        $messageType = 'success';
    } catch(PDOException $e) {
        $message = 'Gagal menyimpan produk: ' . $e->getMessage();
        $messageType = 'error';
    }
}

// Get all products
$products = $conn->query("SELECT * FROM products WHERE created_by = " . $_SESSION['user_id'] . " ORDER BY created_at DESC")->fetchAll();

// Get product for edit
$editProduct = null;
if (isset($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ? AND created_by = ?");
    $stmt->execute([$editId, $_SESSION['user_id']]);
    $editProduct = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
        }
        
        .navbar {
            background: #667eea;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .navbar h1 {
            font-size: 24px;
        }
        
        .navbar a {
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 5px;
            transition: background 0.3s;
        }
        
        .navbar a:hover {
            background: rgba(255,255,255,0.2);
        }
        
        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        .card h2 {
            margin-bottom: 20px;
            color: #333;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 15px;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-weight: 500;
        }
        
        input, select, textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }
        
        textarea {
            resize: vertical;
            min-height: 80px;
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: background 0.3s;
        }
        
        .btn-primary {
            background: #667eea;
            color: white;
        }
        
        .btn-primary:hover {
            background: #5568d3;
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
        }
        
        .btn-danger {
            background: #dc3545;
            color: white;
        }
        
        .btn-danger:hover {
            background: #c82333;
        }
        
        .btn-warning {
            background: #ffc107;
            color: #000;
        }
        
        .btn-warning:hover {
            background: #e0a800;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }
        
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        th {
            background: #f8f9fa;
            font-weight: 600;
            color: #333;
        }
        
        tr:hover {
            background: #f8f9fa;
        }
        
        .actions {
            display: flex;
            gap: 5px;
        }
        
        .no-data {
            text-align: center;
            padding: 40px;
            color: #999;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <h1>📦 Kelola Produk</h1>
        <a href="dashboard.php">← Kembali ke Dashboard</a>
    </nav>
    
    <div class="container">
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <div class="card">
            <h2><?php echo $editProduct ? 'Edit Produk' : 'Tambah Produk Baru'; ?></h2>
            <form method="POST" action="">
                <?php if ($editProduct): ?>
                    <input type="hidden" name="id" value="<?php echo $editProduct['id']; ?>">
                <?php endif; ?>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Kode Produk *</label>
                        <input type="text" name="product_code" required 
                               value="<?php echo $editProduct ? htmlspecialchars($editProduct['product_code']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>Nama Produk *</label>
                        <input type="text" name="product_name" required 
                               value="<?php echo $editProduct ? htmlspecialchars($editProduct['product_name']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>Kategori</label>
                        <input type="text" name="category" 
                               value="<?php echo $editProduct ? htmlspecialchars($editProduct['category']) : ''; ?>">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Jumlah *</label>
                        <input type="number" name="quantity" required min="0" 
                               value="<?php echo $editProduct ? $editProduct['quantity'] : '0'; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>Satuan</label>
                        <select name="unit">
                            <option value="pcs" <?php echo ($editProduct && $editProduct['unit'] == 'pcs') ? 'selected' : ''; ?>>Pcs</option>
                            <option value="unit" <?php echo ($editProduct && $editProduct['unit'] == 'unit') ? 'selected' : ''; ?>>Unit</option>
                            <option value="box" <?php echo ($editProduct && $editProduct['unit'] == 'box') ? 'selected' : ''; ?>>Box</option>
                            <option value="kg" <?php echo ($editProduct && $editProduct['unit'] == 'kg') ? 'selected' : ''; ?>>Kg</option>
                            <option value="liter" <?php echo ($editProduct && $editProduct['unit'] == 'liter') ? 'selected' : ''; ?>>Liter</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Harga (Rp) *</label>
                        <input type="number" name="price" required min="0" step="0.01" 
                               value="<?php echo $editProduct ? $editProduct['price'] : '0'; ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="description"><?php echo $editProduct ? htmlspecialchars($editProduct['description']) : ''; ?></textarea>
                </div>
                
                <div style="display: flex; gap: 10px;">
                    <button type="submit" class="btn btn-primary">
                        <?php echo $editProduct ? 'Update Produk' : 'Tambah Produk'; ?>
                    </button>
                    <?php if ($editProduct): ?>
                        <a href="products.php" class="btn btn-secondary">Batal</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
        
        <div class="card">
            <h2>Daftar Produk</h2>
            <?php if (count($products) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Harga</th>
                            <th>Total Nilai</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($product['product_code']); ?></td>
                                <td><?php echo htmlspecialchars($product['product_name']); ?></td>
                                <td><?php echo htmlspecialchars($product['category']); ?></td>
                                <td><?php echo $product['quantity'] . ' ' . $product['unit']; ?></td>
                                <td>Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></td>
                                <td>Rp <?php echo number_format($product['quantity'] * $product['price'], 0, ',', '.'); ?></td>
                                <td>
                                    <div class="actions">
                                        <a href="?edit=<?php echo $product['id']; ?>" class="btn btn-warning">Edit</a>
                                        <a href="?delete=<?php echo $product['id']; ?>" 
                                           class="btn btn-danger" 
                                           onclick="return confirm('Yakin ingin menghapus produk ini?')">Hapus</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="no-data">
                    Belum ada produk. Silakan tambahkan produk baru.
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>