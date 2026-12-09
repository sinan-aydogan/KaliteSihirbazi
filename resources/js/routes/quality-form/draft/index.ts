import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\QualityForm\QualityFormController::open
 * @see app/Http/Controllers/QualityForm/QualityFormController.php:136
 * @route '/quality-form/{qualityForm}/draft'
 */
export const open = (args: { qualityForm: string | number | { id: string | number } } | [qualityForm: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: open.url(args, options),
    method: 'post',
})

open.definition = {
    methods: ["post"],
    url: '/quality-form/{qualityForm}/draft',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\QualityForm\QualityFormController::open
 * @see app/Http/Controllers/QualityForm/QualityFormController.php:136
 * @route '/quality-form/{qualityForm}/draft'
 */
open.url = (args: { qualityForm: string | number | { id: string | number } } | [qualityForm: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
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

    return open.definition.url
            .replace('{qualityForm}', parsedArgs.qualityForm.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\QualityForm\QualityFormController::open
 * @see app/Http/Controllers/QualityForm/QualityFormController.php:136
 * @route '/quality-form/{qualityForm}/draft'
 */
open.post = (args: { qualityForm: string | number | { id: string | number } } | [qualityForm: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: open.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\QualityForm\QualityFormController::open
 * @see app/Http/Controllers/QualityForm/QualityFormController.php:136
 * @route '/quality-form/{qualityForm}/draft'
 */
    const openForm = (args: { qualityForm: string | number | { id: string | number } } | [qualityForm: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: open.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\QualityForm\QualityFormController::open
 * @see app/Http/Controllers/QualityForm/QualityFormController.php:136
 * @route '/quality-form/{qualityForm}/draft'
 */
        openForm.post = (args: { qualityForm: string | number | { id: string | number } } | [qualityForm: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: open.url(args, options),
            method: 'post',
        })
    
    open.form = openForm
/**
* @see \App\Http\Controllers\QualityForm\QualityFormController::save
 * @see app/Http/Controllers/QualityForm/QualityFormController.php:143
 * @route '/quality-form/{qualityForm}/draft'
 */
export const save = (args: { qualityForm: string | number | { id: string | number } } | [qualityForm: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: save.url(args, options),
    method: 'put',
})

save.definition = {
    methods: ["put"],
    url: '/quality-form/{qualityForm}/draft',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\QualityForm\QualityFormController::save
 * @see app/Http/Controllers/QualityForm/QualityFormController.php:143
 * @route '/quality-form/{qualityForm}/draft'
 */
save.url = (args: { qualityForm: string | number | { id: string | number } } | [qualityForm: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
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

    return save.definition.url
            .replace('{qualityForm}', parsedArgs.qualityForm.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\QualityForm\QualityFormController::save
 * @see app/Http/Controllers/QualityForm/QualityFormController.php:143
 * @route '/quality-form/{qualityForm}/draft'
 */
save.put = (args: { qualityForm: string | number | { id: string | number } } | [qualityForm: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: save.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\QualityForm\QualityFormController::save
 * @see app/Http/Controllers/QualityForm/QualityFormController.php:143
 * @route '/quality-form/{qualityForm}/draft'
 */
    const saveForm = (args: { qualityForm: string | number | { id: string | number } } | [qualityForm: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: save.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\QualityForm\QualityFormController::save
 * @see app/Http/Controllers/QualityForm/QualityFormController.php:143
 * @route '/quality-form/{qualityForm}/draft'
 */
        saveForm.put = (args: { qualityForm: string | number | { id: string | number } } | [qualityForm: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: save.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    save.form = saveForm
const draft = {
    open: Object.assign(open, open),
save: Object.assign(save, save),
}

export default draft