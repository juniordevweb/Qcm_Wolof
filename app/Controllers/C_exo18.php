<?php

namespace App\Controllers;

class C_exo18 extends BaseController
{
    private function clean($str)
    {
        return mb_strtolower(trim($str), 'UTF-8');
    }

    public function index()
    {
        return view('exo18');
    }

   public function save()
{
    $data = $this->getRequestData();

    // On récupère tout ce qui existe déjà
    $all = session()->get('qcm18') ?? [];

    // On stocke par numéro de question (Tàggatu)
    $all[$data['question']] = $data['reponses'] ?? [];

    session()->set('qcm18', $all);

    return $this->response->setJSON(['status' => 'ok']);
}


   public function finish()
{
    // Récupération des réponses utilisateur depuis la session
    $userAnswers = session()->get('qcm18') ?? [];

    /*
    |--------------------------------------------------------------------------
    | BONNES RÉPONSES – EXO 18
    |--------------------------------------------------------------------------
    | 1 = Tàggatu 1 (gàntal ak « -u »)
    | 2 = Tàggatu 2 (waawal)
    */

    $bonnesReponses = [

        // TÀGGATU 1
        1 => [
            'nëwuma kër ga',
            'Dama sonnul',
            'tekkiwul dara'
        ],

        // TÀGGATU 2
        2 => [
            'dem nga foofu',
            'maa la gisoon'
        ]
    ];

    // Coefficient par Tàggatu
    $coeff = [
        1 => 2,
        2 => 2
    ];

    $resultats = [];
    $score = 0;

    foreach ($bonnesReponses as $numQ => $bonnes) {

        // Réponses de l’utilisateur pour ce Tàggatu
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

    return view('exo18_result', [
        'resultats' => $resultats,
        'score' => $score,
        'total' => 10
    ]);
}

    public function reset()
    {
        session()->remove('qcm18');
        return redirect()->to(base_url('exo18'));
    }
}
