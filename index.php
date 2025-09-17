<?php
$file = 'data.xml';

// Fungsi untuk membaca data dari XML
function bacaXML() {
    global $file;
    if (file_exists($file)) {
        return simplexml_load_file($file);
    }
    return false;
}

// Fungsi untuk menyimpan data ke XML
function simpanXML($data) {
    global $file;
    return $data->asXML($file);
}

// Tambah data (Create)
if (isset($_POST['tambah'])) {
    $xml = bacaXML();
    if (!$xml) {
        $xml = new SimpleXMLElement('<data></data>');
    }
    
    // Gunakan nomor urut ID terakhir dari data XML
    $no = 1;
    if ($xml->item) {
        $last_item = end($xml->item);
        $no = (int)$last_item->no + 1;
    }
    
    $item = $xml->addChild('item');
    $item->addChild('no', $no);
    $item->addChild('nama', htmlspecialchars($_POST['nama']));
    $item->addChild('nilai', htmlspecialchars($_POST['nilai']));
    
    simpanXML($xml);
    header('Location: index.php');
    exit;
}

// Ubah data (Update)
if (isset($_POST['ubah'])) {
    $xml = bacaXML();
    foreach ($xml->item as $item) {
        if ($item->no == $_POST['no_lama']) {
            $item->nama = htmlspecialchars($_POST['nama']);
            $item->nilai = htmlspecialchars($_POST['nilai']);
            break;
        }
    }
    simpanXML($xml);
    header('Location: index.php');
    exit;
}

// Hapus data (Delete)
if (isset($_GET['hapus'])) {
    $xml = bacaXML();
    $i = 0;
    foreach ($xml->item as $item) {
        if ($item->no == $_GET['hapus']) {
            unset($xml->item[$i]);
            break;
        }
        $i++;
    }
    simpanXML($xml);
    header('Location: index.php');
    exit;
}

// Tampilkan data (Read)
$data = bacaXML();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Data dengan PHP dan XML</title>
    <link href="bootstrap-5.3.8-dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="container">
    <h1 class="text-center my-4 text-primary">Aplikasi CRUD Data Nilai</h1>

    <!-- Tombol untuk Menampilkan/Menyembunyikan Form -->
    <div class="d-grid gap-2 mb-4">
        <button class="btn btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#formTambah" aria-expanded="false" aria-controls="formTambah">
            <i class="fas fa-plus-circle"></i> Tambah Data Baru
        </button>
    </div>

    <!-- Form Tambah Data (Awalnya Tersembunyi) -->
    <div class="collapse" id="formTambah">
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-plus-circle"></i> Input Data Baru</h5>
            </div>
            <div class="card-body">
                <form action="index.php" method="POST">
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama</label>
                        <input type="text" class="form-control" id="nama" name="nama" required>
                    </div>
                    <div class="mb-3">
                        <label for="nilai" class="form-label">Nilai</label>
                        <input type="number" class="form-control" id="nilai" name="nilai" required>
                    </div>
                    <button type="submit" name="tambah" class="btn btn-custom">
                        <i class="fas fa-plus"></i> Tambah Data
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Tabel Data -->
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="fas fa-list-alt"></i> Daftar Data</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Nilai</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($data && $data->item): ?>
                            <?php $no_urut = 1; ?> <!-- Inisialisasi nomor urut -->
                            <?php foreach ($data->item as $item): ?>
                                <tr>
                                    <td><?= $no_urut++; ?></td> <!-- Tampilkan nomor urut yang berurutan -->
                                    <td><?= htmlspecialchars($item->nama); ?></td>
                                    <td><?= htmlspecialchars($item->nilai); ?></td>
                                    <td>
                                        <button class="btn btn-warning btn-sm me-2" data-bs-toggle="modal" data-bs-target="#editModal" 
                                                onclick="setEditData('<?= htmlspecialchars($item->no); ?>', '<?= htmlspecialchars($item->nama); ?>', '<?= htmlspecialchars($item->nilai); ?>')">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                        <a href="index.php?hapus=<?= htmlspecialchars($item->no); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?');">
                                            <i class="fas fa-trash-alt"></i> Hapus
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center">Belum ada data.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Data -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-warning text-white">
        <h5 class="modal-title" id="editModalLabel"><i class="fas fa-edit"></i> Edit Data</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="index.php" method="POST">
          <div class="modal-body">
            <!-- no_lama digunakan untuk mencari data yang akan diubah di XML -->
            <input type="hidden" id="editNoLama" name="no_lama">
            <div class="mb-3">
                <label for="editNama" class="form-label">Nama</label>
                <input type="text" class="form-control" id="editNama" name="nama" required>
            </div>
            <div class="mb-3">
                <label for="editNilai" class="form-label">Nilai</label>
                <input type="number" class="form-control" id="editNilai" name="nilai" required>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            <button type="submit" name="ubah" class="btn btn-warning">
                <i class="fas fa-save"></i> Simpan Perubahan
            </button>
          </div>
      </form>
    </div>
  </div>
</div>

<script src="bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
<script>
    function setEditData(no, nama, nilai) {
        document.getElementById('editNoLama').value = no;
        document.getElementById('editNama').value = nama;
        document.getElementById('editNilai').value = nilai;
    }
</script>
</body>
</html>
