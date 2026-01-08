<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type");

error_reporting(0);
$host = "localhost";
$user = "root";
$pass = "";
$db = "api7jan";

$koneksi = mysqli_connect($host, $user, $pass, $db);

$op = $_GET['op'];
switch($op){
    case'': normal();break;
    case 'create' :create();break;
    case 'detail' :detail();break;
    case 'update' :update();break;
    case 'delete' :delete();break;
    default: normal();
}
function normal(){
    global $koneksi;
    $sql1 = "select * from pegawai order by id desc";
    $q1 = mysqli_query($koneksi, $sql1);
    while($r1 = mysqli_fetch_array($q1)){
        $hasil[] = array(
            'id' => $r1['id'],
            'nip' => $r1['nip'],
            'nama' => $r1['nama'],
            'email' => $r1['email'],
            'telepon' => $r1['telepon'],
            'alamat' => $r1['alamat'],
            'tgl_input' => $r1['tgl_input']
        );
    }
    $data['data']['result'] = $hasil;
    echo json_encode($data);
}

function create(){
    global $koneksi;
    $nip = $_POST['nip'];
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $telepon = $_POST['telepon'];
    $alamat = $_POST['alamat'];
    $hasil ="Gagal dimasukan data";
    if ($nama and $alamat){
        $sql1 = "insert into pegawai(nip,nama,email,telepon,alamat) values ('$nip','$nama','$email','$telepon','$alamat')";
        $q1 = mysqli_query($koneksi, $sql1);
        if($q1){
            $hasil = "Data berhasil dimasukan";
        }
    }

    $data['data']['result'] = $hasil;
    echo json_encode($data);
}

function detail(){
    global $koneksi;
    $id = $_GET['id'];
    $sql1 = "select * from pegawai where id = '$id'";
    $q1 = mysqli_query($koneksi, $sql1);
    while($r1 = mysqli_fetch_array($q1)){
        $hasil[] = array(
            'id' => $r1['id'],
            'nip' => $r1['nip'],
            'nama' => $r1['nama'],
            'email' => $r1['email'],
            'telepon' => $r1['telepon'],
            'alamat' => $r1['alamat'],
            'tgl_input' => $r1['tgl_input']
        );
    }
    $data['data']['result'] = $hasil;
    echo json_encode($data);
}
function update(){
    global $koneksi;
    $id = $_GET['id'];
    $nip = $_POST['nip'];
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $telepon = $_POST['telepon'];
    $alamat = $_POST['alamat'];
    if($nip){
        $set[] = "nip = '$nip'";
    }
    if($nama){
        $set[] = "nama = '$nama'";
    }
    if($email){
        $set[] = "email = '$email'";
    }
    if($telepon){
        $set[] = "telepon = '$telepon'";
    }
    if($alamat){
        $set[] = "alamat = '$alamat'";
    }
    $hasil ="Gagal dimasukan data";
    if ($nip or $nama or $email or $telepon or $alamat){
        $sql1 = "update pegawai set ".implode(", ", $set).", tgl_input=now()
        where id = '$id'";
        $q1 = mysqli_query($koneksi, $sql1);
        if($q1){
            $hasil = "Data berhasil diupdate";
        }
    }
    $data['data']['result'] = $hasil;
    echo json_encode($data);
}
    function delete(){
        global $koneksi;
        $id = $_GET['id'];
        $sql1 = "delete from pegawai where id = '$id'";
        $q1 = mysqli_query($koneksi, $sql1);
        if($q1){
            $hasil = "Data berhasil dihapus";
        }else{
            $hasil = "Data gagal dihapus";
        }
        $data['data']['result'] = $hasil;
        echo json_encode($data);
    }
?>