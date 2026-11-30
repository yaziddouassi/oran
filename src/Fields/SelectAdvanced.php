<?php
namespace Oran\Admin\Fields;

class SelectAdvanced
{
    protected string $field;
    protected string $model;
    protected string $type = 'SelectCollection';
    protected string $colonneContent = 'id';
    protected string $colonneLabel = 'id';
    protected $queryList = [];
    protected string $querySearch ;
    public $limit = 10;
    protected $records ;
    protected $contents = [];
    protected $labels = [];
    protected $defaultValue = '';
    protected $label = '';
    protected $noDatabase = 'no';
    protected $readOnly = 'no';
    protected $colSpan = ['sm' =>  1 , 'md' => 1 , 'lg' => 1 , 'xl' => 1];

    public static function make(array $settings): self
    {
        $instance = new self();
        $instance->field = $settings['field'];
        $instance->model = $settings['model'];
      
        $instance->label = ucfirst($settings['field']); 
        return $instance;
    }

    public function label(string $label): self
    {
        $this->label = $label;
        return $this;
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

      public function readOnly(): self
    {
        $this->readOnly = 'yes';
        return $this;
    }

       public function colSpan(array $colSpan): self
    {
        $this->colSpan = $colSpan;
        return $this;
    }

    
       public function where($champ,$valeur): self
    {
        $this->queryList[$champ] = $valeur;

         $query = $this->model::query();

          foreach ($this->queryList as $field => $value) {
             $query->where($field, $value);
          }

         $query->limit($this->limit) ;
         $this->records = $query->get() ; 

         $this->contents = $this->records->pluck('id')->toArray() ;
         $this->labels =   $this->records->pluck($this->field)->toArray() ;
     
        return $this;
    }


        public function pluck($colonneContent,$colonneLabel)
    {
        $this->colonneContent = $colonneContent;
        $this->colonneLabel = $colonneLabel ;
         return $this;

    }

       public function searchValue(string $querySearch)
    {
         $this->querySearch = $querySearch ;
         return $this;
    }  


        public function getRecords()
    {
        
         $query = $this->model::query();

          foreach ($this->queryList as $field => $value) {
             $query->where($field, $value);
          }

         $query->limit($this->limit) ;
         $this->records = $query->get() ; 

         $this->contents = $this->records->pluck($this->colonneContent)->toArray() ;
         $this->labels =   $this->records->pluck($this->colonneLabel)->toArray() ;

    }


     public function registerToCustomAction($generator): void
    {
        $this->getRecords();
        $generator->formList[$generator->customActionUrlTemoin]['fields'][$this->field]['field'] = $this->field;
        $generator->formList[$generator->customActionUrlTemoin]['fields'][$this->field]['type'] = $this->type;
        $generator->formList[$generator->customActionUrlTemoin]['fields'][$this->field]['value'] = $this->defaultValue;
        $generator->formList[$generator->customActionUrlTemoin]['fields'][$this->field]['options']['label'] = $this->label;
        $generator->formList[$generator->customActionUrlTemoin]['fields'][$this->field]['options']['defaultValue'] = $this->defaultValue;
        $generator->formList[$generator->customActionUrlTemoin]['fields'][$this->field]['options']['noDatabase'] = $this->noDatabase;
        $generator->formList[$generator->customActionUrlTemoin]['fields'][$this->field]['options']['colonneContent'] = $this->colonneContent;
        $generator->formList[$generator->customActionUrlTemoin]['fields'][$this->field]['options']['colonneLabel'] = $this->colonneLabel;
        $generator->formList[$generator->customActionUrlTemoin]['fields'][$this->field]['options']['contents'] = $this->contents;
        $generator->formList[$generator->customActionUrlTemoin]['fields'][$this->field]['options']['labels'] = $this->labels;
        $generator->formList[$generator->customActionUrlTemoin]['fields'][$this->field]['options']['queryList'] = $this->queryList;
        $generator->formList[$generator->customActionUrlTemoin]['fields'][$this->field]['options']['querySearch'] = $this->querySearch;
        $generator->formList[$generator->customActionUrlTemoin]['fields'][$this->field]['options']['readOnly'] = $this->readOnly;
        $generator->formList[$generator->customActionUrlTemoin]['fields'][$this->field]['options']['colSpan'] = $this->colSpan;
      }   


     public function repeteurToCustomAction($generator , $field) {

    $this->getRecords();
    $generator->formList[$generator->customActionUrlTemoin]['fields'][$field]['fields'][$this->field]['field'] = $this->field;
    $generator->formList[$generator->customActionUrlTemoin]['fields'][$field]['fields'][$this->field]['type'] = $this->type;
    $generator->formList[$generator->customActionUrlTemoin]['fields'][$field]['fields'][$this->field]['value'] = $this->defaultValue;
    $generator->formList[$generator->customActionUrlTemoin]['fields'][$field]['fields'][$this->field]['options']['label'] = $this->label ;
    $generator->formList[$generator->customActionUrlTemoin]['fields'][$field]['fields'][$this->field]['options']['defaultValue'] = $this->defaultValue ;
    $generator->formList[$generator->customActionUrlTemoin]['fields'][$field]['fields'][$this->field]['options']['noDatabase'] = $this->noDatabase ;
    $generator->formList[$generator->customActionUrlTemoin]['fields'][$field]['fields'][$this->field]['options']['colonneContent'] = $this->colonneContent ;
    $generator->formList[$generator->customActionUrlTemoin]['fields'][$field]['fields'][$this->field]['options']['colonneLabel'] = $this-> colonneLabel ;
    $generator->formList[$generator->customActionUrlTemoin]['fields'][$field]['fields'][$this->field]['options']['contents'] = $this->contents ;
    $generator->formList[$generator->customActionUrlTemoin]['fields'][$field]['fields'][$this->field]['options']['labels'] = $this->labels ;
    $generator->formList[$generator->customActionUrlTemoin]['fields'][$field]['fields'][$this->field]['options']['queryList'] = $this->queryList ;
    $generator->formList[$generator->customActionUrlTemoin]['fields'][$field]['fields'][$this->field]['options']['querySearch'] = $this->querySearch ;
    $generator->formList[$generator->customActionUrlTemoin]['fields'][$field]['fields'][$this->field]['options']['readOnly'] = $this->readOnly ;
    $generator->formList[$generator->customActionUrlTemoin]['fields'][$field]['fields'][$this->field]['options']['colSpan'] = $this->colSpan ;
    if($generator->formList[$generator->customActionUrlTemoin]['fields'][$field]['options']['readOnly'] === 'yes') {
      $generator->formList[$generator->customActionUrlTemoin]['fields'][$field]['fields'][$this->field]['options']['readOnly'] = 'yes' ;
    }
    
    $generator->formList[$generator->customActionUrlTemoin]['fields'][$field]['schemaFields'][$this->field] = $this->defaultValue;


    $generator->formList[$generator->customActionUrlTemoin]['fields'][$field]['value'] = [] ;

                  for ($i=0; $i < $generator->formList[$generator->customActionUrlTemoin]['fields'][$field]['numberOflines'] ; $i++) { 
             
                    array_push($generator->formList[$generator->customActionUrlTemoin]['fields'][$field]['value'],
                     $generator->formList[$generator->customActionUrlTemoin]['fields'][$field]['schemaFields']);
  
                }


   }

}