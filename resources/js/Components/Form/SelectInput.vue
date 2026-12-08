<script setup>
import {computed, nextTick, ref, watch} from "vue";
import {onKeyStroke} from "@vueuse/core";
import {
    VClosePopper,
    Dropdown
} from 'floating-vue'
import 'floating-vue/dist/style.css'

const props = defineProps({
    modelValue: {
        type: [String, Number, Date, Boolean, Object, Array],
        default: null
    },
    options: {
        type: Array,
        default: () => []
    },
    optionKey: {
        type: String,
        default: "id"
    },
    optionLabel: {
        type: String,
        default: "label"
    },
    selectText: {
        type: String,
        default: ''
    },
    emitObject: {
        type: Boolean,
        default: false
    },
    disabled: Boolean,
    // searchable: show a search box above the options (for long lists such as departments or people)
    searchable: {
        type: Boolean,
        default: false
    }
});

const emit = defineEmits(['update:modelValue', 'changed'])

const currentIndex = ref(-1);
const optionsArea = ref(null);
const dropdown = ref(null);

/*Search*/
const search = ref('');
const searchInput = ref(null);
const normalize = (value) => String(value ?? '').toLocaleLowerCase('tr');
const filteredOptions = computed(() => {
    const term = normalize(search.value).trim();
    if (!props.searchable || term.length === 0) return props.options;
    return props.options.filter(option => normalize(option[props.optionLabel]).includes(term));
})

watch(search, (value) => {
    currentIndex.value = value.trim().length > 0 ? 0 : -1;
    if (optionsArea.value) optionsArea.value.scrollTop = 0;
})

// keep showOptions in sync with the real popper state (it can also close on an outside click)
const onShow = () => {
    showOptions.value = true;
    if (!props.searchable) return;
    // floating-vue focuses the popper itself once it is shown; hand that focus over to the search box.
    nextTick(() => {
        const input = searchInput.value;
        input?.closest('.v-popper__popper')?.addEventListener('focus', () => input.focus({preventScroll: true}), {once: true});
    });
    // fallback in case the popper did not take focus
    setTimeout(() => {
        const input = searchInput.value;
        if (input && showOptions.value && document.activeElement !== input) input.focus({preventScroll: true});
    }, 200);
}

const onHide = () => {
    showOptions.value = false;
    search.value = '';
    currentIndex.value = -1;
}

onKeyStroke('ArrowDown', () => {
    if (!showOptions.value) return;
    if (currentIndex.value < filteredOptions.value.length - 1) {
        currentIndex.value = currentIndex.value + 1;
    }

    if (currentIndex.value > 0) {
        optionsArea.value.scrollTo({
            top: optionsArea.value.scrollTop + 32,
            behavior: 'smooth'
        })
    }

})

onKeyStroke('ArrowUp', () => {
    if (!showOptions.value) return;
    if (currentIndex.value > -1) {
        currentIndex.value = currentIndex.value - 1;
    }

    if (optionsArea.value.scrollTop > 0) {
        optionsArea.value.scrollTo({
            top: optionsArea.value.scrollTop - 32,
            behavior: 'smooth'
        })
    }
})

onKeyStroke('Enter', (e) => {
    if (!showOptions.value) return;
    e.preventDefault();
    select(filteredOptions.value[currentIndex.value])
    currentIndex.value = -1;
})

/*Show Options*/
const showOptions = ref();
const toggle = () => {
    showOptions.value = !showOptions.value
}

/*Selected*/
const selected = computed(() => {
    if (props.modelValue.toString().length>0) {
        if (props.emitObject) {
            return props.modelValue || {}
        } else {
            return props.options.find(i => i[props.optionKey] === props.modelValue)
        }
    } else {
        return {
            [props.optionLabel]: null
        }
    }
})

/*Select*/
const select = (option) => {
    if (option) {
        emit("update:modelValue", props.emitObject ? option : option[props.optionKey]);
        showOptions.value = false;
        // also close the popper when the option was picked with the keyboard (v-close-popper only covers clicks)
        dropdown.value?.$refs?.popper?.hide();
    }
}

