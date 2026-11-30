<?php
namespace Oran\Admin\Filters;
use Illuminate\Support\Str;

class FilterDate
{
    protected string $field;
    protected string $label;
    protected string $type = 'Date';
    protected array $options = [];
   
    public static function make(string $field): self
    {
        $instance = new self();
        $instance->field = $field;
        $instance->options['min'] = 'infinite';
        $instance->options['max'] = 'infinite';
        return $instance;
    }

    public function min($min): self
    {
        $this->options['min'] = $min;
        return $this;
    }

    public function max($max): self
    {
        $this->options['max'] = $max;
        return $this;
    }

    
    public function registerTo($generator): void
    {
  
        $b = [] ;
        $b['field'] = $this->field ;
        $b['min'] =  $this->options['min'];
        $b['max'] =  $this->options['max'];

        $queryName = Str::lower($generator->collectionUrlTemoin) . '_filters_' . Str::lower($this->field); 
       
        $generator->filters[$generator->collectionUrlTemoin][$this->field]['field'] =  $this->field;
        $generator->filters[$generator->collectionUrlTemoin][$this->field]['label'] = $this->field;
        $generator->filters[$generator->collectionUrlTemoin][$this->field]['type'] = $this->type;
        $generator->filters[$generator->collectionUrlTemoin][$this->field]['options'] = $b;
        $generator->filters[$generator->collectionUrlTemoin][$this->field]['query_name'] = $queryName;
    }

}