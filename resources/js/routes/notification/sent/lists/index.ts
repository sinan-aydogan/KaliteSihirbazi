import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Notification\SentNotificationController::store
 * @see app/Http/Controllers/Notification/SentNotificationController.php:148
 * @route '/notifications/sent/lists'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/notifications/sent/lists',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Notification\SentNotificationController::store
 * @see app/Http/Controllers/Notification/SentNotificationController.php:148
 * @route '/notifications/sent/lists'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Notification\SentNotificationController::store
 * @see app/Http/Controllers/Notification/SentNotificationController.php:148
 * @route '/notifications/sent/lists'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Notification\SentNotificationController::store
 * @see app/Http/Controllers/Notification/SentNotificationController.php:148
 * @route '/notifications/sent/lists'
 */
    const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Notification\SentNotificationController::store
 * @see app/Http/Controllers/Notification/SentNotificationController.php:148
 * @route '/notifications/sent/lists'
 */
        storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store.url(options),
            method: 'post',
        })
    
    store.form = storeForm
/**
* @see \App\Http\Controllers\Notification\SentNotificationController::destroy
 * @see app/Http/Controllers/Notification/SentNotificationController.php:169
 * @route '/notifications/sent/lists/{list}'
 */
export const destroy = (args: { list: string | number | { id: string | number } } | [list: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/notifications/sent/lists/{list}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Notification\SentNotificationController::destroy
 * @see app/Http/Controllers/Notification/SentNotificationController.php:169
 * @route '/notifications/sent/lists/{list}'
 */
destroy.url = (args: { list: string | number | { id: string | number } } | [list: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { list: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { list: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    list: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        list: typeof args.list === 'object'
                ? args.list.id
                : args.list,
                }

    return destroy.definition.url
            .replace('{list}', parsedArgs.list.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Notification\SentNotificationController::destroy
 * @see app/Http/Controllers/Notification/SentNotificationController.php:169
 * @route '/notifications/sent/lists/{list}'
 */
destroy.delete = (args: { list: string | number | { id: string | number } } | [list: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Notification\SentNotificationController::destroy
 * @see app/Http/Controllers/Notification/SentNotificationController.php:169
 * @route '/notifications/sent/lists/{list}'
 */
    const destroyForm = (args: { list: string | number | { id: string | number } } | [list: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroy.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Notification\SentNotificationController::destroy
 * @see app/Http/Controllers/Notification/SentNotificationController.php:169
 * @route '/notifications/sent/lists/{list}'
 */
        destroyForm.delete = (args: { list: string | number | { id: string | number } } | [list: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroy.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroy.form = destroyForm
const lists = {
    store: Object.assign(store, store),
destroy: Object.assign(destroy, destroy),
}

export default lists