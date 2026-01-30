<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GameController extends Controller
{
    /**
     * Page d'accueil - Demande le nom du joueur
     */
    public function home()
    {
        return view('game.home');
    }

    /**
     * Enregistrement du nom et redirection vers page1
     */
    public function storePlayerName(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100'
        ]);

        session(['player_name' => htmlspecialchars($request->input('name'))]);
        return redirect()->route('game.page1');
    }

    /**
     * Page 1 - Introduction et premier choix
     */
    public function page1()
    {
        $this->checkPlayerName();
        return view('game.page1', ['playerName' => session('player_name')]);
    }

    /**
     * Traitement du choix de la page 1
     */
    public function page1Choice(Request $request)
    {
        $choix = $request->input('choix');

        if ($choix === 'magasin') {
            return redirect()->route('game.page2');
        } elseif ($choix === 'pyramide') {
            return redirect()->route('game.page3');
        }

        return redirect()->route('game.page1');
    }

    /**
     * Page 2 - Le magasin
     */
    public function page2()
    {
        $this->checkPlayerName();
        return view('game.page2', ['playerName' => session('player_name')]);
    }

    /**
     * Traitement du choix de la page 2
     */
    public function page2Choice(Request $request)
    {
        $choix = $request->input('choix');

        if ($choix === 'corde') {
            return redirect()->route('game.page4');
        } elseif ($choix === 'potion') {
            return redirect()->route('game.page5');
        }

        return redirect()->route('game.page2');
    }

    /**
     * Page 3 - La pyramide
     */
    public function page3()
    {
        $this->checkPlayerName();
        return view('game.page3', ['playerName' => session('player_name')]);
    }

    /**
     * Traitement du choix de la page 3
     */
    public function page3Choice(Request $request)
    {
        $choix = $request->input('choix');

        if ($choix === 'escalier') {
            return redirect()->route('game.page6');
        } elseif ($choix === 'couloir') {
            return redirect()->route('game.page7');
        }

        return redirect()->route('game.page3');
    }

    /**
     * Page 4 - La corde (à développer)
     */
    public function page4()
    {
        $this->checkPlayerName();
        return view('game.page4', ['playerName' => session('player_name')]);
    }

    /**
     * Page 5 - Game Over (potion)
     */
    public function page5()
    {
        $this->checkPlayerName();
        return view('game.page5', ['playerName' => session('player_name')]);
    }

    /**
     * Page 6 - Jeu de recherche dichotomique
     */
    public function page6(Request $request)
    {
        $this->checkPlayerName();

        $min = $request->input('min', 1);
        $max = $request->input('max', 100);
        $attempts = $request->input('attempts', 1);
        $response = $request->input('response');
        $guess = floor(($min + $max) / 2);

        if ($request->isMethod('post') && $response) {
            if ($response === 'lower') {
                $max = $guess - 1;
            } elseif ($response === 'higher') {
                $min = $guess + 1;
            } elseif ($response === 'correct') {
                return view('game.page6-win', [
                    'attempts' => $attempts,
                    'playerName' => session('player_name')
                ]);
            }

            $attempts++;
            $guess = floor(($min + $max) / 2);

            if ($attempts > 7 || $min > $max) {
                return view('game.page6-lose', ['playerName' => session('player_name')]);
            }
        }

        return view('game.page6', [
            'min' => $min,
            'max' => $max,
            'attempts' => $attempts,
            'guess' => $guess,
            'playerName' => session('player_name')
        ]);
    }

    /**
     * Page 7 - Le pont sacré (3 questions)
     */
    public function page7()
    {
        $this->checkPlayerName();

        $realName = session('player_name', 'Arthur');
        $correctQuest = "Explorer la pyramide du Pharaon et récupérer l'artefact sacré";

        $validColors = [
            "rouge", "bleu", "vert", "jaune", "orange", "rose", "violet", "marron",
            "gris", "noir", "blanc", "beige", "turquoise", "cyan", "magenta", "indigo",
            "olive", "or", "argent", "bordeaux", "saumon", "ivoire", "lavande", "chocolat",
            "crème", "corail", "menthe", "kaki", "aubergine", "pêche", "bleu marine",
            "bleu ciel", "vert pomme", "vert forêt", "gris clair", "gris foncé",
            "jaune citron", "rouge cerise", "brun", "blanc cassé"
        ];

        $fakeNames = [
            'Lancelot', 'Gauvain', 'Perceval', 'Merlin', 'Galahad', 'Tristan', 'Hector',
            'Yvain', 'Bohort', 'Mordred', 'Agravain', 'Palamède', 'Kay', 'Bedivere',
            'Lucan', 'Geraint', 'Lamorak', 'Erec', 'Pellinore', 'Dagonet', 'Bran',
            'Taliesin', 'Owain', 'Morholt', 'Rohand', 'Balin', 'Balan', 'Elyan',
            'Rience', 'Lot', 'Uther'
        ];

        // Insérer le vrai nom à une position aléatoire
        $randomPosition = rand(0, count($fakeNames));
        array_splice($fakeNames, $randomPosition, 0, $realName);

        $fakeQuests = [
            "Sauver un village en détresse",
            "Affronter un dragon ancestral",
            "Découvrir la cité engloutie",
            "Trouver le trésor des pirates",
            "Déjouer les plans d'un sorcier maléfique",
            "Survivre dans la jungle impitoyable",
            "Piloter un vaisseau spatial vers Mars",
            "Recueillir les fragments d'une prophétie oubliée",
            "Infiltrer un château en pleine nuit"
        ];

        // Insérer la bonne quête à une position aléatoire
        $randomPosition = rand(0, count($fakeQuests));
        array_splice($fakeQuests, $randomPosition, 0, $correctQuest);

        session(['correct_quest' => $correctQuest]);
        session(['valid_colors' => $validColors]);

        return view('game.page7', [
            'playerName' => $realName,
            'names' => $fakeNames,
            'quests' => $fakeQuests
        ]);
    }

    /**
     * Traitement des réponses du pont
     */
    public function page7Check(Request $request)
    {
        $realName = session('player_name', 'Arthur');
        $correctQuest = session('correct_quest');
        $validColors = session('valid_colors', []);

        $answerName = $request->input('question1', '');
        $answerQuest = $request->input('question2', '');
        $answerColor = strtolower(trim($request->input('question3', '')));

        if (
            $answerName === $realName &&
            $answerQuest === $correctQuest &&
            in_array($answerColor, $validColors)
        ) {
            return redirect()->route('game.page8');
        }

        return redirect()->route('game.page9');
    }

    /**
     * Page 8 - Puzzle de la clé
     */
    public function page8()
    {
        $this->checkPlayerName();

        $rows = 30;
        $cols = 20;

        $keyShape = [
            [3,8],[3,9],[3,10],[3,11],
            [4,7],[4,12],
            [5,6],[5,13],
            [6,6],[6,13],
            [7,7],[7,12],
            [8,8],[8,9],[8,10],[8,11],
            [9,9],[10,9],[11,9],[12,9],[13,9],
            [14,9],[15,9],[16,9],
            [17,9],[17,10],[17,11],
            [18,9],
            [19,9],[19,10],[19,11],[19,12]
        ];

        session(['key_shape' => $keyShape]);

        return view('game.page8', [
            'rows' => $rows,
            'cols' => $cols,
            'keyShape' => $keyShape,
            'playerName' => session('player_name')
        ]);
    }

    /**
     * Vérification du puzzle de la clé
     */
    public function page8Check(Request $request)
    {
        $rows = 30;
        $cols = 20;
        $keyShape = session('key_shape', []);
        $errors = false;

        for ($i = 0; $i < $rows; $i++) {
            for ($j = 0; $j < $cols; $j++) {
                $name = "cell_{$i}_{$j}";
                $checked = $request->has($name);
                $isKeyCell = $this->isKeyCell($i, $j, $keyShape);

                if ($isKeyCell && !$checked) {
                    $errors = true;
                } elseif (!$isKeyCell && $checked) {
                    $errors = true;
                }
            }
        }

        if ($errors) {
            return redirect()->route('game.page10');
        }

        return redirect()->route('game.page11');
    }

    /**
     * Page 9 - Échec du pont (vidéo Monty Python)
     */
    public function page9()
    {
        return view('game.page9');
    }

    /**
     * Page 10 - Échec du puzzle
     */
    public function page10()
    {
        $this->checkPlayerName();
        return view('game.page10', ['playerName' => session('player_name')]);
    }

    /**
     * Page 11 - Victoire
     */
    public function page11()
    {
        $this->checkPlayerName();
        return view('game.page11', ['playerName' => session('player_name')]);
    }

    /**
     * Vérifie si une cellule fait partie de la clé
     */
    private function isKeyCell(int $row, int $col, array $keyShape): bool
    {
        foreach ($keyShape as $cell) {
            if ($cell[0] === $row && $cell[1] === $col) {
                return true;
            }
        }
        return false;
    }

    /**
     * Vérifie si le joueur a un nom en session
     */
    private function checkPlayerName(): void
    {
        if (!session()->has('player_name')) {
            abort(redirect()->route('game.home'));
        }
    }
}
