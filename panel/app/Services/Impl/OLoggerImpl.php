<?php

namespace App\Services\Impl;

use App\Services\OLogger;

class OLoggerImpl implements OLogger
{

    private $tableHeaders = array();
    private $tableRows = array();
    private $cardsArray = array();



    public function __construct()
    {
        echo '
            <!doctype html>
            <html lang="en">
            <head>
                <meta charset="utf-8">
                <meta name="viewport" content="width=device-width, initial-scale=1">
                <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"  rel="stylesheet" />
                <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap" rel="stylesheet" />
                <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
                <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.3.2/mdb.min.css"  rel="stylesheet" />
                <style>
                    table th, table td{
                        padding: 5px 10px !important;
                    }
                    .bg-light-success{  background:  #d1e7dd !important; }
                    .bg-light-danger{  background:  #f8d7da !important; }
                    .bg-light-primary{  background:  #cfe2ff !important;}
                    .bg-light-info{  background:  #cff4fc !important;}
                    .bg-light-secondary{  background:  #e2e3e5 !important;}
                    .bg-light-warning{  background:  #fff3cd !important;}
                    .bg-light-dark{   background:  #ced4da !important; }
                    .bg-light-light{   background:  #fcfcfd !important;}
                    .text-light-success{  background:  #d1e7dd !important; }
                    .text-light-danger{  background:  #f8d7da !important; }
                    .text-light-primary{  background:  #cfe2ff !important;}
                    .text-light-info{  background:  #cff4fc !important;}
                    .text-light-secondary{  background:  #e2e3e5 !important;}
                    .text-light-warning{  background:  #fff3cd !important;}
                    .text-light-dark{   background:  #ced4da !important; }
                    .text-light-light{   background:  #fcfcfd !important;}
                </style>
            </head>

            <body>

            <div class="container mt-2">
        ';
    }

    public function setTableHeader()
    {
        $this->tableHeaders = [];
        $headers = func_get_args();
        foreach ($headers as $head) {
            array_push($this->tableHeaders, '<th>' . $head . '<th>');
        }
    }

    public function tableRow()
    {
        $rows = func_get_args();

        $rowStr = '<tr>';
        foreach ($rows as $row) {
            $rowStr .= '<td>' . $row . '<td>';
        }
        $rowStr .= '</tr>';

        array_push($this->tableRows, $rowStr);
    }

    public function bulidTable($headerColor = 'dark', $striped = false, $hovered  = false)
    {
        $strips  =  $striped ? 'table-striped' : '';
        $hover =  $hovered ? " table-hover" : "";

        $table = '<table class="table ' . $strips . ' ' . $hover . '">
                <thead class="table-' . $headerColor . '">';

        $table .= "<tr>";
        foreach ($this->tableHeaders as $head) {
            $table .= $head;
        }
        $table .= "</tr>";
        $table .= '</thead> ';
        $table .= '<tbody>';

        foreach ($this->tableRows as $row) {
            $table .= $row;
        }
        $table .= '</tbody>';
        $table .= ' </table>';

        echo $table;
        $this->tableHeaders = [];
        $this->tableRows = [];
    }

    public function alert($color, $message)
    {
        echo ' <div class="alert alert-' . $color . '" role="alert">
           ' . $message . '
            </div>';
    }

    public function error($message)
    {
        echo ' <div class="alert alert-danger" role="alert">
           ' . $message . '
            </div>';
    }

    public function success($message)
    {
        echo ' <div class="alert alert-success" role="alert">
           ' . $message . '
            </div>';
    }

    public function warning($message)
    {
        echo ' <div class="alert alert-warning" role="alert">
           ' . $message . '
            </div>';
    }

    public function info($message)
    {
        echo ' <div class="alert alert-info" role="alert">
           ' . $message . '
            </div>';
    }

    public function primary($message)
    {
        echo ' <div class="alert alert-primary" role="alert">
           ' . $message . '
            </div>';
    }

    public function startOLogger()
    {
        echo '
        </div>
            <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
            <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.3.2/mdb.umd.min.js" ></script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
         </body>
        </html>
        ';
    }

    public function card($message, $valuesArray)
    {

        $card  =  '<div class="card my-3" style="width: 18rem;">
                <div class="card-body pb-0">
                    <h5 class="card-title">' . $message . '</h5>
                    <table class="table">
                    <tbody>
                    ';

        foreach ($valuesArray as $key => $value) {
            $card .= '<tr>
                        <th class="text-start border-0">' . $key . ' </th>
                        <td class="text-center fw-bold  border-0">:</td>
                        <td class="text-end  border-0">' . $value . '</td>
                      </tr> ';
        }
        $card .= ' </tbody>
                  </table></div>
                </div>';

        echo $card;
    }

    public function valueCard($key, $value, $background = "light", $border = "0", $keycolor = "dark", $valuecolor = "-1")
    {

        $valuecolor = $valuecolor == "-1" ? $keycolor : $valuecolor;

        $card  =  '<div class="card my-3" style="width: 18rem;;">
        <div class="card-body  border-' . $border . '  bg-' . $background . '" >
           <div class="d-flex justify-content-between">
            <h5 class="card-title mb-0 text-' . $keycolor . '" >' . $key . '</h5>
            <span class=" text-' . $valuecolor . '">' . $value . '</span>
           </div>
            </div>
        </div>';

        echo $card;
    }

    public function groupCard($message, $valuesArray)
    {
        $card  =  '<div class="card h-100 w-100" >
        <div class="card-body pb-0">
            <h5 class="card-title">' . $message . '</h5>
            <table class="table">
            <tbody>
            ';

        foreach ($valuesArray as $key => $value) {
            $card .= '<tr>
                            <th class="text-start border-0">' . $key . ' </th>
                            <td class="text-center fw-bold  border-0">:</td>
                            <td class="text-end  border-0">' . $value . '</td>
                        </tr> ';
        }
        $card .= ' </tbody>
                    </table></div>
                    </div>';



        array_push($this->cardsArray, $card);
    }

    public function buildGroup($md)
    {

        $cardsGroup = '<div class="d-flex w-100 justify-content-center">
        <div class="row row-cols-1 row-cols-md-' . $md . ' my-3 g-3">';

        foreach ($this->cardsArray as $card) {
            $cardsGroup .= ' <div class="col d-flex justify-content-center">' . $card . '</div>';
        }

        $cardsGroup .= '</div>
        </div>';
        echo $cardsGroup;
        $this->cardsArray = [];
    }
}
