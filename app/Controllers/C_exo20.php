<?php
namespace App\Controllers;

class C_exo20 extends BaseController
{
    private function clean($str)
    {
        return mb_strtolower(trim($str), 'UTF-8');
    }

    public function index()
    {
        return view('exo20');
    }

    public function save()
    {
        $data = $this->getRequestData();

        $all = session()->get('qcm20') ?? [];
        $all[$data['question']] = $data['reponses'] ?? [];

        session()->set('qcm20', $all);

        return $this->response->setJSON(['status' => 'ok']);
    }

    public function finish()
    {
        $userAnswers = session()->get('qcm20') ?? [];

        $bonnesReponses = [
            1 => [
                'rayagunu xar mi',
                'takkagul ñaarel'
            ],
            2 => [
                'wax nga dara'
            ]
        ];

        $coeff = [
            1 => 3,
            2 => 4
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

        return view('exo20_result', [
            'resultats' => $resultats,
            'score' => $score,
            'total' => 10
        ]);
    }

    public function reset()
    {
        session()->remove('qcm20');
        return redirect()->to(base_url('exo20'));
    }
}
