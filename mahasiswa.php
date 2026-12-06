
<?php

class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function tampilkanData()
    {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($this->nim) . "</td>";
        echo "<td>" . htmlspecialchars($this->nama) . "</td>";
        echo "<td>" . htmlspecialchars($this->programStudi) . "</td>";
        echo "</tr>";
    }

    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }
}

$mahasiswa1 = new Mahasiswa(
    "312510018",
    "Abid Hazel Zaki",
    "Teknik Informatika"
);

$mahasiswa2 = new Mahasiswa(
    "312510019",
    "Andi",
    "Sistem Informasi"
);

$mahasiswa3 = new Mahasiswa(
    "312510020",
    "Budi",
    "Teknik Informatika"
);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Mahasiswa - PHP OOP</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 25px;
        }

        .container {
            max-width: 850px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
        }

        h2 {
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        th {
            background: #333;
            color: white;
        }

        h3 {
            margin-top: 25px;
            color: #444;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Praktikum 10 - Class dan Object Mahasiswa</h2>

    <h3>Data Awal Mahasiswa</h3>

    <table>
        <tr>
            <th>NIM</th>
            <th>Nama</th>
            <th>Program Studi</th>
        </tr>

        <?php
        $mahasiswa1->tampilkanData();
        $mahasiswa2->tampilkanData();
        $mahasiswa3->tampilkanData();
        ?>

    </table>

    <?php
    $mahasiswa1->ubahProgramStudi("Sistem Informasi");
    ?>

    <h3>Data Setelah Program Studi Mahasiswa 1 Diubah</h3>

    <table>
        <tr>
            <th>NIM</th>
            <th>Nama</th>
            <th>Program Studi</th>
        </tr>

        <?php
        $mahasiswa1->tampilkanData();
        $mahasiswa2->tampilkanData();
        $mahasiswa3->tampilkanData();
        ?>

    </table>

</div>

</body>
</html>
