<?php

namespace App\Controllers;

class C_exo14 extends BaseController
{
    private function clean($str)
    {
        return mb_strtolower(trim($str), 'UTF-8');
    }

    public function index()
    {
        return view('exo14');
    }

    public function save()
    {
        $data = $this->getRequestData();
        $all = session()->get('qcm14') ?? [];
        $all[$data['question']] = $data['reponses'] ?? [];
        session()->set('qcm14', $all);
        return $this->response->setJSON(['status' => 'ok']);
    }

    public function finish()
    {
        $userAnswers = session()->get('qcm14') ?? [];

        $bonnesReponses = [
            1 => [
                'dafay sonn',
                'nooy wax ak moom',
                'Lem lay naan'
            ],
            2 => [
                'maa ngi nëw',
                'dugub la bey'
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

        return view('exo14_result', [
            'resultats' => $resultats,
            'score' => $score,
            'total' => 10
        ]);
    }

    public function reset()
    {
        session()->remove('qcm14');
        return redirect()->to(base_url('exo14'));
    }
}
