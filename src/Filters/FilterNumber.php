<?php
namespace Oran\Admin\Filters;
use Illuminate\Support\Str;

class FilterNumber
{
    protected string $field;
    protected string $label;
    protected string $type = 'Number';
    protected array $options = [];
   
    public static function make(string $field): self
    {
        $instance = new self();
        $instance->field = $field;
        $instance->options['min'] = 'infinite';
        $instance->options['max'] = 'infinite';
        $instance->options['step'] = 1;
        return $instance;
    }

    public function min(float $min): self
    {
        $this->options['min'] = $min;
        return $this;
    }

    public function max(float $max): self
    {
        $this->options['max'] = $max;
        return $this;
    }

    public function step(float $step): self
    {
        $this->options['step'] = $step;
        return $this;
    }

    
    public function registerTo($generator): void
    {
  
        $b = [] ;
        $b['field'] = $this->field ;
        $b['min'] =  $this->options['min'];
        $b['max'] =  $this->options['max'];
        $b['step'] =  $this->options['step'];

        $queryName = Str::lower($generator->collectionUrlTemoin) . '_filters_' . Str::lower($this->field); 

        $generator->filters[$generator->collectionUrlTemoin][$this->field]['field'] =  $this->field;
        $generator->filters[$generator->collectionUrlTemoin][$this->field]['label'] = $this->field;
        $generator->filters[$generator->collectionUrlTemoin][$this->field]['type'] = $this->type;
        $generator->filters[$generator->collectionUrlTemoin][$this->field]['options'] = $b;
        $generator->filters[$generator->collectionUrlTemoin][$this->field]['query_name'] = $queryName;
    }
 
}