<?php
namespace App\Controllers;

class C_exo7 extends BaseController
{
    // Nettoyage des réponses (important pour éviter erreurs)
    private function clean($str)
    {
        return mb_strtolower(trim($str), 'UTF-8');
    }

    public function index()
    {
        return view('exo7');
    }

    public function save()
    {
        // Le JS envoie du JSON
        $data = $this->getRequestData();

        // Récupération des réponses déjà stockées
        $all = session()->get('qcm7') ?? [];

        // question = numéro de la question
        // reponses = tableau des réponses cochées
        $all[$data['question']] = $data['reponses'] ?? [];

        session()->set('qcm7', $all);

        return $this->response->setJSON(['status' => 'ok']);
    }

    public function finish()
    {
        $userAnswers = session()->get('qcm7') ?? [];

        /*
        |--------------------------------------------------------------------------
        | BONNES RÉPONSES – NJÀNG 7 (TOLLUWAAN)
        |--------------------------------------------------------------------------
        | Chaque entrée correspond à UNE page (.question)
        | L’ordre DOIT correspondre aux index utilisés dans la vue
        */

        $bonnesReponses = [

            // TÀGGATU 1 : 6 sous-questions
            1 => [
                'ubbi naa bunt bi',
                'ubbi nga bunt bi',
                'ubbi na bunt bi',
                'ubbi nanu bunt bi',
                'ubbi ngeen bunt bi',
                'ubbi nañu bunt bi'
            ],

            // TÀGGATU 2 : 2 sous-questions
            2 => [
                'naa',
                'nañu'
            ],

            // TÀGGATU 3 : 2 sous-questions
            3 => [
                'naa',
                'na'
            ]
        ];

        // Coefficient par question
        $coeff = [
            1 => 1,
            2 => 1,
            3 => 1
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

        return view('exo7_result', [
            'resultats' => $resultats,
            'score' => $score,
            'total' => 10
        ]);
    }

    public function reset()
    {
        session()->remove('qcm7');
        return redirect()->to(base_url('exo7'));
    }
}
