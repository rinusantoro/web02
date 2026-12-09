<?php
// ================= KONEKSI DATABASE =================
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_pendaftaran";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$koneksi = new mysqli($host, $user, $pass, $db);
$koneksi->set_charset("utf8mb4");

// ================= PROSES SIMPAN =================
if (isset($_POST['simpan'])) {

    $tgl_input      = $_POST['tgl_input'];
    $kode           = strtoupper(trim($_POST['kode']));
    $nama           = trim($_POST['nama']);
    $jk             = $_POST['jk'];
    $asal_sekolah   = trim($_POST['asal_sekolah']);
    $pekerjaan_ortu = trim($_POST['pekerjaan_ortu']);
    $tempat_lahir   = trim($_POST['tempat_lahir']);
    $tgl_lahir      = $_POST['tgl_lahir'];

    $mat  = (int) $_POST['mat'];
    $bing = (int) $_POST['bing'];
    $umum = (int) $_POST['umum'];

    // Hitung rata-rata
    $rata = ($mat + $bing + $umum) / 3;

    // Menentukan keterangan
    if ($rata >= 70) {
        $keterangan = "Lulus";
    } elseif ($rata >= 60) {
        $keterangan = "Cadangan";
    } else {
        $keterangan = "Tidak Lulus";
    }

    // Menentukan tempat tes berdasarkan kode
    $kode_awal = substr($kode, 0, 1);

    if ($kode_awal == "A") {
        $tempat_tes = "Gedung A";
    } elseif ($kode_awal == "B") {
        $tempat_tes = "Gedung B";
    } elseif ($kode_awal == "V") {
        $tempat_tes = "Viktor";
    } else {
        $tempat_tes = "Tidak Diketahui";
    }

    // Simpan ke tabel calon_siswa (prepared statement)
    $sql = "INSERT INTO calon_siswa
            (tgl_input, kode, nama, jk, asal_sekolah, pekerjaan_ortu, tempat_lahir, tgl_lahir,
             tempat_tes, mat, bing, umum, rata_rata, keterangan)
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)";

    $stmt = $koneksi->prepare($sql);
    $stmt->bind_param(
        "sssssssssiiids",
        $tgl_input, $kode, $nama, $jk, $asal_sekolah, $pekerjaan_ortu,
        $tempat_lahir, $tgl_lahir, $tempat_tes, $mat, $bing, $umum, $rata, $keterangan
    );
    $stmt->execute();
    $stmt->close();

    // Redirect agar data tidak tersimpan ganda saat halaman di-refresh
    header("Location: " . $_SERVER['PHP_SELF'] . "?status=sukses");
    exit;
}

// ================= AMBIL DATA =================
$hasil = $koneksi->query("SELECT * FROM calon_siswa ORDER BY id DESC");

