<?php
namespace Oran\Admin\Filters;
use Illuminate\Support\Str;

class FilterSelect
{
    protected string $field;
    protected string $label;
    protected string $type = 'Select';
    protected array $options = [];
   
    public static function make(string $field): self
    {
        $instance = new self();
        $instance->field = $field;
        return $instance;
    }

    public function contents(array $contents): self
    {
        $this->options['contents'] = $contents;
        return $this;
    }

    public function labels(array $labels): self
    {
        $this->options['labels'] = $labels;
        return $this;
    }

    public function params(array $params): self
    {
        $this->options['contents'] = $params['contents'];
        $this->options['labels'] = $params['labels'];
        return $this;
    }

    
    public function registerTo($generator): void
    {
  
        $b = [] ;
        $b['field'] = $this->field ;
        $b['contents'] =  $this->options['contents'];
        $b['labels'] =  $this->options['labels'];

        $queryName = Str::lower($generator->collectionUrlTemoin) . '_filters_' . Str::lower($this->field); 

        $generator->filters[$generator->collectionUrlTemoin][$this->field]['field'] =  $this->field;
        $generator->filters[$generator->collectionUrlTemoin][$this->field]['label'] = $this->field;
        $generator->filters[$generator->collectionUrlTemoin][$this->field]['type'] = $this->type;
        $generator->filters[$generator->collectionUrlTemoin][$this->field]['options'] = $b;
        $generator->filters[$generator->collectionUrlTemoin][$this->field]['query_name'] = $queryName;
    
    }

}