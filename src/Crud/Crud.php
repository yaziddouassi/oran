<?php

namespace Oran\Admin\Crud;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Inertia\Inertia;

class Crud 
{
    public array $formList  = [];
    public array $formListServer = [];
    public $record = null;

    public $collections = [] ;
    public $permissions = [] ;
    public $filters = [] ;
    public $bulkActifs = [] ;
    public $bulks = [] ;
    public $bulkTabs = [] ;
    public $bulkOpens = [] ;
    public $modalFormList = [] ;
    public $sideActions = [];
    public $modalForms = [];

    public string $customActionUrlTemoin = '';
    public string $collectionUrlTemoin = '';

    private array $arrayTypes1 = ['Text', 'Date', 'Number', 'Hidden', 'Select', 'Radio', 'Textarea', 'Signature',
    'SelectCollection','MultiSelectCollection'];
    private array $arrayTypes2 = ['Quill'];
    private array $arrayTypes4 = ['File','FileEdit'];
    private array $arrayTypes5 = ['MultipleFile','MultipleFileEdit'];
    private array $arrayTypes6 = ['CheckboxList'];
    private array $arrayTypes7 = ['Checkbox'];
    private array $arrayTypes8 = ['Password'];
    private array $arrayTypes9 = ['Repeater'];

    public function __construct()
    {
    

    }


     public function addForm(array $settings): self
    {
       
        $urlTemp = $settings['className'] . '-fonction-' .  $settings['action'];
       
        $url = encrypt($urlTemp);
        $this->formList[$url]['collection'] = '';
        $this->formList[$url]['fields'] = [];
        $this->formList[$url]['idForm'] = $settings['idForm'];
        $this->formList[$url]['info'] = $settings;
        $this->formList[$url]['info']['formType'] = 'creator';
        $this->formList[$url]['info']['modalWidth'] = '580px';
        $this->formList[$url]['info']['grid'] = ['sm' =>  1 , 'md' => 2 , 'lg' => 2 , 'xl' => 2];
        $this->formList[$url]['info']['wizardActive'] = 'no';
        $this->formList[$url]['info']['wizard'] = [];
        $this->formList[$url]['info']['wizardCurrent'] = 1;

        $this->formList[$url]['info']['createOther'] = 'yes';
        $this->formList[$url]['info']['updateAndStay'] = 'no';
        $this->formList[$url]['info']['createLabel'] = 'Create';
        $this->formList[$url]['info']['createOtherLabel'] = 'CreateOther';
        $this->formList[$url]['info']['updateLabel'] = 'Update';
        $this->formList[$url]['info']['updateAndStayLabel'] = 'Update And Stay';
        $this->formList[$url]['info']['routeToRedirect'] = '';
       
        $this->formList[$url]['info']['isAnimated'] = 'off'; 
        $this->formList[$url]['info']['createMessage'] = 'Record created'; 
        $this->formList[$url]['info']['updateMessage'] = 'Record updated';
        $this->customActionUrlTemoin = $url ;
        $this->permissions[$url] = $settings['permissions'] ;
       
        $this->formListServer[$urlTemp] = $this->formList[$url];
        unset($this->formList[$url]['info']['permissions']);
        return $this;
    }


