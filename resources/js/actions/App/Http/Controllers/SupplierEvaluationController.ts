import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\SupplierEvaluationController::criteria
 * @see app/Http/Controllers/SupplierEvaluationController.php:83
 * @route '/supplier/evaluation-criteria'
 */
export const criteria = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: criteria.url(options),
    method: 'get',
})

criteria.definition = {
    methods: ["get","head"],
    url: '/supplier/evaluation-criteria',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\SupplierEvaluationController::criteria
 * @see app/Http/Controllers/SupplierEvaluationController.php:83
 * @route '/supplier/evaluation-criteria'
 */
criteria.url = (options?: RouteQueryOptions) => {
    return criteria.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\SupplierEvaluationController::criteria
 * @see app/Http/Controllers/SupplierEvaluationController.php:83
 * @route '/supplier/evaluation-criteria'
 */
criteria.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: criteria.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\SupplierEvaluationController::criteria
 * @see app/Http/Controllers/SupplierEvaluationController.php:83
 * @route '/supplier/evaluation-criteria'
 */
criteria.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: criteria.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\SupplierEvaluationController::criteria
 * @see app/Http/Controllers/SupplierEvaluationController.php:83
 * @route '/supplier/evaluation-criteria'
 */
    const criteriaForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: criteria.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\SupplierEvaluationController::criteria
 * @see app/Http/Controllers/SupplierEvaluationController.php:83
 * @route '/supplier/evaluation-criteria'
 */
        criteriaForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: criteria.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\SupplierEvaluationController::criteria
 * @see app/Http/Controllers/SupplierEvaluationController.php:83
 * @route '/supplier/evaluation-criteria'
 */
        criteriaForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: criteria.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    criteria.form = criteriaForm
/**
* @see \App\Http\Controllers\SupplierEvaluationController::storeCriterion
 * @see app/Http/Controllers/SupplierEvaluationController.php:90
 * @route '/supplier/evaluation-criteria'
 */
export const storeCriterion = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeCriterion.url(options),
    method: 'post',
})

storeCriterion.definition = {
    methods: ["post"],
    url: '/supplier/evaluation-criteria',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\SupplierEvaluationController::storeCriterion
 * @see app/Http/Controllers/SupplierEvaluationController.php:90
 * @route '/supplier/evaluation-criteria'
 */
storeCriterion.url = (options?: RouteQueryOptions) => {
    return storeCriterion.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\SupplierEvaluationController::storeCriterion
 * @see app/Http/Controllers/SupplierEvaluationController.php:90
 * @route '/supplier/evaluation-criteria'
 */
storeCriterion.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeCriterion.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\SupplierEvaluationController::storeCriterion
 * @see app/Http/Controllers/SupplierEvaluationController.php:90
 * @route '/supplier/evaluation-criteria'
 */
    const storeCriterionForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: storeCriterion.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\SupplierEvaluationController::storeCriterion
 * @see app/Http/Controllers/SupplierEvaluationController.php:90
 * @route '/supplier/evaluation-criteria'
 */
        storeCriterionForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: storeCriterion.url(options),
            method: 'post',
        })
    
    storeCriterion.form = storeCriterionForm
/**
* @see \App\Http\Controllers\SupplierEvaluationController::updateCriterion
 * @see app/Http/Controllers/SupplierEvaluationController.php:97
 * @route '/supplier/evaluation-criteria/{criterion}'
 */
export const updateCriterion = (args: { criterion: string | number | { id: string | number } } | [criterion: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: updateCriterion.url(args, options),
    method: 'put',
})

