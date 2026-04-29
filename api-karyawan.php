<?php
require_once "connection.php";

if (function_exists($_GET['function'])) {
    $_GET['function']();
}

//fungsi ambil data karyawan
function getKaryawan() {
    global $connect;
    $data = [];
    $query = mysqli_query($connect, "SELECT * FROM tbl_karyawan");
    while ($row = mysqli_fetch_object($query)) {
        $data[] = $row;
    }
    $response = [
        'status' => 200,
        'message' => 'Success',
        'data' => $data
    ];
    header('Content-Type: application/json');
    echo json_encode($response);
}

//fungsi tambah data karyawan
function insertKaryawan() {
    global $connect;
    $check = ['id'=>'','nama'=>'','jenis_kelamin'=>'','handphone'=>'','alamat'=>''];
    $check_match = count(array_intersect_key($_POST, $check));
    if ($check_match == count($check)) {
        $result = mysqli_query($connect, "INSERT INTO tbl_karyawan SET 
            id = '$_POST[id]',
            nama = '$_POST[nama]',
            jenis_kelamin = '$_POST[jenis_kelamin]',
            handphone = '$_POST[handphone]',
            alamat = '$_POST[alamat]'");
        if ($result) {
            $response = ['status'=>201, 'message'=>'Insert Success'];
        } else {
            $response = ['status'=>400, 'message'=>'Insert Failed'];
        }
    } else {
        $response = ['status'=>405, 'message'=>'Wrong Parameter'];
    }
    header('Content-Type: application/json');
    echo json_encode($response);
}

//fungsi ambil data karyawan by id
function getKaryawanById() {
    global $connect;
    $id = $_GET['id'];
    $query = mysqli_query($connect, "SELECT * FROM tbl_karyawan WHERE id=$id");
    $data = mysqli_fetch_object($query);
    if ($data) {
        $response = ['status'=>200, 'message'=>'Success', 'data'=>$data];
    } else {
        $response = ['status'=>404, 'message'=>'Data not found'];
    }
    header('Content-Type: application/json');
    echo json_encode($response);
}

//perbarui data karyawan
function updateKaryawan() {
    global $connect;
    $id = $_GET['id'];
    $check = ['nama'=>'','jenis_kelamin'=>'','handphone'=>'','alamat'=>''];
    $check_match = count(array_intersect_key($_POST, $check));
    if ($check_match == count($check)) {
        $result = mysqli_query($connect, "UPDATE tbl_karyawan SET 
            nama = '$_POST[nama]',
            jenis_kelamin = '$_POST[jenis_kelamin]',
            handphone = '$_POST[handphone]',
            alamat = '$_POST[alamat]' WHERE id=$id");
        if ($result) {
            $response = ['status'=>200, 'message'=>'Update Success'];
        } else {
            $response = ['status'=>400, 'message'=>'Update Failed'];
        }
    } else {
        $response = ['status'=>405, 'message'=>'Wrong Parameter'];
    }
    header('Content-Type: application/json');
    echo json_encode($response);
}

//hapus karyawan
function deleteKaryawan() {
    global $connect;
    $id = $_GET['id'];
    $query = mysqli_query($connect, "DELETE FROM tbl_karyawan WHERE id=$id");
    if ($query) {
        $response = ['status'=>200, 'message'=>'Delete Success'];
    } else {
        $response = ['status'=>400, 'message'=>'Delete Failed'];
    }
    header('Content-Type: application/json');
    echo json_encode($response);
}
?>