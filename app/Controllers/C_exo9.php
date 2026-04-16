<?php
namespace App\Controllers;

class C_exo9 extends BaseController
{
    private function clean($str)
    {
        return mb_strtolower(trim($str), 'UTF-8');
    }

    public function index()
    {
        return view('exo9');
    }

    public function save()
    {
        $data = $this->getRequestData();
        $all = session()->get('qcm9') ?? [];

        $all[$data['question']] = $data['reponses'] ?? [];
        session()->set('qcm9', $all);

        return $this->response->setJSON(['status' => 'ok']);
    }

    public function finish()
    {
        $userAnswers = session()->get('qcm9') ?? [];

        $bonnesReponses = [

            // TÀGGATU 1
            1 => [
                'naa am xam-xam',
                'nanga am xam-xam',
                'na am xam-xam',
                'nanu am xam-xam',
                'nangeen am xam-xam',
                'Nañu am xam-xam'
            ],

            // TÀGGATU 2
            2 => [
                'nanga jënd',
                'nangeen'
            ],

            // TÀGGATU 3
            3 => [
                'naa dëglu',
                'nanu ubbi sunu téere'
            ]
        ];

        $coeff = [
            1 => 1,
            2 => 1,
            3 => 1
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

        return view('exo9_result', [
            'resultats' => $resultats,
            'score' => $score,
            'total' => 10
        ]);
    }

    public function reset()
    {
        session()->remove('qcm9');
        return redirect()->to(base_url('exo9'));
    }
}
