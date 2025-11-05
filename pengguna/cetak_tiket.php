<?php 
require '../vendor/autoload.php';
include '../connection.php';
session_start();

use Dompdf\Dompdf;
use Dompdf\Options;

// pastikan user login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// pastikan ada id pemesanan
if (!isset($_GET['id'])) {
    die("ID tiket tidak ditemukan.");
}

$user_id = $_SESSION['user_id'];
$pemesanan_id = $_GET['id'];

// ambil data tiket
$sql = "SELECT p.id, k.name_konser, k.langgal, k.lokasi, k.langa, p.jumlah_tiket, p.total_harga, p.created_at,
               u.nama_lengkap, u.username
        FROM pemesanan p
        JOIN konser k ON p.konser_id = k.id
        JOIN users u ON p.user_id = u.id
        WHERE p.id = ? AND p.user_id = ? AND p.status = 'paid'";

$stmt = $mysqli->prepare($sql);
$stmt->bind_param("ii", $pemesanan_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die('Data tiket tidak ditemukan atau belum dibayar.');
}

$data = $result->fetch_assoc();

// konfigurasi Dompdf
$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', true);
$dompdf = new Dompdf($options);

// isi HTML tiket
$html = "
<!DOCTYPE html>
<html lang='id'>
<head>
    <meta charset='UTF-8'>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background: #fff;
            color: #333;
            padding: 20px;
            margin: 0;
        }
        .ticket {
            border: 3px solid #2196f3;
            border-radius: 15px;
            padding: 30px;
            margin: 0 auto;
            width: 100%;
            max-width: 500px;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            position: relative;
            overflow: hidden;
        }
        .ticket:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #2196f3, #21cbf3, #2196f3);
        }
        .logo {
            text-align: center;
            font-weight: bold;
            font-size: 24px;
            color: #2196f3;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 25px;
            font-size: 28px;
            border-bottom: 2px solid #2196f3;
            padding-bottom: 10px;
        }
        .ticket-info {
            background: rgba(255,255,255,0.8);
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .ticket p {
            margin: 12px 0;
            font-size: 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .highlight {
            font-weight: bold;
            color: #2196f3;
            min-width: 160px;
        }
        .value {
            color: #333;
            text-align: right;
            flex: 1;
        }
        hr {
            border: none;
            border-top: 2px dashed #2196f3;
            margin: 20px 0;
        }
        .barcode {
            text-align: center;
            margin: 20px 0;
            font-family: 'Courier New', monospace;
            font-size: 18px;
            letter-spacing: 8px;
            background: #000;
            color: #fff;
            padding: 10px;
            border-radius: 5px;
        }
        .footer {
            text-align: center;
            font-size: 14px;
            color: #666;
            margin-top: 25px;
            line-height: 1.5;
        }
        .warning {
            color: #e74c3c;
            font-weight: bold;
            font-size: 12px;
            margin-top: 10px;
        }
        .ticket-id {
            background: #2196f3;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
            display: inline-block;
            margin-bottom: 15px;
        }
        .user-info {
            background: #e3f2fd;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class='ticket'>
        <div class='logo'>🎵 TiketKonser.com</div>
        <div style='text-align: center;'>
            <span class='ticket-id'>ID: TKT" . str_pad($data['id'], 6, '0', STR_PAD_LEFT) . "</span>
        </div>
        <h2>TIKET KONSER 🎫</h2>
        
        <div class='user-info'>
            <p><span class='highlight'>Nama:</span> <span class='value'>{$data['nama_lengkap']}</span></p>
            <p><span class='highlight'>Username:</span> <span class='value'>{$data['username']}</span></p>
        </div>
        
        <div class='ticket-info'>
            <p><span class='highlight'>Nama Konser:</span> <span class='value'>{$data['name_konser']}</span></p>
            <p><span class='highlight'>Tanggal Konser:</span> <span class='value'>" . date('d M Y', strtotime($data['langgal'])) . "</span></p>
            <p><span class='highlight'>Lokasi:</span> <span class='value'>{$data['lokasi']}</span></p>
            <p><span class='highlight'>Jumlah Tiket:</span> <span class='value'>{$data['jumlah_tiket']} tiket</span></p>
            <p><span class='highlight'>Harga per Tiket:</span> <span class='value'>Rp " . number_format($data['langa'], 0, ',', '.') . "</span></p>
            <p><span class='highlight'>Total Harga:</span> <span class='value'>Rp " . number_format($data['total_harga'], 0, ',', '.') . "</span></p>
            <p><span class='highlight'>Tanggal Pemesanan:</span> <span class='value'>" . date('d M Y H:i', strtotime($data['created_at'])) . "</span></p>
        </div>

        <div class='barcode'>
            TKT" . str_pad($data['id'], 6, '0', STR_PAD_LEFT) . strtoupper(substr(md5($data['id']), 0, 8)) . "
        </div>

        <hr>
        
        <div class='footer'>
            <p><strong>Terima kasih telah membeli tiket di TiketKonser.com</strong></p>
            <p>• Tiket ini harus ditunjukkan saat masuk venue •</p>
            <p>• Dilarang memperbanyak atau memalsukan tiket •</p>
            <p class='warning'>⚠️ Jaga kerahasiaan kode tiket Anda!</p>
        </div>
    </div>
</body>
</html>
";

$dompdf->loadHtml($html);
$dompdf->setPaper('A5', 'portrait');
$dompdf->render();

// Output PDF
$dompdf->stream("Tiket_{$data['name_konser']}_" . date('Ymd') . ".pdf", [
    "Attachment" => false
]);

exit;
?>