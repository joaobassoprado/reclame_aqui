<?php

use App\Models\Pdv;
use App\Models\Pergunta;
use App\Models\Resposta;
use Carbon\Carbon;
use function Livewire\Volt\{state, mount, layout};

state([
    'pdv_id' => null,
    'responsavel' => '',
    'perguntas' => [],
    'respostasFixas' => [
        ['id' => '1', 'name' => '1'],
        ['id' => '2', 'name' => '2'],
        ['id' => '3', 'name' => '3'],
    ],
    'respostasSelecionadas' => [],
]);

mount(function () {
    $this->perguntas = Pergunta::all();
});

$salvar = function () {
    $this->validate([
        'pdv_id' => 'required',
        'responsavel' => 'required',
        'respostasSelecionadas' => 'required|array',
    ]);

    foreach ($this->respostasSelecionadas as $perguntaId => $resposta) {
        Resposta::create([
            'data' => Carbon::now(),
            'responsavel' => $this->responsavel,
            'pdv_id' => $this->pdv_id,
            'pergunta_id' => $perguntaId,
            'resposta' => $resposta,
        ]);
    }

    session()->flash('success', 'Questionário salvo com sucesso.');

    $this->reset(['pdv_id', 'responsavel', 'respostasSelecionadas']);
};
    layout('layouts.app');
?>

<div class="space-y-6">

    {{-- PDV --}}
    <x-select
        label="PDV"
        placeholder="Selecione o PDV"
        wire:model="pdv_id"
        :options="\App\Models\Pdv::all()"
        option-label="nome_fantasia"
        option-value="id"
    />

    {{-- RESPONSÁVEL --}}
    <x-input
        label="Responsável"
        placeholder="Nome do responsável"
        wire:model="responsavel"
    />

    <hr>

    {{-- PERGUNTAS --}}
    @forelse ($perguntas as $pergunta)
        <div class="space-y-2">
            <strong>{{ $pergunta->descricao }}</strong>

            <x-select
                placeholder="Selecione a resposta"
                wire:model="respostasSelecionadas.{{ $pergunta->id }}"
                :options="$respostasFixas"
                option-label="name"
                option-value="id"
            />
        </div>
    @empty
        <p>Nenhuma pergunta cadastrada.</p>
    @endforelse

    {{-- BOTÃO --}}
    <x-button primary wire:click="salvar">
        Salvar Questionário
    </x-button>

    {{-- FEEDBACK --}}
    @if (session()->has('success'))
        <div class="text-green-600">
            {{ session('success') }}
        </div>
    @endif

</div>
