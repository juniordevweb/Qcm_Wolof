<?php
namespace App\Controllers;

class C_exo10 extends BaseController
{
    private function clean($str)
    {
        return mb_strtolower(trim($str), 'UTF-8');
    }

    public function index()
    {
        return view('exo10');
    }

    public function save()
    {
        $data = $this->getRequestData();
        $all = session()->get('qcm10') ?? [];

        $all[$data['question']] = $data['reponses'] ?? [];
        session()->set('qcm10', $all);

        return $this->response->setJSON(['status' => 'ok']);
    }

    public function finish()
    {
        $userAnswers = session()->get('qcm10') ?? [];

        $bonnesReponses = [

            // TÀGGATU 1 (3 sous-questions)
            1 => [
                'bi ma nëwee',
                'bi nga nëwee',
                'bi mu nëwee'
            ],

            // TÀGGATU 2 (2 sous-questions)
            2 => [
                'bi nu bindee',
                'bi ma waxee ak moom'
            ]
        ];

        // 2 points par bonne réponse
        $coeff = [
            1 => 2,
            2 => 2
        ];

        $score = 0;
        $resultats = [];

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
                'details' => $details
            ];
        }

        return view('exo10_result', [
            'resultats' => $resultats,
            'score' => $score,
            'total' => 10
        ]);
    }

    public function reset()
    {
        session()->remove('qcm10');
        return redirect()->to(base_url('exo10'));
    }
}
