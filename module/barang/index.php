
<?php

try {
    $db = new Database();
    $data = $db->getAllBarang();
    $db->close();
} catch (Throwable $e) {
    error_log($e->getMessage());
    echo "<h2>Gagal mengambil data barang.</h2>";
    return;
}

function escapeBarang($value)
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        "UTF-8"
    );
}

?>

<h2>Data Barang</h2>

<p>
    <a href="/Lab10Web/barang/tambah">
        + Tambah Barang
    </a>
</p>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Kategori</th>
            <th>Nama Barang</th>
            <th>Harga Beli</th>
            <th>Harga Jual</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>

        <?php if (count($data) > 0): ?>

            <?php $no = 1; ?>

            <?php foreach ($data as $barang): ?>

                <tr>
                    <td><?= $no++ ?></td>

                    <td>
                        <?= escapeBarang($barang["kategori"]) ?>
                    </td>

                    <td>
                        <?= escapeBarang($barang["nama"]) ?>
                    </td>

                    <td>
                        Rp <?= number_format(
                            (float) $barang["harga_beli"],
                            0,
                            ",",
                            "."
                        ) ?>
                    </td>

                    <td>
                        Rp <?= number_format(
                            (float) $barang["harga_jual"],
                            0,
                            ",",
                            "."
                        ) ?>
                    </td>

                    <td>
                        <?= escapeBarang($barang["stok"]) ?>
                    </td>

                    <td>
                        <a href="/Lab10Web/barang/ubah?id=<?= (int) $barang["id_barang"] ?>">
                            Edit
                        </a>

                        <form
                            action="/Lab10Web/barang/hapus"
                            method="POST"
                            style="display:inline"
                            onsubmit="return confirm('Yakin ingin menghapus barang ini?')"
                        >
                            <input
                                type="hidden"
                                name="id"
                                value="<?= (int) $barang["id_barang"] ?>"
                            >

                            <button type="submit">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>

            <?php endforeach; ?>

        <?php else: ?>

            <tr>
                <td colspan="7">
                    Belum ada data barang.
                </td>
            </tr>

        <?php endif; ?>

    </tbody>
</table>
