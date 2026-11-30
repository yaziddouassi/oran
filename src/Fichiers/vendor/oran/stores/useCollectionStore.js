import { defineStore } from 'pinia'

export const UseCollectionStore = defineStore('collection', {
  state: () => ({
    collections: {},
    bulkActifs : {},
    sideActions : {},
    modalForms : {},
    bulks: {},
    bulkTabs: {},
    bulkOpens : {},
    modalFormList : {},
    filters : {},
  }),

  actions: {
   
      resetActionIds(cle) {  
        this.bulkTabs[cle] = []
        this.bulkOpens[cle] = 'no'
      },

       AddActionIds(cle,ide) {

        if (!this.bulkTabs[cle].includes(ide)) {
          this.bulkTabs[cle].push(ide);
        }
        
      },

      RemoveActionIds(cle,ide) {
    
        const index = this.bulkTabs[cle].indexOf(ide);
          if (index !== -1) {
                 this.bulkTabs[cle].splice(index, 1);
                }

           if(this.bulkTabs[cle].length == 0) {
           this.bulkOpens[cle] = 'no'
        }

      },

  }



})