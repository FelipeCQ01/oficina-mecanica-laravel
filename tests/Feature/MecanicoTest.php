<?php

namespace Tests\Feature;

use App\Models\Carro;
use App\Models\Mecanico;
use App\Models\Servico;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MecanicoTest extends TestCase
{
    use RefreshDatabase;

    private array $dados = [
        'nome' => 'Ana Souza',
        'registro' => 'MEC001',
        'especialidade' => 'Freios',
        'telefone' => '21999990001',
    ];

    private function criarServico(Mecanico $mecanico): Servico
    {
        $carro = Carro::create([
            'placa' => 'ABC1D23',
            'marca' => 'Fiat',
            'modelo' => 'Uno',
            'ano' => 2010,
            'proprietario_nome' => 'João Silva',
            'proprietario_telefone' => '21999990002',
        ]);

        return Servico::create([
            'carro_id' => $carro->id,
            'mecanico_id' => $mecanico->id,
            'tipo' => 'Troca de óleo',
        ]);
    }

    public function test_pagina_inicial_leva_para_a_lista(): void
    {
        $this->get('/')->assertRedirect('/mecanicos');
    }

    public function test_lista_e_mostra_mecanicos(): void
    {
        $mecanico = Mecanico::create($this->dados);

        $this->get('/mecanicos')->assertOk()->assertSee('Ana Souza');
        $this->get("/mecanicos/{$mecanico->id}")->assertOk()->assertSee('Ana Souza');
    }

    public function test_cadastra_mecanico(): void
    {
        $this->post('/mecanicos', $this->dados)->assertRedirect('/mecanicos');

        $this->assertDatabaseHas('mecanicos', $this->dados);
    }

    public function test_nao_cadastra_registro_repetido(): void
    {
        Mecanico::create($this->dados);

        $this->post('/mecanicos', $this->dados)
            ->assertSessionHasErrors(['registro' => 'Este registro já está cadastrado.']);

        $this->assertDatabaseCount('mecanicos', 1);
    }

    public function test_nao_aceita_telefone_maior_que_a_coluna(): void
    {
        $this->post('/mecanicos', ['telefone' => str_repeat('9', 21)] + $this->dados)
            ->assertSessionHasErrors(['telefone' => 'O telefone deve ter no máximo 20 caracteres.']);
    }

    public function test_formulario_de_edicao_vem_preenchido(): void
    {
        $mecanico = Mecanico::create($this->dados);

        $resposta = $this->get("/mecanicos/{$mecanico->id}/edit")->assertOk();

        foreach ($this->dados as $valor) {
            $resposta->assertSee('value="'.$valor.'"', false);
        }
    }

    public function test_edita_mecanico_mantendo_o_proprio_registro(): void
    {
        $mecanico = Mecanico::create($this->dados);

        $this->put("/mecanicos/{$mecanico->id}", ['nome' => 'Ana Lima'] + $this->dados)
            ->assertRedirect('/mecanicos')
            ->assertSessionHasNoErrors();

        $this->assertSame('Ana Lima', $mecanico->fresh()->nome);
    }

    public function test_edicao_invalida_mostra_mensagem_em_portugues(): void
    {
        $mecanico = Mecanico::create($this->dados);

        $this->put("/mecanicos/{$mecanico->id}", ['nome' => ''] + $this->dados)
            ->assertSessionHasErrors(['nome' => 'Informe o nome do mecânico.']);
    }

    public function test_exclui_mecanico_sem_servicos(): void
    {
        $mecanico = Mecanico::create($this->dados);

        $this->delete("/mecanicos/{$mecanico->id}")->assertSessionHas('success');

        $this->assertModelMissing($mecanico);
    }

    public function test_nao_exclui_mecanico_com_servicos(): void
    {
        $mecanico = Mecanico::create($this->dados);
        $servico = $this->criarServico($mecanico);

        $this->delete("/mecanicos/{$mecanico->id}")->assertSessionHas('error');

        $this->assertModelExists($mecanico);
        $this->assertModelExists($servico);
    }

    public function test_banco_tambem_impede_a_exclusao(): void
    {
        $mecanico = Mecanico::create($this->dados);
        $this->criarServico($mecanico);

        $this->expectException(QueryException::class);
        $mecanico->delete();
    }
}
