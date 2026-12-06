
<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo "<h2>Metode permintaan tidak diizinkan.</h2>";
    return;
}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    echo "<h2>ID barang tidak valid.</h2>";
    return;
}

try {
    $db = new Database();

    $berhasil = $db->deleteBarang($id);

    $db->close();

    if ($berhasil) {
        header("Location: /Lab10Web/barang/index");
        exit;
    }

    echo "<h2>Data barang gagal dihapus.</h2>";

} catch (Throwable $e) {
    error_log($e->getMessage());
    echo "<h2>Terjadi kesalahan saat menghapus barang.</h2>";
}

?>

<p>
    <a href="/Lab10Web/barang/index">Kembali ke Data Barang</a>
</p>
