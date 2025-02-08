<?php

namespace App\Services;

use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\OnEachRow;
use Illuminate\Database\Eloquent\Model;
use Maatwebsite\Excel\Row;

class ExcelService
{
    /**
     * Importa os dados e retorna para visualização.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  string  $modelClass  Nome completo da classe do modelo (ex: 'App\Models\User')
     * @param  array  $mapping  Mapeamento das colunas (ex: ['name' => 0, 'email' => 1])
     * @return array
     */
    public function import($request, $modelClass, $mapping)
    {
        // Validação do arquivo
        $request->validate([
            'file' => 'required|mimes:xlsx,csv',
        ]);

        // Armazenar as linhas para exibição
        $rows = [];

        // Processar o arquivo Excel sem salvar no banco de dados
        Excel::import(new class($modelClass, $mapping) implements OnEachRow {
            private $modelClass;
            private $mapping;

            public function __construct($modelClass, $mapping)
            {
                $this->modelClass = $modelClass;
                $this->mapping = $mapping;
            }

            public function onRow(Row $row)
            {
                global $rows;
                // Mapeia os dados da linha conforme o mapeamento
                $data = [];
                foreach ($this->mapping as $attribute => $index) {
                    $data[$attribute] = $row->getCell($index + 1)->getValue(); // +1 porque a contagem no Excel começa de 1
                }

                // Adiciona na lista para visualização
                $rows[] = $data;
            }
        }, $request->file('file'));

        return $rows;  // Retorna as linhas processadas para visualização
    }

    /**
     * Método para salvar os dados no banco (depois que forem confirmados).
     */
    public function saveToDatabase($modelClass, $data)
    {
        foreach ($data as $row) {
            $modelClass::create($row);
        }
    }
}
