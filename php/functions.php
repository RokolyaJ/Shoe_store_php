<?php
function load_data($filePath) {
    $absolutePath = __DIR__ . $filePath;

    if (!file_exists($absolutePath)) {
        trigger_error("A fájl nem található: $absolutePath", E_USER_WARNING);
        return [];
    }

    $data = file_get_contents($absolutePath);
    if ($data === false) {
        trigger_error("Nem sikerült olvasni a fájlt: $absolutePath", E_USER_WARNING);
        return [];
    }

    $json_arr = json_decode($data, true);
    if ($json_arr === null) {
        trigger_error("Nem sikerült dekódolni a JSON adatokat: $absolutePath", E_USER_WARNING);
        return [];
    }

    return $json_arr;
}

function save_data(string $filename, array $data) {
    $path = __DIR__ . $filename;
    $users = load_data($filename);
    $users["users"][] = $data;
    if (!file_put_contents($path, json_encode($users, JSON_PRETTY_PRINT))) {
        die("Nem sikerült írni a fájlba: $path");
    }
}

function load_cart(string $username){
    $users = load_data("txt/users.json");
    foreach ($users['users'] as $user){
        if($user['username'] == $username){
            $_SESSION['cart'] = $user['basket'];
        }
    }

}


?>