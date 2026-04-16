<?php
namespace App\Controllers;

class C_exo4 extends BaseController
{
    private function clean($str)
    {
        return mb_strtolower(trim($str), 'UTF-8');
    }

    public function index()
    {
        return view('exo4');
    }

    public function save()
    {
        $data = $this->getRequestData();
        $all = session()->get('qcm4') ?? [];
        $all[$data['question']] = $data['reponses'];
        session()->set('qcm4', $all);

        return $this->response->setJSON(['status' => 'ok']);
    }

   public function finish()
{
    $userAnswers = session()->get('qcm4') ?? [];

    $bonnesReponses = [
        1 => [
            'Saa-Senegaal laa',
            'Saa-Senegaal nga',
            'Saa-Senegaal la',
            'Saa-Senegaal lanu',
            'Saa-Senegaal ngeen', 
            'Saa-Senegaal lañu'
        ],
        2 => ['laa', 'nga', 'lanu'],
        3 => ['laa', 'la']
    ];

    // coef par question
    $coeff = [
        1 => 1, // 6 sous-questions
        2 => 1, // 3 sous-questions
        3 => 0.5  // 2 sous-questions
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
                'user'    => $repUser,
                'correct'=> $bonne,
                'ok'      => $ok,
                'points'  => $ok ? $coeff[$numQ] : 0
            ];
        }

        $resultats[] = [
            'question' => $numQ,
            'coef'     => $coeff[$numQ],
            'details'  => $details
        ];
    }

    return view('exo4_result', [
        'resultats' => $resultats, 
        'score'     => $score,
        'total'     => 10
    ]);
}


    public function reset()
    {
        session()->remove('qcm4');
        return redirect()->to(base_url('exo4'));
    }
}
