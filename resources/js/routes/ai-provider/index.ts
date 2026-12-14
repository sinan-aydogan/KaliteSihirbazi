import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../wayfinder'
/**
* @see \App\Http\Controllers\AiProviderController::queryModels
 * @see app/Http/Controllers/AiProviderController.php:82
 * @route '/ai-provider/query-models'
 */
export const queryModels = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: queryModels.url(options),
    method: 'post',
})

queryModels.definition = {
    methods: ["post"],
    url: '/ai-provider/query-models',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\AiProviderController::queryModels
 * @see app/Http/Controllers/AiProviderController.php:82
 * @route '/ai-provider/query-models'
 */
queryModels.url = (options?: RouteQueryOptions) => {
    return queryModels.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AiProviderController::queryModels
 * @see app/Http/Controllers/AiProviderController.php:82
 * @route '/ai-provider/query-models'
 */
queryModels.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: queryModels.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\AiProviderController::queryModels
 * @see app/Http/Controllers/AiProviderController.php:82
 * @route '/ai-provider/query-models'
 */
    const queryModelsForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: queryModels.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\AiProviderController::queryModels
 * @see app/Http/Controllers/AiProviderController.php:82
 * @route '/ai-provider/query-models'
 */
        queryModelsForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: queryModels.url(options),
            method: 'post',
        })
    
    queryModels.form = queryModelsForm
/**
* @see \App\Http\Controllers\AiProviderController::search
 * @see app/Http/Controllers/AiProviderController.php:17
 * @route '/ai-provider/search'
 */
export const search = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: search.url(options),
    method: 'post',
})

search.definition = {
    methods: ["post"],
    url: '/ai-provider/search',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\AiProviderController::search
 * @see app/Http/Controllers/AiProviderController.php:17
 * @route '/ai-provider/search'
 */
search.url = (options?: RouteQueryOptions) => {
    return search.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AiProviderController::search
 * @see app/Http/Controllers/AiProviderController.php:17
 * @route '/ai-provider/search'
 */
search.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: search.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\AiProviderController::search
 * @see app/Http/Controllers/AiProviderController.php:17
 * @route '/ai-provider/search'
 */
    const searchForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: search.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\AiProviderController::search
 * @see app/Http/Controllers/AiProviderController.php:17
 * @route '/ai-provider/search'
 */
        searchForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: search.url(options),
            method: 'post',
        })
    
    search.form = searchForm
/**
* @see \App\Http\Controllers\AiProviderController::index
 * @see app/Http/Controllers/AiProviderController.php:17
 * @route '/ai-provider'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/ai-provider',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\AiProviderController::index
 * @see app/Http/Controllers/AiProviderController.php:17
 * @route '/ai-provider'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AiProviderController::index
 * @see app/Http/Controllers/AiProviderController.php:17
 * @route '/ai-provider'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\AiProviderController::index
 * @see app/Http/Controllers/AiProviderController.php:17
 * @route '/ai-provider'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\AiProviderController::index
 * @see app/Http/Controllers/AiProviderController.php:17
 * @route '/ai-provider'
 */
    const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\AiProviderController::index
 * @see app/Http/Controllers/AiProviderController.php:17
 * @route '/ai-provider'
 */
        indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\AiProviderController::index
 * @see app/Http/Controllers/AiProviderController.php:17
 * @route '/ai-provider'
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
* @see \App\Http\Controllers\AiProviderController::create
 * @see app/Http/Controllers/AiProviderController.php:30
 * @route '/ai-provider/create'
 */
export const create = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
})

create.definition = {
    methods: ["get","head"],
    url: '/ai-provider/create',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\AiProviderController::create
 * @see app/Http/Controllers/AiProviderController.php:30
 * @route '/ai-provider/create'
 */
create.url = (options?: RouteQueryOptions) => {
    return create.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AiProviderController::create
 * @see app/Http/Controllers/AiProviderController.php:30
 * @route '/ai-provider/create'
 */
create.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\AiProviderController::create
 * @see app/Http/Controllers/AiProviderController.php:30
 * @route '/ai-provider/create'
 */
create.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: create.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\AiProviderController::create
 * @see app/Http/Controllers/AiProviderController.php:30
 * @route '/ai-provider/create'
 */
    const createForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: create.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\AiProviderController::create
 * @see app/Http/Controllers/AiProviderController.php:30
 * @route '/ai-provider/create'
 */
        createForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: create.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\AiProviderController::create
 * @see app/Http/Controllers/AiProviderController.php:30
 * @route '/ai-provider/create'
 */
        createForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: create.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    create.form = createForm
/**
* @see \App\Http\Controllers\AiProviderController::store
 * @see app/Http/Controllers/AiProviderController.php:35
 * @route '/ai-provider'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/ai-provider',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\AiProviderController::store
 * @see app/Http/Controllers/AiProviderController.php:35
 * @route '/ai-provider'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AiProviderController::store
 * @see app/Http/Controllers/AiProviderController.php:35
 * @route '/ai-provider'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\AiProviderController::store
 * @see app/Http/Controllers/AiProviderController.php:35
 * @route '/ai-provider'
 */
    const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\AiProviderController::store
 * @see app/Http/Controllers/AiProviderController.php:35
 * @route '/ai-provider'
 */
        storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store.url(options),
            method: 'post',
        })
    
    store.form = storeForm
