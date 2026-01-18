<?php
// proses.php

// Ambil input dari user
$user_input = strtolower(trim($_GET['input']));

// Daftar aturan (rule-based forward chaining sederhana)

$rules = [
   [
 'keywords' => ['pendaftaran', 'daftar', 'ppdb'],
 'response' => '
    Formulir Pendaftaran Siswa Baru 2025/2026<br>
    Silakan klik link berikut untuk mengisi:<br>
    <a href="https://docs.google.com/forms/d/e/1FAIpQLScwOidx2Cz6So6lFy1MqV8ggF-XY31K9jtVmWD15HSGv8YLnQ/viewform" target="_blank">
        👉 Klik di sini untuk membuka formulir
    </a>'
],

    ['keywords' => ['piket', 'guru piket', 'jadwal piket'],
 'response' =>
"📌 <b>Jadwal Guru Piket SMK Islam Ulul Albab</b><br><br>

📅 <b>Senin</b><br>
• Zaqi Rosadi, S.Pd<br>
• Indah Mauludiyah, S.E.<br><br>

📅 <b>Selasa</b><br>
• Angger Prabowo Akbar, S.Pd<br>
• Lefi Irdhiyanti, S.Pd.<br><br>

📅 <b>Rabu</b><br>
• M. MAulana Rohmanul Latif<br>
• Ekasari Wahyu AS., SS.<br><br>

📅 <b>Kamis</b><br>
• Mohamad Makhrus, S.Pd<br>
• Nurul Latifa, S.E.<br><br>

📅 <b>Jum'at</b><br>
• Wisnu Efendi, S.Pd.<br>
• Dyah Peni Kususmaning Hati, S.Sn."
],

     
 ['keywords' => ['administrasi', 'pembayaran'],
 'response' =>
"📌 <b>Informasi Administrasi & Pembayaran</b><br><br>

<b>SPP:</b><br>
• Rp 85.000 / bulan<br><br>

<b>Daftar Ulang:</b><br>
• Rp 420.000 (kelas XI & XII)<br>
• Rp 520.000 (kelas X)<br><br>

<b>Seragam:</b><br>
• Rp 1.190.000 (putri)<br>
• Rp 1.160.000 (putra)"
],


    [
    'keywords' => ['jurusan'],
    'response' =>
        "📘 <b>Jurusan di SMK Islam Ulul Albab</b><br><br>" .
        "Berikut daftar jurusan yang tersedia:<br><br>" .
        "• <b>TKJ</b> – Teknik Komputer dan Jaringan<br>" .
        "&nbsp;&nbsp;Mempelajari komputer, jaringan internet, server, router, dan keamanan jaringan.<br><br>" .
        "• <b>DKV</b> – Desain Komunikasi Visual<br>" .
        "&nbsp;&nbsp;Belajar desain grafis, editing video, animasi, ilustrasi digital, dan branding.<br><br>" .
        "• <b>Perbankan</b><br>" .
        "&nbsp;&nbsp;Belajar administrasi keuangan, transaksi bank, layanan teller, dan akuntansi dasar.<br><br>" .
        "• <b>Service Smartphone (HP)</b><br>" .
        "&nbsp;&nbsp;Fokus pada perbaikan hardware & software HP, flashing, dan analisa kerusakan."
     ],

     [
    'keywords' => ['jadwal', 'jadwal pelajaran', 'jadwal mapel', 'mata pelajaran'],
    'response' =>
        "📚 <b>Jadwal Mata Pelajaran SMK Islam Ulul Albab 2025</b><br><br>" .
        "Silakan klik link berikut untuk melihat atau mengunduh jadwal:<br><br>" .
        "👉 <a href='https://docs.google.com/spreadsheets/d/1kcobdrz5A64zsEEnvMMstQie6bij_TZF/edit?usp=drive_link&ouid=113633375087265703789&rtpof=true&sd=true' target='_blank'>
            Download / Lihat Jadwal Mata Pelajaran 2025
        </a><br><br>" .
        "Jika ingin dibuat versi PDF atau jadwal per kelas, tinggal beri tahu saya!"
    ],

    ['keywords' => ['biaya', 'uang sekolah'], 'response' => "Biaya sekolah: Uang pangkal Rp 2.500.000, SPP Rp 300.000 per bulan."],

    ['keywords' => ['kontak', 'hubungi'], 'response' => "Hubungi kami di WhatsApp 083133148911 atau email smk@ululalbab.sch.id"],

    ['keywords' => ['alamat', 'lokasi'], 'response' => "Lokasi: Jl. Sungai Berantas, Kelutan Ngronggot Nganjuk, Jawa Timur."],

    ['keywords' => ['profil'], 'response' => "SMK Islam Ulul Albab adalah sekolah kejuruan berbasis Islami dan teknologi."],

    ['keywords' => ['visi'], 'response' => "Visi: Menjadi SMK Islam unggulan yang berdaya saing global."],

    ['keywords' => ['misi'], 'response' => "Misi: Menghasilkan lulusan profesional, berkarakter, dan islami."],

    ['keywords' => ['fasilitas'], 'response' => "Fasilitas: Lab Komputer, Masjid, Perpustakaan, Lapangan Olahraga, Ruang Multimedia."],

    ['keywords' => ['ekstrakurikuler', 'eskul'], 'response' => "Ekstrakurikuler: Pramuka, Paskibra, Tahfidz, Futsal, Basket, Multimedia Club."],

    ['keywords' => ['guru'], 'response' => "Guru-guru kami bersertifikat profesional dan berpengalaman di bidangnya."],

    ['keywords' => ['akreditasi'], 'response' => "Akreditasi: A (Unggul) dari BAN-SM."],

    ['keywords' => ['beasiswa'], 'response' => "Ada beasiswa prestasi, tahfidz, dan bantuan siswa kurang mampu."],

    ['keywords' => ['asrama'], 'response' => "Tersedia asrama untuk program boarding school."],

    ['keywords' => ['kegiatan'], 'response' => "Kegiatan: OSIS, Lomba IT, LKS, MTQ, Kegiatan Ramadhan, Tahfidz Camp."],

    ['keywords' => ['praktek kerja industri', 'prakerin'], 'response' => "Prakerin: minimal 3 bulan di kelas XI, di perusahaan mitra."],

    ['keywords' => ['magang'], 'response' => "Magang dilakukan di industri sesuai jurusan masing-masing."],

    ['keywords' => ['syarat pendaftaran'], 'response' => "Syarat: Fotokopi raport, KK, Akta Lahir, Ijazah SMP, Pas Foto 3x4."],

    ['keywords' => ['jam masuk'], 'response' => "Jam masuk: 07.00 - 15.00 WIB, Senin sampai Jumat."],

    ['keywords' => ['hari libur'], 'response' => "Libur mengikuti kalender pendidikan nasional."],

    ['keywords' => ['kelas industri'], 'response' => "Kami punya kelas industri kerja sama Telkom, Kominfo, dan BUMN."],

    ['keywords' => ['wali kelas'], 'response' => "Setiap kelas didampingi wali kelas profesional."],

    ['keywords' => ['bkk'], 'response' => "Ada Bursa Kerja Khusus (BKK) untuk penyaluran kerja alumni."],

    ['keywords' => ['kerjasama'], 'response' => "Mitra kami: Telkom, Kominfo, Astra, BCA, Shopee, Indosat."],

    ['keywords' => ['prestasi'], 'response' => "Banyak prestasi LKS, MTQ, FLS2N, dan OSN tingkat kabupaten & provinsi."],

    ['keywords' => ['lulusan'], 'response' => "Lulusan kami terserap di dunia kerja dan banyak melanjutkan kuliah."],

    ['keywords' => ['sertifikat'], 'response' => "Lulusan mendapat sertifikat kompetensi dari BNSP dan LSP."],

    ['keywords' => ['pkl'], 'response' => "PKL dilaksanakan Kelas 12 bulan di semester 1."],

    ['keywords' => ['raport'], 'response' => "Orang tua bisa memantau nilai dan kehadiran melalui aplikasi sekolah."],

    ['keywords' => ['kegiatan jumat'], 'response' => "Hari Jumat ada: Senam, Kultum, Pengajian, dan Kebersihan Lingkungan."],

    ['keywords' => ['tartil'], 'response' => "Tartil Al-Quran Setiap hari pukul 07:00 - 07:30."],

    ['keywords' => ['bahasa inggris'], 'response' => "Ada penguatan Bahasa Inggris dan TOEIC."],

    ['keywords' => ['bahasa arab'], 'response' => "Ada penguatan Bahasa Arab dasar."],

    ['keywords' => ['psikotes'], 'response' => "Tes psikologi dilakukan saat seleksi penerimaan siswa baru."],

    ['keywords' => ['bimbingan belajar'], 'response' => "Bimbingan belajar gratis untuk persiapan ujian nasional."],

    ['keywords' => ['sertifikasi tambahan'], 'response' => "Ada sertifikasi Cisco, Mikrotik, TOEIC, BNSP, Kominfo."],

    ['keywords' => ['program unggulan'], 'response' => "Program unggulan: Tahfidz IT, Kelas Industri, Boarding School."],

    ['keywords' => ['simulasi ujian'], 'response' => "Ada simulasi ujian CBT setiap semester."],

    ['keywords' => ['lms'], 'response' => "Kami menggunakan Learning Management System berbasis digital."],

    ['keywords' => ['wifi'], 'response' => "Seluruh area sekolah memiliki wifi stabil berkecepatan tinggi."],

    ['keywords' => ['listrik'], 'response' => "Laboratorium komputer didukung dengan UPS dan genset."],

    ['keywords' => ['bursa kerja'], 'response' => "Bursa Kerja Khusus membantu alumni memperoleh pekerjaan."],

    ['keywords' => ['psikologi'], 'response' => "Ada layanan konseling psikologi dan pengembangan karakter siswa."],

    ['keywords' => ['orang tua'], 'response' => "Orang tua bisa memantau raport & absensi melalui aplikasi."],

    ['keywords' => ['pengembangan diri'], 'response' => "Ada pengembangan diri: Public Speaking, Leadership, Entrepreneur."],

    ['keywords' => ['server sekolah'], 'response' => "Ada server lokal untuk praktek TKJ dan RPL."],

    ['keywords' => ['ebook'], 'response' => "Materi pelajaran digital berbasis ebook dan LMS."],

    ['keywords' => ['uang seragam'], 'response' => "Uang seragam Rp 750.000 dibayar sekali saat daftar ulang."],

    ['keywords' => ['uang buku'], 'response' => "Uang buku Rp 500.000 per tahun."],

    ['keywords' => ['uang gedung'], 'response' => "Uang gedung Rp 2.500.000 dibayar di awal masuk."],

    ['keywords' => ['uang spp'], 'response' => "SPP bulanan Rp 300.000."],

    ['keywords' => ['spp'], 'response' => "SPP bulanan Rp 300.000."],

    ['keywords' => ['web sekolah'], 'response' => "Website resmi: https://smkululalbab.sch.id"],
    
    ['keywords' => ['Sosial Media'], 'response' => "Youtube,Facebook dan TikTok"],

    ['keywords' => ['facebook'], 'response' => "Facebook: fb.com/smkululalbab"],

    ['keywords' => ['instagram'], 'response' => "Instagram: @smkululalbab_official"],

    ['keywords' => ['youtube'], 'response' => "YouTube: SMK Islam Ulul Albab Channel."],

    ['keywords' => ['lulusan kerja'], 'response' => "80% lulusan sudah terserap di dunia kerja sebelum 6 bulan."],

    ['keywords' => ['alumni'], 'response' => "Alumni banyak yang kerja di Telkom, Shopee, Astra, Bank, dll."],

    ['keywords' => ['kuliah'], 'response' => "Banyak alumni melanjutkan ke UGM, UNDIP, UNS, UIN, Politeknik."],

    ['keywords' => ['mtq'], 'response' => "Prestasi MTQ tingkat kabupaten dan provinsi setiap tahun."],

    ['keywords' => ['lks'], 'response' => "Sering juara LKS tingkat kabupaten hingga nasional."],

    ['keywords' => ['osn'], 'response' => "Pernah mengikuti OSN tingkat provinsi."],

    ['keywords' => ['fls2n'], 'response' => "Sering ikut FLS2N seni tari, musik dan teater."],

    ['keywords' => ['lomba debat'], 'response' => "Juara lomba debat Bahasa Inggris tingkat kota."],

    ['keywords' => ['tarawih'], 'response' => "Ada sholat tarawih berjamaah di bulan Ramadhan."],

    ['keywords' => ['pesantren ramadhan'], 'response' => "Pesantren kilat Ramadhan tiap tahun."],

    ['keywords' => ['penerimaan'], 'response' => "Penerimaan siswa baru dibuka tiap Januari."],

    ['keywords' => ['rapat orang tua'], 'response' => "Rapat orang tua diadakan minimal 2 kali setahun."],

    ['keywords' => ['musyawarah'], 'response' => "Musyawarah guru diadakan rutin untuk evaluasi pembelajaran."],

    ['keywords' => ['osis'], 'response' => "OSIS aktif mengelola berbagai kegiatan sekolah."],

    ['keywords' => ['senam pagi'], 'response' => "Setiap Jumat ada senam pagi bersama seluruh siswa."],

    ['keywords' => ['berkuda'], 'response' => "Ada ekstra kurikuler berkuda untuk siswa boarding."],

    ['keywords' => ['memanah'], 'response' => "Ada ekstra memanah sesuai sunnah Rasulullah."],

    ['keywords' => ['tahfidz camp'], 'response' => "Ada tahfidz camp setiap libur semester."],

    ['keywords' => ['kaligrafi'], 'response' => "Ada ekstra seni kaligrafi Islam."],

    ['keywords' => ['program full day'], 'response' => "Sistem full day school Senin - Jumat jam 07.00-15.00."],

    ['keywords' => ['kajian'], 'response' => "Ada kajian rutin untuk guru, siswa dan wali murid."],

    ['keywords' => ['pesantren kilat'], 'response' => "Pesantren kilat saat Ramadhan setiap tahun."],

    ['keywords' => ['uang pangkal'], 'response' => "Uang pangkal Rp 2.500.000 dibayar sekali saat awal masuk."],

    ['keywords' => ['informasi'], 'response' => "Informasi lengkap kunjungi web kami: https://smkululalbab.sch.id"],

    ['keywords' => ['buka jam berapa'], 'response' => "Sekolah buka Senin - Jumat jam 07.00-15.00."],

    ['keywords' => ['jumlah siswa'], 'response' => "Jumlah siswa saat ini sekitar 600 siswa."],

    ['keywords' => ['jumlah guru'], 'response' => "Guru tetap sekitar 35 orang."],

    ['keywords' => ['sarapan'], 'response' => "Disediakan sarapan pagi khusus siswa boarding."],

    ['keywords' => ['kls'], 'response' => "kelas berapa ?."],

    ['keywords' => ['kls x tkj'], 'response' => "adalah jurusan Teknik Komputer dan Jaringan"],

     ['keywords' => ['kls 10 tkj'], 'response' => "adalah jurusan Teknik Komputer dan Jaringan"],

     ['keywords' => ['halo'], 'response' => "Hai"],

     ['keywords' => ['Hallo'], 'response' => "Ada yang bisa saya bantu ?"],

    ['keywords' => ['kantin'], 'response' => "Kantin sekolah menyediakan makanan sehat & halal."],

    ['keywords' => ['TKJ'], 'response' => "Teknik Komputer dan Jaringan Mempelajari komputer, jaringan internet, server, router, administrasi jaringan, perakitan, serta keamanan jaringan. 
    Cocok untuk kamu yang suka teknologi & ingin bekerja di bidang IT atau teknisi jaringan."],

    ['keywords' => ['tkj'], 'response' => "Teknik Komputer dan Jaringan Mempelajari komputer, jaringan internet, server, router, administrasi jaringan, perakitan, serta keamanan jaringan. 
    Cocok untuk kamu yang suka teknologi & ingin bekerja di bidang IT atau teknisi jaringan."],

     ['keywords' => ['DKV'], 'response' => "Desain komunikasi Visual, Belajar desain grafis, editing video, animasi, ilustrasi digital, logo, poster, dan branding. 
    Cocok bagi siswa yang kreatif dan ingin bekerja di industri kreatif, periklanan, atau desainer digital."],

    ['keywords' => ['dkv'], 'response' => "Desain komunikasi Visual, Belajar desain grafis, editing video, animasi, ilustrasi digital, logo, poster, dan branding. 
    Cocok bagi siswa yang kreatif dan ingin bekerja di industri kreatif, periklanan, atau desainer digital."],

     ['keywords' => ['Perbankan'], 'response' => "Mempelajari dunia perbankan, akuntansi, layanan teller, administrasi keuangan, transaksi bank, dan pengelolaan keuangan. 
    Cocok untuk kamu yang ingin bekerja di bank, kantor pemerintahan, atau bagian keuangan perusahaan."],

    ['keywords' => ['perbankan'], 'response' => "Mempelajari dunia perbankan, akuntansi, layanan teller, administrasi keuangan, transaksi bank, dan pengelolaan keuangan. 
    Cocok untuk kamu yang ingin bekerja di bank, kantor pemerintahan, atau bagian keuangan perusahaan."],
    
    ['keywords' => ['service HP'], 'response' => "Fokus pada perbaikan perangkat smartphone, bongkar–pasang HP, software & hardware, flashing firmware, hingga analisa kerusakan. 
Cocok untuk kamu yang ingin membuka usaha service HP atau menjadi teknisi profesional."],

];


$response = 
"⚠️ Mohon Maaf, Periksa lagi yang anda pertanyakan,Silahkan Menghubungi pihak Sekolahan.<br>
Contact Person : 083133148911.<br><br>";

foreach ($rules as $rule) {
    foreach ($rule['keywords'] as $keyword) {
        if (strpos($user_input, $keyword) !== false) {
            $response = $rule['response'];
            break 2;
        }
    }
}

echo $response;
?>
