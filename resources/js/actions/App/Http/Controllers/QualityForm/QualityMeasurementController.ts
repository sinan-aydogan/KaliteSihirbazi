import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\QualityForm\QualityMeasurementController::index
 * @see app/Http/Controllers/QualityForm/QualityMeasurementController.php:23
 * @route '/quality-measurement'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/quality-measurement',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\QualityForm\QualityMeasurementController::index
 * @see app/Http/Controllers/QualityForm/QualityMeasurementController.php:23
 * @route '/quality-measurement'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\QualityForm\QualityMeasurementController::index
 * @see app/Http/Controllers/QualityForm/QualityMeasurementController.php:23
 * @route '/quality-measurement'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\QualityForm\QualityMeasurementController::index
 * @see app/Http/Controllers/QualityForm/QualityMeasurementController.php:23
 * @route '/quality-measurement'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\QualityForm\QualityMeasurementController::index
 * @see app/Http/Controllers/QualityForm/QualityMeasurementController.php:23
 * @route '/quality-measurement'
 */
    const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\QualityForm\QualityMeasurementController::index
 * @see app/Http/Controllers/QualityForm/QualityMeasurementController.php:23
 * @route '/quality-measurement'
 */
        indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\QualityForm\QualityMeasurementController::index
 * @see app/Http/Controllers/QualityForm/QualityMeasurementController.php:23
 * @route '/quality-measurement'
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
* @see \App\Http\Controllers\QualityForm\QualityMeasurementController::exportMethod
 * @see app/Http/Controllers/QualityForm/QualityMeasurementController.php:74
 * @route '/quality-measurement/export'
 */
export const exportMethod = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportMethod.url(options),
    method: 'get',
})

