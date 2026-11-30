import { usePage } from '@inertiajs/vue3'
import { Input } from '../stores/input'
import { UseCollectionStore } from '../stores/useCollectionStore'
export function crud() {
  

  function init() {
   const page = usePage()
   const useCollectionStore = UseCollectionStore()
   const input = Input()

   input.formList = JSON.parse(JSON.stringify(page.props.crud.formList))
   input.formStart = JSON.parse(JSON.stringify(page.props.crud.formList))
   input.customActionModal = false
   input.showNavbar = false
   input.showNavbar2 = false
   useCollectionStore.collections = JSON.parse(JSON.stringify(page.props.crud.collections))
   useCollectionStore.bulkActifs = JSON.parse(JSON.stringify(page.props.crud.bulkActifs))
   useCollectionStore.bulks = JSON.parse(JSON.stringify(page.props.crud.bulks))
   useCollectionStore.bulkTabs = JSON.parse(JSON.stringify(page.props.crud.bulkTabs))
   useCollectionStore.bulkOpens = JSON.parse(JSON.stringify(page.props.crud.bulkOpens))
   useCollectionStore.filters = JSON.parse(JSON.stringify(page.props.crud.filters))
   useCollectionStore.sideActions = JSON.parse(JSON.stringify(page.props.crud.sideActions))
   useCollectionStore.modalForms = JSON.parse(JSON.stringify(page.props.crud.modalForms))
  }

  return {
    init
  }
}