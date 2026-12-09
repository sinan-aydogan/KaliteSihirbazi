import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\QualityForm\QualityFormController::index
 * @see app/Http/Controllers/QualityForm/QualityFormController.php:30
 * @route '/quality-form'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/quality-form',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\QualityForm\QualityFormController::index
 * @see app/Http/Controllers/QualityForm/QualityFormController.php:30
 * @route '/quality-form'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\QualityForm\QualityFormController::index
 * @see app/Http/Controllers/QualityForm/QualityFormController.php:30
 * @route '/quality-form'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\QualityForm\QualityFormController::index
 * @see app/Http/Controllers/QualityForm/QualityFormController.php:30
 * @route '/quality-form'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\QualityForm\QualityFormController::index
 * @see app/Http/Controllers/QualityForm/QualityFormController.php:30
 * @route '/quality-form'
 */
    const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\QualityForm\QualityFormController::index
 * @see app/Http/Controllers/QualityForm/QualityFormController.php:30
 * @route '/quality-form'
 */
        indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\QualityForm\QualityFormController::index
 * @see app/Http/Controllers/QualityForm/QualityFormController.php:30
 * @route '/quality-form'
 */
        indexForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    index.form = indexForm
/**
* @see \App\Http\Controllers\QualityForm\QualityFormController::store
 * @see app/Http/Controllers/QualityForm/QualityFormController.php:45
 * @route '/quality-form'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/quality-form',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\QualityForm\QualityFormController::store
 * @see app/Http/Controllers/QualityForm/QualityFormController.php:45
 * @route '/quality-form'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\QualityForm\QualityFormController::store
 * @see app/Http/Controllers/QualityForm/QualityFormController.php:45
 * @route '/quality-form'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\QualityForm\QualityFormController::store
 * @see app/Http/Controllers/QualityForm/QualityFormController.php:45
 * @route '/quality-form'
 */
    const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\QualityForm\QualityFormController::store
 * @see app/Http/Controllers/QualityForm/QualityFormController.php:45
 * @route '/quality-form'
 */
        storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store.url(options),
            method: 'post',
        })
    
    store.form = storeForm
/**
* @see \App\Http\Controllers\QualityForm\QualityFormController::show
 * @see app/Http/Controllers/QualityForm/QualityFormController.php:54
 * @route '/quality-form/{qualityForm}'
 */
