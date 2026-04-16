<?php

namespace App\Controllers;

class C_exo15 extends BaseController
{
    private function clean($str)
    {
        return mb_strtolower(trim($str), 'UTF-8');
    }

    public function index()
    {
        return view('exo15');
    }

    public function save()
    {
        $data = $this->getRequestData();
        $all = session()->get('qcm15') ?? [];
        $all[$data['question']] = $data['reponses'] ?? [];
        session()->set('qcm15', $all);
        return $this->response->setJSON(['status' => 'ok']);
    }

    public function finish()
    {
        $userAnswers = session()->get('qcm15') ?? [];

        $bonnesReponses = [
            1 => [
                'maa ngi di dem',
                'moo di yuuxu',
                'dina lekk ceeb bi'
            ],
            2 => [
                'bintaa fecc',
                'jàng naa'
            ]
        ];

        $coeff = [
            1 => 2,
            2 => 2
        ];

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

        return view('exo15_result', [
            'resultats' => $resultats,
            'score' => $score,
            'total' => 10
        ]);
    }

    public function reset()
    {
        session()->remove('qcm15');
        return redirect()->to(base_url('exo15'));
    }
}
