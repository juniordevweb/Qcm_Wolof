<?php

namespace App\Controllers;

class C_exo16 extends BaseController
{
    private function clean($str)
    {
        return mb_strtolower(trim($str), 'UTF-8');
    }

    public function index()
    {
        return view('exo16');
    }

    public function save()
    {
        $data = $this->getRequestData();
        $all = session()->get('qcm16') ?? [];
        $all[$data['question']] = $data['reponses'] ?? [];
        session()->set('qcm16', $all);
        return $this->response->setJSON(['status' => 'ok']);
    }

    public function finish()
    {
        $userAnswers = session()->get('qcm16') ?? [];

        $bonnesReponses = [
            1 => [
                'su daan wax, nga bég',
                'doon naa ko xam',
                'bu dee dem, nga tëj bunt bi'
            ],
            2 => [
                'soo bindee, na leer',
                'su bëre waan, am xaalis'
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

        return view('exo16_result', [
            'resultats' => $resultats,
            'score' => $score,
            'total' => 10
        ]);
    }

    public function reset()
    {
        session()->remove('qcm16');
        return redirect()->to(base_url('exo16'));
    }
}
