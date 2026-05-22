<?php

namespace App\Services;

use App\Models\ChatConversation;
use App\Models\ChatMessage;
use App\Models\Deal;
use App\Models\DealStage;
use App\Models\Entity;
use App\Models\Person;
use App\Models\User;
use OpenAI;

class CrmChatService
{
    public function ask(User $user, string $question, ?ChatConversation $conversation = null): array
    {
        $conversation ??= ChatConversation::create([
            'tenant_id' => $user->tenant_id,
            'user_id' => $user->id,
            'title' => mb_substr($question, 0, 80),
        ]);

        ChatMessage::create([
            'chat_conversation_id' => $conversation->id,
            'role' => 'user',
            'content' => $question,
        ]);

        $answer = $this->resolveAnswer($user, $question);

        ChatMessage::create([
            'chat_conversation_id' => $conversation->id,
            'role' => 'assistant',
            'content' => $answer['text'],
            'metadata' => $answer['meta'] ?? null,
        ]);

        return [
            'conversation_id' => $conversation->id,
            'answer' => $answer['text'],
            'links' => $answer['links'] ?? [],
            'suggestions' => $this->quickSuggestions(),
        ];
    }

    /**
     * @return \Generator<int, string>
     */
    public function streamAnswer(User $user, string $question): \Generator
    {
        $text = $this->resolveAnswer($user, $question)['text'];

        // Simula streaming caractere a caractere (funciona sem OpenAI)
        foreach (preg_split('//u', $text, -1, PREG_SPLIT_NO_EMPTY) as $char) {
            yield $char;
            usleep(3000);
        }
    }

    /**
     * @return array{text: string, links?: array<int, array<string, mixed>>, meta?: array<string, mixed>, suggestions?: array<int, string>}
     */
    public function resolveAnswer(User $user, string $question): array
    {
        $q = mb_strtolower($question);

        // Telefone / email de pessoa
        if (preg_match('/telefone|telemóvel|telemovel|email|e-mail|contacto/i', $q)) {
            $name = $this->extractPersonName($question);
            if ($name) {
                $person = Person::where('name', 'like', '%'.$name.'%')->first();
                if ($person) {
                    return [
                        'text' => "**{$person->name}**\n- Telefone: ".($person->phone ?? 'não registado')."\n- Email: ".($person->email ?? '—').($person->position ? "\n- Cargo: {$person->position}" : ''),
                        'links' => [['type' => 'person', 'id' => $person->id, 'label' => $person->name, 'url' => route('people.show', $person->id)]],
                    ];
                }

                return ['text' => "Não encontrei nenhum contacto com o nome «{$name}» no seu CRM."];
            }
        }

        // Negócios por etapa
        if (preg_match('/negocia|pipeline|estado|etapa|negócio|negocio|quantos/i', $q)) {
            $stageName = $this->extractStageName($q);
            if ($stageName) {
                $stage = DealStage::where('name', 'like', '%'.$stageName.'%')->first();
                if ($stage) {
                    $count = Deal::where('deal_stage_id', $stage->id)->count();
                    $value = Deal::where('deal_stage_id', $stage->id)->sum('value');

                    return [
                        'text' => "Tem **{$count}** negócio(s) no estado «{$stage->name}» com valor total de **".number_format((float) $value, 2, ',', '.').' €**.',
                        'meta' => ['stage_id' => $stage->id],
                    ];
                }

                return ['text' => 'Não encontrei essa etapa. Etapas disponíveis: '.DealStage::orderBy('sort_order')->pluck('name')->join(', ').'.'];
            }
        }

        // Volume total pipeline
        if (preg_match('/volume|total|valor.*pipeline|pipeline.*valor/i', $q)) {
            $deals = Deal::count();
            $value = Deal::sum('value');

            return ['text' => "O seu pipeline tem **{$deals}** negócios com valor total de **".number_format((float) $value, 2, ',', '.').' €**.'];
        }

        // Listar entidades
        if (preg_match('/entidade|empresa|organiza/i', $q) && preg_match('/listar|mostrar|quais|ativas|activas/i', $q)) {
            $entities = Entity::orderBy('name')->get(['id', 'name', 'status', 'email']);
            if ($entities->isEmpty()) {
                return ['text' => 'Não existem entidades registadas.'];
            }
            $lines = $entities->map(fn ($e) => "- {$e->name} ({$e->status})".($e->email ? " — {$e->email}" : ''))->join("\n");

            return [
                'text' => "Entidades no CRM ({$entities->count()}):\n{$lines}",
                'links' => $entities->take(5)->map(fn ($e) => [
                    'type' => 'entity',
                    'id' => $e->id,
                    'label' => $e->name,
                    'url' => route('entities.show', $e->id),
                ])->values()->all(),
            ];
        }

        // OpenAI se configurado
        $apiKey = config('crm.openai_api_key');
        if ($apiKey) {
            try {
                $client = OpenAI::client($apiKey);
                $response = $client->chat()->create([
                    'model' => config('crm.openai_model'),
                    'messages' => [
                        ['role' => 'system', 'content' => $this->buildContext($user)],
                        ['role' => 'user', 'content' => $question],
                    ],
                ]);

                $text = trim($response->choices[0]->message->content ?? '');
                if ($text !== '') {
                    return ['text' => $text];
                }
            } catch (\Throwable $e) {
                return ['text' => 'Erro ao contactar a OpenAI: '.$e->getMessage().'. As respostas locais continuam disponíveis para perguntas sobre contactos, negócios e entidades.'];
            }
        }

        return [
            'text' => "Não percebi bem a pergunta. Experimente:\n- «Telefone do António Pinheiro?»\n- «Quantos negócios tenho em Negociação?»\n- «Qual o volume total do pipeline?»\n- «Listar entidades ativas»\n\n💡 Configure `OPENAI_API_KEY` no `.env` para perguntas mais complexas.",
            'suggestions' => $this->quickSuggestions(),
        ];
    }

