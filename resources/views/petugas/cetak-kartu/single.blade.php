<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kartu Anggota Perpustakaan - {{ $user->name }}</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- html2canvas untuk unduh PNG resolusi tinggi -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@700;800;900&display=swap');
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f1f5f9;
        }

        /* Ukuran Kartu: 602px x 1024px sesuai proporsi template */
        #kartu-capture {
            width: 602px;
            height: 1024px;
            position: relative;
            background-image: url('{{ asset("images/template-kartu-siswa.jpg") }}');
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 20px 45px -10px rgba(0, 0, 0, 0.25);
        }

        /* Kotak Putih Utama (QR Code Penuh Bersih & Presisi Pas di Dalam Kotak) */
        .box-konten-utama {
            position: absolute;
            top: 348px;
            left: 136px;
            width: 330px;
            height: 284px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            border-radius: 36px;
            overflow: hidden;
            padding: 8px;
            box-sizing: border-box;
        }

        .box-konten-utama img {
            max-width: 250px;
            max-height: 250px;
            width: auto;
            height: auto;
            object-fit: contain;
            display: block;
            margin: auto;
            border-radius: 12px;
        }

        /* Kotak Putih Bawah: Nama Anggota (Center, Ukuran 12pt / Proporsional & Auto Expand ke Bawah jika Nama Panjang) */
        .box-nama-anggota {
            position: absolute;
            top: 686px;
            left: 32px;
            width: 538px;
            min-height: 82px;
            background: #ffffff;
            border: 3.5px solid #0056b3;
            border-radius: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 10px 22px;
            box-sizing: border-box;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
            z-index: 10;
        }

        .box-nama-anggota h3 {
            font-size: 12pt;
            font-weight: 900;
            color: #0f172a;
            letter-spacing: 0.5px;
            line-height: 1.3;
            text-transform: uppercase;
            text-align: center;
            word-break: break-word;
            margin: 0;
            padding: 0;
            width: 100%;
        }

        @media print {
            .no-print { display: none !important; }
            body { background: transparent !important; padding: 0 !important; }
            #kartu-capture {
                box-shadow: none !important;
                margin: 0 auto;
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body class="min-h-screen flex flex-col items-center justify-center p-4 sm:p-6">

    <!-- Top Action Toolbar -->
    <div class="no-print mb-6 flex flex-wrap items-center justify-center gap-3 bg-white p-3.5 rounded-2xl shadow-sm border border-gray-200">
        <a href="{{ route('petugas.cetakKartu') }}" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold rounded-xl transition flex items-center gap-1.5">
            <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
        </a>
        <button id="btn-download-png" onclick="downloadSebagaiPNG()" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl shadow-md transition flex items-center gap-2 transform active:scale-95">
            <i class="fas fa-file-image text-sm"></i> Download Kartu (PNG)
        </button>
        <button onclick="window.print()" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl shadow-md transition flex items-center gap-2 transform active:scale-95">
            <i class="fas fa-print text-sm"></i> Cetak / Print PDF
        </button>
    </div>

    <!-- Area Kartu Anggota (602px x 1024px) -->
    <div id="kartu-wrapper" class="relative">
        <div id="kartu-capture">
            
            <!-- Area Kotak Tengah: QR Code Saja (Besar & Jelas seperti contoh) -->
            <div class="box-konten-utama">
                <img src="{{ $qrCodeBase64 }}" alt="QR Code Anggota">
            </div>

            <!-- Area Kotak Bawah: NAMA ANGGOTA -->
            @php
                // Logika pemendekan nama jika sangat panjang (> 26 karakter)
                $rawName = trim($user->name);
                $displayName = $rawName;
                if (strlen($rawName) > 26) {
                    $words = explode(' ', $rawName);
                    if (count($words) > 2) {
                        // Pertahankan 2 kata pertama, kata berikutnya disingkat inisialnya
                        $shortened = array_slice($words, 0, 2);
                        for ($i = 2; $i < count($words); $i++) {
                            $shortened[] = strtoupper(substr($words[$i], 0, 1)) . '.';
                        }
                        $displayName = implode(' ', $shortened);
                    }
                }
            @endphp
            <div class="box-nama-anggota">
                <h3 id="nama-siswa-display">
                    {!! nl2br(e(strtoupper($displayName))) !!}
                </h3>
            </div>

        </div>
    </div>

    <p class="no-print text-xs text-gray-400 mt-4 text-center">
        💡 <em>Desain disesuaikan bersih: Menampilkan QR Code penuh dan Nama Anggota tanpa pencantuman NISN maupun Kelas.</em>
    </p>

    <!-- Script Download PNG Menggunakan html2canvas -->
    <script>
        function downloadSebagaiPNG() {
            const btn = document.getElementById('btn-download-png');
            const originalText = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses PNG...';
            btn.disabled = true;

            const element = document.getElementById('kartu-capture');

            html2canvas(element, {
                scale: 2, // Resolusi tinggi HD jernih
                useCORS: true,
                allowTaint: true,
                backgroundColor: null
            }).then(canvas => {
                const link = document.createElement('a');
                const cleanName = "{{ str_replace([' ', '/', '\\'], '_', strtoupper($user->name)) }}";
                link.download = `Kartu_Anggota_${cleanName}.png`;
                link.href = canvas.toDataURL('image/png', 1.0);
                link.click();

                btn.innerHTML = originalText;
                btn.disabled = false;
            }).catch(err => {
                alert('Terjadi kesalahan saat mengunduh PNG: ' + err.message);
                btn.innerHTML = originalText;
                btn.disabled = false;
            });
        }
    </script>

</body>
</html>
