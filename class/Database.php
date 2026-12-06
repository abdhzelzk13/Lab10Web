
<?php

require_once __DIR__ . "/../config.php";

class Database
{
    private $conn;

    public function __construct()
    {
        global $config;

        $this->conn = new mysqli(
            $config["host"],
            $config["username"],
            $config["password"],
            $config["db_name"]
        );

        if ($this->conn->connect_error) {
            throw new RuntimeException(
                "Koneksi database gagal: " .
                $this->conn->connect_error
            );
        }

        $this->conn->set_charset("utf8mb4");
    }

    public function getAllBarang()
    {
        $sql = "SELECT * FROM data_barang ORDER BY id_barang DESC";
        $result = $this->conn->query($sql);

        if (!$result) {
            throw new RuntimeException($this->conn->error);
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getBarang($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM data_barang WHERE id_barang = ?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        $data = $result->fetch_assoc();

        $stmt->close();

        return $data;
    }

    public function insertBarang(
        $kategori,
        $nama,
        $gambar,
        $harga_beli,
        $harga_jual,
        $stok
    ) {
        $stmt = $this->conn->prepare(
            "INSERT INTO data_barang
            (kategori, nama, gambar, harga_beli, harga_jual, stok)
            VALUES (?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "sssiii",
            $kategori,
            $nama,
            $gambar,
            $harga_beli,
            $harga_jual,
            $stok
        );

        $hasil = $stmt->execute();
        $stmt->close();

        return $hasil;
    }

    public function updateBarang(
        $id,
        $kategori,
        $nama,
        $gambar,
        $harga_beli,
        $harga_jual,
        $stok
    ) {
        $stmt = $this->conn->prepare(
            "UPDATE data_barang SET
                kategori = ?,
                nama = ?,
                gambar = ?,
                harga_beli = ?,
                harga_jual = ?,
                stok = ?
            WHERE id_barang = ?"
        );

        $stmt->bind_param(
            "sssiiii",
            $kategori,
            $nama,
            $gambar,
            $harga_beli,
            $harga_jual,
            $stok,
            $id
        );

        $hasil = $stmt->execute();
        $stmt->close();

        return $hasil;
    }

    public function deleteBarang($id)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM data_barang WHERE id_barang = ?"
        );

        $stmt->bind_param("i", $id);

        $hasil = $stmt->execute();
        $stmt->close();

        return $hasil;
    }

    public function close()
    {
        $this->conn->close();
    }
}
