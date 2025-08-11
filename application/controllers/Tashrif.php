<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tashrif extends CI_Controller {

    public function __construct() {
        parent::__construct();
    }

    public function index() {
        $data['result'] = [];
        $data['kata']   = '';
        $this->load->view('tashrif_form', $data);
    }

    public function hasil() {
        $kata = trim($this->input->post('kata'));

        if (mb_strlen($kata) < 3) {
            $this->session->set_flashdata('error', 'Kata harus terdiri dari 3 huruf.');
            redirect('tashrif');
        }

        $fa  = mb_substr($kata, 0, 1);
        $ain = mb_substr($kata, 1, 1);
        $lam = mb_substr($kata, 2, 1);

        $dhamir_list = [
            "هو", "هما", "هم",
            "هي", "هما", "هنّ",
            "أنتَ", "أنتما", "أنتم",
            "أنتِ", "أنتما", "أنتنّ",
            "أنا", "نحن"
        ];

        $madhi = [
    "{$fa}َ{$ain}َ{$lam}َ",
    "{$fa}َ{$ain}َ{$lam}َا",
    "{$fa}َ{$ain}َ{$lam}ُوا",
    "{$fa}َ{$ain}َ{$lam}َتْ",
    "{$fa}َ{$ain}َ{$lam}َتَا",
    "{$fa}َ{$ain}َ{$lam}ْنَ",
    "{$fa}َ{$ain}َ{$lam}ْتَ",
    "{$fa}َ{$ain}َ{$lam}ْتُمَا",
    "{$fa}َ{$ain}َ{$lam}ْتُمْ",
    "{$fa}َ{$ain}َ{$lam}ْتِ",
    "{$fa}َ{$ain}َ{$lam}ْتُمَا",
    "{$fa}َ{$ain}َ{$lam}ْتُنَّ",
    "{$fa}َ{$ain}َ{$lam}ْتُ",
    "{$fa}َ{$ain}َ{$lam}ْنَا",
];

$mudhari = [
    "يَ{$fa}ْ{$ain}ُ{$lam}ُ",
    "يَ{$fa}ْ{$ain}ُ{$lam}َانِ",
    "يَ{$fa}ْ{$ain}ُ{$lam}ُونَ",
    "تَ{$fa}ْ{$ain}ُ{$lam}ُ",
    "تَ{$fa}ْ{$ain}ُ{$lam}َانِ",
    "يَ{$fa}ْ{$ain}ُ{$lam}ْنَ",
    "تَ{$fa}ْ{$ain}ُ{$lam}ُ",
    "تَ{$fa}ْ{$ain}ُ{$lam}َانِ",
    "تَ{$fa}ْ{$ain}ُ{$lam}ُونَ",
    "تَ{$fa}ْ{$ain}ُ{$lam}ِينَ",
    "تَ{$fa}ْ{$ain}ُ{$lam}َانِ",
    "تَ{$fa}ْ{$ain}ُ{$lam}ْنَ",
    "أَ{$fa}ْ{$ain}ُ{$lam}ُ",
    "نَ{$fa}ْ{$ain}ُ{$lam}ُ",
];

$madhi_majhul = [
    "{$fa}ُ{$ain}ِ{$lam}َ",
    "{$fa}ُ{$ain}ِ{$lam}َا",
    "{$fa}ُ{$ain}ِ{$lam}ُوا",
    "{$fa}ُ{$ain}ِ{$lam}َتْ",
    "{$fa}ُ{$ain}ِ{$lam}َتَا",
    "{$fa}ُ{$ain}ِ{$lam}ْنَ",
    "{$fa}ُ{$ain}ِ{$lam}ْتَ",
    "{$fa}ُ{$ain}ِ{$lam}ْتُمَا",
    "{$fa}ُ{$ain}ِ{$lam}ْتُمْ",
    "{$fa}ُ{$ain}ِ{$lam}ْتِ",
    "{$fa}ُ{$ain}ِ{$lam}ْتُمَا",
    "{$fa}ُ{$ain}ِ{$lam}ْتُنَّ",
    "{$fa}ُ{$ain}ِ{$lam}ْتُ",
    "{$fa}ُ{$ain}ِ{$lam}ْنَا",
];

$mudhari_majhul = [
    "يُ{$fa}ْ{$ain}َ{$lam}ُ",
    "يُ{$fa}ْ{$ain}َ{$lam}َانِ",
    "يُ{$fa}ْ{$ain}َ{$lam}ُونَ",
    "تُ{$fa}ْ{$ain}َ{$lam}ُ",
    "تُ{$fa}ْ{$ain}َ{$lam}َانِ",
    "يُ{$fa}ْ{$ain}َ{$lam}ْنَ",
    "تُ{$fa}ْ{$ain}َ{$lam}ُ",
    "تُ{$fa}ْ{$ain}َ{$lam}َانِ",
    "تُ{$fa}ْ{$ain}َ{$lam}ُونَ",
    "تُ{$fa}ْ{$ain}َ{$lam}ِينَ",
    "تُ{$fa}ْ{$ain}َ{$lam}َانِ",
    "تُ{$fa}ْ{$ain}َ{$lam}ْنَ",
    "أُ{$fa}ْ{$ain}َ{$lam}ُ",
    "نُ{$fa}ْ{$ain}َ{$lam}ُ",
];


       // Bentuk tambahan
       $mudhari_mansub = array_map(function($v) {
            // ubah dhammah terakhir jadi fathah
            $v = preg_replace('/ُ$/u', 'َ', $v);
            // tambahkan أَنْ di depan
            return 'أَنْ ' . $v;
        }, $mudhari);

       $mudhari_majzum = array_map(function($v) {
            // Hilangkan dhammah akhir
            $v = preg_replace('/ُ$/u', '', $v);

            // Cek apakah sudah diakhiri harakat (fathah, kasrah, dhammah, tanwin, sukun)
            if (!preg_match('/[ًٌٍَُِْ]$/u', $v)) {
                $v .= 'ْ'; // tambahkan sukun jika belum ada harakat
            }

            // Tambahkan لَمْ di depan
            return 'لَمْ ' . $v;
        }, $mudhari);
        $mudhari_taukid = array_map(function($v) {
            return preg_replace('/ُ$/u', 'نَّ', $v);
        }, $mudhari);


        $result = [];
        foreach ($dhamir_list as $i => $dhamir) {
            $result[] = [
                'dhamir'                  => $dhamir,
                'فعل ماضى مجهول'         => $madhi_majhul[$i],
                'فعل مضارع المؤكد الثقيل' => $mudhari_taukid[$i],
                'فعل مضارع مجهول'        => $mudhari_majhul[$i],
                'فعل مضارع مجزوم'        => $mudhari_majzum[$i],
                'فعل مضارع منصوب'        => $mudhari_mansub[$i],
                'فعل مضارع'              => $mudhari[$i],
                'فعل ماضى'               => $madhi[$i],
            ];
        }

        $data['result'] = $result;
        $data['kata'] = $kata;
        $this->load->view('tashrif_form', $data);
    }
}
