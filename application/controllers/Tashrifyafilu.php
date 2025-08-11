<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tashrif extends CI_Controller {

    public function __construct() {
        parent::__construct();
    }

    public function index() {
        $data['result'] = [];
        $data['kata']   = '';
        $data['contoh'] = [];
        $this->load->view('tashrif_form', $data);
    }

    public function hasil() {
        $kata = trim($this->input->post('kata'));

        // Tentukan jenis fi'il
        $jenis = $this->tentukanJenis($kata);

        // Tashrif lengkap
        $result = $this->tashrifkan($kata, $jenis);

        // Contoh ala Almaany
        $contoh = $this->contohAlmaany($kata);

        $data = [
            'result' => $result,
            'kata'   => $kata,
            'contoh' => $contoh
        ];
        $this->load->view('tashrif_form', $data);
    }

    private function tentukanJenis($kata) {
        if (mb_strpos($kata, 'و') !== false || mb_strpos($kata, 'ي') !== false) {
            return 'mu\'tal';
        } elseif (mb_strpos($kata, 'ء') !== false) {
            return 'mahmuuz';
        }
        return 'tsulatsi_sahih';
    }

    private function tashrifkan($kata, $jenis) {
        $fa   = mb_substr($kata, 0, 1);
        $ain  = mb_substr($kata, 1, 1);
        $lam  = mb_substr($kata, 2, 1);

        $fatha = "َ";
        $dhamma = "ُ";
        $kasra = "ِ";
        $sukun = "ْ";

        // Harakat default
        $madhi_harakat   = [$fatha, $fatha, $fatha]; // fathah-fathah-fathah
        $mudhori_harakat = [$sukun, $kasra, $dhamma];     // sukun-kasrah

        // Bentuk dasar
        $madi_stem        = $fa . $madhi_harakat[0] . $ain . $madhi_harakat[1] . $lam . $madhi_harakat[2];
        $madi_majhul_stem = $fa . 'ُ' . $ain . 'ِ' . $lam . 'َ';
        $mudhori_stem     = $fa . $mudhori_harakat[0] . $ain . $mudhori_harakat[1] . $lam;

        // Mapping dhomir
        $domir_map = [
            ['dhomir' => 'هُوَ',    'madi' => '',       'mud_awal' => 'يَ',  'mud_akhir' => 'ُ'],
            ['dhomir' => 'هُمَا (م)', 'madi' => 'ا',    'mud_awal' => 'يَ',  'mud_akhir' => 'انِ'],
            ['dhomir' => 'هُمْ',    'madi' => 'وا',     'mud_awal' => 'يَ',  'mud_akhir' => 'ونَ'],
            ['dhomir' => 'هِيَ',    'madi' => 'تْ',     'mud_awal' => 'تَ',  'mud_akhir' => 'ُ'],
            ['dhomir' => 'هُمَا (ف)', 'madi' => 'تَا',  'mud_awal' => 'تَ',  'mud_akhir' => 'انِ'],
            ['dhomir' => 'هُنَّ',   'madi' => 'نَ',     'mud_awal' => 'يَ',  'mud_akhir' => 'نَ'],
            ['dhomir' => 'أَنْتَ',  'madi' => 'تَ',     'mud_awal' => 'تَ',  'mud_akhir' => 'ُ'],
            ['dhomir' => 'أَنْتُمَا','madi' => 'تُمَا', 'mud_awal' => 'تَ',  'mud_akhir' => 'انِ'],
            ['dhomir' => 'أَنْتُمْ', 'madi' => 'تُم',   'mud_awal' => 'تَ',  'mud_akhir' => 'ونَ'],
            ['dhomir' => 'أَنْتِ',  'madi' => 'تِ',     'mud_awal' => 'تَ',  'mud_akhir' => 'ينَ'],
            ['dhomir' => 'أَنْتُنَّ','madi' => 'تُنَّ', 'mud_awal' => 'تَ',  'mud_akhir' => 'نَ'],
            ['dhomir' => 'أَنَا',   'madi' => 'تُ',     'mud_awal' => 'أَ',  'mud_akhir' => 'ُ'],
            ['dhomir' => 'نَحْنُ',  'madi' => 'نَا',    'mud_awal' => 'نَ',  'mud_akhir' => 'ُ'],
        ];

        $hasil = [];
        foreach ($domir_map as $map) {
            $madi          = $madi_stem . $map['madi'];
            $mudhori       = $map['mud_awal'] . $mudhori_stem . $map['mud_akhir'];
            $mansub        = 'أَنْ ' . $map['mud_awal'] . $mudhori_stem . 'ُ' . $map['mud_akhir'];
            $majzum        = 'لَمْ ' . $map['mud_awal'] . $mudhori_stem . 'ْ' . $map['mud_akhir'];
            $majhul        = 'يُ' . $fa . 'ْ' . $ain . 'َ' . $lam . 'ُ' . $map['mud_akhir'];
            $mansub_majhul = 'أَنْ يُ' . $fa . 'ْ' . $ain . 'َ' . $lam . 'َ' . $map['mud_akhir'];
            $majzum_majhul = 'لَمْ يُ' . $fa . 'ْ' . $ain . 'َ' . $lam . 'ْ' . $map['mud_akhir'];
            $muakkad       = $mudhori . 'نَّ';
            $madi_majhul   = $madi_majhul_stem . $map['madi'];

            $hasil[] = [
                'dhomir'           => $map['dhomir'],
                'madhi'            => $madi,
                'madhi_majhul'     => $madi_majhul,
                'mudhori'          => $mudhori,
                'mansub'           => $mansub,
                'majzum'           => $majzum,
                'majhul'           => $majhul,
                'mansub_majhul'    => $mansub_majhul,
                'majzum_majhul'    => $majzum_majhul,
                'muakkad'          => $muakkad
            ];
        }

        return $hasil;
    }

    private function contohAlmaany($kata) {
        $fa   = mb_substr($kata, 0, 1);
        $ain  = mb_substr($kata, 1, 1);
        $lam  = mb_substr($kata, 2, 1);

        return [
            'الماضي'          => $fa.'َ'.$ain.'َ'.$lam.'َ',       // ضَرَبَ
            'المضارع'         => 'يَ'.$fa.'ْ'.$ain.'ِ'.$lam.'ُ',  // يَضْرِبُ
            'الماضي المجهول'  => $fa.'ُ'.$ain.'ِ'.$lam.'َ',       // ضُرِبَ
            'المضارع المجهول' => 'يُ'.$fa.'ْ'.$ain.'َ'.$lam.'ُ',  // يُضْرَبُ
            'المصدر'          => $fa.'َ'.$ain.'ْ'.$lam.'ًا',      // ضَرْبًا
            'اسم الفاعل'      => $fa.'َا'.$ain.'ِ'.$lam,          // ضَارِب
            'اسم المفعول'     => 'مَ'.$fa.'ْ'.$ain.'ُ'.$lam,      // مَضْرُوب
            'الأمر'           => 'اِ'.$fa.'ْ'.$ain.'ِ'.$lam.'ْ',  // اِضْرِبْ
            'النهي'           => 'لا تَ'.$fa.'ْ'.$ain.'ِ'.$lam.'ْ', // لا تَضْرِبْ
            'المصدر الميمي'   => 'مَ'.$fa.'ْ'.$ain.'َ'.$lam,      // مَضْرَب
            'المصدر الصناعي'  => $fa.'َ'.$ain.'ْ'.$lam.'ِيّ',     // ضَرْبِيّ
            'مصدر المرة'      => $fa.'َ'.$ain.'ْ'.$lam.'ةً',      // ضَرْبَةً
        ];
    }

}
