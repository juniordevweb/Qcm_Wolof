<?php
namespace App\Controllers;

class C_exo6 extends BaseController
{
    private function clean($str)
    {
        return mb_strtolower(trim($str), 'UTF-8');
    }

    public function index()
    {
        return view('exo6');
    }

    public function save()
    {
        $data = $this->getRequestData();

        $all = session()->get('qcm6') ?? [];
        $all[$data['question']] = $data['reponses'] ?? [];
        session()->set('qcm6', $all);

        return $this->response->setJSON(['status' => 'ok']);
    }

    public function finish()
    {
        $userAnswers = session()->get('qcm6') ?? [];

        // Les bonnes réponses de l'exo6
        $bonnesReponses = [
            1 => [
                'Maa ngi sangu',
                'Yaa ngi sangu        ',
                'Mu ngi sangu',
                'Nu ngi sangu        ',
                'Yeen a ngi sangu',
                'Ñu ngi sangu'
            ],
            2 => ['Maa ngi', 'Nu ngi'],
            3 => ['Maa ngi', 'Yeen a ngi']
        ];

        $coeff = [1 => 1, 2 => 1, 3 => 1];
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

        return view('exo6_result', [
            'resultats' => $resultats,
            'score' => $score,
            'total' => 10
        ]);
    }

    public function reset()
    {
        session()->remove('qcm6');
        return redirect()->to(base_url('exo6'));
    }
}
