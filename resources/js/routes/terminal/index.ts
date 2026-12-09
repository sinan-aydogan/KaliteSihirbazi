import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../wayfinder'
/**
* @see \App\Http\Controllers\QualityForm\TerminalController::index
 * @see app/Http/Controllers/QualityForm/TerminalController.php:34
 * @route '/terminal'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/terminal',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\QualityForm\TerminalController::index
 * @see app/Http/Controllers/QualityForm/TerminalController.php:34
 * @route '/terminal'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\QualityForm\TerminalController::index
 * @see app/Http/Controllers/QualityForm/TerminalController.php:34
 * @route '/terminal'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\QualityForm\TerminalController::index
 * @see app/Http/Controllers/QualityForm/TerminalController.php:34
 * @route '/terminal'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\QualityForm\TerminalController::index
 * @see app/Http/Controllers/QualityForm/TerminalController.php:34
 * @route '/terminal'
 */
    const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\QualityForm\TerminalController::index
 * @see app/Http/Controllers/QualityForm/TerminalController.php:34
 * @route '/terminal'
 */
        indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\QualityForm\TerminalController::index
 * @see app/Http/Controllers/QualityForm/TerminalController.php:34
 * @route '/terminal'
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
* @see \App\Http\Controllers\QualityForm\TerminalController::point
 * @see app/Http/Controllers/QualityForm/TerminalController.php:47
 * @route '/terminal/{qualityPoint}'
 */
export const point = (args: { qualityPoint: string | number | { id: string | number } } | [qualityPoint: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: point.url(args, options),
    method: 'get',
})