exportMethod.definition = {
    methods: ["get","head"],
    url: '/quality-measurement/export',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\QualityForm\QualityMeasurementController::exportMethod
 * @see app/Http/Controllers/QualityForm/QualityMeasurementController.php:74
 * @route '/quality-measurement/export'
 */
exportMethod.url = (options?: RouteQueryOptions) => {
    return exportMethod.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\QualityForm\QualityMeasurementController::exportMethod
 * @see app/Http/Controllers/QualityForm/QualityMeasurementController.php:74
 * @route '/quality-measurement/export'
 */
exportMethod.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportMethod.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\QualityForm\QualityMeasurementController::exportMethod
 * @see app/Http/Controllers/QualityForm/QualityMeasurementController.php:74
 * @route '/quality-measurement/export'
 */
exportMethod.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: exportMethod.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\QualityForm\QualityMeasurementController::exportMethod
 * @see app/Http/Controllers/QualityForm/QualityMeasurementController.php:74
 * @route '/quality-measurement/export'
 */
    const exportMethodForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: exportMethod.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\QualityForm\QualityMeasurementController::exportMethod
 * @see app/Http/Controllers/QualityForm/QualityMeasurementController.php:74
 * @route '/quality-measurement/export'
 */
        exportMethodForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: exportMethod.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\QualityForm\QualityMeasurementController::exportMethod
 * @see app/Http/Controllers/QualityForm/QualityMeasurementController.php:74
 * @route '/quality-measurement/export'
 */
        exportMethodForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: exportMethod.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    exportMethod.form = exportMethodForm
/**
* @see \App\Http\Controllers\QualityForm\QualityMeasurementController::openProblem
 * @see app/Http/Controllers/QualityForm/QualityMeasurementController.php:61
 * @route '/quality-measurement/{qualityMeasurement}/problem'
 */
export const openProblem = (args: { qualityMeasurement: string | number | { id: string | number } } | [qualityMeasurement: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: openProblem.url(args, options),
    method: 'post',
})

openProblem.definition = {
    methods: ["post"],
    url: '/quality-measurement/{qualityMeasurement}/problem',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\QualityForm\QualityMeasurementController::openProblem
 * @see app/Http/Controllers/QualityForm/QualityMeasurementController.php:61
 * @route '/quality-measurement/{qualityMeasurement}/problem'
 */
openProblem.url = (args: { qualityMeasurement: string | number | { id: string | number } } | [qualityMeasurement: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { qualityMeasurement: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { qualityMeasurement: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    qualityMeasurement: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        qualityMeasurement: typeof args.qualityMeasurement === 'object'
                ? args.qualityMeasurement.id
                : args.qualityMeasurement,
                }

    return openProblem.definition.url
            .replace('{qualityMeasurement}', parsedArgs.qualityMeasurement.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\QualityForm\QualityMeasurementController::openProblem
 * @see app/Http/Controllers/QualityForm/QualityMeasurementController.php:61
 * @route '/quality-measurement/{qualityMeasurement}/problem'
 */
openProblem.post = (args: { qualityMeasurement: string | number | { id: string | number } } | [qualityMeasurement: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: openProblem.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\QualityForm\QualityMeasurementController::openProblem
 * @see app/Http/Controllers/QualityForm/QualityMeasurementController.php:61
 * @route '/quality-measurement/{qualityMeasurement}/problem'
 */
    const openProblemForm = (args: { qualityMeasurement: string | number | { id: string | number } } | [qualityMeasurement: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: openProblem.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\QualityForm\QualityMeasurementController::openProblem
 * @see app/Http/Controllers/QualityForm/QualityMeasurementController.php:61
 * @route '/quality-measurement/{qualityMeasurement}/problem'
 */
        openProblemForm.post = (args: { qualityMeasurement: string | number | { id: string | number } } | [qualityMeasurement: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: openProblem.url(args, options),
            method: 'post',
        })
    
    openProblem.form = openProblemForm
/**
* @see \App\Http\Controllers\QualityForm\QualityMeasurementController::show
 * @see app/Http/Controllers/QualityForm/QualityMeasurementController.php:50
 * @route '/quality-measurement/{qualityMeasurement}'
 */
export const show = (args: { qualityMeasurement: string | number | { id: string | number } } | [qualityMeasurement: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/quality-measurement/{qualityMeasurement}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\QualityForm\QualityMeasurementController::show
 * @see app/Http/Controllers/QualityForm/QualityMeasurementController.php:50
 * @route '/quality-measurement/{qualityMeasurement}'
 */
show.url = (args: { qualityMeasurement: string | number | { id: string | number } } | [qualityMeasurement: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { qualityMeasurement: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { qualityMeasurement: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    qualityMeasurement: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        qualityMeasurement: typeof args.qualityMeasurement === 'object'
                ? args.qualityMeasurement.id
                : args.qualityMeasurement,
                }

    return show.definition.url
            .replace('{qualityMeasurement}', parsedArgs.qualityMeasurement.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\QualityForm\QualityMeasurementController::show
 * @see app/Http/Controllers/QualityForm/QualityMeasurementController.php:50
 * @route '/quality-measurement/{qualityMeasurement}'
 */
show.get = (args: { qualityMeasurement: string | number | { id: string | number } } | [qualityMeasurement: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\QualityForm\QualityMeasurementController::show
 * @see app/Http/Controllers/QualityForm/QualityMeasurementController.php:50
 * @route '/quality-measurement/{qualityMeasurement}'
 */
show.head = (args: { qualityMeasurement: string | number | { id: string | number } } | [qualityMeasurement: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\QualityForm\QualityMeasurementController::show
 * @see app/Http/Controllers/QualityForm/QualityMeasurementController.php:50
 * @route '/quality-measurement/{qualityMeasurement}'
 */
    const showForm = (args: { qualityMeasurement: string | number | { id: string | number } } | [qualityMeasurement: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\QualityForm\QualityMeasurementController::show
 * @see app/Http/Controllers/QualityForm/QualityMeasurementController.php:50
 * @route '/quality-measurement/{qualityMeasurement}'
 */
        showForm.get = (args: { qualityMeasurement: string | number | { id: string | number } } | [qualityMeasurement: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\QualityForm\QualityMeasurementController::show
 * @see app/Http/Controllers/QualityForm/QualityMeasurementController.php:50
 * @route '/quality-measurement/{qualityMeasurement}'
 */
        showForm.head = (args: { qualityMeasurement: string | number | { id: string | number } } | [qualityMeasurement: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    show.form = showForm
const QualityMeasurementController = { index, exportMethod, openProblem, show, export: exportMethod }

export default QualityMeasurementController