updateCriterion.definition = {
    methods: ["put"],
    url: '/supplier/evaluation-criteria/{criterion}',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\SupplierEvaluationController::updateCriterion
 * @see app/Http/Controllers/SupplierEvaluationController.php:97
 * @route '/supplier/evaluation-criteria/{criterion}'
 */
updateCriterion.url = (args: { criterion: string | number | { id: string | number } } | [criterion: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { criterion: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { criterion: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    criterion: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        criterion: typeof args.criterion === 'object'
                ? args.criterion.id
                : args.criterion,
                }

    return updateCriterion.definition.url
            .replace('{criterion}', parsedArgs.criterion.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\SupplierEvaluationController::updateCriterion
 * @see app/Http/Controllers/SupplierEvaluationController.php:97
 * @route '/supplier/evaluation-criteria/{criterion}'
 */
updateCriterion.put = (args: { criterion: string | number | { id: string | number } } | [criterion: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: updateCriterion.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\SupplierEvaluationController::updateCriterion
 * @see app/Http/Controllers/SupplierEvaluationController.php:97
 * @route '/supplier/evaluation-criteria/{criterion}'
 */
    const updateCriterionForm = (args: { criterion: string | number | { id: string | number } } | [criterion: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: updateCriterion.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\SupplierEvaluationController::updateCriterion
 * @see app/Http/Controllers/SupplierEvaluationController.php:97
 * @route '/supplier/evaluation-criteria/{criterion}'
 */
        updateCriterionForm.put = (args: { criterion: string | number | { id: string | number } } | [criterion: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: updateCriterion.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    updateCriterion.form = updateCriterionForm
/**
* @see \App\Http\Controllers\SupplierEvaluationController::destroyCriterion
 * @see app/Http/Controllers/SupplierEvaluationController.php:104
 * @route '/supplier/evaluation-criteria/{criterion}'
 */
export const destroyCriterion = (args: { criterion: string | number | { id: string | number } } | [criterion: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyCriterion.url(args, options),
    method: 'delete',
})

destroyCriterion.definition = {
    methods: ["delete"],
    url: '/supplier/evaluation-criteria/{criterion}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\SupplierEvaluationController::destroyCriterion
 * @see app/Http/Controllers/SupplierEvaluationController.php:104
 * @route '/supplier/evaluation-criteria/{criterion}'
 */
destroyCriterion.url = (args: { criterion: string | number | { id: string | number } } | [criterion: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { criterion: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { criterion: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    criterion: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        criterion: typeof args.criterion === 'object'
                ? args.criterion.id
                : args.criterion,
                }

    return destroyCriterion.definition.url
            .replace('{criterion}', parsedArgs.criterion.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\SupplierEvaluationController::destroyCriterion
 * @see app/Http/Controllers/SupplierEvaluationController.php:104
 * @route '/supplier/evaluation-criteria/{criterion}'
 */
destroyCriterion.delete = (args: { criterion: string | number | { id: string | number } } | [criterion: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyCriterion.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\SupplierEvaluationController::destroyCriterion
 * @see app/Http/Controllers/SupplierEvaluationController.php:104
 * @route '/supplier/evaluation-criteria/{criterion}'
 */
    const destroyCriterionForm = (args: { criterion: string | number | { id: string | number } } | [criterion: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroyCriterion.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\SupplierEvaluationController::destroyCriterion
 * @see app/Http/Controllers/SupplierEvaluationController.php:104
 * @route '/supplier/evaluation-criteria/{criterion}'
 */
        destroyCriterionForm.delete = (args: { criterion: string | number | { id: string | number } } | [criterion: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroyCriterion.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroyCriterion.form = destroyCriterionForm
/**
* @see \App\Http\Controllers\SupplierEvaluationController::store
 * @see app/Http/Controllers/SupplierEvaluationController.php:21
 * @route '/supplier/{supplier}/evaluation'
 */
export const store = (args: { supplier: number | { id: number } } | [supplier: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/supplier/{supplier}/evaluation',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\SupplierEvaluationController::store
 * @see app/Http/Controllers/SupplierEvaluationController.php:21
 * @route '/supplier/{supplier}/evaluation'
 */
store.url = (args: { supplier: number | { id: number } } | [supplier: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { supplier: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { supplier: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    supplier: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        supplier: typeof args.supplier === 'object'
                ? args.supplier.id
                : args.supplier,
                }

    return store.definition.url
            .replace('{supplier}', parsedArgs.supplier.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\SupplierEvaluationController::store
 * @see app/Http/Controllers/SupplierEvaluationController.php:21
 * @route '/supplier/{supplier}/evaluation'
 */
store.post = (args: { supplier: number | { id: number } } | [supplier: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\SupplierEvaluationController::store
 * @see app/Http/Controllers/SupplierEvaluationController.php:21
 * @route '/supplier/{supplier}/evaluation'
 */
    const storeForm = (args: { supplier: number | { id: number } } | [supplier: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\SupplierEvaluationController::store
 * @see app/Http/Controllers/SupplierEvaluationController.php:21
 * @route '/supplier/{supplier}/evaluation'
 */
        storeForm.post = (args: { supplier: number | { id: number } } | [supplier: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store.url(args, options),
            method: 'post',
        })
    
    store.form = storeForm
/**
* @see \App\Http\Controllers\SupplierEvaluationController::approval
 * @see app/Http/Controllers/SupplierEvaluationController.php:42
 * @route '/supplier/{supplier}/approval'
 */
export const approval = (args: { supplier: number | { id: number } } | [supplier: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: approval.url(args, options),
    method: 'post',
})

approval.definition = {
    methods: ["post"],
    url: '/supplier/{supplier}/approval',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\SupplierEvaluationController::approval
 * @see app/Http/Controllers/SupplierEvaluationController.php:42
 * @route '/supplier/{supplier}/approval'
 */
approval.url = (args: { supplier: number | { id: number } } | [supplier: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { supplier: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { supplier: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    supplier: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        supplier: typeof args.supplier === 'object'
                ? args.supplier.id
                : args.supplier,
                }

    return approval.definition.url
            .replace('{supplier}', parsedArgs.supplier.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\SupplierEvaluationController::approval
 * @see app/Http/Controllers/SupplierEvaluationController.php:42
 * @route '/supplier/{supplier}/approval'
 */
approval.post = (args: { supplier: number | { id: number } } | [supplier: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: approval.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\SupplierEvaluationController::approval
 * @see app/Http/Controllers/SupplierEvaluationController.php:42
 * @route '/supplier/{supplier}/approval'
 */
    const approvalForm = (args: { supplier: number | { id: number } } | [supplier: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: approval.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\SupplierEvaluationController::approval
 * @see app/Http/Controllers/SupplierEvaluationController.php:42
 * @route '/supplier/{supplier}/approval'
 */
        approvalForm.post = (args: { supplier: number | { id: number } } | [supplier: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: approval.url(args, options),
            method: 'post',
        })
    
    approval.form = approvalForm
/**
* @see \App\Http\Controllers\SupplierEvaluationController::scar
 * @see app/Http/Controllers/SupplierEvaluationController.php:64
 * @route '/supplier/{supplier}/scar'
 */
export const scar = (args: { supplier: number | { id: number } } | [supplier: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: scar.url(args, options),
    method: 'post',
})

scar.definition = {
    methods: ["post"],
    url: '/supplier/{supplier}/scar',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\SupplierEvaluationController::scar
 * @see app/Http/Controllers/SupplierEvaluationController.php:64
 * @route '/supplier/{supplier}/scar'
 */
scar.url = (args: { supplier: number | { id: number } } | [supplier: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { supplier: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { supplier: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    supplier: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        supplier: typeof args.supplier === 'object'
                ? args.supplier.id
                : args.supplier,
                }

    return scar.definition.url
            .replace('{supplier}', parsedArgs.supplier.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\SupplierEvaluationController::scar
 * @see app/Http/Controllers/SupplierEvaluationController.php:64
 * @route '/supplier/{supplier}/scar'
 */
scar.post = (args: { supplier: number | { id: number } } | [supplier: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: scar.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\SupplierEvaluationController::scar
 * @see app/Http/Controllers/SupplierEvaluationController.php:64
 * @route '/supplier/{supplier}/scar'
 */
    const scarForm = (args: { supplier: number | { id: number } } | [supplier: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: scar.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\SupplierEvaluationController::scar
 * @see app/Http/Controllers/SupplierEvaluationController.php:64
 * @route '/supplier/{supplier}/scar'
 */
        scarForm.post = (args: { supplier: number | { id: number } } | [supplier: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: scar.url(args, options),
            method: 'post',
        })
    
    scar.form = scarForm
const SupplierEvaluationController = { criteria, storeCriterion, updateCriterion, destroyCriterion, store, approval, scar }

export default SupplierEvaluationController