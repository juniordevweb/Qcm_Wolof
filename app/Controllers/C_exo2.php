<?php

namespace App\Controllers;

class C_exo2 extends BaseController
{
    public function index()
    {
        return view('exo2'); // ta vue principale
    }
   

    // sauvegarde AJAX
    public function save()
    {
        $data = $this->getRequestData();

        $all = session()->get('qcm') ?? [];
        $all[$data['question']] = $data['reponses'];

        session()->set('qcm', $all);

        return $this->response->setJSON(['status' => 'ok']);
    }
    private function clean($str)
{
    $str = trim($str);                       
    $str = preg_replace('/\s+/u', ' ', $str); 
    return mb_strtolower($str, 'UTF-8');     
}


    // correction finale
    public function finish()
    {
        $userAnswers = session()->get('qcm') ?? [];

        // BONNES RÉPONSES
       $bonnesReponses = [
  1 => ['Dama jóg','Danga jóg','Dafa jóg ','Danu jóg','Dangeen jóg ','Dañu jóg  '],
  2 => ['Dafa','Dañu'],
  3 => ['Dama dem','Dafa wax']
];

        // COEFFICIENTS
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

        return view('exo2_result', [
            'resultats' => $resultats,
            'score' => $score,
            'total' => 10
        ]);
    }

    public function reset()
{
    // Supprime les réponses stockées en session
    session()->remove('qcm');

    // Redirige vers la page du QCM
    return redirect()->to(base_url('C_exo2'));
}

}
