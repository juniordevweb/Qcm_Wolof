<?php
namespace App\Controllers;

class C_exo5 extends BaseController
{
    private function clean($str)
    {
        return mb_strtolower(trim($str), 'UTF-8');
    }

    public function index()
    {
        return view('exo5');
    }

    public function save()
    {
        $data = $this->getRequestData();
        $all = session()->get('qcm5') ?? [];
        $all[$data['question']] = $data['reponses'];
        session()->set('qcm5', $all);

        return $this->response->setJSON(['status' => 'ok']);
    }

    public function finish()
    {
        $userAnswers = session()->get('qcm5') ?? [];

        $bonnesReponses = [
            1 => [
                'Ma gis gaynde',
                'Nga gis gaynde',
                'Mu gis gaynde',
                'Nu gis gaynde',
                'Ngeen gis gaynde        ',
                'Ñu gis gaynde'
            ],
            2 => ['Ma', 'ñu'],
            3 => ['Ma', 'Nga']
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

        return view('exo5_result', [
            'resultats' => $resultats,
            'score' => $score,
            'total' => 10
        ]);
    }

    public function reset()
    {
        session()->remove('qcm5');
        return redirect()->to(base_url('exo5'));
    }
}
