<?php

namespace App\Controllers;

class Home extends BaseController
{
    /**
     * Menampilkan halaman Dashboard AdminLTE
     */
    public function index(): string
    {
        $data = [
            'title'     => 'Dashboard | CI4_Project_0008',
            'menu'      => 'dashboard',
            'mahasiswa' => [
                'nama'   => 'Machfud Sanjaya Putra',
                'nim'    => '25.240.0008',
                'prodi'  => 'S1 Teknik Informatika',
                'semester' => 'Semester 3',
                'kampus' => 'Institut Widya Pratama (IWIMA) Pekalongan'
            ]
        ];

        return view('dashboard', $data);
    }

    /**
     * Menampilkan halaman Profil Mahasiswa
     */
    public function profil(): string
    {
        $data = [
            'title'     => 'Profil Mahasiswa | CI4_Project_0008',
            'menu'      => 'profil',
            'mahasiswa' => [
                'nama'          => 'Machfud Sanjaya Putra',
                'nim'           => '25.240.0008',
                'ttl'           => 'Batang, 2 April 2007',
                'jk'            => 'Laki-laki',
                'alamat'        => 'Desa Gapuro, Kec. Warungasem, Kab. Batang, Jawa Tengah',
                'prodi'         => 'S1 Teknik Informatika (Semester 3)',
                'kampus'        => 'Institut Widya Pratama (IWIMA) Pekalongan',
                'keahlian'      => [
                    'UI/UX Design',
                    'Frontend Web Development (HTML, CSS, Tailwind CSS, Bootstrap, JavaScript, React)',
                    'PHP (CodeIgniter 4)',
                    'Python',
                    'Java (Android Studio)',
                    'MySQL'
                ]
            ]
        ];

        return view('profil', $data);
    }
}
