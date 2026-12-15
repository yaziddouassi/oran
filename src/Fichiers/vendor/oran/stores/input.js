import { defineStore } from 'pinia'

export const Input = defineStore('counter', {
  state: () => ({
    form : {},
    formStart : {},
    formInfo : {},
    wizardInfo : {},
    wizardCurrent : 1,
    errors: {}, 
    formList : {},
    customActionModal: false,
    formType : '',
    urlCustomValidation : '',
    currentId : 0 ,
    isAnimated : 'off' ,
    showNavbar : false,
    showNavbar2 : false,
    menuList : {},
  }),

  actions: {
    setError(cle,err) {
      this.errors[cle] = err
    },

    resetError() {
      this.errors = {}
    },

    cancelError(cle) {
      this.errors[cle] = {}
    },

    putRecord(record) {

Object.entries(record).forEach(([key, value]) => {

if(key in this.formList[this.urlCustomValidation]['fields']) {

const tab1 = ['Text','Date','Number','Hidden','Select','Checkbox','Radio','Quill','Textarea','Signature'
  ,'SelectCollection'
];

if(tab1.includes(this.formList[this.urlCustomValidation]['fields'][key]['type'])) {

this.formList[this.urlCustomValidation]['fields'][key]['value'] = value
}

else if(this.formList[this.urlCustomValidation]['fields'][key]['type']  == 'File') {
this.formList[this.urlCustomValidation]['fields'][key]['options']['urlRecord'] = value
}

else if(this.formList[this.urlCustomValidation]['fields'][key]['type']  === 'CheckboxList'  || 
   this.formList[this.urlCustomValidation]['fields'][key]['type']  === 'Repeater' ||
  this.formList[this.urlCustomValidation]['fields'][key]['type']  === 'MultiSelectCollection') {

  const data = new Proxy(
  JSON.parse(value),
  {}
);
  this.formList[this.urlCustomValidation]['fields'][key]['value'] = data
}

else if(this.formList[this.urlCustomValidation]['fields'][key]['type']  === 'MultipleFile') {

 const data = new Proxy(
 JSON.parse(value) ,
  {}
);

 this.formList[this.urlCustomValidation]['fields'][key]['options']['existingFiles'] = data

}

  }
});

    },
   

  }



})