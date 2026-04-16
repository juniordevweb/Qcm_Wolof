<?php

namespace App\Controllers;

class C_exo11 extends BaseController
{
    private function clean($str)
    {
        return mb_strtolower(trim($str), 'UTF-8');
    }

    public function index()
    {
        return view('exo11');
    }

    public function save()
    {
        $data = $this->getRequestData();
        $all = session()->get('qcm11') ?? [];
        $all[$data['question']] = $data['reponses'] ?? [];
        session()->set('qcm11', $all);

        return $this->response->setJSON(['status' => 'ok']);
    }

    public function finish()
    {
        $userAnswers = session()->get('qcm11') ?? [];

        /*
        | BONNES RÉPONSES – NJÀNG 11 : NASIN-AJU-YÉENEEL
        */

        $bonnesReponses = [

            // TÀGGATU 1 : 3 sous-questions
            1 => [
                'su ma nekkee ief',
                'soo nekkee ief',
                'Su nekkee IEF'
            ],

            // TÀGGATU 2 : 2 sous-questions
            2 => [
                'su ma demee gine',
                'su usmaan nekkee peresidãa'
            ]
        ];

        $coeff = [
            1 => 2,
            2 => 2
        ];

        $score = 0;
        $resultats = [];

        foreach ($bonnesReponses as $q => $bonnes) {
            $user = $userAnswers[$q] ?? [];
            $details = [];

            foreach ($bonnes as $i => $bonne) {
                $repUser = $user[$i] ?? '';
                $ok = $this->clean($repUser) === $this->clean($bonne);

                if ($ok) {
                    $score += $coeff[$q];
                }

                $details[] = [
                    'user' => $repUser,
                    'correct' => $bonne,
                    'ok' => $ok,
                    'points' => $ok ? 1 : 0
                ];
            }

            $resultats[] = [
                'question' => $q,
                'details' => $details
            ];
        }

        return view('exo11_result', [
            'score' => $score,
            'total' => 10,
            'resultats' => $resultats
        ]);
    }

    public function reset()
    {
        session()->remove('qcm11');
        return redirect()->to(base_url('exo11'));
    }
}
