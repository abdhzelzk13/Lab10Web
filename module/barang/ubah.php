
<?php

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    echo "<h2>ID barang tidak valid.</h2>";
    return;
}

try {
    $db = new Database();
    $barang = $db->getBarang($id);

    if (!$barang) {
        $db->close();
        echo "<h2>Data barang tidak ditemukan.</h2>";
        return;
    }

} catch (Throwable $e) {
    error_log($e->getMessage());
    echo "<h2>Gagal mengambil data barang.</h2>";
    return;
}

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $kategori = trim($_POST["kategori"] ?? "");
    $nama = trim($_POST["nama"] ?? "");
    $gambar = trim($_POST["gambar"] ?? "");

    $harga_beli = filter_var(
        $_POST["harga_beli"] ?? null,
        FILTER_VALIDATE_INT
    );

    $harga_jual = filter_var(
        $_POST["harga_jual"] ?? null,
        FILTER_VALIDATE_INT
    );

    $stok = filter_var(
        $_POST["stok"] ?? null,
        FILTER_VALIDATE_INT
    );

    if (
        $kategori === "" ||
        $nama === "" ||
        $harga_beli === false || $harga_beli === null ||
        $harga_jual === false || $harga_jual === null ||
        $stok === false || $stok === null ||
        $harga_beli < 0 ||
        $harga_jual < 0 ||
        $stok < 0
    ) {
        $pesan = "Lengkapi data dengan benar. Harga dan stok harus berupa angka 0 atau lebih.";
    } else {
        try {
            $berhasil = $db->updateBarang(
                $id,
                $kategori,
                $nama,
                $gambar,
                $harga_beli,
                $harga_jual,
                $stok
            );

            if ($berhasil) {
                $db->close();
                header("Location: /Lab10Web/barang/index");
                exit;
            }

            $pesan = "Data barang gagal diperbarui.";

        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan saat memperbarui data.";
        }
    }
}

$nilai = ($_SERVER["REQUEST_METHOD"] === "POST")
    ? $_POST
    : $barang;

$db->close();

?>

<h2>Ubah Barang</h2>

<?php if ($pesan !== ""): ?>
    <p style="color:red;">
        <?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?>
    </p>
<?php endif; ?>

<?php

$form = new Form(
    "/Lab10Web/barang/ubah?id=" . (int) $id,
    "Simpan Perubahan"
);

$form->addField(
    "kategori",
    "Kategori",
    "text",
    [],
    ["required" => true],
    $nilai["kategori"] ?? ""
);

$form->addField(
    "nama",
    "Nama Barang",
    "text",
    [],
    ["required" => true],
    $nilai["nama"] ?? ""
);

$form->addField(
    "gambar",
    "Nama File Gambar",
    "text",
    [],
    [],
    $nilai["gambar"] ?? ""
);

$form->addField(
    "harga_beli",
    "Harga Beli",
    "number",
    [],
    ["required" => true],
    $nilai["harga_beli"] ?? ""
);

$form->addField(
    "harga_jual",
    "Harga Jual",
    "number",
    [],
    ["required" => true],
    $nilai["harga_jual"] ?? ""
);

$form->addField(
    "stok",
    "Stok",
    "number",
    [],
    ["required" => true],
    $nilai["stok"] ?? ""
);

$form->displayForm();

?>

<p>
    <a href="/Lab10Web/barang/index">Kembali ke Data Barang</a>
</p>
