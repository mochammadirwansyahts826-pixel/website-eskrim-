<?php
// user/dashboard.php - Dashboard User (Katalog Produk)
require_once '../includes/auth.php';
require_user();
require_once '../koneksi.php';

// Ambil semua produk yang tersedia
 $products = mysqli_query($koneksi, "SELECT * FROM products WHERE stok > 0 ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Produk - TokoBaju</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php include '../includes/navbar.php'; ?>
    
    <div class="dashboard-container">
        <div class="dashboard-header">
            <h1>Katalog Produk</h1>
            <p>Pilih produk favorit Anda</p>
        </div>
        
        <div class="dashboard-content">
            <div class="product-grid">
                <?php while ($product = mysqli_fetch_assoc($products)): ?>
                <div class="product-card">
                    <div class="product-image">
                        <?php if ($product['gambar']): ?>
                        <img src="../uploads/<?php echo htmlspecialchars($product['gambar']); ?>" alt="<?php echo htmlspecialchars($product['nama_produk']); ?>">
                        <?php else: ?>
                        <span>📷</span>
                        <?php endif; ?>
                    </div>
                    <div class="product-info">
                        <h3><?php echo htmlspecialchars($product['nama_produk']); ?></h3>
                        <p class="product-price"><?php echo format_rupiah($product['harga']); ?></p>
                        <p class="product-stock <?php echo $product['stok'] < 10 ? 'low' : ''; ?>">
                            Stok: <?php echo $product['stok']; ?> tersedia
                        </p>
                        <p style="font-size: 0.9rem; color: #a0a0a0; margin-bottom: 1rem;">
                            <?php echo htmlspecialchars(substr($product['deskripsi'], 0, 80)); ?><?php echo strlen($product['deskripsi']) > 80 ? '...' : ''; ?>
                        </p>
                        <form method="POST" action="../cart.php">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                            <div class="d-flex gap-1" style="align-items: center;">
                                <input type="number" name="quantity" value="1" min="1" max="<?php echo $product['stok']; ?>" style="width: 70px; padding: 0.5rem; border-radius: 8px; border: 2px solid rgba(233, 69, 96, 0.3); background: rgba(26, 26, 46, 0.8); color: #eaeaea;">
                                <button type="submit" class="btn btn-primary" style="flex: 1; padding: 0.75rem 1rem;">+ Keranjang</button>
                            </div>
                        </form>
                    </div>
                </div>
                <?php endwhile; ?>
                
                <?php if (mysqli_num_rows($products) == 0): ?>
                <div class="cart-empty" style="grid-column: 1 / -1;">
                    <p>Belum ada produk tersedia</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <footer class="footer">
        <p>&copy; 2024 TokoBaju. Tugas Pemrograman Web.</p>
    </footer>
</body>
</html>