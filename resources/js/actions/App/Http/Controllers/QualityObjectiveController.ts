import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\QualityObjectiveController::measure
 * @see app/Http/Controllers/QualityObjectiveController.php:118
 * @route '/quality-objective/{qualityObjective}/measurement'
 */
export const measure = (args: { qualityObjective: string | number | { id: string | number } } | [qualityObjective: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: measure.url(args, options),
    method: 'post',
})

measure.definition = {
    methods: ["post"],
    url: '/quality-objective/{qualityObjective}/measurement',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\QualityObjectiveController::measure
 * @see app/Http/Controllers/QualityObjectiveController.php:118
 * @route '/quality-objective/{qualityObjective}/measurement'
 */
measure.url = (args: { qualityObjective: string | number | { id: string | number } } | [qualityObjective: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { qualityObjective: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { qualityObjective: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    qualityObjective: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        qualityObjective: typeof args.qualityObjective === 'object'
                ? args.qualityObjective.id
                : args.qualityObjective,
                }

    return measure.definition.url
            .replace('{qualityObjective}', parsedArgs.qualityObjective.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\QualityObjectiveController::measure
 * @see app/Http/Controllers/QualityObjectiveController.php:118
 * @route '/quality-objective/{qualityObjective}/measurement'
 */
measure.post = (args: { qualityObjective: string | number | { id: string | number } } | [qualityObjective: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: measure.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\QualityObjectiveController::measure
 * @see app/Http/Controllers/QualityObjectiveController.php:118
 * @route '/quality-objective/{qualityObjective}/measurement'
 */
    const measureForm = (args: { qualityObjective: string | number | { id: string | number } } | [qualityObjective: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: measure.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\QualityObjectiveController::measure
 * @see app/Http/Controllers/QualityObjectiveController.php:118
 * @route '/quality-objective/{qualityObjective}/measurement'
 */
        measureForm.post = (args: { qualityObjective: string | number | { id: string | number } } | [qualityObjective: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: measure.url(args, options),
            method: 'post',
        })
    
    measure.form = measureForm
/**
* @see \App\Http\Controllers\QualityObjectiveController::refresh
 * @see app/Http/Controllers/QualityObjectiveController.php:135
 * @route '/quality-objective/{qualityObjective}/refresh'
 */
export const refresh = (args: { qualityObjective: string | number | { id: string | number } } | [qualityObjective: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: refresh.url(args, options),
    method: 'post',
})

refresh.definition = {
    methods: ["post"],
    url: '/quality-objective/{qualityObjective}/refresh',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\QualityObjectiveController::refresh
 * @see app/Http/Controllers/QualityObjectiveController.php:135
 * @route '/quality-objective/{qualityObjective}/refresh'
 */
refresh.url = (args: { qualityObjective: string | number | { id: string | number } } | [qualityObjective: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { qualityObjective: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { qualityObjective: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    qualityObjective: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        qualityObjective: typeof args.qualityObjective === 'object'
                ? args.qualityObjective.id
                : args.qualityObjective,
                }

    return refresh.definition.url
            .replace('{qualityObjective}', parsedArgs.qualityObjective.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\QualityObjectiveController::refresh
 * @see app/Http/Controllers/QualityObjectiveController.php:135
 * @route '/quality-objective/{qualityObjective}/refresh'
 */
refresh.post = (args: { qualityObjective: string | number | { id: string | number } } | [qualityObjective: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: refresh.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\QualityObjectiveController::refresh
 * @see app/Http/Controllers/QualityObjectiveController.php:135
 * @route '/quality-objective/{qualityObjective}/refresh'
 */
    const refreshForm = (args: { qualityObjective: string | number | { id: string | number } } | [qualityObjective: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: refresh.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\QualityObjectiveController::refresh
 * @see app/Http/Controllers/QualityObjectiveController.php:135
 * @route '/quality-objective/{qualityObjective}/refresh'
 */
        refreshForm.post = (args: { qualityObjective: string | number | { id: string | number } } | [qualityObjective: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: refresh.url(args, options),
            method: 'post',
        })
    
    refresh.form = refreshForm
/**
* @see \App\Http\Controllers\QualityObjectiveController::capa
 * @see app/Http/Controllers/QualityObjectiveController.php:142
 * @route '/quality-objective-measurement/{measurement}/capa'
 */
export const capa = (args: { measurement: string | number | { id: string | number } } | [measurement: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: capa.url(args, options),
    method: 'post',
})

capa.definition = {
    methods: ["post"],
    url: '/quality-objective-measurement/{measurement}/capa',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\QualityObjectiveController::capa
 * @see app/Http/Controllers/QualityObjectiveController.php:142
 * @route '/quality-objective-measurement/{measurement}/capa'
 */
capa.url = (args: { measurement: string | number | { id: string | number } } | [measurement: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { measurement: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { measurement: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    measurement: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        measurement: typeof args.measurement === 'object'
                ? args.measurement.id
                : args.measurement,
                }

    return capa.definition.url
            .replace('{measurement}', parsedArgs.measurement.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\QualityObjectiveController::capa
 * @see app/Http/Controllers/QualityObjectiveController.php:142
 * @route '/quality-objective-measurement/{measurement}/capa'
 */
capa.post = (args: { measurement: string | number | { id: string | number } } | [measurement: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: capa.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\QualityObjectiveController::capa
 * @see app/Http/Controllers/QualityObjectiveController.php:142
 * @route '/quality-objective-measurement/{measurement}/capa'
 */
    const capaForm = (args: { measurement: string | number | { id: string | number } } | [measurement: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: capa.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\QualityObjectiveController::capa
 * @see app/Http/Controllers/QualityObjectiveController.php:142
 * @route '/quality-objective-measurement/{measurement}/capa'
 */
        capaForm.post = (args: { measurement: string | number | { id: string | number } } | [measurement: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: capa.url(args, options),
            method: 'post',
        })
    
    capa.form = capaForm
/**
* @see \App\Http\Controllers\QualityObjectiveController::index
 * @see app/Http/Controllers/QualityObjectiveController.php:27
 * @route '/quality-objective/search'
 */
const index821707da98c8e33e8c18d75f4cc47e7d = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: index821707da98c8e33e8c18d75f4cc47e7d.url(options),
    method: 'post',
})

index821707da98c8e33e8c18d75f4cc47e7d.definition = {
    methods: ["post"],
    url: '/quality-objective/search',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\QualityObjectiveController::index
 * @see app/Http/Controllers/QualityObjectiveController.php:27
 * @route '/quality-objective/search'
 */
index821707da98c8e33e8c18d75f4cc47e7d.url = (options?: RouteQueryOptions) => {
    return index821707da98c8e33e8c18d75f4cc47e7d.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\QualityObjectiveController::index
 * @see app/Http/Controllers/QualityObjectiveController.php:27
 * @route '/quality-objective/search'
 */
index821707da98c8e33e8c18d75f4cc47e7d.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: index821707da98c8e33e8c18d75f4cc47e7d.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\QualityObjectiveController::index
 * @see app/Http/Controllers/QualityObjectiveController.php:27
 * @route '/quality-objective/search'
 */
    const index821707da98c8e33e8c18d75f4cc47e7dForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: index821707da98c8e33e8c18d75f4cc47e7d.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\QualityObjectiveController::index
 * @see app/Http/Controllers/QualityObjectiveController.php:27
 * @route '/quality-objective/search'
 */
        index821707da98c8e33e8c18d75f4cc47e7dForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: index821707da98c8e33e8c18d75f4cc47e7d.url(options),
            method: 'post',
        })
    
    index821707da98c8e33e8c18d75f4cc47e7d.form = index821707da98c8e33e8c18d75f4cc47e7dForm
    /**
* @see \App\Http\Controllers\QualityObjectiveController::index
 * @see app/Http/Controllers/QualityObjectiveController.php:27
 * @route '/quality-objective'
 */
const index2748a4781c6764e5e61de7466dbd4526 = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index2748a4781c6764e5e61de7466dbd4526.url(options),
    method: 'get',
})

index2748a4781c6764e5e61de7466dbd4526.definition = {
    methods: ["get","head"],
    url: '/quality-objective',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\QualityObjectiveController::index
 * @see app/Http/Controllers/QualityObjectiveController.php:27
 * @route '/quality-objective'
 */
index2748a4781c6764e5e61de7466dbd4526.url = (options?: RouteQueryOptions) => {
    return index2748a4781c6764e5e61de7466dbd4526.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\QualityObjectiveController::index
 * @see app/Http/Controllers/QualityObjectiveController.php:27
 * @route '/quality-objective'
 */
index2748a4781c6764e5e61de7466dbd4526.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index2748a4781c6764e5e61de7466dbd4526.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\QualityObjectiveController::index
 * @see app/Http/Controllers/QualityObjectiveController.php:27
 * @route '/quality-objective'
 */
index2748a4781c6764e5e61de7466dbd4526.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index2748a4781c6764e5e61de7466dbd4526.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\QualityObjectiveController::index
 * @see app/Http/Controllers/QualityObjectiveController.php:27
 * @route '/quality-objective'
 */
    const index2748a4781c6764e5e61de7466dbd4526Form = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index2748a4781c6764e5e61de7466dbd4526.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\QualityObjectiveController::index
 * @see app/Http/Controllers/QualityObjectiveController.php:27
 * @route '/quality-objective'
 */
        index2748a4781c6764e5e61de7466dbd4526Form.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index2748a4781c6764e5e61de7466dbd4526.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\QualityObjectiveController::index
 * @see app/Http/Controllers/QualityObjectiveController.php:27
 * @route '/quality-objective'
 */
        index2748a4781c6764e5e61de7466dbd4526Form.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index2748a4781c6764e5e61de7466dbd4526.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    index2748a4781c6764e5e61de7466dbd4526.form = index2748a4781c6764e5e61de7466dbd4526Form

/**
* Multiple routes resolve to \App\Http\Controllers\QualityObjectiveController::index, so this export is a
* dictionary keyed by URI rather than a callable. Call a specific route with `index['<uri>'](...)`,
* or import the route by name from your generated `routes/` directory.
*/
export const index = {
    '/quality-objective/search': index821707da98c8e33e8c18d75f4cc47e7d,
    '/quality-objective': index2748a4781c6764e5e61de7466dbd4526,
}

/**
* @see \App\Http\Controllers\QualityObjectiveController::create
 * @see app/Http/Controllers/QualityObjectiveController.php:47
 * @route '/quality-objective/create'
 */
export const create = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
})

create.definition = {
    methods: ["get","head"],
    url: '/quality-objective/create',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\QualityObjectiveController::create
 * @see app/Http/Controllers/QualityObjectiveController.php:47
 * @route '/quality-objective/create'
 */
create.url = (options?: RouteQueryOptions) => {
    return create.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\QualityObjectiveController::create
 * @see app/Http/Controllers/QualityObjectiveController.php:47
 * @route '/quality-objective/create'
 */
create.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\QualityObjectiveController::create
 * @see app/Http/Controllers/QualityObjectiveController.php:47
 * @route '/quality-objective/create'
 */
create.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: create.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\QualityObjectiveController::create
 * @see app/Http/Controllers/QualityObjectiveController.php:47
 * @route '/quality-objective/create'
 */
    const createForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: create.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\QualityObjectiveController::create
 * @see app/Http/Controllers/QualityObjectiveController.php:47
 * @route '/quality-objective/create'
 */
        createForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: create.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\QualityObjectiveController::create
 * @see app/Http/Controllers/QualityObjectiveController.php:47
 * @route '/quality-objective/create'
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
* @see \App\Http\Controllers\QualityObjectiveController::store
 * @see app/Http/Controllers/QualityObjectiveController.php:52
 * @route '/quality-objective'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/quality-objective',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\QualityObjectiveController::store
 * @see app/Http/Controllers/QualityObjectiveController.php:52
 * @route '/quality-objective'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\QualityObjectiveController::store
 * @see app/Http/Controllers/QualityObjectiveController.php:52
 * @route '/quality-objective'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\QualityObjectiveController::store
 * @see app/Http/Controllers/QualityObjectiveController.php:52
 * @route '/quality-objective'
 */
    const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\QualityObjectiveController::store
 * @see app/Http/Controllers/QualityObjectiveController.php:52
 * @route '/quality-objective'
 */
        storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store.url(options),
            method: 'post',
        })
    
    store.form = storeForm
/**
* @see \App\Http\Controllers\QualityObjectiveController::show
 * @see app/Http/Controllers/QualityObjectiveController.php:60
 * @route '/quality-objective/{quality_objective}'
 */
export const show = (args: { quality_objective: string | number | { id: string | number } } | [quality_objective: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/quality-objective/{quality_objective}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\QualityObjectiveController::show
 * @see app/Http/Controllers/QualityObjectiveController.php:60
 * @route '/quality-objective/{quality_objective}'
 */
show.url = (args: { quality_objective: string | number | { id: string | number } } | [quality_objective: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { quality_objective: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { quality_objective: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    quality_objective: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        quality_objective: typeof args.quality_objective === 'object'
                ? args.quality_objective.id
                : args.quality_objective,
                }

    return show.definition.url
            .replace('{quality_objective}', parsedArgs.quality_objective.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\QualityObjectiveController::show
 * @see app/Http/Controllers/QualityObjectiveController.php:60
 * @route '/quality-objective/{quality_objective}'
 */
show.get = (args: { quality_objective: string | number | { id: string | number } } | [quality_objective: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\QualityObjectiveController::show
 * @see app/Http/Controllers/QualityObjectiveController.php:60
 * @route '/quality-objective/{quality_objective}'
 */
show.head = (args: { quality_objective: string | number | { id: string | number } } | [quality_objective: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\QualityObjectiveController::show
 * @see app/Http/Controllers/QualityObjectiveController.php:60
 * @route '/quality-objective/{quality_objective}'
 */
    const showForm = (args: { quality_objective: string | number | { id: string | number } } | [quality_objective: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\QualityObjectiveController::show
 * @see app/Http/Controllers/QualityObjectiveController.php:60
 * @route '/quality-objective/{quality_objective}'
 */
        showForm.get = (args: { quality_objective: string | number | { id: string | number } } | [quality_objective: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\QualityObjectiveController::show
 * @see app/Http/Controllers/QualityObjectiveController.php:60
 * @route '/quality-objective/{quality_objective}'
 */
        showForm.head = (args: { quality_objective: string | number | { id: string | number } } | [quality_objective: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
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
* @see \App\Http\Controllers\QualityObjectiveController::edit
 * @see app/Http/Controllers/QualityObjectiveController.php:90
 * @route '/quality-objective/{quality_objective}/edit'
 */
export const edit = (args: { quality_objective: string | number | { id: string | number } } | [quality_objective: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})

edit.definition = {
    methods: ["get","head"],
    url: '/quality-objective/{quality_objective}/edit',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\QualityObjectiveController::edit
 * @see app/Http/Controllers/QualityObjectiveController.php:90
 * @route '/quality-objective/{quality_objective}/edit'
 */
edit.url = (args: { quality_objective: string | number | { id: string | number } } | [quality_objective: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { quality_objective: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { quality_objective: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    quality_objective: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        quality_objective: typeof args.quality_objective === 'object'
                ? args.quality_objective.id
                : args.quality_objective,
                }

    return edit.definition.url
            .replace('{quality_objective}', parsedArgs.quality_objective.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\QualityObjectiveController::edit
 * @see app/Http/Controllers/QualityObjectiveController.php:90
 * @route '/quality-objective/{quality_objective}/edit'
 */
edit.get = (args: { quality_objective: string | number | { id: string | number } } | [quality_objective: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\QualityObjectiveController::edit
 * @see app/Http/Controllers/QualityObjectiveController.php:90
 * @route '/quality-objective/{quality_objective}/edit'
 */
edit.head = (args: { quality_objective: string | number | { id: string | number } } | [quality_objective: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edit.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\QualityObjectiveController::edit
 * @see app/Http/Controllers/QualityObjectiveController.php:90
 * @route '/quality-objective/{quality_objective}/edit'
 */
    const editForm = (args: { quality_objective: string | number | { id: string | number } } | [quality_objective: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: edit.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\QualityObjectiveController::edit
 * @see app/Http/Controllers/QualityObjectiveController.php:90
 * @route '/quality-objective/{quality_objective}/edit'
 */
        editForm.get = (args: { quality_objective: string | number | { id: string | number } } | [quality_objective: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: edit.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\QualityObjectiveController::edit
 * @see app/Http/Controllers/QualityObjectiveController.php:90
 * @route '/quality-objective/{quality_objective}/edit'
 */
        editForm.head = (args: { quality_objective: string | number | { id: string | number } } | [quality_objective: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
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
* @see \App\Http\Controllers\QualityObjectiveController::update
 * @see app/Http/Controllers/QualityObjectiveController.php:95
 * @route '/quality-objective/{quality_objective}'
 */
export const update = (args: { quality_objective: string | number | { id: string | number } } | [quality_objective: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

update.definition = {
    methods: ["put","patch"],
    url: '/quality-objective/{quality_objective}',
} satisfies RouteDefinition<["put","patch"]>

/**
* @see \App\Http\Controllers\QualityObjectiveController::update
 * @see app/Http/Controllers/QualityObjectiveController.php:95
 * @route '/quality-objective/{quality_objective}'
 */
update.url = (args: { quality_objective: string | number | { id: string | number } } | [quality_objective: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { quality_objective: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { quality_objective: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    quality_objective: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        quality_objective: typeof args.quality_objective === 'object'
                ? args.quality_objective.id
                : args.quality_objective,
                }

    return update.definition.url
            .replace('{quality_objective}', parsedArgs.quality_objective.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\QualityObjectiveController::update
 * @see app/Http/Controllers/QualityObjectiveController.php:95
 * @route '/quality-objective/{quality_objective}'
 */
update.put = (args: { quality_objective: string | number | { id: string | number } } | [quality_objective: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})
/**
* @see \App\Http\Controllers\QualityObjectiveController::update
 * @see app/Http/Controllers/QualityObjectiveController.php:95
 * @route '/quality-objective/{quality_objective}'
 */
update.patch = (args: { quality_objective: string | number | { id: string | number } } | [quality_objective: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
})

    /**
* @see \App\Http\Controllers\QualityObjectiveController::update
 * @see app/Http/Controllers/QualityObjectiveController.php:95
 * @route '/quality-objective/{quality_objective}'
 */
    const updateForm = (args: { quality_objective: string | number | { id: string | number } } | [quality_objective: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\QualityObjectiveController::update
 * @see app/Http/Controllers/QualityObjectiveController.php:95
 * @route '/quality-objective/{quality_objective}'
 */
        updateForm.put = (args: { quality_objective: string | number | { id: string | number } } | [quality_objective: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: update.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
            /**
* @see \App\Http\Controllers\QualityObjectiveController::update
 * @see app/Http/Controllers/QualityObjectiveController.php:95
 * @route '/quality-objective/{quality_objective}'
 */
        updateForm.patch = (args: { quality_objective: string | number | { id: string | number } } | [quality_objective: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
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
* @see \App\Http\Controllers\QualityObjectiveController::destroy
 * @see app/Http/Controllers/QualityObjectiveController.php:108
 * @route '/quality-objective/{quality_objective}'
 */
export const destroy = (args: { quality_objective: string | number | { id: string | number } } | [quality_objective: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/quality-objective/{quality_objective}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\QualityObjectiveController::destroy
 * @see app/Http/Controllers/QualityObjectiveController.php:108
 * @route '/quality-objective/{quality_objective}'
 */
destroy.url = (args: { quality_objective: string | number | { id: string | number } } | [quality_objective: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { quality_objective: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { quality_objective: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    quality_objective: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        quality_objective: typeof args.quality_objective === 'object'
                ? args.quality_objective.id
                : args.quality_objective,
                }

    return destroy.definition.url
            .replace('{quality_objective}', parsedArgs.quality_objective.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\QualityObjectiveController::destroy
 * @see app/Http/Controllers/QualityObjectiveController.php:108
 * @route '/quality-objective/{quality_objective}'
 */
destroy.delete = (args: { quality_objective: string | number | { id: string | number } } | [quality_objective: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\QualityObjectiveController::destroy
 * @see app/Http/Controllers/QualityObjectiveController.php:108
 * @route '/quality-objective/{quality_objective}'
 */
    const destroyForm = (args: { quality_objective: string | number | { id: string | number } } | [quality_objective: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroy.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\QualityObjectiveController::destroy
 * @see app/Http/Controllers/QualityObjectiveController.php:108
 * @route '/quality-objective/{quality_objective}'
 */
        destroyForm.delete = (args: { quality_objective: string | number | { id: string | number } } | [quality_objective: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroy.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroy.form = destroyForm
const QualityObjectiveController = { measure, refresh, capa, index, create, store, show, edit, update, destroy }

export default QualityObjectiveController