<?php
namespace App\Controllers;

class C_exo19 extends BaseController
{
    private function clean($str)
    {
        return mb_strtolower(trim($str), 'UTF-8');
    }

    public function index()
    {
        return view('exo19');
    }

    public function save()
    {
        $data = $this->getRequestData();

        $all = session()->get('qcm19') ?? [];
        $all[$data['question']] = $data['reponses'] ?? [];

        session()->set('qcm19', $all);

        return $this->response->setJSON(['status' => 'ok']);
    }

    public function finish()
    {
        $userAnswers = session()->get('qcm19') ?? [];

        $bonnesReponses = [
            1 => [
                'bul bind ci sa kaye',
                'bunu toog rekk'
            ],
            2 => [
                'moo dul tëb miir bi',
                'du lekk ginaar gi'
            ],
            3 => [
                'na wax loolu',
            ]
        ];

        $coeff = [
            1 => 2,
            2 => 2,
            3 => 2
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

        return view('exo19_result', [
            'resultats' => $resultats,
            'score' => $score,
            'total' => 10
        ]);
    }

    public function reset()
    {
        session()->remove('qcm19');
        return redirect()->to(base_url('exo19'));
    }
}
