<?php
    #1. Meng-koneksikan PHP ke MySQL
    include("../koneksi.php");

    #2. Mengambil Value dari Form Edit
    $id_event = $_POST['id_event'];
    $nama_event = $_POST['nama_event'];
    $lokasi = $_POST['lokasi'];
    $tanggal_event = $_POST['tanggal_event'];
    $jumlah_peserta = $_POST['jumlah_peserta'];

    
    #3. Query Update (proses edit data)
    $query = "UPDATE event SET nama_event='$nama_event', lokasi='$lokasi', tanggal_event='$tanggal_event', jumlah_peserta='$jumlah_peserta' 
    WHERE id_event='$id_event'";
    
    $update = mysqli_query($koneksi,$query);

    #4. Jika Berhasil triggernya apa? (optional)
    if($update){
        header("location:index.php");
    }else{
        echo "Data Gagal diupdate";
    }
?>
