<?php
require 'Koneksi.php';

function getMember() {
    $conn = getKoneksi();
    $stmt = $conn->prepare("SELECT * FROM member");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function tambahMember($nama, $nomor, $alamat, $tgl_mendaftar, $tgl_terakhir_bayar) {
    $conn = getKoneksi();
    $stmt = $conn->prepare("INSERT INTO member (nama_member, nomor_member, alamat, tgl_mendaftar, tgl_terakhir_bayar) VALUES (?, ?, ?, ?, ?)");
    return $stmt->execute([$nama, $nomor, $alamat, $tgl_mendaftar, $tgl_terakhir_bayar]);
}

function getMemberById($id) {
    $conn = getKoneksi();
    $stmt = $conn->prepare("SELECT * FROM member WHERE id_member = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function editMember($id, $nama, $nomor, $alamat, $tgl_mendaftar, $tgl_terakhir_bayar) {
    $conn = getKoneksi();
    $stmt = $conn->prepare("UPDATE member SET nama_member=?, nomor_member=?, alamat=?, tgl_mendaftar=?, tgl_terakhir_bayar=? WHERE id_member=?");
    return $stmt->execute([$nama, $nomor, $alamat, $tgl_mendaftar, $tgl_terakhir_bayar, $id]);
}

function hapusMember($id) {
    $conn = getKoneksi();
    $stmt = $conn->prepare("DELETE FROM member WHERE id_member = ?");
    return $stmt->execute([$id]);
}

function getBuku() {
    $conn = getKoneksi();
    $stmt = $conn->prepare("SELECT * FROM buku WHERE id_buku NOT IN (SELECT id_buku FROM peminjaman)");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function tambahBuku($judul, $penulis, $penerbit, $tahun) {
    $conn = getKoneksi();
    $stmt = $conn->prepare("INSERT INTO buku (judul_buku, penulis, penerbit, tahun_terbit) VALUES (?, ?, ?, ?)");
    return $stmt->execute([$judul, $penulis, $penerbit, $tahun]);
}

function getBukuById($id) {
    $conn = getKoneksi();
    $stmt = $conn->prepare("SELECT * FROM buku WHERE id_buku = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function editBuku($id, $judul, $penulis, $penerbit, $tahun) {
    $conn = getKoneksi();
    $stmt = $conn->prepare("UPDATE buku SET judul_buku=?, penulis=?, penerbit=?, tahun_terbit=? WHERE id_buku=?");
    return $stmt->execute([$judul, $penulis, $penerbit, $tahun, $id]);
}

function hapusBuku($id) {
    $conn = getKoneksi();
    $stmt = $conn->prepare("DELETE FROM buku WHERE id_buku = ?");
    return $stmt->execute([$id]);
}

function getPeminjaman() {
    $conn = getKoneksi();
    $query = "SELECT p.id_peminjaman, p.tgl_pinjam, p.tgl_kembali, m.nama_member, b.judul_buku 
              FROM peminjaman p 
              JOIN member m ON p.id_member = m.id_member 
              JOIN buku b ON p.id_buku = b.id_buku";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function tambahPeminjaman($tgl_pinjam, $tgl_kembali, $id_member, $id_buku) {
    $conn = getKoneksi();
    $stmt = $conn->prepare("INSERT INTO peminjaman (tgl_pinjam, tgl_kembali, id_member, id_buku) VALUES (?, ?, ?, ?)");
    return $stmt->execute([$tgl_pinjam, $tgl_kembali, $id_member, $id_buku]);
}

function getPeminjamanById($id) {
    $conn = getKoneksi();
    $stmt = $conn->prepare("SELECT * FROM peminjaman WHERE id_peminjaman = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function editPeminjaman($id, $tgl_pinjam, $tgl_kembali, $id_member, $id_buku) {
    $conn = getKoneksi();
    $stmt = $conn->prepare("UPDATE peminjaman SET tgl_pinjam=?, tgl_kembali=?, id_member=?, id_buku=? WHERE id_peminjaman=?");
    return $stmt->execute([$tgl_pinjam, $tgl_kembali, $id_member, $id_buku, $id]);
}

function hapusPeminjaman($id) {
    $conn = getKoneksi();
    $stmt = $conn->prepare("DELETE FROM peminjaman WHERE id_peminjaman = ?");
    return $stmt->execute([$id]);
}

function getBukuTersedia($id_buku_saat_ini = null) {
    $conn = getKoneksi();
    if ($id_buku_saat_ini != null) {
        $stmt = $conn->prepare("SELECT * FROM buku WHERE id_buku NOT IN (SELECT id_buku FROM peminjaman) OR id_buku = ?");
        $stmt->execute([$id_buku_saat_ini]);
    } 
    else {
        $stmt = $conn->prepare("SELECT * FROM buku WHERE id_buku NOT IN (SELECT id_buku FROM peminjaman)");
        $stmt->execute();
    }
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>