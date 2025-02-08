<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\ToArray;

class ExcelController extends Controller
{
    /**
     * Exibe o formulário para upload do arquivo.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('excel');
    }

    /**
     * Importa os dados de um arquivo Excel e retorna como um array, removendo espaços em branco.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function import(Request $request)
    {
        // Valida o arquivo enviado
        $request->validate([
            'file' => 'required|mimes:xlsx,csv',
        ]);

        // Processar o arquivo e pegar os dados em um array
        $data = Excel::toArray(new class implements ToArray {
            public function array(array $array)
            {
                return $array;  // Retorna os dados da planilha como array
            }
        }, $request->file('file'));

        // Remove linhas e colunas vazias (com apenas espaços em branco)
        $cleanedData = $this->removeEmptyRowsAndColumns($data[0]);

        // Passa os dados para a view para exibição
        return view('excel', ['data' => $cleanedData]);
    }

    /**
     * Remove as linhas e colunas vazias do array.
     *
     * @param  array  $array
     * @return array
     */
    private function removeEmptyRowsAndColumns(array $array)
    {
        // Remove linhas vazias
        $array = array_filter($array, function ($row) {
            return array_filter($row, function ($cell) {
                return !empty(trim($cell));  // Remove células com apenas espaços
            });
        });

        // Reindexa o array
        $array = array_values($array);

        // Remove colunas vazias
        if (!empty($array)) {
            $columnsCount = count($array[0]);

            for ($i = 0; $i < $columnsCount; $i++) {
                $isColumnEmpty = true;
                foreach ($array as $row) {
                    if (!empty(trim($row[$i]))) {
                        $isColumnEmpty = false;
                        break;
                    }
                }

                if ($isColumnEmpty) {
                    foreach ($array as &$row) {
                        unset($row[$i]);  // Remove a coluna vazia
                    }
                }
            }
        }

        return $array;
    }
}
