
<?php

require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Database.php";

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");

    if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Nama wajib diisi dan email harus valid.";
    } else {
        try {
            $db = new Database();

            if ($db->insertUser($nama, $email)) {
                $pesan = "Data berhasil disimpan.";
            } else {
                $pesan = "Data gagal disimpan.";
            }

            $db->close();

        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan saat menyimpan data.";
        }
    }
}

$form = new Form("", "Simpan Pengguna");

$form->addField(
    "nama",
    "Nama Lengkap",
    "text",
    [],
    ["required" => true]
);

$form->addField(
    "email",
    "Email",
    "text",
    [],
    ["required" => true]
);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Database</title>
</head>
<body>

<h2>Form Input User</h2>

<p><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>

<?php $form->displayForm(); ?>

</body>
</html>