/*Clear*/
const clear = () => {
    showOptions.value = false;
    emit("update:modelValue", null);
}

watch(() => props.modelValue, () => {
    emit('changed')
})
</script>

<template>
        <!--Options-->
        <Dropdown
            ref="dropdown"
            v-model="showOptions"
            placement="bottom-start"
            auto-size="min"
            :distance="4"
            popper-class="ks-select-popper"
            class="w-full"
            @apply-show="onShow"
            @apply-hide="onHide"
        >
            <!--Place holder-->
            <div @click="toggle"
                 class="flex justify-between items-center space-x-2 h-10 dark:bg-slate-900/30 border border-slate-300 dark:border-slate-600 px-4 py-2 rounded-lg cursor-pointer select-none w-full"
                 :class="{
                'opacity-50 pointer-events-none': disabled
            }">
                <div class="block overflow-hidden whitespace-nowrap">
                    <!--Placeholder-->
                    <span v-if="(typeof modelValue === 'boolean' ? false : !modelValue) || modelValue.length === 0"
                          v-text="selectText.length > 0 ? selectText : t('action.select')"></span>
                    <!--Selected-->
                    <div v-else>
                        <slot v-if="$slots.hasOwnProperty('selected')" name="selected"
                              :props="selected"></slot>
                        <slot v-else-if="$slots.hasOwnProperty('both')" name="both"
                              :props="selected"></slot>
                        <span v-else>{{ selected[optionLabel] }}</span>
                    </div>
                </div>

                <!--Trigger Icons-->
                <div class="flex items-center space-x-2">
                    <!--Clear Button-->
                    <font-awesome-icon
                        v-if="typeof modelValue === 'boolean' ? true : modelValue"
                        @click.stop="clear"
                        icon="circle-xmark"
                        class="hover:text-rose-600 active:scale-90 duration-100"/>
                    <!--Trigger-->
                    <font-awesome-icon icon="chevron-down"/>
                </div>
            </div>

            <!-- This will be the content of the popover -->
            <template #popper>
                <!--Search-->
                <div v-if="searchable" class="select-search">
                    <font-awesome-icon icon="magnifying-glass" class="text-slate-400"/>
                    <input ref="searchInput"
                           v-model="search"
                           type="text"
                           autocomplete="off"
                           class="select-search__input"
                           :placeholder="t('form.selectInput.search')"/>
                </div>
                <div v-if="searchable && filteredOptions.length === 0 && options.length > 0"
                     class="py-2 px-2 text-sm text-slate-500"
                     v-text="t('form.selectInput.noResults')"></div>
                <div v-if="filteredOptions.length > 0" class="max-h-[20rem] overflow-y-auto" ref="optionsArea">
                    <template v-for="(option,index) in filteredOptions" :key="option">
                        <div @click="select(option)"
                             v-close-popper
                             class="select-option"
                             :class="currentIndex === index ? 'select-option__active' : ''"
                        >
                            <!--Label-->
                            <div>
                                <slot v-if="$slots.hasOwnProperty('option')" name="option" :props="option"></slot>
                                <slot v-else-if="$slots.hasOwnProperty('both')" name="both" :props="option"></slot>
                                <span v-else v-text="option[optionLabel]"></span>
                            </div>

                            <!--Selected Indicator-->
                            <font-awesome-icon icon="circle-check" v-if="option[optionKey] === modelValue"/>
                        </div>
                    </template>
                </div>
            </template>
        </Dropdown>
</template>

<style scoped>
@reference "../../../css/app.css";

.select-option {
    @apply flex justify-between items-center border-b border-slate-200 dark:border-slate-600 last:border-b-0 last:rounded-b first:rounded-t py-1 px-2 hover:bg-slate-100 dark:hover:bg-slate-600/75 cursor-pointer transition-all whitespace-nowrap;
}

.select-option__active {
    @apply bg-slate-100 dark:bg-slate-600/75;
}

.select-search {
    @apply flex items-center gap-2 px-2 py-1.5 border-b border-slate-200 dark:border-slate-600;
}

.select-search__input {
    @apply w-full bg-transparent border-0 p-0 text-sm focus:ring-0 focus:outline-none;
}
</style>
