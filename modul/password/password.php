<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (isset($_SESSION['username']) && $_SESSION['username'] != "" && isset($_SESSION['password']) && $_SESSION['password'] != "") {
    $act = isset($_GET['act']) ? $_GET['act'] : '';
    switch ($act) {
        default:
            echo "<h2 class='text text-primary'>Ubah Password</h2><hr>
            <form method='post' action='?module=password&act=updatepassword'>
                <table class='table table-bordered'>
                    <tr><td width=220>Masukkan password lama</td><td><input class='form-control' autocomplete='off' placeholder='Ketik password lama...' type='password' name='oldPass' required /></td></tr>
                    <tr><td>Masukkan password baru</td><td><input class='form-control' autocomplete='off' placeholder='Ketik password baru...' type='password' name='newPass1' required /></td></tr>
                    <tr><td>Masukkan kembali password baru</td><td><input class='form-control' autocomplete='off' placeholder='Ulangi password baru...' type='password' name='newPass2' required /></td></tr>
                    <tr><td></td><td>
                        <input class='btn btn-success' type='submit' name='submit' title='Simpan' value='Simpan' />
                    </td></tr>
                </table>
            </form>";
            break;

        case "updatepassword":
            $user = mysqli_real_escape_string($conn, (string) $_SESSION['username']);
            $passwordlama = isset($_POST['oldPass']) ? (string) $_POST['oldPass'] : '';
            $passwordbaru1 = isset($_POST['newPass1']) ? (string) $_POST['newPass1'] : '';
            $passwordbaru2 = isset($_POST['newPass2']) ? (string) $_POST['newPass2'] : '';

            $query = "SELECT * FROM admin WHERE username = '$user' LIMIT 1";
            $hasil = mysqli_query($conn, $query);
            $data = $hasil ? mysqli_fetch_assoc($hasil) : null;

            if ($data && $data['password'] == md5($passwordlama)) {
                if ($passwordbaru1 !== '' && $passwordbaru1 === $passwordbaru2) {
                    $passwordbaruenkrip = md5($passwordbaru1);
                    $update = mysqli_query($conn, "UPDATE admin SET password = '$passwordbaruenkrip' WHERE username = '$user'");
                    if ($update) {
                        $_SESSION['password'] = $passwordbaruenkrip;
                        echo "<div class='alert alert-success'><h4><i class='icon fa fa-check'></i> Berhasil!</h4>Password berhasil diubah.</div>";
                    } else {
                        echo "<div class='alert alert-danger'><h4><i class='icon fa fa-ban'></i> Gagal!</h4>Gagal memperbarui password di database.</div>";
                    }
                } else {
                    echo "<div class='alert alert-danger'><h4><i class='icon fa fa-ban'></i> Gagal!</h4>Password baru Anda tidak sama atau masih kosong.</div>";
                }
            } else {
                echo "<div class='alert alert-danger'><h4><i class='icon fa fa-ban'></i> Gagal!</h4>Password lama Anda salah.</div>";
            }
            echo "<a href='?module=password' class='btn bg-olive'><i class='fa fa-arrow-left'></i> Kembali</a>";
            break;
    }
} else {
    echo "<h2>Akses Ditolak</h2>
    <br>
    <strong>Anda harus login untuk dapat mengakses menu ini!</strong><br><br>
    <input class='btn bg-olive' type='button' value='Kembali ke Beranda' onclick=\"location.href='./'\"><br><br>";
}
?>
