<?php
require_once 'includes/header.php';

$conn = getDBConnection();

// Arama parametreleri
$search = $_GET['search'] ?? '';
$kategori_id = $_GET['kategori'] ?? '';

// Toplam istatistikler
$stats_query = "SELECT 
    (SELECT COUNT(*) FROM books) as toplam_kitap,
    (SELECT COUNT(*) FROM users WHERE rol = 'user') as toplam_uye,
    (SELECT COUNT(*) FROM borrows WHERE durum = 'odunc') as aktif_odunc,
    (SELECT COUNT(*) FROM borrows WHERE durum = 'gecikmis') as gecikmis_kitap";

$stats_result = $conn->query($stats_query);
$stats = $stats_result->fetch_assoc();

// Kitap listesi sorgusu
$query = "SELECT b.*, c.kategori_adi, 
          (SELECT COUNT(*) FROM borrows WHERE book_id = b.id AND durum = 'odunc') as odunc_sayisi
          FROM books b
          LEFT JOIN categories c ON b.kategori_id = c.id
          WHERE 1=1";

$params = [];
$types = '';

if (!empty($search)) {
    $query .= " AND (b.kitap_adi LIKE ? OR b.yazar LIKE ? OR c.kategori_adi LIKE ?)";
    $search_param = "%$search%";
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
    $types .= 'sss';
}

if (!empty($kategori_id)) {
    $query .= " AND b.kategori_id = ?";
    $params[] = $kategori_id;
    $types .= 'i';
}

$query .= " ORDER BY b.kitap_adi ASC";

$stmt = $conn->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$books_result = $stmt->get_result();

// Kategoriler
$categories_result = $conn->query("SELECT * FROM categories ORDER BY kategori_adi ASC");
?>

<main>
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card stats-card">
                <div class="card-body">
                    <h5 class="card-title text-muted">Toplam Kitap</h5>
                    <h2 class="mb-0"><?php echo $stats['toplam_kitap']; ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stats-card success">
                <div class="card-body">
                    <h5 class="card-title text-muted">Toplam Üye</h5>
                    <h2 class="mb-0"><?php echo $stats['toplam_uye']; ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stats-card info">
                <div class="card-body">
                    <h5 class="card-title text-muted">Aktif Ödünç</h5>
                    <h2 class="mb-0"><?php echo $stats['aktif_odunc']; ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stats-card danger">
                <div class="card-body">
                    <h5 class="card-title text-muted">Gecikmiş</h5>
                    <h2 class="mb-0"><?php echo $stats['gecikmis_kitap']; ?></h2>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h4 class="mb-0"><i class="bi bi-search"></i> Kitap Ara</h4>
        </div>
        <div class="card-body">
            <form method="GET" action="" class="row g-3">
                <div class="col-md-6">
                    <div class="search-box">
                        <i class="bi bi-search"></i>
                        <input type="text" class="form-control" id="search" name="search" 
                               placeholder="Kitap adı, yazar veya kategori ara..." 
                               value="<?php echo escape($search); ?>">
                    </div>
                </div>
                <div class="col-md-4">
                    <select class="form-select" name="kategori">
                        <option value="">Tüm Kategoriler</option>
                        <?php while ($cat = $categories_result->fetch_assoc()): ?>
                            <option value="<?php echo $cat['id']; ?>" 
                                    <?php echo $kategori_id == $cat['id'] ? 'selected' : ''; ?>>
                                <?php echo escape($cat['kategori_adi']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i> Ara
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0"><i class="bi bi-book"></i> Kitap Listesi</h4>
            <?php if (isAdmin()): ?>
                <a href="admin/books.php" class="btn btn-sm btn-light">
                    <i class="bi bi-plus-circle"></i> Kitap Ekle
                </a>
            <?php endif; ?>
        </div>
        <div class="card-body">
            <?php if ($books_result->num_rows > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Kitap Adı</th>
                                <th>Yazar</th>
                                <th>Kategori</th>
                                <th>ISBN</th>
                                <th>Stok</th>
                                <th>Ödünçte</th>
                                <th>Mevcut</th>
                                <th>İşlemler</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($book = $books_result->fetch_assoc()): 
                                $mevcut = $book['stok'] - $book['odunc_sayisi'];
                                $durum_class = $mevcut > 0 ? 'success' : 'danger';
                                $durum_text = $mevcut > 0 ? 'Mevcut' : 'Ödünçte';
                            ?>
                                <tr>
                                    <td><strong><?php echo escape($book['kitap_adi']); ?></strong></td>
                                    <td><?php echo escape($book['yazar']); ?></td>
                                    <td>
                                        <span class="badge bg-secondary">
                                            <?php echo escape($book['kategori_adi'] ?? 'Kategori Yok'); ?>
                                        </span>
                                    </td>
                                    <td><?php echo escape($book['isbn'] ?? '-'); ?></td>
                                    <td><?php echo $book['stok']; ?></td>
                                    <td><?php echo $book['odunc_sayisi']; ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo $durum_class; ?>">
                                            <?php echo $durum_text; ?> (<?php echo $mevcut; ?>)
                                        </span>
                                    </td>
                                    <td>
                                        <?php if (isAdmin()): ?>
                                            <a href="admin/books.php?edit=<?php echo $book['id']; ?>" 
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        <?php else: ?>
                                            <?php if ($mevcut > 0): ?>
                                                <a href="user/borrow.php?book_id=<?php echo $book['id']; ?>" 
                                                   class="btn btn-sm btn-success">
                                                    <i class="bi bi-bookmark-plus"></i> Ödünç Al
                                                </a>
                                            <?php else: ?>
                                                <span class="text-muted">Müsait Değil</span>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-info text-center">
                    <i class="bi bi-info-circle"></i> Arama kriterlerinize uygun kitap bulunamadı.
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php
$stmt->close();
$conn->close();
require_once 'includes/footer.php';
?>

