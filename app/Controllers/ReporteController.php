<?php

namespace App\Controllers;

use App\Controllers\BaseController ;
use Spipu\Html2Pdf\Html2Pdf;
use Spipu\Html2Pdf\Exception\Html2PdfException;
use Spipu\Html2Pdf\Exception\ExceptionFormatter;


class ReporteController extends BaseController{

  public $db;

  public function __construct(){
    $this->db =  \config\Database::connect();
  }

  public function getReporte1(){

    $html = view('reportes/reporte1');

    $html2PDF = new Html2Pdf();
    $html2PDF->writeHTML($html);

    $this->response->setHeader('Content-Type', 'application/pdf');

    $html2PDF ->output();
  }

  public function getReport2(): void
      {
          $data = [
            "area" => "Finanzas",
            "autor"=> "Romario Rosas",
            "productos"=> [
              [ "id" => 1,"descripcion" => "Monitor", "precio" => 750],
              [ "id" => 2,"descripcion"  => "Impresora","precio"=> 500],
              [ "id" => 3,"descripcion"=> "WebCam","precio"=> 250],
            ],
            "estilos"=> view ("reportes/estilos")
          ];

          $html = view(name: 'reportes/reporte2', data: $data);

          try{
              $html2PDF = new Html2Pdf('P', 'A4', 'es', true, 'Utf-8', [10,10,10,10]);
              $html2PDF->writeHTML($html);

              $this->response->setHeader('Content-Type','application/pdf');
              $html2PDF->output('Reporte-Finanzas.pdf');
          }
      catch(Html2PdfException $e){
        if (isset($html2PDF)) {
          $html2PDF->clean();
        }
        $formatter = new ExceptionFormatter($e);
        echo $formatter->getMessage();
      }
  }

   public function getReport3(): void
      {
        
          $query = "
          SELECT
              SH.id,
              SH.superhero_name,
              SH.full_name,
              PB.publisher_name,
              AL.alignment
          FROM superhero SH
          LEFT JOIN publisher PB ON SH.publisher_id = PB.id
          LEFT JOIN alignment AL ON SH.alignment_id = AL.id
          ORDER BY 4;
          ";

          $rows = $this->db->query("$query");
          $data = ["rows" => $rows->getResultArray(),
                  "estilos" => view('reportes/estilos')
                ];


          $html = view(name: 'reportes/reporte3', data: $data);

          try{
              $html2PDF = new Html2Pdf('P', 'A4', 'es', true, 'Utf-8', [10,10,10,10]);
              $html2PDF->writeHTML($html);

              $this->response->setHeader('Content-Type','application/pdf');
              $html2PDF->output('Reporte-superhero.pdf');
              exit();
          }
      catch(Html2PdfException $e){
        if (isset($html2PDF)) {
          $html2PDF->clean();
        }
        $formatter = new ExceptionFormatter($e);
        echo $formatter->getMessage();
      }
  }

      
  public function getFiltro(){
    $publisher = $this->request->getGet('publisher');

    $queryPublishers = "SELECT publisher_name FROM publisher ORDER BY publisher_name;";
    $publishersResult = $this->db->query($queryPublishers);
    $publishers = $publishersResult->getResultArray();
    $publishersList = array_map(fn($row) => $row['publisher_name'], $publishers);

    if ($publisher) {
      $query = "
        SELECT SH.id, SH.superhero_name, SH.full_name, PB.publisher_name, AL.alignment
        FROM superhero SH
        JOIN publisher PB ON SH.publisher_id = PB.id
        LEFT JOIN alignment AL ON SH.alignment_id = AL.id
        WHERE PB.publisher_name = ?
        ORDER BY SH.superhero_name;
      ";
      $rowsResult = $this->db->query($query, [$publisher]);
      $rows = $rowsResult->getResultArray();
      $publisherName = $publisher;
    } else {
      $rows = [];
      $publisherName = null;
    }

    return view('reportes/filtro', [
      'publishers' => $publishersList,
      'rows' => $rows,
      'publisherName' => $publisherName
    ]);
  }

