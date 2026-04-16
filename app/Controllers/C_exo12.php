<?php

namespace App\Controllers;

class C_exo12 extends BaseController
{
    private function clean($str)
    {
        return mb_strtolower(trim($str), 'UTF-8');
    }

    public function index()
    {
        return view('exo12');
    }

    public function save()
    {
        $data = $this->getRequestData();
        $all = session()->get('qcm12') ?? [];
        $all[$data['question']] = $data['reponses'] ?? [];
        session()->set('qcm12', $all);
        return $this->response->setJSON(['status' => 'ok']);
    }

    public function finish()
    {
        $userAnswers = session()->get('qcm12') ?? [];

        // BONNES RÉPONSES – NJÀNG 12 (WEESAAN-WONNI)
        $bonnesReponses = [
            1 => [
                'yaa lekkoon kaani gi',
                'dañu julliji woon jumaa',
                'demoon naa foofu',
                'Gaynde la gisoon',
                'nu ngi ubbi woon ekool bi'
            ]
        ];

        $coeff = [
            1 => 2
        ];

        $resultats = [];
        $score = 0;

        foreach ($bonnesReponses as $numQ => $bonnes) {
            $user = $userAnswers[$numQ] ?? [];
            $details = [];

            foreach ($bonnes as $i => $bonne) {
                $repUser = $user[$i] ?? '';
                $ok = $this->clean($repUser) === $this->clean($bonne);

                if ($ok) {
                    $score += $coeff[$numQ];
                }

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

        return view('exo12_result', [
            'resultats' => $resultats,
            'score' => $score,
            'total' => 10
        ]);
    }

    public function reset()
    {
        session()->remove('qcm12');
        return redirect()->to(base_url('exo12'));
    }
}
