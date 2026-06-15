<?php 
namespace Bion\PDFTemplate;

use Exception;


abstract class DataParser{

    protected array $input =[];
    protected array $data =[];
    protected bool $injectedData = false;

    abstract protected function setInput() : void;


    public function loadInput(array $input){
        
        if(empty($input)){
            throw new Exception("Input data not sent");
        }

        if(str_ends_with($input[0], ".json")){
            if(!file_exists($input[0])){
                throw new Exception("Input not found");
            }
            return json_decode(file_get_contents($input[0]), true);
        }else{
            return json_decode($input[0], true);
        }
    }

    public function injectData(array $params=[]){
        $this->injectedData = true;
        $this->setInput();
        if(!empty($params)){
            $this->changeValues($params);
        }
        return $this;
    }   

    public function getData(){
        if(!$this->injectedData){
            $this->setInput();
        }
        return $this->data;
    }

    private function changeValues(array $params){
        foreach($params as $key => $value){
            $keys = explode(".", $key);
            $ref = &$this->data;

            foreach($keys as $k){
            
                if (!array_key_exists($k, $ref)) {
                    continue 2; // pula para o próximo parâmetro
                }

                $ref = &$ref[$k];
            }
            $ref = $value;
        }

    }


}