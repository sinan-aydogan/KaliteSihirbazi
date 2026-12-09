import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../wayfinder'
import decision from './decision'
/**
* @see \App\Http\Controllers\ManagementReviewController::print
 * @see app/Http/Controllers/ManagementReviewController.php:70
 * @route '/management-review/{managementReview}/print'
 */
export const print = (args: { managementReview: string | number | { id: string | number } } | [managementReview: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print.url(args, options),
    method: 'get',
})

print.definition = {
    methods: ["get","head"],
    url: '/management-review/{managementReview}/print',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\ManagementReviewController::print
 * @see app/Http/Controllers/ManagementReviewController.php:70
 * @route '/management-review/{managementReview}/print'
 */
print.url = (args: { managementReview: string | number | { id: string | number } } | [managementReview: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { managementReview: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { managementReview: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    managementReview: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        managementReview: typeof args.managementReview === 'object'
                ? args.managementReview.id
                : args.managementReview,
                }

    return print.definition.url
            .replace('{managementReview}', parsedArgs.managementReview.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\ManagementReviewController::print
 * @see app/Http/Controllers/ManagementReviewController.php:70
 * @route '/management-review/{managementReview}/print'
 */
print.get = (args: { managementReview: string | number | { id: string | number } } | [managementReview: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\ManagementReviewController::print
 * @see app/Http/Controllers/ManagementReviewController.php:70
 * @route '/management-review/{managementReview}/print'
 */
print.head = (args: { managementReview: string | number | { id: string | number } } | [managementReview: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: print.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\ManagementReviewController::print
 * @see app/Http/Controllers/ManagementReviewController.php:70
 * @route '/management-review/{managementReview}/print'
 */
    const printForm = (args: { managementReview: string | number | { id: string | number } } | [managementReview: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: print.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\ManagementReviewController::print
 * @see app/Http/Controllers/ManagementReviewController.php:70
 * @route '/management-review/{managementReview}/print'
 */
        printForm.get = (args: { managementReview: string | number | { id: string | number } } | [managementReview: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: print.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\ManagementReviewController::print
 * @see app/Http/Controllers/ManagementReviewController.php:70
 * @route '/management-review/{managementReview}/print'
 */
        printForm.head = (args: { managementReview: string | number | { id: string | number } } | [managementReview: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: print.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    print.form = printForm
/**
* @see \App\Http\Controllers\ManagementReviewController::collect
 * @see app/Http/Controllers/ManagementReviewController.php:117
 * @route '/management-review/{managementReview}/collect'
 */
export const collect = (args: { managementReview: string | number | { id: string | number } } | [managementReview: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: collect.url(args, options),
    method: 'post',
})

collect.definition = {
    methods: ["post"],
    url: '/management-review/{managementReview}/collect',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\ManagementReviewController::collect
 * @see app/Http/Controllers/ManagementReviewController.php:117
 * @route '/management-review/{managementReview}/collect'
 */
collect.url = (args: { managementReview: string | number | { id: string | number } } | [managementReview: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { managementReview: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { managementReview: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    managementReview: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        managementReview: typeof args.managementReview === 'object'
                ? args.managementReview.id
                : args.managementReview,
                }

    return collect.definition.url
            .replace('{managementReview}', parsedArgs.managementReview.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\ManagementReviewController::collect
 * @see app/Http/Controllers/ManagementReviewController.php:117
 * @route '/management-review/{managementReview}/collect'
 */
collect.post = (args: { managementReview: string | number | { id: string | number } } | [managementReview: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: collect.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\ManagementReviewController::collect
 * @see app/Http/Controllers/ManagementReviewController.php:117
 * @route '/management-review/{managementReview}/collect'
 */
    const collectForm = (args: { managementReview: string | number | { id: string | number } } | [managementReview: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: collect.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\ManagementReviewController::collect
 * @see app/Http/Controllers/ManagementReviewController.php:117
 * @route '/management-review/{managementReview}/collect'
 */
        collectForm.post = (args: { managementReview: string | number | { id: string | number } } | [managementReview: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: collect.url(args, options),
            method: 'post',
        })
    
    collect.form = collectForm
/**
* @see \App\Http\Controllers\ManagementReviewController::notes
 * @see app/Http/Controllers/ManagementReviewController.php:126
 * @route '/management-review/{managementReview}/notes'
 */
export const notes = (args: { managementReview: string | number | { id: string | number } } | [managementReview: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: notes.url(args, options),
    method: 'post',
})

notes.definition = {
    methods: ["post"],
    url: '/management-review/{managementReview}/notes',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\ManagementReviewController::notes
 * @see app/Http/Controllers/ManagementReviewController.php:126
 * @route '/management-review/{managementReview}/notes'
 */
notes.url = (args: { managementReview: string | number | { id: string | number } } | [managementReview: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { managementReview: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { managementReview: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    managementReview: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        managementReview: typeof args.managementReview === 'object'
                ? args.managementReview.id
                : args.managementReview,
                }

    return notes.definition.url
            .replace('{managementReview}', parsedArgs.managementReview.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\ManagementReviewController::notes
 * @see app/Http/Controllers/ManagementReviewController.php:126
 * @route '/management-review/{managementReview}/notes'
 */
notes.post = (args: { managementReview: string | number | { id: string | number } } | [managementReview: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: notes.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\ManagementReviewController::notes
 * @see app/Http/Controllers/ManagementReviewController.php:126
 * @route '/management-review/{managementReview}/notes'
 */
    const notesForm = (args: { managementReview: string | number | { id: string | number } } | [managementReview: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: notes.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\ManagementReviewController::notes
 * @see app/Http/Controllers/ManagementReviewController.php:126
 * @route '/management-review/{managementReview}/notes'
 */
        notesForm.post = (args: { managementReview: string | number | { id: string | number } } | [managementReview: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: notes.url(args, options),
            method: 'post',
        })
    
    notes.form = notesForm
/**
* @see \App\Http\Controllers\ManagementReviewController::complete
 * @see app/Http/Controllers/ManagementReviewController.php:143
 * @route '/management-review/{managementReview}/complete'
 */
export const complete = (args: { managementReview: string | number | { id: string | number } } | [managementReview: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: complete.url(args, options),
    method: 'post',
})

complete.definition = {
    methods: ["post"],
    url: '/management-review/{managementReview}/complete',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\ManagementReviewController::complete
 * @see app/Http/Controllers/ManagementReviewController.php:143
 * @route '/management-review/{managementReview}/complete'
 */
complete.url = (args: { managementReview: string | number | { id: string | number } } | [managementReview: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { managementReview: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { managementReview: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    managementReview: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        managementReview: typeof args.managementReview === 'object'
                ? args.managementReview.id
                : args.managementReview,
                }

    return complete.definition.url
            .replace('{managementReview}', parsedArgs.managementReview.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\ManagementReviewController::complete
 * @see app/Http/Controllers/ManagementReviewController.php:143
 * @route '/management-review/{managementReview}/complete'
 */
complete.post = (args: { managementReview: string | number | { id: string | number } } | [managementReview: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: complete.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\ManagementReviewController::complete
 * @see app/Http/Controllers/ManagementReviewController.php:143
 * @route '/management-review/{managementReview}/complete'
 */
    const completeForm = (args: { managementReview: string | number | { id: string | number } } | [managementReview: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: complete.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\ManagementReviewController::complete
 * @see app/Http/Controllers/ManagementReviewController.php:143
 * @route '/management-review/{managementReview}/complete'
 */
        completeForm.post = (args: { managementReview: string | number | { id: string | number } } | [managementReview: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: complete.url(args, options),
            method: 'post',
        })
    
    complete.form = completeForm
/**
* @see \App\Http\Controllers\ManagementReviewController::search
 * @see app/Http/Controllers/ManagementReviewController.php:25
 * @route '/management-review/search'
 */
export const search = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: search.url(options),
    method: 'post',
})

search.definition = {
    methods: ["post"],
    url: '/management-review/search',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\ManagementReviewController::search
 * @see app/Http/Controllers/ManagementReviewController.php:25
 * @route '/management-review/search'
 */
search.url = (options?: RouteQueryOptions) => {
    return search.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\ManagementReviewController::search
 * @see app/Http/Controllers/ManagementReviewController.php:25
 * @route '/management-review/search'
 */
search.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: search.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\ManagementReviewController::search
 * @see app/Http/Controllers/ManagementReviewController.php:25
 * @route '/management-review/search'
 */
    const searchForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: search.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\ManagementReviewController::search
 * @see app/Http/Controllers/ManagementReviewController.php:25
 * @route '/management-review/search'
 */
        searchForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: search.url(options),
            method: 'post',
        })
    
    search.form = searchForm
/**
* @see \App\Http\Controllers\ManagementReviewController::index
 * @see app/Http/Controllers/ManagementReviewController.php:25
 * @route '/management-review'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/management-review',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\ManagementReviewController::index
 * @see app/Http/Controllers/ManagementReviewController.php:25
 * @route '/management-review'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\ManagementReviewController::index
 * @see app/Http/Controllers/ManagementReviewController.php:25
 * @route '/management-review'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\ManagementReviewController::index
 * @see app/Http/Controllers/ManagementReviewController.php:25
 * @route '/management-review'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\ManagementReviewController::index
 * @see app/Http/Controllers/ManagementReviewController.php:25
 * @route '/management-review'
 */
    const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\ManagementReviewController::index
 * @see app/Http/Controllers/ManagementReviewController.php:25
 * @route '/management-review'
 */
        indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\ManagementReviewController::index
 * @see app/Http/Controllers/ManagementReviewController.php:25
 * @route '/management-review'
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
* @see \App\Http\Controllers\ManagementReviewController::create
 * @see app/Http/Controllers/ManagementReviewController.php:38
 * @route '/management-review/create'
 */
export const create = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
})

create.definition = {
    methods: ["get","head"],
    url: '/management-review/create',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\ManagementReviewController::create
 * @see app/Http/Controllers/ManagementReviewController.php:38
 * @route '/management-review/create'
 */
create.url = (options?: RouteQueryOptions) => {
    return create.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\ManagementReviewController::create
 * @see app/Http/Controllers/ManagementReviewController.php:38
 * @route '/management-review/create'
 */
create.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\ManagementReviewController::create
 * @see app/Http/Controllers/ManagementReviewController.php:38
 * @route '/management-review/create'
 */
create.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: create.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\ManagementReviewController::create
 * @see app/Http/Controllers/ManagementReviewController.php:38
 * @route '/management-review/create'
 */
    const createForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: create.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\ManagementReviewController::create
 * @see app/Http/Controllers/ManagementReviewController.php:38
 * @route '/management-review/create'
 */
        createForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: create.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\ManagementReviewController::create
 * @see app/Http/Controllers/ManagementReviewController.php:38
 * @route '/management-review/create'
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
* @see \App\Http\Controllers\ManagementReviewController::store
 * @see app/Http/Controllers/ManagementReviewController.php:43
 * @route '/management-review'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/management-review',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\ManagementReviewController::store
 * @see app/Http/Controllers/ManagementReviewController.php:43
 * @route '/management-review'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\ManagementReviewController::store
 * @see app/Http/Controllers/ManagementReviewController.php:43
 * @route '/management-review'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\ManagementReviewController::store
 * @see app/Http/Controllers/ManagementReviewController.php:43
 * @route '/management-review'
 */
    const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\ManagementReviewController::store
 * @see app/Http/Controllers/ManagementReviewController.php:43
 * @route '/management-review'
 */
        storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store.url(options),
            method: 'post',
        })
    
    store.form = storeForm
/**
* @see \App\Http\Controllers\ManagementReviewController::show
 * @see app/Http/Controllers/ManagementReviewController.php:53
 * @route '/management-review/{management_review}'
 */
export const show = (args: { management_review: string | number | { id: string | number } } | [management_review: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/management-review/{management_review}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\ManagementReviewController::show
 * @see app/Http/Controllers/ManagementReviewController.php:53
 * @route '/management-review/{management_review}'
 */
show.url = (args: { management_review: string | number | { id: string | number } } | [management_review: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { management_review: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { management_review: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    management_review: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        management_review: typeof args.management_review === 'object'
                ? args.management_review.id
                : args.management_review,
                }

    return show.definition.url
            .replace('{management_review}', parsedArgs.management_review.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\ManagementReviewController::show
 * @see app/Http/Controllers/ManagementReviewController.php:53
 * @route '/management-review/{management_review}'
 */
show.get = (args: { management_review: string | number | { id: string | number } } | [management_review: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\ManagementReviewController::show
 * @see app/Http/Controllers/ManagementReviewController.php:53
 * @route '/management-review/{management_review}'
 */
show.head = (args: { management_review: string | number | { id: string | number } } | [management_review: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\ManagementReviewController::show
 * @see app/Http/Controllers/ManagementReviewController.php:53
 * @route '/management-review/{management_review}'
 */
    const showForm = (args: { management_review: string | number | { id: string | number } } | [management_review: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\ManagementReviewController::show
 * @see app/Http/Controllers/ManagementReviewController.php:53
 * @route '/management-review/{management_review}'
 */
        showForm.get = (args: { management_review: string | number | { id: string | number } } | [management_review: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\ManagementReviewController::show
 * @see app/Http/Controllers/ManagementReviewController.php:53
 * @route '/management-review/{management_review}'
 */
        showForm.head = (args: { management_review: string | number | { id: string | number } } | [management_review: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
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
* @see \App\Http\Controllers\ManagementReviewController::edit
 * @see app/Http/Controllers/ManagementReviewController.php:86
 * @route '/management-review/{management_review}/edit'
 */
export const edit = (args: { management_review: string | number | { id: string | number } } | [management_review: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})

edit.definition = {
    methods: ["get","head"],
    url: '/management-review/{management_review}/edit',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\ManagementReviewController::edit
 * @see app/Http/Controllers/ManagementReviewController.php:86
 * @route '/management-review/{management_review}/edit'
 */
edit.url = (args: { management_review: string | number | { id: string | number } } | [management_review: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { management_review: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { management_review: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    management_review: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        management_review: typeof args.management_review === 'object'
                ? args.management_review.id
                : args.management_review,
                }

    return edit.definition.url
            .replace('{management_review}', parsedArgs.management_review.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\ManagementReviewController::edit
 * @see app/Http/Controllers/ManagementReviewController.php:86
 * @route '/management-review/{management_review}/edit'
 */
edit.get = (args: { management_review: string | number | { id: string | number } } | [management_review: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\ManagementReviewController::edit
 * @see app/Http/Controllers/ManagementReviewController.php:86
 * @route '/management-review/{management_review}/edit'
 */
edit.head = (args: { management_review: string | number | { id: string | number } } | [management_review: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edit.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\ManagementReviewController::edit
 * @see app/Http/Controllers/ManagementReviewController.php:86
 * @route '/management-review/{management_review}/edit'
 */
    const editForm = (args: { management_review: string | number | { id: string | number } } | [management_review: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: edit.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\ManagementReviewController::edit
 * @see app/Http/Controllers/ManagementReviewController.php:86
 * @route '/management-review/{management_review}/edit'
 */
        editForm.get = (args: { management_review: string | number | { id: string | number } } | [management_review: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: edit.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\ManagementReviewController::edit
 * @see app/Http/Controllers/ManagementReviewController.php:86
 * @route '/management-review/{management_review}/edit'
 */
        editForm.head = (args: { management_review: string | number | { id: string | number } } | [management_review: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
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
* @see \App\Http\Controllers\ManagementReviewController::update
 * @see app/Http/Controllers/ManagementReviewController.php:91
 * @route '/management-review/{management_review}'
 */
export const update = (args: { management_review: string | number | { id: string | number } } | [management_review: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

update.definition = {
    methods: ["put","patch"],
    url: '/management-review/{management_review}',
} satisfies RouteDefinition<["put","patch"]>

/**
* @see \App\Http\Controllers\ManagementReviewController::update
 * @see app/Http/Controllers/ManagementReviewController.php:91
 * @route '/management-review/{management_review}'
 */
update.url = (args: { management_review: string | number | { id: string | number } } | [management_review: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { management_review: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { management_review: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    management_review: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        management_review: typeof args.management_review === 'object'
                ? args.management_review.id
                : args.management_review,
                }

    return update.definition.url
            .replace('{management_review}', parsedArgs.management_review.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\ManagementReviewController::update
 * @see app/Http/Controllers/ManagementReviewController.php:91
 * @route '/management-review/{management_review}'
 */
update.put = (args: { management_review: string | number | { id: string | number } } | [management_review: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})
/**
* @see \App\Http\Controllers\ManagementReviewController::update
 * @see app/Http/Controllers/ManagementReviewController.php:91
 * @route '/management-review/{management_review}'
 */
update.patch = (args: { management_review: string | number | { id: string | number } } | [management_review: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
})

    /**
* @see \App\Http\Controllers\ManagementReviewController::update
 * @see app/Http/Controllers/ManagementReviewController.php:91
 * @route '/management-review/{management_review}'
 */
    const updateForm = (args: { management_review: string | number | { id: string | number } } | [management_review: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\ManagementReviewController::update
 * @see app/Http/Controllers/ManagementReviewController.php:91
 * @route '/management-review/{management_review}'
 */
        updateForm.put = (args: { management_review: string | number | { id: string | number } } | [management_review: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: update.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
            /**
* @see \App\Http\Controllers\ManagementReviewController::update
 * @see app/Http/Controllers/ManagementReviewController.php:91
 * @route '/management-review/{management_review}'
 */
        updateForm.patch = (args: { management_review: string | number | { id: string | number } } | [management_review: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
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
* @see \App\Http\Controllers\ManagementReviewController::destroy
 * @see app/Http/Controllers/ManagementReviewController.php:107
 * @route '/management-review/{management_review}'
 */
export const destroy = (args: { management_review: string | number | { id: string | number } } | [management_review: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/management-review/{management_review}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\ManagementReviewController::destroy
 * @see app/Http/Controllers/ManagementReviewController.php:107
 * @route '/management-review/{management_review}'
 */
destroy.url = (args: { management_review: string | number | { id: string | number } } | [management_review: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { management_review: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { management_review: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    management_review: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        management_review: typeof args.management_review === 'object'
                ? args.management_review.id
                : args.management_review,
                }

    return destroy.definition.url
            .replace('{management_review}', parsedArgs.management_review.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\ManagementReviewController::destroy
 * @see app/Http/Controllers/ManagementReviewController.php:107
 * @route '/management-review/{management_review}'
 */
destroy.delete = (args: { management_review: string | number | { id: string | number } } | [management_review: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\ManagementReviewController::destroy
 * @see app/Http/Controllers/ManagementReviewController.php:107
 * @route '/management-review/{management_review}'
 */
    const destroyForm = (args: { management_review: string | number | { id: string | number } } | [management_review: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroy.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\ManagementReviewController::destroy
 * @see app/Http/Controllers/ManagementReviewController.php:107
 * @route '/management-review/{management_review}'
 */
        destroyForm.delete = (args: { management_review: string | number | { id: string | number } } | [management_review: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroy.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroy.form = destroyForm
const managementReview = {
    print: Object.assign(print, print),
collect: Object.assign(collect, collect),
notes: Object.assign(notes, notes),
complete: Object.assign(complete, complete),
decision: Object.assign(decision, decision),
search: Object.assign(search, search),
index: Object.assign(index, index),
create: Object.assign(create, create),
store: Object.assign(store, store),
show: Object.assign(show, show),
edit: Object.assign(edit, edit),
update: Object.assign(update, update),
destroy: Object.assign(destroy, destroy),
}

export default managementReview