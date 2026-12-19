<script setup>
import AppLayout from "@/Layouts/AppLayout.vue";
import {router} from "@inertiajs/vue3";
import {useTimeAgo} from '@vueuse/core'

// Components
import Table from "@/Components/Table/Table.vue"
import SimpleButton from "@/Components/Button/SimpleButton.vue"

defineProps({
  tableData: {type: Object, default: () => ({})},
  // only the system administrator role may erase an employee for good
  canPermanentDelete: {type: Boolean, default: false},
})

/*Multi-lang*/
import Translates from "./translates"
const {tm} = Translates();

const tableHeaders = [
  {id: 'code', label: tm('term.code'), width: 'w-32'},
  {id: 'name', label: tm('term.name')},
  {id: 'department_id', label: tm('term.department')},
  {id: 'deleted_at', label: tm('term.deletedAt')},
]

const timeAgo = (time) => useTimeAgo(time).value

const permanentDelete = (employee) => {
  if (!confirm(`${employee.name ?? ''}: ${tm('action.permanentDeleteConfirm')}`)) return
  router.delete(route('employee.permanent-delete', employee.id))
}
</script>

<template>
  <app-layout :title="tm('title.deletedPage.title')" :sub-title="tm('title.deletedPage.subTitle')">
    <template #actionArea>
      <simple-button type="route" :link="route('employee.index')" color="blue">
        <font-awesome-icon icon="fa-solid fa-left-long" class="mr-2"/>
        <span v-text="$t('action.returnToList')"/>
      </simple-button>
    </template>

    <Table
        :data="tableData"
        :headers="tableHeaders"
        @restore="router.visit(route('employee.restore', $event.id))"
        @delete="permanentDelete($event)"
        :delete-action="canPermanentDelete"
        restore-action
    >
      <template #department_id="{props}">
        <span v-if="props.department" v-text="props.department.name"/>
      </template>
      <template #deleted_at="{props}">
        {{ timeAgo(props.deleted_at) }}
      </template>
    </Table>
  </app-layout>
</template>