point.definition = {
    methods: ["get","head"],
    url: '/terminal/{qualityPoint}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\QualityForm\TerminalController::point
 * @see app/Http/Controllers/QualityForm/TerminalController.php:47
 * @route '/terminal/{qualityPoint}'
 */
point.url = (args: { qualityPoint: string | number | { id: string | number } } | [qualityPoint: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { qualityPoint: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { qualityPoint: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    qualityPoint: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        qualityPoint: typeof args.qualityPoint === 'object'
                ? args.qualityPoint.id
                : args.qualityPoint,
                }

    return point.definition.url
            .replace('{qualityPoint}', parsedArgs.qualityPoint.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\QualityForm\TerminalController::point
 * @see app/Http/Controllers/QualityForm/TerminalController.php:47
 * @route '/terminal/{qualityPoint}'
 */
point.get = (args: { qualityPoint: string | number | { id: string | number } } | [qualityPoint: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: point.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\QualityForm\TerminalController::point
 * @see app/Http/Controllers/QualityForm/TerminalController.php:47
 * @route '/terminal/{qualityPoint}'
 */
point.head = (args: { qualityPoint: string | number | { id: string | number } } | [qualityPoint: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: point.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\QualityForm\TerminalController::point
 * @see app/Http/Controllers/QualityForm/TerminalController.php:47
 * @route '/terminal/{qualityPoint}'
 */
    const pointForm = (args: { qualityPoint: string | number | { id: string | number } } | [qualityPoint: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: point.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\QualityForm\TerminalController::point
 * @see app/Http/Controllers/QualityForm/TerminalController.php:47
 * @route '/terminal/{qualityPoint}'
 */
        pointForm.get = (args: { qualityPoint: string | number | { id: string | number } } | [qualityPoint: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: point.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\QualityForm\TerminalController::point
 * @see app/Http/Controllers/QualityForm/TerminalController.php:47
 * @route '/terminal/{qualityPoint}'
 */
        pointForm.head = (args: { qualityPoint: string | number | { id: string | number } } | [qualityPoint: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: point.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    point.form = pointForm
/**
* @see \App\Http\Controllers\QualityForm\TerminalController::form
 * @see app/Http/Controllers/QualityForm/TerminalController.php:77
 * @route '/terminal/{qualityPoint}/{qualityForm}'
 */
export const form = (args: { qualityPoint: string | number | { id: string | number }, qualityForm: string | number | { id: string | number } } | [qualityPoint: string | number | { id: string | number }, qualityForm: string | number | { id: string | number } ], options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: form.url(args, options),
    method: 'get',
})

form.definition = {
    methods: ["get","head"],
    url: '/terminal/{qualityPoint}/{qualityForm}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\QualityForm\TerminalController::form
 * @see app/Http/Controllers/QualityForm/TerminalController.php:77
 * @route '/terminal/{qualityPoint}/{qualityForm}'
 */
form.url = (args: { qualityPoint: string | number | { id: string | number }, qualityForm: string | number | { id: string | number } } | [qualityPoint: string | number | { id: string | number }, qualityForm: string | number | { id: string | number } ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    qualityPoint: args[0],
                    qualityForm: args[1],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        qualityPoint: typeof args.qualityPoint === 'object'
                ? args.qualityPoint.id
                : args.qualityPoint,
                                qualityForm: typeof args.qualityForm === 'object'
                ? args.qualityForm.id
                : args.qualityForm,
                }

    return form.definition.url
            .replace('{qualityPoint}', parsedArgs.qualityPoint.toString())
            .replace('{qualityForm}', parsedArgs.qualityForm.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\QualityForm\TerminalController::form
 * @see app/Http/Controllers/QualityForm/TerminalController.php:77
 * @route '/terminal/{qualityPoint}/{qualityForm}'
 */
form.get = (args: { qualityPoint: string | number | { id: string | number }, qualityForm: string | number | { id: string | number } } | [qualityPoint: string | number | { id: string | number }, qualityForm: string | number | { id: string | number } ], options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: form.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\QualityForm\TerminalController::form
 * @see app/Http/Controllers/QualityForm/TerminalController.php:77
 * @route '/terminal/{qualityPoint}/{qualityForm}'
 */
form.head = (args: { qualityPoint: string | number | { id: string | number }, qualityForm: string | number | { id: string | number } } | [qualityPoint: string | number | { id: string | number }, qualityForm: string | number | { id: string | number } ], options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: form.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\QualityForm\TerminalController::form
 * @see app/Http/Controllers/QualityForm/TerminalController.php:77
 * @route '/terminal/{qualityPoint}/{qualityForm}'
 */
    const formForm = (args: { qualityPoint: string | number | { id: string | number }, qualityForm: string | number | { id: string | number } } | [qualityPoint: string | number | { id: string | number }, qualityForm: string | number | { id: string | number } ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: form.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\QualityForm\TerminalController::form
 * @see app/Http/Controllers/QualityForm/TerminalController.php:77
 * @route '/terminal/{qualityPoint}/{qualityForm}'
 */
        formForm.get = (args: { qualityPoint: string | number | { id: string | number }, qualityForm: string | number | { id: string | number } } | [qualityPoint: string | number | { id: string | number }, qualityForm: string | number | { id: string | number } ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: form.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\QualityForm\TerminalController::form
 * @see app/Http/Controllers/QualityForm/TerminalController.php:77
 * @route '/terminal/{qualityPoint}/{qualityForm}'
 */
        formForm.head = (args: { qualityPoint: string | number | { id: string | number }, qualityForm: string | number | { id: string | number } } | [qualityPoint: string | number | { id: string | number }, qualityForm: string | number | { id: string | number } ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: form.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    form.form = formForm
/**
* @see \App\Http\Controllers\QualityForm\TerminalController::store
 * @see app/Http/Controllers/QualityForm/TerminalController.php:108
 * @route '/terminal/{qualityPoint}/{qualityForm}'
 */
export const store = (args: { qualityPoint: string | number | { id: string | number }, qualityForm: string | number | { id: string | number } } | [qualityPoint: string | number | { id: string | number }, qualityForm: string | number | { id: string | number } ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/terminal/{qualityPoint}/{qualityForm}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\QualityForm\TerminalController::store
 * @see app/Http/Controllers/QualityForm/TerminalController.php:108
 * @route '/terminal/{qualityPoint}/{qualityForm}'
 */
store.url = (args: { qualityPoint: string | number | { id: string | number }, qualityForm: string | number | { id: string | number } } | [qualityPoint: string | number | { id: string | number }, qualityForm: string | number | { id: string | number } ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    qualityPoint: args[0],
                    qualityForm: args[1],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        qualityPoint: typeof args.qualityPoint === 'object'
                ? args.qualityPoint.id
                : args.qualityPoint,
                                qualityForm: typeof args.qualityForm === 'object'
                ? args.qualityForm.id
                : args.qualityForm,
                }

    return store.definition.url
            .replace('{qualityPoint}', parsedArgs.qualityPoint.toString())
            .replace('{qualityForm}', parsedArgs.qualityForm.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\QualityForm\TerminalController::store
 * @see app/Http/Controllers/QualityForm/TerminalController.php:108
 * @route '/terminal/{qualityPoint}/{qualityForm}'
 */
store.post = (args: { qualityPoint: string | number | { id: string | number }, qualityForm: string | number | { id: string | number } } | [qualityPoint: string | number | { id: string | number }, qualityForm: string | number | { id: string | number } ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\QualityForm\TerminalController::store
 * @see app/Http/Controllers/QualityForm/TerminalController.php:108
 * @route '/terminal/{qualityPoint}/{qualityForm}'
 */
    const storeForm = (args: { qualityPoint: string | number | { id: string | number }, qualityForm: string | number | { id: string | number } } | [qualityPoint: string | number | { id: string | number }, qualityForm: string | number | { id: string | number } ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\QualityForm\TerminalController::store
 * @see app/Http/Controllers/QualityForm/TerminalController.php:108
 * @route '/terminal/{qualityPoint}/{qualityForm}'
 */
        storeForm.post = (args: { qualityPoint: string | number | { id: string | number }, qualityForm: string | number | { id: string | number } } | [qualityPoint: string | number | { id: string | number }, qualityForm: string | number | { id: string | number } ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store.url(args, options),
            method: 'post',
        })
    
    store.form = storeForm
/**
* @see \App\Http\Controllers\QualityForm\TerminalController::history
 * @see app/Http/Controllers/QualityForm/TerminalController.php:124
 * @route '/terminal/{qualityPoint}/{qualityForm}/history'
 */
export const history = (args: { qualityPoint: string | number | { id: string | number }, qualityForm: string | number | { id: string | number } } | [qualityPoint: string | number | { id: string | number }, qualityForm: string | number | { id: string | number } ], options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: history.url(args, options),
    method: 'get',
})

history.definition = {
    methods: ["get","head"],
    url: '/terminal/{qualityPoint}/{qualityForm}/history',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\QualityForm\TerminalController::history
 * @see app/Http/Controllers/QualityForm/TerminalController.php:124
 * @route '/terminal/{qualityPoint}/{qualityForm}/history'
 */
history.url = (args: { qualityPoint: string | number | { id: string | number }, qualityForm: string | number | { id: string | number } } | [qualityPoint: string | number | { id: string | number }, qualityForm: string | number | { id: string | number } ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    qualityPoint: args[0],
                    qualityForm: args[1],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        qualityPoint: typeof args.qualityPoint === 'object'
                ? args.qualityPoint.id
                : args.qualityPoint,
                                qualityForm: typeof args.qualityForm === 'object'
                ? args.qualityForm.id
                : args.qualityForm,
                }

    return history.definition.url
            .replace('{qualityPoint}', parsedArgs.qualityPoint.toString())
            .replace('{qualityForm}', parsedArgs.qualityForm.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\QualityForm\TerminalController::history
 * @see app/Http/Controllers/QualityForm/TerminalController.php:124
 * @route '/terminal/{qualityPoint}/{qualityForm}/history'
 */
history.get = (args: { qualityPoint: string | number | { id: string | number }, qualityForm: string | number | { id: string | number } } | [qualityPoint: string | number | { id: string | number }, qualityForm: string | number | { id: string | number } ], options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: history.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\QualityForm\TerminalController::history
 * @see app/Http/Controllers/QualityForm/TerminalController.php:124
 * @route '/terminal/{qualityPoint}/{qualityForm}/history'
 */
history.head = (args: { qualityPoint: string | number | { id: string | number }, qualityForm: string | number | { id: string | number } } | [qualityPoint: string | number | { id: string | number }, qualityForm: string | number | { id: string | number } ], options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: history.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\QualityForm\TerminalController::history
 * @see app/Http/Controllers/QualityForm/TerminalController.php:124
 * @route '/terminal/{qualityPoint}/{qualityForm}/history'
 */
    const historyForm = (args: { qualityPoint: string | number | { id: string | number }, qualityForm: string | number | { id: string | number } } | [qualityPoint: string | number | { id: string | number }, qualityForm: string | number | { id: string | number } ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: history.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\QualityForm\TerminalController::history
 * @see app/Http/Controllers/QualityForm/TerminalController.php:124
 * @route '/terminal/{qualityPoint}/{qualityForm}/history'
 */
        historyForm.get = (args: { qualityPoint: string | number | { id: string | number }, qualityForm: string | number | { id: string | number } } | [qualityPoint: string | number | { id: string | number }, qualityForm: string | number | { id: string | number } ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: history.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\QualityForm\TerminalController::history
 * @see app/Http/Controllers/QualityForm/TerminalController.php:124
 * @route '/terminal/{qualityPoint}/{qualityForm}/history'
 */
        historyForm.head = (args: { qualityPoint: string | number | { id: string | number }, qualityForm: string | number | { id: string | number } } | [qualityPoint: string | number | { id: string | number }, qualityForm: string | number | { id: string | number } ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: history.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    history.form = historyForm
/**
* @see \App\Http\Controllers\QualityForm\TerminalController::procedure
 * @see app/Http/Controllers/QualityForm/TerminalController.php:159
 * @route '/terminal/{qualityPoint}/{qualityForm}/procedure/{document}'
 */
export const procedure = (args: { qualityPoint: string | number | { id: string | number }, qualityForm: string | number | { id: string | number }, document: number | { id: number } } | [qualityPoint: string | number | { id: string | number }, qualityForm: string | number | { id: string | number }, document: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: procedure.url(args, options),
    method: 'get',
})

procedure.definition = {
    methods: ["get","head"],
    url: '/terminal/{qualityPoint}/{qualityForm}/procedure/{document}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\QualityForm\TerminalController::procedure
 * @see app/Http/Controllers/QualityForm/TerminalController.php:159
 * @route '/terminal/{qualityPoint}/{qualityForm}/procedure/{document}'
 */
procedure.url = (args: { qualityPoint: string | number | { id: string | number }, qualityForm: string | number | { id: string | number }, document: number | { id: number } } | [qualityPoint: string | number | { id: string | number }, qualityForm: string | number | { id: string | number }, document: number | { id: number } ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    qualityPoint: args[0],
                    qualityForm: args[1],
                    document: args[2],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        qualityPoint: typeof args.qualityPoint === 'object'
                ? args.qualityPoint.id
                : args.qualityPoint,
                                qualityForm: typeof args.qualityForm === 'object'
                ? args.qualityForm.id
                : args.qualityForm,
                                document: typeof args.document === 'object'
                ? args.document.id
                : args.document,
                }

    return procedure.definition.url
            .replace('{qualityPoint}', parsedArgs.qualityPoint.toString())
            .replace('{qualityForm}', parsedArgs.qualityForm.toString())
            .replace('{document}', parsedArgs.document.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\QualityForm\TerminalController::procedure
 * @see app/Http/Controllers/QualityForm/TerminalController.php:159
 * @route '/terminal/{qualityPoint}/{qualityForm}/procedure/{document}'
 */
procedure.get = (args: { qualityPoint: string | number | { id: string | number }, qualityForm: string | number | { id: string | number }, document: number | { id: number } } | [qualityPoint: string | number | { id: string | number }, qualityForm: string | number | { id: string | number }, document: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: procedure.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\QualityForm\TerminalController::procedure
 * @see app/Http/Controllers/QualityForm/TerminalController.php:159
 * @route '/terminal/{qualityPoint}/{qualityForm}/procedure/{document}'
 */
procedure.head = (args: { qualityPoint: string | number | { id: string | number }, qualityForm: string | number | { id: string | number }, document: number | { id: number } } | [qualityPoint: string | number | { id: string | number }, qualityForm: string | number | { id: string | number }, document: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: procedure.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\QualityForm\TerminalController::procedure
 * @see app/Http/Controllers/QualityForm/TerminalController.php:159
 * @route '/terminal/{qualityPoint}/{qualityForm}/procedure/{document}'
 */
    const procedureForm = (args: { qualityPoint: string | number | { id: string | number }, qualityForm: string | number | { id: string | number }, document: number | { id: number } } | [qualityPoint: string | number | { id: string | number }, qualityForm: string | number | { id: string | number }, document: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: procedure.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\QualityForm\TerminalController::procedure
 * @see app/Http/Controllers/QualityForm/TerminalController.php:159
 * @route '/terminal/{qualityPoint}/{qualityForm}/procedure/{document}'
 */
        procedureForm.get = (args: { qualityPoint: string | number | { id: string | number }, qualityForm: string | number | { id: string | number }, document: number | { id: number } } | [qualityPoint: string | number | { id: string | number }, qualityForm: string | number | { id: string | number }, document: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: procedure.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\QualityForm\TerminalController::procedure
 * @see app/Http/Controllers/QualityForm/TerminalController.php:159
 * @route '/terminal/{qualityPoint}/{qualityForm}/procedure/{document}'
 */
        procedureForm.head = (args: { qualityPoint: string | number | { id: string | number }, qualityForm: string | number | { id: string | number }, document: number | { id: number } } | [qualityPoint: string | number | { id: string | number }, qualityForm: string | number | { id: string | number }, document: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: procedure.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    procedure.form = procedureForm
const terminal = {
    index: Object.assign(index, index),
point: Object.assign(point, point),
form: Object.assign(form, form),
store: Object.assign(store, store),
history: Object.assign(history, history),
procedure: Object.assign(procedure, procedure),
}

export default terminal