    public function addCollectionForm(array $settings): self
    {
       
        $urlTemp = $settings['className'] . '-fonction-' .  $settings['action'];
        $url = encrypt($urlTemp);
        $this->formList[$url]['collection'] = $this->collectionUrlTemoin;
        $this->formList[$url]['fields'] = [];
        $this->formList[$url]['idForm'] = '';
        $this->formList[$url]['info'] = $settings;
        $this->formList[$url]['info']['formType'] = 'creator';
        $this->formList[$url]['info']['modalWidth'] = '580px';
        $this->formList[$url]['info']['grid'] = ['sm' =>  1 , 'md' => 2 , 'lg' => 2 , 'xl' => 2];
        $this->formList[$url]['info']['wizardActive'] = 'no';
        $this->formList[$url]['info']['wizard'] = [];
        $this->formList[$url]['info']['wizardCurrent'] = 1;

        $this->formList[$url]['info']['createOther'] = 'yes';
        $this->formList[$url]['info']['updateAndStay'] = 'no';
        $this->formList[$url]['info']['createLabel'] = 'Create';
        $this->formList[$url]['info']['createOtherLabel'] = 'CreateOther';
        $this->formList[$url]['info']['updateLabel'] = 'Update';
        $this->formList[$url]['info']['updateAndStayLabel'] = 'Update And Stay';
        $this->formList[$url]['info']['routeToRedirect'] = '';
       
        $this->formList[$url]['info']['isAnimated'] = 'off'; 
        $this->formList[$url]['info']['createMessage'] = 'Record created'; 
        $this->formList[$url]['info']['updateMessage'] = 'Record updated';
        $this->customActionUrlTemoin = $url ;
        $this->permissions[$url] = $settings['permissions'] ;
        $this->formListServer[$urlTemp] = $this->formList[$url];
        unset($this->formList[$url]['info']['permissions']);


        
        $settings['url'] = $url;
        $this->modalForms[$this->collectionUrlTemoin][$url] = $settings;
        unset($this->modalForms[$this->collectionUrlTemoin][$url]['permissions']);
        unset($this->modalForms[$this->collectionUrlTemoin][$url]['className']); 
        
        return $this;
    }

     public function addRecordForm(array $settings): self
    {
        $urlTemp = $settings['className'] . '-fonction-' .  $settings['action'];
       
        $url = encrypt($urlTemp);
        $this->formList[$url]['collection'] = '';
        $this->formList[$url]['fields'] = [];
        $this->formList[$url]['idForm'] = '';
        $this->formList[$url]['info'] = $settings;
        $this->formList[$url]['info']['formType'] = 'creator';
        $this->formList[$url]['info']['modalWidth'] = '580px';
        $this->formList[$url]['info']['grid'] = ['sm' =>  1 , 'md' => 2 , 'lg' => 2 , 'xl' => 2];
        $this->formList[$url]['info']['wizardActive'] = 'no';
        $this->formList[$url]['info']['wizard'] = [];
        $this->formList[$url]['info']['wizardCurrent'] = 1;

        $this->formList[$url]['info']['createOther'] = 'yes';
        $this->formList[$url]['info']['updateAndStay'] = 'no';
        $this->formList[$url]['info']['createLabel'] = 'Create';
        $this->formList[$url]['info']['createOtherLabel'] = 'CreateOther';
        $this->formList[$url]['info']['updateLabel'] = 'Update';
        $this->formList[$url]['info']['updateAndStayLabel'] = 'Update And Stay';
        $this->formList[$url]['info']['routeToRedirect'] = '';
       
        $this->formList[$url]['info']['isAnimated'] = 'off'; 
        $this->formList[$url]['info']['createMessage'] = 'Record created'; 
        $this->formList[$url]['info']['updateMessage'] = 'Record updated';
        $this->customActionUrlTemoin = $url ;
        $this->permissions[$url] = $settings['permissions'] ;
        $this->collections[$this->collectionUrlTemoin]['urlCreation'] = $url; 
       
        $this->formListServer[$urlTemp] = $this->formList[$url];
        unset($this->formList[$url]['info']['permissions']);
        return $this;
      
    }

      public function addCollection(array $options): self
    {
         if (isset($options['records']) && is_callable($options['records'])) {
               $options['records'] = ($options['records'])();
             }
        $url = encrypt($options['className']);
        $this->collectionUrlTemoin = $options['collection'] ;
        $this->collections[$this->collectionUrlTemoin] = $options;
        $this->collections[$this->collectionUrlTemoin]['className'] = $url;
        $this->collections[$this->collectionUrlTemoin]['urlCreation'] = ''; 
        $this->collections[$this->collectionUrlTemoin]['urlDirection'] = '';
        $this->collections[$this->collectionUrlTemoin]['urlDirectionInfo'] = [];
        $this->bulkTabs[$this->collectionUrlTemoin] = [];
        $this->permissions[$url] = $options['permissions'] ;
        unset($this->collections[$this->collectionUrlTemoin]['permissions']);
        return $this;
    } 

