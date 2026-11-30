<?php
namespace Oran\Admin\Fields;

class Hidden
{
    protected string $field;
    protected string $type = 'Hidden';
    protected $defaultValue = '';
    protected $noDatabase = 'no';
    protected $colSpan = ['sm' =>  1 , 'md' => 1 , 'lg' => 1 , 'xl' => 1];
    
    public static function make(string $field): self
    {
        $instance = new self();
        $instance->field = $field;
        return $instance;
    }

    public function value($value): self
    {
        $this->defaultValue = $value;
        return $this;
    }

    
    public function notInDatabase(): self
    {
        $this->noDatabase = 'yes';
        return $this;
    }

     public function registerToCustomAction($generator): void
    {

        $generator->formList[$generator->customActionUrlTemoin]['fields'][$this->field]['field'] = $this->field;
        $generator->formList[$generator->customActionUrlTemoin]['fields'][$this->field]['type'] = $this->type;
        $generator->formList[$generator->customActionUrlTemoin]['fields'][$this->field]['value'] = $this->defaultValue;
        $generator->formList[$generator->customActionUrlTemoin]['fields'][$this->field]['options']['defaultValue'] = $this->defaultValue;
        $generator->formList[$generator->customActionUrlTemoin]['fields'][$this->field]['options']['noDatabase'] = $this->noDatabase;
    }   


    public function repeteurToCustomAction($generator , $field) {
    $generator->formList[$generator->customActionUrlTemoin]['fields'][$field]['fields'][$this->field]['field'] = $this->field;
    $generator->formList[$generator->customActionUrlTemoin]['fields'][$field]['fields'][$this->field]['type'] = $this->type;
    $generator->formList[$generator->customActionUrlTemoin]['fields'][$field]['fields'][$this->field]['value'] = $this->defaultValue;
    $generator->formList[$generator->customActionUrlTemoin]['fields'][$field]['fields'][$this->field]['options']['defaultValue'] = $this->defaultValue ;
    $generator->formList[$generator->customActionUrlTemoin]['fields'][$field]['fields'][$this->field]['options']['noDatabase'] = $this->noDatabase ;
    $generator->formList[$generator->customActionUrlTemoin]['fields'][$field]['schemaFields'][$this->field] = $this->defaultValue;


    $generator->formList[$generator->customActionUrlTemoin]['fields'][$field]['value'] = [] ;

                  for ($i=0; $i < $generator->formList[$generator->customActionUrlTemoin]['fields'][$field]['numberOflines'] ; $i++) { 
             
                    array_push($generator->formList[$generator->customActionUrlTemoin]['fields'][$field]['value'],
                     $generator->formList[$generator->customActionUrlTemoin]['fields'][$field]['schemaFields']);
  
                }

   }

}