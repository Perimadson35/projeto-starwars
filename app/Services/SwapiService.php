<?php

// Método público que busca um filme pelo ID na API SWAPI
public function getFilmById(int $id): ?array
{
    // Chama o método interno 'fetch' para obter os dados do filme
    $data = $this->fetch("films/{$id}");

    // Verifica se os dados foram obtidos corretamente e se possuem a data de lançamento
    if (!$data || !isset($data['release_date'])) {
        return null; // Retorna null se não houver dados válidos
    }

    // Calcula a idade do filme com base na data de lançamento
    $data['idade'] = $this->calcularIdade($data['release_date']);

    // Retorna os dados do filme, incluindo a idade calculada
    return $data;
}

// Método privado que calcula a idade do filme a partir da data de lançamento
private function calcularIdade(string $dataLancamento): string
{
    // Cria objeto com a data atual
    $hoje = new DateTime();

    // Cria objeto com a data de lançamento do filme
    $lancamento = new DateTime($dataLancamento);

    // Calcula a diferença entre as duas datas
    $intervalo = $lancamento->diff($hoje);

    // Retorna a idade formatada como string
    return "{$intervalo->y} anos, {$intervalo->m} meses, {$intervalo->d} dias";
}
