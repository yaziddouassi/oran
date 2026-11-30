<?php
namespace Oran\Admin\Filters;
use Illuminate\Support\Str;

class FilterCheckbox
{
    protected string $field;
    protected string $label;
    protected string $type = 'Checkbox';
   
    public static function make(string $field): self
    {
        $instance = new self();
        $instance->field = $field;
        return $instance;
    }

    
    public function registerTo($generator): void
    {
  
        $b = [] ;
        $b['field'] = $this->field ;

        $queryName = Str::lower($generator->collectionUrlTemoin) . '_filters_' . Str::lower($this->field); 
       
        $generator->filters[$generator->collectionUrlTemoin][$this->field]['field'] =  $this->field;
        $generator->filters[$generator->collectionUrlTemoin][$this->field]['label'] = $this->field;
        $generator->filters[$generator->collectionUrlTemoin][$this->field]['type'] = $this->type;
        $generator->filters[$generator->collectionUrlTemoin][$this->field]['options'] = $b;
        $generator->filters[$generator->collectionUrlTemoin][$this->field]['query_name'] = $queryName; 
    }
}