<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return "hai everyone welcome! nama saya Nafasya, Kelas 11 pplg";
})->name('home');

Route::get('/profil', function () {
    return "Nama: Nafasya <br> Sekolah:smk generasi madani <br> Tempat PKL: mechatron robotic school";
})->name('profil');

Route::get('/tentang-pkl', function () {
    return "Kegiatan PKL saya belajar tentang robotik, belajar tentang pemrograman robot, merakit robot seperti spm nxt brick dan arduino, dn belajar tentang desain mekanik robot yang dapat bergerak dan melakukan tugas lainnya.";
})->name('tentang-pkl');

Route::get('/hitung/{a}/{b}', function ($a, $b) {
    return "Penjumlahan: " . ($a + $b) . "<br>" .
           "Pengurangan: " . ($a - $b) . "<br>" .
           "Perkalian: " . ($a * $b);
})->name('hitung')->whereNumber('a')->whereNumber('b');

Route::get('/salam/{nama?}', function ($nama = 'Tamu') {
    return "Halo, $nama";
})->name('salam');

Route::fallback(function () {
    return "404 - Halaman Tidak Ditemukan!";
});