/**
* @see \App\Http\Controllers\AiProviderController::show
 * @see app/Http/Controllers/AiProviderController.php:48
 * @route '/ai-provider/{ai_provider}'
 */
export const show = (args: { ai_provider: number | { id: number } } | [ai_provider: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/ai-provider/{ai_provider}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\AiProviderController::show
 * @see app/Http/Controllers/AiProviderController.php:48
 * @route '/ai-provider/{ai_provider}'
 */
show.url = (args: { ai_provider: number | { id: number } } | [ai_provider: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { ai_provider: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { ai_provider: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    ai_provider: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        ai_provider: typeof args.ai_provider === 'object'
                ? args.ai_provider.id
                : args.ai_provider,
                }

    return show.definition.url
            .replace('{ai_provider}', parsedArgs.ai_provider.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\AiProviderController::show
 * @see app/Http/Controllers/AiProviderController.php:48
 * @route '/ai-provider/{ai_provider}'
 */
show.get = (args: { ai_provider: number | { id: number } } | [ai_provider: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\AiProviderController::show
 * @see app/Http/Controllers/AiProviderController.php:48
 * @route '/ai-provider/{ai_provider}'
 */
show.head = (args: { ai_provider: number | { id: number } } | [ai_provider: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\AiProviderController::show
 * @see app/Http/Controllers/AiProviderController.php:48
 * @route '/ai-provider/{ai_provider}'
 */
    const showForm = (args: { ai_provider: number | { id: number } } | [ai_provider: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\AiProviderController::show
 * @see app/Http/Controllers/AiProviderController.php:48
 * @route '/ai-provider/{ai_provider}'
 */
        showForm.get = (args: { ai_provider: number | { id: number } } | [ai_provider: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\AiProviderController::show
 * @see app/Http/Controllers/AiProviderController.php:48
 * @route '/ai-provider/{ai_provider}'
 */
        showForm.head = (args: { ai_provider: number | { id: number } } | [ai_provider: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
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
* @see \App\Http\Controllers\AiProviderController::edit
 * @see app/Http/Controllers/AiProviderController.php:53
 * @route '/ai-provider/{ai_provider}/edit'
 */
export const edit = (args: { ai_provider: number | { id: number } } | [ai_provider: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})

edit.definition = {
    methods: ["get","head"],
    url: '/ai-provider/{ai_provider}/edit',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\AiProviderController::edit
 * @see app/Http/Controllers/AiProviderController.php:53
 * @route '/ai-provider/{ai_provider}/edit'
 */
edit.url = (args: { ai_provider: number | { id: number } } | [ai_provider: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { ai_provider: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { ai_provider: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    ai_provider: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        ai_provider: typeof args.ai_provider === 'object'
                ? args.ai_provider.id
                : args.ai_provider,
                }

    return edit.definition.url
            .replace('{ai_provider}', parsedArgs.ai_provider.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\AiProviderController::edit
 * @see app/Http/Controllers/AiProviderController.php:53
 * @route '/ai-provider/{ai_provider}/edit'
 */
edit.get = (args: { ai_provider: number | { id: number } } | [ai_provider: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\AiProviderController::edit
 * @see app/Http/Controllers/AiProviderController.php:53
 * @route '/ai-provider/{ai_provider}/edit'
 */
edit.head = (args: { ai_provider: number | { id: number } } | [ai_provider: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edit.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\AiProviderController::edit
 * @see app/Http/Controllers/AiProviderController.php:53
 * @route '/ai-provider/{ai_provider}/edit'
 */
    const editForm = (args: { ai_provider: number | { id: number } } | [ai_provider: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: edit.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\AiProviderController::edit
 * @see app/Http/Controllers/AiProviderController.php:53
 * @route '/ai-provider/{ai_provider}/edit'
 */
        editForm.get = (args: { ai_provider: number | { id: number } } | [ai_provider: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: edit.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\AiProviderController::edit
 * @see app/Http/Controllers/AiProviderController.php:53
 * @route '/ai-provider/{ai_provider}/edit'
 */
        editForm.head = (args: { ai_provider: number | { id: number } } | [ai_provider: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: edit.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    edit.form = editForm
/**
* @see \App\Http\Controllers\AiProviderController::update
 * @see app/Http/Controllers/AiProviderController.php:62
 * @route '/ai-provider/{ai_provider}'
 */
export const update = (args: { ai_provider: number | { id: number } } | [ai_provider: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

update.definition = {
    methods: ["put","patch"],
    url: '/ai-provider/{ai_provider}',
} satisfies RouteDefinition<["put","patch"]>

/**
* @see \App\Http\Controllers\AiProviderController::update
 * @see app/Http/Controllers/AiProviderController.php:62
 * @route '/ai-provider/{ai_provider}'
 */
update.url = (args: { ai_provider: number | { id: number } } | [ai_provider: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { ai_provider: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { ai_provider: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    ai_provider: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        ai_provider: typeof args.ai_provider === 'object'
                ? args.ai_provider.id
                : args.ai_provider,
                }

    return update.definition.url
            .replace('{ai_provider}', parsedArgs.ai_provider.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\AiProviderController::update
 * @see app/Http/Controllers/AiProviderController.php:62
 * @route '/ai-provider/{ai_provider}'
 */
update.put = (args: { ai_provider: number | { id: number } } | [ai_provider: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})
/**
* @see \App\Http\Controllers\AiProviderController::update
 * @see app/Http/Controllers/AiProviderController.php:62
 * @route '/ai-provider/{ai_provider}'
 */
update.patch = (args: { ai_provider: number | { id: number } } | [ai_provider: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
})

    /**
* @see \App\Http\Controllers\AiProviderController::update
 * @see app/Http/Controllers/AiProviderController.php:62
 * @route '/ai-provider/{ai_provider}'
 */
    const updateForm = (args: { ai_provider: number | { id: number } } | [ai_provider: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\AiProviderController::update
 * @see app/Http/Controllers/AiProviderController.php:62
 * @route '/ai-provider/{ai_provider}'
 */
        updateForm.put = (args: { ai_provider: number | { id: number } } | [ai_provider: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: update.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
            /**
* @see \App\Http\Controllers\AiProviderController::update
 * @see app/Http/Controllers/AiProviderController.php:62
 * @route '/ai-provider/{ai_provider}'
 */
        updateForm.patch = (args: { ai_provider: number | { id: number } } | [ai_provider: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: update.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PATCH',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    update.form = updateForm
/**
* @see \App\Http\Controllers\AiProviderController::destroy
 * @see app/Http/Controllers/AiProviderController.php:100
 * @route '/ai-provider/{ai_provider}'
 */
export const destroy = (args: { ai_provider: number | { id: number } } | [ai_provider: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/ai-provider/{ai_provider}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\AiProviderController::destroy
 * @see app/Http/Controllers/AiProviderController.php:100
 * @route '/ai-provider/{ai_provider}'
 */
destroy.url = (args: { ai_provider: number | { id: number } } | [ai_provider: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { ai_provider: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { ai_provider: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    ai_provider: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        ai_provider: typeof args.ai_provider === 'object'
                ? args.ai_provider.id
                : args.ai_provider,
                }

    return destroy.definition.url
            .replace('{ai_provider}', parsedArgs.ai_provider.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\AiProviderController::destroy
 * @see app/Http/Controllers/AiProviderController.php:100
 * @route '/ai-provider/{ai_provider}'
 */
destroy.delete = (args: { ai_provider: number | { id: number } } | [ai_provider: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\AiProviderController::destroy
 * @see app/Http/Controllers/AiProviderController.php:100
 * @route '/ai-provider/{ai_provider}'
 */
    const destroyForm = (args: { ai_provider: number | { id: number } } | [ai_provider: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroy.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\AiProviderController::destroy
 * @see app/Http/Controllers/AiProviderController.php:100
 * @route '/ai-provider/{ai_provider}'
 */
        destroyForm.delete = (args: { ai_provider: number | { id: number } } | [ai_provider: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroy.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroy.form = destroyForm
const aiProvider = {
    queryModels: Object.assign(queryModels, queryModels),
search: Object.assign(search, search),
index: Object.assign(index, index),
create: Object.assign(create, create),
store: Object.assign(store, store),
show: Object.assign(show, show),
edit: Object.assign(edit, edit),
update: Object.assign(update, update),
destroy: Object.assign(destroy, destroy),
}

export default aiProvider