import { defineStore } from 'pinia'

export const Robert = defineStore('roberto', {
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
    isAnimated : 'off' ,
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

    
   

  }



})