    public function buildContext(User $user): string
    {
        $tenantId = $user->tenant_id;
        $stats = [
            'deals' => Deal::where('tenant_id', $tenantId)->count(),
            'entities' => Entity::where('tenant_id', $tenantId)->count(),
            'people' => Person::where('tenant_id', $tenantId)->count(),
            'stages' => DealStage::pluck('name')->all(),
        ];

        return 'És um assistente CRM. Responde em português de Portugal de forma concisa. Dados do tenant: '.json_encode($stats, JSON_UNESCAPED_UNICODE).'. Usa apenas estes dados; se não souberes, diz que não tens essa informação.';
    }

    /**
     * @return array<int, string>
     */
    public function quickSuggestions(): array
    {
        return [
            'Telefone do António Pinheiro?',
            'Quantos negócios tenho em Negociação?',
            'Qual o volume total do pipeline?',
            'Listar entidades ativas',
        ];
    }

    private function extractPersonName(string $question): ?string
    {
        // "do António Pinheiro", "da Maria", etc.
        if (preg_match('/(?:do|da|de|dos|das)\s+([A-ZÁÉÍÓÚÀÃÕ][\p{L}\-]+(?:\s+[A-ZÁÉÍÓÚÀÃÕ][\p{L}\-]+)*)/u', $question, $m)) {
            return trim($m[1]);
        }

        $skip = ['telefone', 'telemóvel', 'telemovel', 'email', 'contacto', 'nome', 'qual', 'quem', 'crm'];

        if (preg_match_all('/\b([A-ZÁÉÍÓÚÀÃÕ][\p{L}\-]+(?:\s+[A-ZÁÉÍÓÚÀÃÕ][\p{L}\-]+)*)\b/u', $question, $matches)) {
            foreach ($matches[1] as $name) {
                $lower = mb_strtolower($name);
                $words = explode(' ', $lower);
                if (! in_array($words[0], $skip, true)) {
                    return trim($name);
                }
            }
        }

        return null;
    }

    private function extractStageName(string $q): ?string
    {
        $map = [
            'lead' => ['lead'],
            'proposta' => ['proposta', 'proposal'],
            'negociação' => ['negociação', 'negociacao', 'negocia'],
            'follow up' => ['follow up', 'follow-up', 'followup'],
            'ganho' => ['ganho', 'won', 'fechado'],
            'perdido' => ['perdido', 'lost'],
        ];

        foreach ($map as $label => $keywords) {
            foreach ($keywords as $kw) {
                if (str_contains($q, $kw)) {
                    return $label;
                }
            }
        }

        return null;
    }
}