    public function pdfFiltro() {
    $publisher = $this->request->getGet('publisher');
    if (!$publisher) {
        return redirect()->back()->with('error', 'Debe seleccionar una casa.');
    }
    $query = "
        SELECT SH.id, SH.superhero_name, SH.full_name, PB.publisher_name, AL.alignment
        FROM superhero SH
        JOIN publisher PB ON SH.publisher_id = PB.id
        LEFT JOIN alignment AL ON SH.alignment_id = AL.id
        WHERE PB.publisher_name = ?
        ORDER BY SH.superhero_name;
    ";
    $rowsResult = $this->db->query($query, [$publisher]);
    $rows = $rowsResult->getResultArray();
    $data = [
        'rows' => $rows,
        'publisherName' => $publisher
    ];
    $html = view('reportes/filtro_pdf', $data);
    try {
        $html2PDF = new \Spipu\Html2Pdf\Html2Pdf('P', 'A4', 'es', true, 'UTF-8', [10,10,10,10]);
        $html2PDF->writeHTML($html);
        $this->response->setHeader('Content-Type', 'application/pdf');
        $html2PDF->output('Superheroes_' . $publisher . '.pdf');
    } catch (\Spipu\Html2Pdf\Exception\Html2PdfException $e) {
        if (isset($html2PDF)) {
            $html2PDF->clean();
        }
        $formatter = new \Spipu\Html2Pdf\Exception\ExceptionFormatter($e);
        echo $formatter->getMessage();
    }
}

public function getReport5()
{
    $nombre = $this->request->getGet('nombre');

    $resultados = [];
    if ($nombre) {
        // Buscar superhéroes por nombre
        $query = "SELECT * FROM superhero WHERE superhero_name LIKE ?";
        $filas = $this->db->query($query, ['%' . $nombre . '%'])->getResultArray();

        // Obtener todos los poderes
        $powers = $this->db->table('superpower')->get()->getResultArray();
        $totalPowers = count($powers);

        // Construir resultados con poderes
        foreach ($filas as $index => $fila) {
            $attributes = [];
            $attributes['Power 1'] = $powers[($index * 2) % $totalPowers]['power_name'] ?? 'Sin poder';
            $attributes['Power 2'] = $powers[($index * 2 + 1) % $totalPowers]['power_name'] ?? 'Sin poder';

            $resultados[] = [
                'id' => $fila['id'],
                'superhero_name' => $fila['superhero_name'],
                'full_name' => $fila['full_name'],
                'alignment' => $fila['alignment_id'] ?? 'N/A',
                'attributes' => $attributes
            ];
        }
    }

    return view('reportes/reporte5', [
        'resultados' => $resultados,
        'publisher' => $nombre,
        'isPdf' => false
    ]);
}

public function pdfReporte5()
{
    $nombre = $this->request->getGet('nombre');

    if (!$nombre) {
        return redirect()->back()->with('error', 'Debe ingresar un nombre de superhéroe.');
    }

    // Buscar superhéroes por nombre
    $query = "SELECT * FROM superhero WHERE superhero_name LIKE ?";
    $filas = $this->db->query($query, ['%' . $nombre . '%'])->getResultArray();

    // Obtener todos los poderes
    $powers = $this->db->table('superpower')->get()->getResultArray();
    $totalPowers = count($powers);

    // Construir resultados con poderes
    $resultados = [];
    foreach ($filas as $index => $fila) {
        $attributes = [];
        $attributes['Power 1'] = $powers[($index * 2) % $totalPowers]['power_name'] ?? 'Sin poder';
        $attributes['Power 2'] = $powers[($index * 2 + 1) % $totalPowers]['power_name'] ?? 'Sin poder';

        $resultados[] = [
            'id' => $fila['id'],
            'superhero_name' => $fila['superhero_name'],
            'full_name' => $fila['full_name'],
            'alignment' => $fila['alignment_id'] ?? 'N/A',
            'attributes' => $attributes
        ];
    }

    // Preparar datos para PDF
    $data = [
        'resultados' => $resultados,
        'publisher' => $nombre,
        'isPdf' => true,
        'estilos' => view('reportes/estilos')
    ];

    $html = view('reportes/reporte5', $data);

    try {
        $html2PDF = new \Spipu\Html2Pdf\Html2Pdf('P', 'A4', 'es', true, 'UTF-8', [10,10,10,10]);
        $html2PDF->writeHTML($html);

        $this->response->setHeader('Content-Type', 'application/pdf');
        $html2PDF->output('Superheroes_' . str_replace(' ', '_', $nombre) . '.pdf');
    } catch (\Spipu\Html2Pdf\Exception\Html2PdfException $e) {
        if (isset($html2PDF)) {
            $html2PDF->clean();
        }
        $formatter = new \Spipu\Html2Pdf\Exception\ExceptionFormatter($e);
        echo $formatter->getMessage();
    }
}



public function testDbConnection()
{
    try {
        $db = \Config\Database::connect();
        $result = $db->query("SHOW TABLES LIKE 'superhero_power'")->getResultArray();

        if (!empty($result)) {
            echo "✅ Conexión OK. La tabla superhero_power existe.";
        } else {
            echo "❌ Conexión OK pero la tabla superhero_power NO existe.";
        }
    } catch (\Exception $e) {
        echo "❌ Error de conexión: " . $e->getMessage();
    }
}

}

