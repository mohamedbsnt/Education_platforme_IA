<?php

namespace App\Http\Livewire;

use Livewire\Component;
use OpenAI;

class Chatbot extends Component
{
    public $userMessage = '';
    public $isProcessing = false;
    public $messages = [
        ['role' => 'assistant', 'content' => 'Bonjour ! Je suis votre assistant FAD Academy. Comment puis-je vous aider aujourd\'hui ?']
    ];
    public $currentCourseTitle;
    public $userPrompt = '';
    public $suggestions = [
        [
            'question' => 'Qu\'est-ce que FAD Academy ?',
            'answer' => 'FAD Academy est une plateforme d\'apprentissage en ligne innovante. Nous proposons des cours certifiants conçus par des experts pour booster votre carrière.'
        ],
        [
            'question' => 'Comment s\'inscrire à un cours ?',
            'answer' => 'C\'est simple ! Parcourez notre catalogue, choisissez votre cours et cliquez sur \'S\'inscrire\'. Vous aurez alors accès immédiat aux contenus.'
        ],
        [
            'question' => 'Quels sont les tarifs ?',
            'answer' => 'Nos tarifs varient selon les formations. Beaucoup de nos modules d\'introduction sont gratuits, tandis que les parcours spécialisés sont proposés à des prix compétitifs.'
        ]
    ];

    public function mount($currentCourseTitle = 'Cours inconnu')
    {
        $this->currentCourseTitle = $currentCourseTitle;
    }

    public function sendMessage()
    {
        if (empty(trim($this->userMessage))) return;

        // Ajouter le message utilisateur
        $this->messages[] = [
            'role' => 'user',
            'content' => trim($this->userMessage)
        ];

        $this->userPrompt = $this->userMessage;
        $this->userMessage = '';
        $this->isProcessing = true;

        // Déclencher l'IA
        $this->talkToAI();
    }

    public function selectSuggestedQuestion($index)
    {
        if (!isset($this->suggestions[$index])) return;

        $suggestion = $this->suggestions[$index];

        // Ajouter le message utilisateur
        $this->messages[] = [
            'role' => 'user',
            'content' => $suggestion['question']
        ];

        // Ajouter la réponse instantanée
        $this->messages[] = [
            'role' => 'assistant',
            'content' => $suggestion['answer']
        ];
    }

    public function resetChat()
    {
        $this->messages = [
            ['role' => 'assistant', 'content' => 'Bonjour ! Je suis votre assistant FAD Academy. Comment puis-je vous aider aujourd\'hui ?']
        ];
        $this->userMessage = '';
        $this->isProcessing = false;
    }

    public function talkToAI()
    {
        // Contexte pédagogique enrichi
        $context = "Vous êtes un assistant pédagogique pour FAD Academy. L'étudiant consulte actuellement le cours : \"" . ($this->currentCourseTitle ?? 'Inconnu') . "\". Répondez de manière didactique, encourageante et concise.";

        // Préparer l'historique pour OpenAI
        $history = [
            ['role' => 'system', 'content' => $context]
        ];

        // Ajouter les messages précédents (en limitant les derniers pour éviter de saturer le contexte)
        foreach (array_slice($this->messages, -10) as $message) {
            $history[] = [
                'role' => $message['role'],
                'content' => $message['content']
            ];
        }

        try {
            $client = OpenAI::client(env('OPENAI_API_KEY'));
            $response = $client->chat()->create([
                'model' => 'gpt-3.5-turbo',
                'messages' => $history,
            ]);

            $aiMessage = $response->choices[0]->message->content;

            $this->messages[] = [
                'role' => 'assistant',
                'content' => $aiMessage
            ];
        } catch (\Exception $e) {
            $this->messages[] = [
                'role' => 'assistant',
                'content' => "Désolé, je rencontre une petite difficulté technique. (Erreur: " . $e->getMessage() . ")"
            ];
        }

        $this->isProcessing = false;
    }

    public function render()
    {
        return view('livewire.chatbot');
    }
}
