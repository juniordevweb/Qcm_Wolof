<?php

namespace App\Controllers;

class C_exo1 extends BaseController
{
    // normalise les réponses pour comparer
   private function clean($str)
{
    if ($str === null) return '';
    
    // Unicode Normalization Form C (compose les caractères accentués)
    if (class_exists('Normalizer')) {
        $str = \Normalizer::normalize($str, \Normalizer::FORM_C);
    }
    
    // supprimer les espaces invisibles et trim
    $str = preg_replace('/\p{Z}+/u', ' ', $str); // tous types d'espaces Unicode
    $str = trim($str);
    
    // minuscules
    $str = mb_strtolower($str, 'UTF-8');
    
    return $str;
}


    public function index()
    {
        return view('exo1');
    }

    // sauvegarde AJAX
    public function save()
    {
        $data = $this->getRequestData();
        $all = session()->get('qcm1') ?? [];
        $all[$data['question']] = $data['reponses'];
        session()->set('qcm1', $all);
        return $this->response->setJSON(['status' => 'ok']);
    }

    // correction finale
    public function finish()
    {
        $userAnswers = session()->get('qcm1') ?? [];

        // BONNES RÉPONSES alignées avec la vue
       $bonnesReponses = [
    1 => [
        'maa jàng',
        'yaa jàng',
        'moo jàng',
        'noo jàng',
        'yeen a jàng',
        'ñoo jàng'
    ],
    2 => [
        'maa',
        'yaa',
        'noo',
        'ñoo'
    ],
];


        $coeff = [1 => 1, 2 => 1];

        $resultats = [];
        $score = 0;

        foreach ($bonnesReponses as $numQ => $bonnes) {
            $user = $userAnswers[$numQ] ?? [];
            $details = [];
            foreach ($bonnes as $i => $bonne) {
                $repUser = $user[$i] ?? '';
                $ok = $this->clean($repUser) === $this->clean($bonne);
                if ($ok) $score += $coeff[$numQ];
                $details[] = [
                    'user' => $repUser,
                    'correct' => $bonne,
                    'ok' => $ok,
                    'points' => $ok ? $coeff[$numQ] : 0
                ];
            }
            $resultats[] = [
                'question' => $numQ,
                'coef' => $coeff[$numQ],
                'details' => $details
            ];
        }

        return view('exo1_result', [
            'resultats' => $resultats,
            'score' => $score,
            'total' => 10
        ]);
    }

    public function reset()
    {
        session()->remove('qcm1');
        return redirect()->to(base_url('C_exo1'));
    }
}