    public function urlDirection(array $urlDirection): self {
        $this->collections[$this->collectionUrlTemoin]['urlDirection'] = $urlDirection['url'];
        $this->collections[$this->collectionUrlTemoin]['urlDirectionInfo'] = $urlDirection;
        return $this;
    }

    public function addCollectionBulk(array $options): void
    {
        $url = $options['className'] . '-fonction-' .  $options['action'];
        $urlTemp = encrypt($url);
        $options['url'] = $urlTemp;
        $this->bulks[$this->collectionUrlTemoin][$urlTemp] = $options;
        $this->permissions[$urlTemp] = $options['permissions'] ;
        unset($this->bulks[$this->collectionUrlTemoin][$urlTemp]['permissions']);
        unset($this->bulks[$this->collectionUrlTemoin][$urlTemp]['className']);
    }

     public function addSideAction(array $options): void
    {
        $url = $options['className'] . '-fonction-' .  $options['action'];
        $urlTemp = encrypt($url);
        $options['url'] = $urlTemp;
        $this->sideActions[$this->collectionUrlTemoin][$urlTemp] = $options;
        $this->permissions[$urlTemp] = $options['permissions'] ;
        unset($this->sideActions[$this->collectionUrlTemoin][$urlTemp]['permissions']);
        unset($this->sideActions[$this->collectionUrlTemoin][$urlTemp]['className']);
    }

     public function addModalForm(array $options): void
    {
       
    }


    public function filterList(array $fields): void
    {
        foreach ($fields as $field) {
            $field->registerTo($this);
        }
    }

     public function form(array $fields): self
    {
        foreach ($fields as $field) {
            $field->registerToCustomAction($this);
        }
        $this->formListServer[decrypt($this->customActionUrlTemoin)] = $this->formList[$this->customActionUrlTemoin];
        return $this;
    }

     public function wizard(array $wizard): self
    {
        $this->formList[$this->customActionUrlTemoin]['info']['wizard'] = $wizard;
        $this->formList[$this->customActionUrlTemoin]['info']['wizardActive'] = 'yes';
        $this->formListServer[decrypt($this->customActionUrlTemoin)] = $this->formList[$this->customActionUrlTemoin];
        return $this;
    }

     public function onUpdate(): self
    {
        $this->formList[$this->customActionUrlTemoin]['info']['formType'] = 'updator';
        return $this;
    }

     public function wizardCreator(array $wizard): self
    {
        $this->formList[$this->customActionUrlTemoin]['info']['formType'] = 'wizardCreator';
        $this->formList[$this->customActionUrlTemoin]['info']['wizard'] = $wizard;
        $this->formList[$this->customActionUrlTemoin]['info']['wizardActive'] = 'yes';
        $this->formListServer[decrypt($this->customActionUrlTemoin)] = $this->formList[$this->customActionUrlTemoin];
        return $this;
    }

     public function wizardUpdator(array $wizard): self
    {
        $this->formList[$this->customActionUrlTemoin]['info']['formType'] = 'wizardUpdator';
        $this->formList[$this->customActionUrlTemoin]['info']['wizard'] = $wizard;
        $this->formList[$this->customActionUrlTemoin]['info']['wizardActive'] = 'yes';
        $this->formListServer[decrypt($this->customActionUrlTemoin)] = $this->formList[$this->customActionUrlTemoin];
        return $this;
    }

     public function redirectToUrl($route) {

        $this->formList[$this->customActionUrlTemoin]['info']['routeToRedirect'] = $route;
        $this->formListServer[decrypt($this->customActionUrlTemoin)] = $this->formList[$this->customActionUrlTemoin];
        return $this;
    } 

     public function updateRecord(Request $request): void
    {
        $formKey = $request->oranFormKey4R4RD9448RK48K4RFRFIRUddjeddnszusnideddjskeje ;
        $url = decrypt($formKey);

        foreach ($request->all() as $key => $value) {
            if (!array_key_exists($key, $this->formListServer[$url]['fields'])) {
                continue;
            }

            $field = $this->formListServer[$url]['fields'][$key];
            
            if (!$field || $field['options']['noDatabase'] === 'yes') {
                continue;
            }

            $this->processFieldValue($key, $value, $field, $request);
        }
    }


