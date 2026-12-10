import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../../../wayfinder'
/**
* @see \App\Http\Controllers\HumanResources\Employee\EmployeeAccountController::index
 * @see app/Http/Controllers/HumanResources/Employee/EmployeeAccountController.php:21
 * @route '/employee/{employee}/account'
 */
export const index = (args: { employee: number | { id: number } } | [employee: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(args, options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/employee/{employee}/account',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\HumanResources\Employee\EmployeeAccountController::index
 * @see app/Http/Controllers/HumanResources/Employee/EmployeeAccountController.php:21
 * @route '/employee/{employee}/account'
 */
index.url = (args: { employee: number | { id: number } } | [employee: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { employee: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { employee: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    employee: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        employee: typeof args.employee === 'object'
                ? args.employee.id
                : args.employee,
                }

    return index.definition.url
            .replace('{employee}', parsedArgs.employee.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\HumanResources\Employee\EmployeeAccountController::index
 * @see app/Http/Controllers/HumanResources/Employee/EmployeeAccountController.php:21
 * @route '/employee/{employee}/account'
 */
index.get = (args: { employee: number | { id: number } } | [employee: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\HumanResources\Employee\EmployeeAccountController::index
 * @see app/Http/Controllers/HumanResources/Employee/EmployeeAccountController.php:21
 * @route '/employee/{employee}/account'
 */
index.head = (args: { employee: number | { id: number } } | [employee: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\HumanResources\Employee\EmployeeAccountController::index
 * @see app/Http/Controllers/HumanResources/Employee/EmployeeAccountController.php:21
 * @route '/employee/{employee}/account'
 */
    const indexForm = (args: { employee: number | { id: number } } | [employee: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\HumanResources\Employee\EmployeeAccountController::index
 * @see app/Http/Controllers/HumanResources/Employee/EmployeeAccountController.php:21
 * @route '/employee/{employee}/account'
 */
        indexForm.get = (args: { employee: number | { id: number } } | [employee: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\HumanResources\Employee\EmployeeAccountController::index
 * @see app/Http/Controllers/HumanResources/Employee/EmployeeAccountController.php:21
 * @route '/employee/{employee}/account'
 */
        indexForm.head = (args: { employee: number | { id: number } } | [employee: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    index.form = indexForm
/**
* @see \App\Http\Controllers\HumanResources\Employee\EmployeeAccountController::store
 * @see app/Http/Controllers/HumanResources/Employee/EmployeeAccountController.php:47
 * @route '/employee/{employee}/account'
 */
export const store = (args: { employee: number | { id: number } } | [employee: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/employee/{employee}/account',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\HumanResources\Employee\EmployeeAccountController::store
 * @see app/Http/Controllers/HumanResources/Employee/EmployeeAccountController.php:47
 * @route '/employee/{employee}/account'
 */
store.url = (args: { employee: number | { id: number } } | [employee: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { employee: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { employee: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    employee: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        employee: typeof args.employee === 'object'
                ? args.employee.id
                : args.employee,
                }

    return store.definition.url
            .replace('{employee}', parsedArgs.employee.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\HumanResources\Employee\EmployeeAccountController::store
 * @see app/Http/Controllers/HumanResources/Employee/EmployeeAccountController.php:47
 * @route '/employee/{employee}/account'
 */
store.post = (args: { employee: number | { id: number } } | [employee: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\HumanResources\Employee\EmployeeAccountController::store
 * @see app/Http/Controllers/HumanResources/Employee/EmployeeAccountController.php:47
 * @route '/employee/{employee}/account'
 */
    const storeForm = (args: { employee: number | { id: number } } | [employee: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\HumanResources\Employee\EmployeeAccountController::store
 * @see app/Http/Controllers/HumanResources/Employee/EmployeeAccountController.php:47
 * @route '/employee/{employee}/account'
 */
        storeForm.post = (args: { employee: number | { id: number } } | [employee: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store.url(args, options),
            method: 'post',
        })
    
    store.form = storeForm
const EmployeeAccountController = { index, store }

export default EmployeeAccountController