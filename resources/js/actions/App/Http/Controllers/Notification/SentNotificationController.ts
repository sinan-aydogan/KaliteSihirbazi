import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Notification\SentNotificationController::index
 * @see app/Http/Controllers/Notification/SentNotificationController.php:38
 * @route '/notifications/sent'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/notifications/sent',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Notification\SentNotificationController::index
 * @see app/Http/Controllers/Notification/SentNotificationController.php:38
 * @route '/notifications/sent'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Notification\SentNotificationController::index
 * @see app/Http/Controllers/Notification/SentNotificationController.php:38
 * @route '/notifications/sent'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Notification\SentNotificationController::index
 * @see app/Http/Controllers/Notification/SentNotificationController.php:38
 * @route '/notifications/sent'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Notification\SentNotificationController::index
 * @see app/Http/Controllers/Notification/SentNotificationController.php:38
 * @route '/notifications/sent'
 */
    const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Notification\SentNotificationController::index
 * @see app/Http/Controllers/Notification/SentNotificationController.php:38
 * @route '/notifications/sent'
 */
        indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Notification\SentNotificationController::index
 * @see app/Http/Controllers/Notification/SentNotificationController.php:38
 * @route '/notifications/sent'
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
* @see \App\Http\Controllers\Notification\SentNotificationController::store
 * @see app/Http/Controllers/Notification/SentNotificationController.php:56
 * @route '/notifications/sent'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/notifications/sent',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Notification\SentNotificationController::store
 * @see app/Http/Controllers/Notification/SentNotificationController.php:56
 * @route '/notifications/sent'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Notification\SentNotificationController::store
 * @see app/Http/Controllers/Notification/SentNotificationController.php:56
 * @route '/notifications/sent'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Notification\SentNotificationController::store
 * @see app/Http/Controllers/Notification/SentNotificationController.php:56
 * @route '/notifications/sent'
 */
    const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Notification\SentNotificationController::store
 * @see app/Http/Controllers/Notification/SentNotificationController.php:56
 * @route '/notifications/sent'
 */
        storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store.url(options),
            method: 'post',
        })
    
    store.form = storeForm
/**
* @see \App\Http\Controllers\Notification\SentNotificationController::preview
 * @see app/Http/Controllers/Notification/SentNotificationController.php:132
 * @route '/notifications/sent/audience-preview'
 */
export const preview = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: preview.url(options),
    method: 'post',
})

preview.definition = {
    methods: ["post"],
    url: '/notifications/sent/audience-preview',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Notification\SentNotificationController::preview
 * @see app/Http/Controllers/Notification/SentNotificationController.php:132
 * @route '/notifications/sent/audience-preview'
 */
preview.url = (options?: RouteQueryOptions) => {
    return preview.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Notification\SentNotificationController::preview
 * @see app/Http/Controllers/Notification/SentNotificationController.php:132
 * @route '/notifications/sent/audience-preview'
 */
preview.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: preview.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Notification\SentNotificationController::preview
 * @see app/Http/Controllers/Notification/SentNotificationController.php:132
 * @route '/notifications/sent/audience-preview'
 */
    const previewForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: preview.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Notification\SentNotificationController::preview
 * @see app/Http/Controllers/Notification/SentNotificationController.php:132
 * @route '/notifications/sent/audience-preview'
 */
        previewForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: preview.url(options),
            method: 'post',
        })
    
    preview.form = previewForm
/**
* @see \App\Http\Controllers\Notification\SentNotificationController::storeList
 * @see app/Http/Controllers/Notification/SentNotificationController.php:148
 * @route '/notifications/sent/lists'
 */
export const storeList = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeList.url(options),
    method: 'post',
})

storeList.definition = {
    methods: ["post"],
    url: '/notifications/sent/lists',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Notification\SentNotificationController::storeList
 * @see app/Http/Controllers/Notification/SentNotificationController.php:148
 * @route '/notifications/sent/lists'
 */
storeList.url = (options?: RouteQueryOptions) => {
    return storeList.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Notification\SentNotificationController::storeList
 * @see app/Http/Controllers/Notification/SentNotificationController.php:148
 * @route '/notifications/sent/lists'
 */
storeList.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeList.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Notification\SentNotificationController::storeList
 * @see app/Http/Controllers/Notification/SentNotificationController.php:148
 * @route '/notifications/sent/lists'
 */
    const storeListForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: storeList.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Notification\SentNotificationController::storeList
 * @see app/Http/Controllers/Notification/SentNotificationController.php:148
 * @route '/notifications/sent/lists'
 */
        storeListForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: storeList.url(options),
            method: 'post',
        })
    
    storeList.form = storeListForm
/**
* @see \App\Http\Controllers\Notification\SentNotificationController::destroyList
 * @see app/Http/Controllers/Notification/SentNotificationController.php:169
 * @route '/notifications/sent/lists/{list}'
 */
export const destroyList = (args: { list: string | number | { id: string | number } } | [list: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyList.url(args, options),
    method: 'delete',
})