    public function createRecord(Request $request) {
       $this->updateRecord($request);
    }

     private function processFieldValue(string $key, $value, array $field, Request $request): void
    {
        $type = $field['type'];

        if (in_array($type, array_merge($this->arrayTypes1, $this->arrayTypes2))) {
            $this->record[$key] = $value;
        }
        elseif (in_array($type, $this->arrayTypes6)) {
            $this->record[$key] = is_array($value) 
                ? json_encode($value) 
                : json_encode(explode(',', $value));
        }
        elseif (in_array($type, $this->arrayTypes7)) {
            $this->record[$key] = $value === 'true';
        }
        elseif (in_array($type, $this->arrayTypes8)) {
            if ($value) {
                $this->record[$key] = Hash::make($value);
            }
        }
        elseif (in_array($type, $this->arrayTypes9)) {
            $this->processRepeaterField($key, $value, $field);
        }
        elseif (in_array($type, $this->arrayTypes4)) {
            $this->processFileField($key, $field, $request);
        }
        elseif (in_array($type, $this->arrayTypes5)) {
            $this->processMultipleFileField($key, $value, $field, $request);
        }
    }


    private function processRepeaterField(string $key, $value, array $field): void
    {
        $cleanedRepeater = [];
        $allowedTypes = ['Text', 'Date', 'Number', 'Hidden', 'Select', 'Radio', 'Textarea', 'Quill', 'Checkbox'];

        foreach ($value as $repeaterItem) {
            $cleanedItem = [];

            foreach ($repeaterItem as $subKey => $subValue) {
                $subType = $field['fields'][$subKey]['type'] ?? null;

                if ($subType === 'CheckboxList') {
                    $cleanedItem[$subKey] = is_array($subValue) 
                        ? $subValue 
                        : explode(',', $subValue);
                }
                elseif (in_array($subType, $allowedTypes)) {
                    $cleanedItem[$subKey] = $subValue ?? '';
                }
            }

            $cleanedRepeater[] = $cleanedItem;
        }

        $this->record[$key] = json_encode($cleanedRepeater);
    }

     private function processFileField(string $key, array $field, Request $request): void
    {
        if (!$request->hasFile($key)) {
            return;
        }

        $dossier = $field['options']['folder'];
        $dossierStorage = 'uploads/' . $dossier;
        $file = $request->file($key);
        $uniqueName = Str::uuid() . '.' . $file->getClientOriginalName();
        $file->storeAs($dossierStorage, $uniqueName, config('oran.storage_disk'));
        $this->record[$key] = $dossierStorage . '/' . $uniqueName;
    }

    private function processMultipleFileField(string $key, $value, array $field, Request $request): void
    {
        $tab1 = json_decode($request->input($key . '_newtab'), true) ?? [];
        $dossier = $field['options']['folder'];
        $dossierStorage = 'uploads/' . $dossier;

        if ($value) {
            foreach ($value as $file) {
                $uniqueName = Str::uuid() . '.' . $file->getClientOriginalName();
                $path = $file->storeAs($dossierStorage, $uniqueName, config('oran.storage_disk'));
                $tab1[] = $path;
            }
        }

        $this->record[$key] = json_encode($tab1);
    }

