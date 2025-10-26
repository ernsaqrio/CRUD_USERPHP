<?php
$file = __DIR__ . '/../data/users.csv';
$id = $_GET['id'] ?? null;

if ($id && ($handle = fopen($file, 'r')) !== false) {
    $headers = fgetcsv($handle);
    $users = [];
    while (($data = fgetcsv($handle)) !== false) {
        $user = array_combine($headers, $data);
        if ($user['id'] != $id) $users[] = $user;
    }
    fclose($handle);

    $handle = fopen($file, 'w');
    fputcsv($handle, $headers);
    foreach ($users as $u) fputcsv($handle, $u);
    fclose($handle);
}

header('Location: user_index.php');
exit;
?>