destroyList.definition = {
    methods: ["delete"],
    url: '/notifications/sent/lists/{list}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Notification\SentNotificationController::destroyList
 * @see app/Http/Controllers/Notification/SentNotificationController.php:169
 * @route '/notifications/sent/lists/{list}'
 */
destroyList.url = (args: { list: string | number | { id: string | number } } | [list: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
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

    return destroyList.definition.url
            .replace('{list}', parsedArgs.list.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Notification\SentNotificationController::destroyList
 * @see app/Http/Controllers/Notification/SentNotificationController.php:169
 * @route '/notifications/sent/lists/{list}'
 */
destroyList.delete = (args: { list: string | number | { id: string | number } } | [list: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyList.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Notification\SentNotificationController::destroyList
 * @see app/Http/Controllers/Notification/SentNotificationController.php:169
 * @route '/notifications/sent/lists/{list}'
 */
    const destroyListForm = (args: { list: string | number | { id: string | number } } | [list: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroyList.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Notification\SentNotificationController::destroyList
 * @see app/Http/Controllers/Notification/SentNotificationController.php:169
 * @route '/notifications/sent/lists/{list}'
 */
        destroyListForm.delete = (args: { list: string | number | { id: string | number } } | [list: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroyList.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroyList.form = destroyListForm
/**
* @see \App\Http\Controllers\Notification\SentNotificationController::show
 * @see app/Http/Controllers/Notification/SentNotificationController.php:105
 * @route '/notifications/sent/{message}'
 */
export const show = (args: { message: string | number | { id: string | number } } | [message: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/notifications/sent/{message}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Notification\SentNotificationController::show
 * @see app/Http/Controllers/Notification/SentNotificationController.php:105
 * @route '/notifications/sent/{message}'
 */
show.url = (args: { message: string | number | { id: string | number } } | [message: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { message: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { message: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    message: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        message: typeof args.message === 'object'
                ? args.message.id
                : args.message,
                }

    return show.definition.url
            .replace('{message}', parsedArgs.message.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Notification\SentNotificationController::show
 * @see app/Http/Controllers/Notification/SentNotificationController.php:105
 * @route '/notifications/sent/{message}'
 */
show.get = (args: { message: string | number | { id: string | number } } | [message: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Notification\SentNotificationController::show
 * @see app/Http/Controllers/Notification/SentNotificationController.php:105
 * @route '/notifications/sent/{message}'
 */
show.head = (args: { message: string | number | { id: string | number } } | [message: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Notification\SentNotificationController::show
 * @see app/Http/Controllers/Notification/SentNotificationController.php:105
 * @route '/notifications/sent/{message}'
 */
    const showForm = (args: { message: string | number | { id: string | number } } | [message: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Notification\SentNotificationController::show
 * @see app/Http/Controllers/Notification/SentNotificationController.php:105
 * @route '/notifications/sent/{message}'
 */
        showForm.get = (args: { message: string | number | { id: string | number } } | [message: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Notification\SentNotificationController::show
 * @see app/Http/Controllers/Notification/SentNotificationController.php:105
 * @route '/notifications/sent/{message}'
 */
        showForm.head = (args: { message: string | number | { id: string | number } } | [message: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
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
* @see \App\Http\Controllers\Notification\SentNotificationController::resend
 * @see app/Http/Controllers/Notification/SentNotificationController.php:118
 * @route '/notifications/sent/{message}/resend'
 */
export const resend = (args: { message: string | number | { id: string | number } } | [message: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: resend.url(args, options),
    method: 'post',
})

resend.definition = {
    methods: ["post"],
    url: '/notifications/sent/{message}/resend',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Notification\SentNotificationController::resend
 * @see app/Http/Controllers/Notification/SentNotificationController.php:118
 * @route '/notifications/sent/{message}/resend'
 */
resend.url = (args: { message: string | number | { id: string | number } } | [message: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { message: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { message: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    message: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        message: typeof args.message === 'object'
                ? args.message.id
                : args.message,
                }

    return resend.definition.url
            .replace('{message}', parsedArgs.message.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Notification\SentNotificationController::resend
 * @see app/Http/Controllers/Notification/SentNotificationController.php:118
 * @route '/notifications/sent/{message}/resend'
 */
resend.post = (args: { message: string | number | { id: string | number } } | [message: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: resend.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Notification\SentNotificationController::resend
 * @see app/Http/Controllers/Notification/SentNotificationController.php:118
 * @route '/notifications/sent/{message}/resend'
 */
    const resendForm = (args: { message: string | number | { id: string | number } } | [message: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: resend.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Notification\SentNotificationController::resend
 * @see app/Http/Controllers/Notification/SentNotificationController.php:118
 * @route '/notifications/sent/{message}/resend'
 */
        resendForm.post = (args: { message: string | number | { id: string | number } } | [message: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: resend.url(args, options),
            method: 'post',
        })
    
    resend.form = resendForm
const SentNotificationController = { index, store, preview, storeList, destroyList, show, resend }

export default SentNotificationController