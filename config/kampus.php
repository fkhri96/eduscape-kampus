<?php

// Data kampus yang tampil di beranda dan halaman login.
// Sumber: https://uby.ac.id (dibaca 26 Desember 2026). Visi dan misi ditulis ringkas.
return [
    'nama' => 'Universitas Boyolali',
    'situs' => 'https://uby.ac.id',

    'telepon' => '0856-1035-550',
    'whatsapp' => 'https://wa.me/628561035550',
    'email' => 'rektor@uby.ac.id',
    'alamat' => 'Jl. Pandanaran No. 405, Dusun 1, Winong, Kec. Boyolali, Kabupaten Boyolali, Jawa Tengah 57315',
    'alamat_singkat' => 'Jl. Pandanaran No. 405, Boyolali',
    'peta' => 'https://www.google.com/maps/search/?api=1&query=Universitas+Boyolali',

    'medsos' => [
        ['nama' => 'Instagram', 'ikon' => 'bi-instagram', 'url' => 'https://www.instagram.com/universitas.boyolali'],
        ['nama' => 'Facebook', 'ikon' => 'bi-facebook', 'url' => 'https://www.facebook.com/universitasboyolali'],
        ['nama' => 'YouTube', 'ikon' => 'bi-youtube', 'url' => 'https://www.youtube.com/@UBYTVOfficial'],
        ['nama' => 'TikTok', 'ikon' => 'bi-tiktok', 'url' => 'https://www.tiktok.com/@universitas.boyolali'],
    ],

    'profil' => 'Kampus di jalur utama Solo-Semarang yang menyelenggarakan pendidikan, penelitian, dan pengabdian kepada masyarakat.',
    'fakta' => [
        'Berdiri' => '11 Februari 2008',
        'Akreditasi BAN-PT' => 'Baik Sekali',
        'Rektor' => 'Dr. Nanik Sutarni, S.H., M.H.',
        'Penyelenggara' => 'Yayasan Bhinneka Karya Boyolali',
    ],

    'visi' => 'Pada 2037 menjadi kampus unggulan yang menumbuhkan jiwa wirausaha, berakar pada kearifan lokal, dan sanggup bersaing di dunia.',
    'misi' => [
        'Mengajarkan ilmu, teknologi, dan seni dengan semangat kewirausahaan.',
        'Meneliti dan mengabdi kepada masyarakat dengan bertumpu pada kearifan lokal.',
        'Menggerakkan praktik usaha, dari skala mikro sampai industri.',
    ],
    'halaman_visi' => 'https://uby.ac.id/visi-misi-dan-tujuan/',

    // Pemilik foto di public/images, tampil di beranda dan login. Kosongkan kalau tidak perlu.
    'kredit_foto' => 'Universitas Boyolali (uby.ac.id)',
];