export const show = (args: { qualityForm: string | number | { id: string | number } } | [qualityForm: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/quality-form/{qualityForm}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\QualityForm\QualityFormController::show
 * @see app/Http/Controllers/QualityForm/QualityFormController.php:54
 * @route '/quality-form/{qualityForm}'
 */
show.url = (args: { qualityForm: string | number | { id: string | number } } | [qualityForm: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { qualityForm: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { qualityForm: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    qualityForm: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        qualityForm: typeof args.qualityForm === 'object'
                ? args.qualityForm.id
                : args.qualityForm,
                }

    return show.definition.url
            .replace('{qualityForm}', parsedArgs.qualityForm.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\QualityForm\QualityFormController::show
 * @see app/Http/Controllers/QualityForm/QualityFormController.php:54
 * @route '/quality-form/{qualityForm}'
 */
show.get = (args: { qualityForm: string | number | { id: string | number } } | [qualityForm: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\QualityForm\QualityFormController::show
 * @see app/Http/Controllers/QualityForm/QualityFormController.php:54
 * @route '/quality-form/{qualityForm}'
 */
show.head = (args: { qualityForm: string | number | { id: string | number } } | [qualityForm: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\QualityForm\QualityFormController::show
 * @see app/Http/Controllers/QualityForm/QualityFormController.php:54
 * @route '/quality-form/{qualityForm}'
 */
    const showForm = (args: { qualityForm: string | number | { id: string | number } } | [qualityForm: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\QualityForm\QualityFormController::show
 * @see app/Http/Controllers/QualityForm/QualityFormController.php:54
 * @route '/quality-form/{qualityForm}'
 */
        showForm.get = (args: { qualityForm: string | number | { id: string | number } } | [qualityForm: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\QualityForm\QualityFormController::show
 * @see app/Http/Controllers/QualityForm/QualityFormController.php:54
 * @route '/quality-form/{qualityForm}'
 */
        showForm.head = (args: { qualityForm: string | number | { id: string | number } } | [qualityForm: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    show.form = showForm
/**
* @see \App\Http\Controllers\QualityForm\QualityFormController::update
 * @see app/Http/Controllers/QualityForm/QualityFormController.php:89
 * @route '/quality-form/{qualityForm}'
 */
export const update = (args: { qualityForm: string | number | { id: string | number } } | [qualityForm: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

update.definition = {
    methods: ["put"],
    url: '/quality-form/{qualityForm}',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\QualityForm\QualityFormController::update
 * @see app/Http/Controllers/QualityForm/QualityFormController.php:89
 * @route '/quality-form/{qualityForm}'
 */
update.url = (args: { qualityForm: string | number | { id: string | number } } | [qualityForm: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { qualityForm: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { qualityForm: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    qualityForm: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        qualityForm: typeof args.qualityForm === 'object'
                ? args.qualityForm.id
                : args.qualityForm,
                }

    return update.definition.url
            .replace('{qualityForm}', parsedArgs.qualityForm.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\QualityForm\QualityFormController::update
 * @see app/Http/Controllers/QualityForm/QualityFormController.php:89
 * @route '/quality-form/{qualityForm}'
 */
update.put = (args: { qualityForm: string | number | { id: string | number } } | [qualityForm: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\QualityForm\QualityFormController::update
 * @see app/Http/Controllers/QualityForm/QualityFormController.php:89
 * @route '/quality-form/{qualityForm}'
 */
    const updateForm = (args: { qualityForm: string | number | { id: string | number } } | [qualityForm: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\QualityForm\QualityFormController::update
 * @see app/Http/Controllers/QualityForm/QualityFormController.php:89
 * @route '/quality-form/{qualityForm}'
 */
        updateForm.put = (args: { qualityForm: string | number | { id: string | number } } | [qualityForm: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: update.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    update.form = updateForm
/**
* @see \App\Http\Controllers\QualityForm\QualityFormController::destroy
 * @see app/Http/Controllers/QualityForm/QualityFormController.php:101
 * @route '/quality-form/{qualityForm}'
 */
export const destroy = (args: { qualityForm: string | number | { id: string | number } } | [qualityForm: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/quality-form/{qualityForm}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\QualityForm\QualityFormController::destroy
 * @see app/Http/Controllers/QualityForm/QualityFormController.php:101
 * @route '/quality-form/{qualityForm}'
 */
destroy.url = (args: { qualityForm: string | number | { id: string | number } } | [qualityForm: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { qualityForm: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { qualityForm: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    qualityForm: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        qualityForm: typeof args.qualityForm === 'object'
                ? args.qualityForm.id
                : args.qualityForm,
                }

    return destroy.definition.url
            .replace('{qualityForm}', parsedArgs.qualityForm.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\QualityForm\QualityFormController::destroy
 * @see app/Http/Controllers/QualityForm/QualityFormController.php:101
 * @route '/quality-form/{qualityForm}'
 */
destroy.delete = (args: { qualityForm: string | number | { id: string | number } } | [qualityForm: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\QualityForm\QualityFormController::destroy
 * @see app/Http/Controllers/QualityForm/QualityFormController.php:101
 * @route '/quality-form/{qualityForm}'
 */
    const destroyForm = (args: { qualityForm: string | number | { id: string | number } } | [qualityForm: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroy.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\QualityForm\QualityFormController::destroy
 * @see app/Http/Controllers/QualityForm/QualityFormController.php:101
 * @route '/quality-form/{qualityForm}'
 */
        destroyForm.delete = (args: { qualityForm: string | number | { id: string | number } } | [qualityForm: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroy.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroy.form = destroyForm
/**
* @see \App\Http\Controllers\QualityForm\QualityFormController::openDraft
 * @see app/Http/Controllers/QualityForm/QualityFormController.php:117
 * @route '/quality-form/{qualityForm}/draft'
 */
export const openDraft = (args: { qualityForm: string | number | { id: string | number } } | [qualityForm: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: openDraft.url(args, options),
    method: 'post',
})

openDraft.definition = {
    methods: ["post"],
    url: '/quality-form/{qualityForm}/draft',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\QualityForm\QualityFormController::openDraft
 * @see app/Http/Controllers/QualityForm/QualityFormController.php:117
 * @route '/quality-form/{qualityForm}/draft'
 */
openDraft.url = (args: { qualityForm: string | number | { id: string | number } } | [qualityForm: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { qualityForm: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { qualityForm: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    qualityForm: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        qualityForm: typeof args.qualityForm === 'object'
                ? args.qualityForm.id
                : args.qualityForm,
                }

    return openDraft.definition.url
            .replace('{qualityForm}', parsedArgs.qualityForm.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\QualityForm\QualityFormController::openDraft
 * @see app/Http/Controllers/QualityForm/QualityFormController.php:117
 * @route '/quality-form/{qualityForm}/draft'
 */
openDraft.post = (args: { qualityForm: string | number | { id: string | number } } | [qualityForm: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: openDraft.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\QualityForm\QualityFormController::openDraft
 * @see app/Http/Controllers/QualityForm/QualityFormController.php:117
 * @route '/quality-form/{qualityForm}/draft'
 */
    const openDraftForm = (args: { qualityForm: string | number | { id: string | number } } | [qualityForm: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: openDraft.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\QualityForm\QualityFormController::openDraft
 * @see app/Http/Controllers/QualityForm/QualityFormController.php:117
 * @route '/quality-form/{qualityForm}/draft'
 */
        openDraftForm.post = (args: { qualityForm: string | number | { id: string | number } } | [qualityForm: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: openDraft.url(args, options),
            method: 'post',
        })
    
    openDraft.form = openDraftForm
/**
* @see \App\Http\Controllers\QualityForm\QualityFormController::saveDraft
 * @see app/Http/Controllers/QualityForm/QualityFormController.php:124
 * @route '/quality-form/{qualityForm}/draft'
 */
export const saveDraft = (args: { qualityForm: string | number | { id: string | number } } | [qualityForm: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: saveDraft.url(args, options),
    method: 'put',
})

saveDraft.definition = {
    methods: ["put"],
    url: '/quality-form/{qualityForm}/draft',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\QualityForm\QualityFormController::saveDraft
 * @see app/Http/Controllers/QualityForm/QualityFormController.php:124
 * @route '/quality-form/{qualityForm}/draft'
 */
saveDraft.url = (args: { qualityForm: string | number | { id: string | number } } | [qualityForm: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { qualityForm: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { qualityForm: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    qualityForm: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        qualityForm: typeof args.qualityForm === 'object'
                ? args.qualityForm.id
                : args.qualityForm,
                }

    return saveDraft.definition.url
            .replace('{qualityForm}', parsedArgs.qualityForm.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\QualityForm\QualityFormController::saveDraft
 * @see app/Http/Controllers/QualityForm/QualityFormController.php:124
 * @route '/quality-form/{qualityForm}/draft'
 */
saveDraft.put = (args: { qualityForm: string | number | { id: string | number } } | [qualityForm: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: saveDraft.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\QualityForm\QualityFormController::saveDraft
 * @see app/Http/Controllers/QualityForm/QualityFormController.php:124
 * @route '/quality-form/{qualityForm}/draft'
 */
    const saveDraftForm = (args: { qualityForm: string | number | { id: string | number } } | [qualityForm: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: saveDraft.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\QualityForm\QualityFormController::saveDraft
 * @see app/Http/Controllers/QualityForm/QualityFormController.php:124
 * @route '/quality-form/{qualityForm}/draft'
 */
        saveDraftForm.put = (args: { qualityForm: string | number | { id: string | number } } | [qualityForm: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: saveDraft.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    saveDraft.form = saveDraftForm
/**
* @see \App\Http\Controllers\QualityForm\QualityFormController::publish
 * @see app/Http/Controllers/QualityForm/QualityFormController.php:136
 * @route '/quality-form/{qualityForm}/publish'
 */
export const publish = (args: { qualityForm: string | number | { id: string | number } } | [qualityForm: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: publish.url(args, options),
    method: 'post',
})

publish.definition = {
    methods: ["post"],
    url: '/quality-form/{qualityForm}/publish',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\QualityForm\QualityFormController::publish
 * @see app/Http/Controllers/QualityForm/QualityFormController.php:136
 * @route '/quality-form/{qualityForm}/publish'
 */
publish.url = (args: { qualityForm: string | number | { id: string | number } } | [qualityForm: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { qualityForm: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { qualityForm: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    qualityForm: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        qualityForm: typeof args.qualityForm === 'object'
                ? args.qualityForm.id
                : args.qualityForm,
                }

    return publish.definition.url
            .replace('{qualityForm}', parsedArgs.qualityForm.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\QualityForm\QualityFormController::publish
 * @see app/Http/Controllers/QualityForm/QualityFormController.php:136
 * @route '/quality-form/{qualityForm}/publish'
 */
publish.post = (args: { qualityForm: string | number | { id: string | number } } | [qualityForm: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: publish.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\QualityForm\QualityFormController::publish
 * @see app/Http/Controllers/QualityForm/QualityFormController.php:136
 * @route '/quality-form/{qualityForm}/publish'
 */
    const publishForm = (args: { qualityForm: string | number | { id: string | number } } | [qualityForm: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: publish.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\QualityForm\QualityFormController::publish
 * @see app/Http/Controllers/QualityForm/QualityFormController.php:136
 * @route '/quality-form/{qualityForm}/publish'
 */
        publishForm.post = (args: { qualityForm: string | number | { id: string | number } } | [qualityForm: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: publish.url(args, options),
            method: 'post',
        })
    
    publish.form = publishForm
const QualityFormController = { index, store, show, update, destroy, openDraft, saveDraft, publish }

export default QualityFormController