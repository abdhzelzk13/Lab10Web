
<?php

ob_start();

require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Database.php";

$routes = [
    "barang/index"  => __DIR__ . "/module/barang/index.php",
    "barang/tambah" => __DIR__ . "/module/barang/tambah.php",
    "barang/ubah"   => __DIR__ . "/module/barang/ubah.php",
    "barang/hapus"  => __DIR__ . "/module/barang/hapus.php"
];

$path = $_SERVER["PATH_INFO"] ?? "/barang/index";

$segments = array_values(
    array_filter(
        explode("/", trim($path, "/"))
    )
);

$module = $segments[0] ?? "barang";
$page = $segments[1] ?? "index";

$routeKey = $module . "/" . $page;

include __DIR__ . "/template/header.php";

if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo "<h2>404 - Halaman tidak ditemukan</h2>";
    echo "<p>Route yang diminta tidak tersedia.</p>";
}

include __DIR__ . "/template/footer.php";

ob_end_flush();

