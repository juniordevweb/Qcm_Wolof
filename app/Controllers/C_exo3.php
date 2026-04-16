<?php

namespace App\Controllers;

class C_exo3 extends BaseController
{
    private function clean($str)
    {
        $str = trim($str);
        $str = preg_replace('/\s+/u', ' ', $str);
        return mb_strtolower($str, 'UTF-8');
    }

    public function index()
    {
        return view('exo3');
    }

    public function save()
    {
        $data = $this->getRequestData();

        $all = session()->get('qcm') ?? [];
        $all[$data['question']] = $data['reponses'];
        session()->set('qcm', $all);

        return $this->response->setJSON(['status' => 'ok']);
    }

    public function finish()
    {
        $userAnswers = session()->get('qcm') ?? [];

        $bonnesReponses = [
            1 => [
                'Dakaar laa dem',
                'Dakaar nga dem',
                'Dakaar la dem',
                'Dakaar lanu dem',
                'Dakaar ngeen dem',
                'Dakaar lañu dem'
            ],
            2 => ['nga', 'laa'],
            3 => ['Gàmbi laa dem', 'Xam-xam la am']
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

        return view('exo3_result', [
            'resultats' => $resultats,
            'score' => $score,
            'total' => 10
        ]);
    }

    public function reset()
    {
        session()->remove('qcm');
        return redirect()->to(base_url('exo3'));
    }
}
