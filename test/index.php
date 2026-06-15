<?php 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . "/../vendor/autoload.php";

use Bion\PDFTemplate\DataFormatter;
use Bion\PDFTemplate\ReportBase;




class Notafiscal extends ReportBase
{
     public function __construct() {
            parent::__construct([
                'margin_left'   => 6,
                'margin_right'  => 6,
                'margin_top'    => 6,
                'margin_bottom' => 6,
            ]);
            
        }

        protected function buildPages(): void
        {
            $templates = [
                __DIR__ . "/PDFTemplates/nota_1.html",
                __DIR__ . "/PDFTemplates/nota_2.html"
            ];

            $css = __DIR__ .  "/PDFTemplates/nota_fiscal.css";

            foreach($templates as $template)    {
                $html = $this->loadHtml($template);

                $this->reportPages[] = $this->render($html);
                $this->cssPages[] = $this->loadCss($css);
            }     
        }
}


class NotaFiscalFormatter extends DataFormatter{

   protected function setInput(): void
   {
        $input = [
            __DIR__ . "/../test/json/nota.json"
        ];

        $this->data = $this->loadInput($input);
   }


   #[Override]
   public function getData()
   {
        $data =  parent::getData();

        return [
           "chaveNFe_inscricaoPrestador" => $data['chaveNFe']['inscricaoPrestador'],
           "chaveNFe_numeroNFe" => $data['chaveNFe']['numeroNFe'],
           "chaveNFe_codigoVerificacao" => mask($data['chaveNFe']['codigoVerificacao'],"####-####"),
           "chaveNFe_chaveNotaNacional" => $data['chaveNFe']['chaveNotaNacional'],
           "dataEmissaoNFe" => $data['dataEmissaoNFe'],
           "chaveRPS" => $data['chaveRPS'],
           "cpfcnpjPrestador" => $data['cpfcnpjPrestador'],
           "razaoSocialPrestador" => $data['razaoSocialPrestador'],
           "enderecoPrestador" => $data['enderecoPrestador'],
           "valorServicos" => $data['valorServicos'],
           "valorDeducoes" => $data['valorDeducoes'],
           "valorPIS" => $data['valorPIS'],
           "valorCOFINS" => $data['valorCOFINS'],
           "valorINSS" => $data['valorINSS'],
           "valorIR" => $data['valorIR'],
           "valorCSLL" => $data['valorCSLL'],
           "valorISS" => $data['valorISS'],
           "valorCredito" => $data['valorCredito'],
           "codigoServico" => $data['codigoServico'],
           "aliquotaServicos" => $data['aliquotaServicos'],
           "cpfcnpjTomador" => $data['cpfcnpjTomador'],
           "inscricaoMunicipalTomador" => $data['inscricaoMunicipalTomador'],
           "razaoSocialTomador" => $data['razaoSocialTomador'],
           "enderecoTomador" => $data['enderecoTomador'],
           "emailTomador" => $data['emailTomador'],
           "discriminacao" => implode("<br>", explode("\n", $data['discriminacao'])),
           "fonteCargaTributaria" => $data['fonteCargaTributaria'],
           "codigoCEI" => $data['codigoCEI'],
           "matriculaObra" => $data['matriculaObra'],
        ];
   }

}


$data = (new NotaFiscalFormatter())->getData();
var_dump($data);
die;



$report = (new Notafiscal())
    ->setVariables($data)
    ->pdf()->view();




// $report = (new Notafiscal())
//     ->setVariables([
//         __DIR__ . "/json/nota.json"
//     ])
//     ->pdf()->view();


