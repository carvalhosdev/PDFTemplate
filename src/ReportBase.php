<?php 
namespace Bion\PDFTemplate;

use DOMDocument;
use Exception;
use Mpdf\Mpdf;


abstract class ReportBase extends Mpdf
{
    protected array $reportPages  = [];
    protected array $cssPages = [];
    protected array $variables = [];

    abstract protected function buildPages() : void;


    public function __construct(array $args=[]) {
         parent::__construct($args);
    }

    /**
     * Captura as variaveis para preencher os espaços no documento HTML
     *
     * @param array $variables
     * @return ReportBase
    */
    public function setVariables(array $variables) : ReportBase
    {
        if(empty($variables)){
            throw new Exception("Variables not setted");
        }
        if(isset($variables[0]) && str_ends_with($variables[0], ".json")){
            if(!file_exists($variables[0])){
                throw new Exception("Json file not found");
            }
            $this->variables = json_decode(file_get_contents($variables[0]), true);
        }else{
          
            $this->variables = $variables;
        }

        return $this;
    }

    /**
     * Captura o caminho do arquivo html e faz uma leitura do conteudo
     *
     * @param string $file
     * @return string
     * @throws Exception
    */
    protected function loadHtml(string $file) : string{

        if(!file_exists($file)){
            throw new \Exception("Template HTML not found: {$file}");
        }
        return file_get_contents($file);
    }
    
    /**
     * Captura o caminho do arquivo css e faz uma leitura do conteudo
     *
     * @param string $cssParam path do caminho com .css
     * @param string $cssParam path do caminho do proprio template (caso for fazer estilos diferentes)
     * @param string $cssParam apenas o estilo css e suas propriedades
     * @return string
     * @throws Exception
    */
    public function loadCss(string $cssParam) : string{
        if(substr($cssParam, -4) === '.css'){
            if(!file_exists($cssParam)){    
                throw new Exception("CSS file not found: {$cssParam}");
            } 
            return file_get_contents($cssParam);
        }else if(substr($cssParam, -5) === '.html'){
            $css = preg_replace('/\.html$/', '.css', $cssParam);
             if(!file_exists($css)){    
                throw new Exception("CSS file not found: {$cssParam}");
            } 
            return file_get_contents($css);
        }else{
            return $cssParam;
        }
    }

    /**
     * Faz leitura do arquivo HTML como string e substitui os valores, caso exista a chave {{key}}
     *
     * @param string $html
     * @return string
    */
    protected function render(string $html): string
    {
        foreach($this->variables as $key => $value){
            $value = is_string($value) ? (string) $value : $value;
            if(is_array($value)){
                $flatten = flattenArray([$key => $value]);

                foreach($flatten as $subKey => $fValue){
                    $html = str_replace(
                        '{{' . $subKey . '}}',
                        $fValue,
                        $html
                    );
                    
                }

            }else{
                $html = str_replace(
                    '{{' . $key . '}}',
                    $value,
                    $html
                );

                   // var_dump($value);

            }
        }

   
        return $html;
    }


    /**
     * Monta a pagina com os valores setados e adiciona na variavel pelo metodo abstrato, implementado no cliente
     *
     * @return array
    */
    public function getPages() : array
    {
        $this->buildPages();
        return $this->reportPages;
    }

    /**
     * Monta todo arquivo HTML dentro MPDF
     *
     * @return ReportBase
    */
    public function pdf() : ReportBase
    {
        $this->getPages();
        $this->body();
        return $this;
    }


    /**
     * Força o download do arquivo PDF
     *
     * @param string $filename
     * @return void
     * @throws Exception
    */
    public function download(string $filename) :void{
        if(empty($filename)){
            throw new Exception("Filename is required");
        }
        $this->Output($filename,  \Mpdf\Output\Destination::DOWNLOAD);
    }


    /**
     * Faz a visualização em tela do arquivo PDF
     *
     * @return void
    */
    public function view() : void{
        $this->Output();
    }


    /**
     * Faz a gravação do arquivo PDF
     *
     * @param string $filename
     * @return void
     * @throws Exception
    */
    public function file(string $filename){
         if(empty($filename)){
            throw new Exception("Filename is required");
        }
        $this->Output($filename,  \Mpdf\Output\Destination::FILE);
    }


    /**
     * Faz o retorno em string do arquivo PDF
     *
     * @return string
    */
    public function data(): string
    {
        return $this->Output("",  \Mpdf\Output\Destination::STRING_RETURN);
    }

     /**
     * Monta o PDF e CSS no MPDF, para geração do arquivo
     *
     * @return void
     * @throws \Mpdf\MpdfException
     * @throws Exception
    */
    private function body(): void
    {
       if(empty($this->reportPages)){
            throw new Exception("Error, html page not found");
       }
       foreach($this->reportPages as $key => $html){
            $this->WriteHTML($this->cssPages[$key], \Mpdf\HTMLParserMode::HEADER_CSS);
            $html = $this->sanitizeHtml($html);
            //$this->WriteHTML($html);
            $this->WriteHTML($html);
       }
    }

    /**
     * Verifica se o arquivo está dentro das conformidades para geração do PDF
     *
     * @return string
    */
    private function sanitizeHtml(string $html) : string
    {
        libxml_use_internal_errors(true);
        $dom = new DOMDocument();
        $dom->loadHTML(mb_convert_encoding($html, 'UTF-8'), LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        return $dom->saveHTML();
    }

}   