// Rekap data
$rekap = $koneksi->query("
    SELECT
        COUNT(*) AS total,
        SUM(keterangan = 'Lulus') AS lulus,
        SUM(keterangan = 'Cadangan') AS cadangan,
        SUM(keterangan = 'Tidak Lulus') AS tidak_lulus
    FROM calon_siswa
")->fetch_assoc();

$jumlah_pendaftar   = (int) $rekap['total'];
$jumlah_lulus       = (int) $rekap['lulus'];
$jumlah_cadangan    = (int) $rekap['cadangan'];
$jumlah_tidak_lulus = (int) $rekap['tidak_lulus'];

function e($teks) {
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UTS PHP - Pendaftaran Mahasiswa</title>

    <style>
        body{
            font-family: Arial, Helvetica, sans-serif;
            margin: 30px;
            background: #f4f4f4;
        }

        .container{
            width: 1100px;
            max-width: 100%;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
            box-sizing: border-box;
        }

        h2{
            text-align: center;
        }

        table{
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table, th, td{
            border: 1px solid black;
        }

        th, td{
            padding: 10px;
            text-align: center;
        }

        th{
            background: #dde;
        }

        input[type=text],
        input[type=number],
        input[type=date]{
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            margin-bottom: 10px;
            box-sizing: border-box;
        }

        .btn{
            background: blue;
            color: white;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
        }

        .btn:hover{
            background: darkblue;
        }

        .info{
            margin-top: 20px;
            padding: 10px;
            background: #eef;
        }

        .sukses{
            margin-top: 15px;
            padding: 10px;
            background: #dfd;
            border: 1px solid #090;
        }

        .scroll{
            overflow-x: auto;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>FORM PENDAFTARAN MAHASISWA BARU</h2>

    <?php if (isset($_GET['status']) && $_GET['status'] == 'sukses') { ?>
        <div class="sukses">Data berhasil disimpan ke database.</div>
    <?php } ?>

    <form method="POST">

        <label>Tanggal Input</label>
        <input type="date" name="tgl_input" required>

        <label>Kode Pendaftaran</label>
        <input type="text" name="kode" placeholder="Contoh : A2" required>

        <label>Nama Pendaftar</label>
        <input type="text" name="nama" required>

        <label>Jenis Kelamin</label><br>
        <input type="radio" name="jk" value="Laki-Laki" required> Laki-Laki
        <input type="radio" name="jk" value="Perempuan"> Perempuan
        <br><br>

        <label>Asal Sekolah</label>
        <input type="text" name="asal_sekolah" required>

        <label>Pekerjaan Orang Tua</label>
        <input type="text" name="pekerjaan_ortu" required>

        <label>Tempat Lahir</label>
        <input type="text" name="tempat_lahir" required>

        <label>Tanggal Lahir</label>
        <input type="date" name="tgl_lahir" required>

        <label>Matematika</label>
        <input type="number" name="mat" min="0" max="100" required>

        <label>Bahasa Inggris</label>
        <input type="number" name="bing" min="0" max="100" required>

        <label>Umum</label>
        <input type="number" name="umum" min="0" max="100" required>

        <button type="submit" name="simpan" class="btn">SIMPAN</button>

    </form>

    <h3>Data Calon Siswa</h3>

    <div class="scroll">
    <table>
        <tr>
            <th>No</th>
            <th>Tgl Input</th>
            <th>Kode</th>
            <th>Nama</th>
            <th>JK</th>
            <th>Tempat, Tgl Lahir</th>
            <th>Asal Sekolah</th>
            <th>Pekerjaan Ortu</th>
            <th>Tempat Tes</th>
            <th>MAT</th>
            <th>B. Inggris</th>
            <th>Umum</th>
            <th>Rata-rata</th>
            <th>Keterangan</th>
        </tr>

        <?php
        $no = 1;
        if ($hasil->num_rows > 0) {
            while ($row = $hasil->fetch_assoc()) {
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= e($row['tgl_input']) ?></td>
            <td><?= e($row['kode']) ?></td>
            <td><?= e($row['nama']) ?></td>
            <td><?= e($row['jk']) ?></td>
            <td><?= e($row['tempat_lahir']) ?>, <?= e($row['tgl_lahir']) ?></td>
            <td><?= e($row['asal_sekolah']) ?></td>
            <td><?= e($row['pekerjaan_ortu']) ?></td>
            <td><?= e($row['tempat_tes']) ?></td>
            <td><?= e($row['mat']) ?></td>
            <td><?= e($row['bing']) ?></td>
            <td><?= e($row['umum']) ?></td>
            <td><?= number_format($row['rata_rata'], 2) ?></td>
            <td><?= e($row['keterangan']) ?></td>
        </tr>
        <?php
            }
        } else {
        ?>
        <tr>
            <td colspan="14">Belum ada data.</td>
        </tr>
        <?php } ?>
    </table>
    </div>

    <div class="info">
        <h3>Rekap Data:</h3>
        <p>Jumlah Pendaftar : <b><?= $jumlah_pendaftar ?></b></p>
        <p>Jumlah Peserta Lulus : <b><?= $jumlah_lulus ?></b></p>
        <p>Jumlah Cadangan : <b><?= $jumlah_cadangan ?></b></p>
        <p>Jumlah Tidak Lulus : <b><?= $jumlah_tidak_lulus ?></b></p>
    </div>

    <div class="info">
        <h3>Keterangan:</h3>
        <p><b>Kode Tempat Tes:</b></p>
        <ul>
            <li>A = Gedung A</li>
            <li>B = Gedung B</li>
            <li>V = Viktor</li>
        </ul>

        <p><b>Hasil Seleksi:</b></p>
        <ul>
            <li>Rata-rata &ge; 70 = Lulus</li>
            <li>Rata-rata 60 - 69 = Cadangan</li>
            <li>Rata-rata &lt; 60 = Tidak Lulus</li>
        </ul>
    </div>

</div>

</body>
</html>