    public function initAll(): array {
      
      $userPermissions = auth()->user()->getAllPermissions()->pluck('name')->all();
      
       foreach ($this->permissions as $url => $required) {
           $urlBis = decrypt($url);
          if (empty($required)) {
            continue;
        }
          
          foreach ($this->sideActions as $cle1 => $sideActions) {
           
             foreach ($sideActions as $cle2 => $sideAction) {
                 if($url == $cle2) {
                    if (empty(array_intersect($required, $userPermissions))) {
                      unset($this->sideActions[$cle1][$cle2]);
                    }
                 }
             }
          }

     }

      foreach ($this->permissions as $url => $required) {
           $urlBis = decrypt($url);
          if (empty($required)) {
            continue;
        }

          foreach ($this->modalForms as $cle3 => $modalForms) {
             
             foreach ($modalForms as $cle4 => $bulk) {
                 if($url == $cle4) {
                  
                    if (empty(array_intersect($required, $userPermissions))) {
                      unset($this->modalForms[$cle3][$cle4]);
                    }
                 }
             }
          }

     }

      foreach ($this->permissions as $url => $required) {
           $urlBis = decrypt($url);
          if (empty($required)) {
            continue;
        }

          foreach ($this->bulks as $cle3 => $bulks) {
             
             foreach ($bulks as $cle4 => $bulk) {
                 if($url == $cle4) {
                  
                    if (empty(array_intersect($required, $userPermissions))) {
                      unset($this->bulks[$cle3][$cle4]);
                    }
                 }
             }
          }

     }



     foreach ($this->permissions as $url => $required) {

        foreach ( $this->collections as $cle1 => $collection) {
           $urlBis = decrypt($url);
        if (empty($required)) {
            continue;
        }
         
         if ($this->collections[$cle1]['className'] == $url) {
              if (empty(array_intersect($required, $userPermissions))) {
              unset($this->collections[$cle1],$this->bulks[$cle1],$this->bulkTabs[$cle1],
              $this->permissions[$url],$this->filters[$cle1],$this->sideActions[$cle1],
              $this->modalForms[$cle1]);
        }
         }
       
     }
         
     }


      foreach ($this->permissions as $url => $required) {
           $urlBis = decrypt($url);
        if (empty($required)) {
            continue;
        }

        // Si l'utilisateur n'a AUCUNE des permissions demandées => on supprime la clé
        if (empty(array_intersect($required, $userPermissions))) {
            unset($this->formList[$url], $this->permissions[$url],$this->formListServer[$urlBis]);
        }
     }
 

     foreach ($this->formList as $key => $form) {
            $urlBis = decrypt($key);
            if($form['collection'] != '') {
              if (!array_key_exists($form['collection'],$this->collections)) {
             unset($this->formList[$key], $this->permissions[$key],$this->formListServer[$urlBis]);  
                    }
            }
        }


    foreach ( $this->collections as $cle1 => $collection) {
         
         if($this->collections[$cle1]['urlCreation'] != '') {
           $lacle = $this->collections[$cle1]['urlCreation'] ;
           $urlBis = decrypt($lacle);
             if (!array_key_exists($lacle, $this->formList)) {
               unset($this->formList[$lacle], $this->permissions[$lacle],$this->formListServer[$urlBis]); 
                $this->collections[$cle1]['urlCreation'] = '';
               }
         }
     }

     Session::put('oranListPermissions', []);

     $array = [] ;

    foreach ($this->permissions as $url => $required) {
        foreach ($this->formList as $key => $form) {
            if($url == $key) {
              $formKey = decrypt($key);
              $array[$formKey] =  $required;
            }
        }

        foreach ($this->sideActions as $cle1 => $sideActions) {
            
             foreach ($sideActions as $cle2 => $sideAction) {
                 if($url == $cle2) {
                   $bulkKey = decrypt($cle2);
                   $array[$bulkKey] =  $required;  
                 }
             }
          }

        foreach ($this->bulks as $cle3 => $bulks) {
            
             foreach ($bulks as $cle4 => $bulk) {
                  
                 if($url == $cle4) {
                   $bulkKey = decrypt($cle4);
                   $array[$bulkKey] =  $required; 
                 }
             }
          }
 


    }



     Session::put('oranListPermissions', $array);

      return [
        'formList' => $this->formList ,
        'collections' => $this->collections ,
        'bulkActifs' => $this->bulkActifs ,
        'bulks' => $this->bulks ,
        'bulkTabs' => $this->bulkTabs ,
        'bulkOpens' => $this->bulkOpens ,
        'filters' =>$this->filters,
        'sideActions' =>$this->sideActions,
        'modalForms' => $this->modalForms ,
        'urlStorage' => config('oran.storage_url'),
      ];
     
    }
  

}