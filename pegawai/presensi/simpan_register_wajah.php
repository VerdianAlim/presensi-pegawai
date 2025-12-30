<?php
require_once('../../config.php');
$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['id_pegawai']) && isset($data['descriptor'])) {
    $id = $data['id_pegawai'];
    $descriptor = json_encode($data['descriptor']);

    // Update kolom face_descriptor milik pegawai tersebut
    $query = "UPDATE pegawai SET face_descriptor = '$descriptor' WHERE id = '$id'";
    if (mysqli_query($connection, $query)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => mysqli_error($connection)]);
    }
}
?>