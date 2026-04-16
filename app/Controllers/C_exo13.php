<?php

namespace App\Controllers;

class C_exo13 extends BaseController
{
    private function clean($str)
    {
        return mb_strtolower(trim($str), 'UTF-8');
    }

    public function index()
    {
        return view('exo13');
    }

    public function save()
    {
        $data = $this->getRequestData();
        $all = session()->get('qcm13') ?? [];
        $all[$data['question']] = $data['reponses'] ?? [];
        session()->set('qcm13', $all);
        return $this->response->setJSON(['status' => 'ok']);
    }

    public function finish()
    {
        $userAnswers = session()->get('qcm13') ?? [];

        $bonnesReponses = [
            1 => [
                'su amaan xaalis, bég',
                'bu àddu waan népp dëglu',
                'boo ñàkkaan, sonn',
                'su nu xoolaan, gis dëgg',
                'su ma nëwaan, xaleyi gatandu ma'
            ]
        ];

        $coeff = [1 => 2];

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

        return view('exo13_result', [
            'resultats' => $resultats,
            'score' => $score,
            'total' => 10
        ]);
    }

    public function reset()
    {
        session()->remove('qcm13');
        return redirect()->to(base_url('exo13'));
    }
}

