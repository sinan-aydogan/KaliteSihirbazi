import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Setting\GlobalSettingController::index
 * @see app/Http/Controllers/Setting/GlobalSettingController.php:23
 * @route '/settings'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/settings',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Setting\GlobalSettingController::index
 * @see app/Http/Controllers/Setting/GlobalSettingController.php:23
 * @route '/settings'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Setting\GlobalSettingController::index
 * @see app/Http/Controllers/Setting/GlobalSettingController.php:23
 * @route '/settings'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Setting\GlobalSettingController::index
 * @see app/Http/Controllers/Setting/GlobalSettingController.php:23
 * @route '/settings'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Setting\GlobalSettingController::index
 * @see app/Http/Controllers/Setting/GlobalSettingController.php:23
 * @route '/settings'
 */
    const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Setting\GlobalSettingController::index
 * @see app/Http/Controllers/Setting/GlobalSettingController.php:23
 * @route '/settings'
 */
        indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Setting\GlobalSettingController::index
 * @see app/Http/Controllers/Setting/GlobalSettingController.php:23
 * @route '/settings'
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
* @see \App\Http\Controllers\Setting\GlobalSettingController::updateGeneral
 * @see app/Http/Controllers/Setting/GlobalSettingController.php:64
 * @route '/settings/general'
 */
export const updateGeneral = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updateGeneral.url(options),
    method: 'post',
})

updateGeneral.definition = {
    methods: ["post"],
    url: '/settings/general',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Setting\GlobalSettingController::updateGeneral
 * @see app/Http/Controllers/Setting/GlobalSettingController.php:64
 * @route '/settings/general'
 */
updateGeneral.url = (options?: RouteQueryOptions) => {
    return updateGeneral.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Setting\GlobalSettingController::updateGeneral
 * @see app/Http/Controllers/Setting/GlobalSettingController.php:64
 * @route '/settings/general'
 */
updateGeneral.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updateGeneral.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Setting\GlobalSettingController::updateGeneral
 * @see app/Http/Controllers/Setting/GlobalSettingController.php:64
 * @route '/settings/general'
 */
    const updateGeneralForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: updateGeneral.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Setting\GlobalSettingController::updateGeneral
 * @see app/Http/Controllers/Setting/GlobalSettingController.php:64
 * @route '/settings/general'
 */
        updateGeneralForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: updateGeneral.url(options),
            method: 'post',
        })
    
    updateGeneral.form = updateGeneralForm
/**
* @see \App\Http\Controllers\Setting\GlobalSettingController::mediaUpload
 * @see app/Http/Controllers/Setting/GlobalSettingController.php:111
 * @route '/settings/media-upload/{type}'
 */
export const mediaUpload = (args: { type: string | number } | [type: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: mediaUpload.url(args, options),
    method: 'post',
})

mediaUpload.definition = {
    methods: ["post"],
    url: '/settings/media-upload/{type}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Setting\GlobalSettingController::mediaUpload
 * @see app/Http/Controllers/Setting/GlobalSettingController.php:111
 * @route '/settings/media-upload/{type}'
 */
mediaUpload.url = (args: { type: string | number } | [type: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { type: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    type: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        type: args.type,
                }

    return mediaUpload.definition.url
            .replace('{type}', parsedArgs.type.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Setting\GlobalSettingController::mediaUpload
 * @see app/Http/Controllers/Setting/GlobalSettingController.php:111
 * @route '/settings/media-upload/{type}'
 */
mediaUpload.post = (args: { type: string | number } | [type: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: mediaUpload.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Setting\GlobalSettingController::mediaUpload
 * @see app/Http/Controllers/Setting/GlobalSettingController.php:111
 * @route '/settings/media-upload/{type}'
 */
    const mediaUploadForm = (args: { type: string | number } | [type: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: mediaUpload.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Setting\GlobalSettingController::mediaUpload
 * @see app/Http/Controllers/Setting/GlobalSettingController.php:111
 * @route '/settings/media-upload/{type}'
 */
        mediaUploadForm.post = (args: { type: string | number } | [type: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: mediaUpload.url(args, options),
            method: 'post',
        })
    
    mediaUpload.form = mediaUploadForm
/**
* @see \App\Http\Controllers\Setting\GlobalSettingController::getSetting
 * @see app/Http/Controllers/Setting/GlobalSettingController.php:79
 * @route '/settings/get-setting'
 */
export const getSetting = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getSetting.url(options),
    method: 'get',
})

getSetting.definition = {
    methods: ["get","head"],
    url: '/settings/get-setting',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Setting\GlobalSettingController::getSetting
 * @see app/Http/Controllers/Setting/GlobalSettingController.php:79
 * @route '/settings/get-setting'
 */
getSetting.url = (options?: RouteQueryOptions) => {
    return getSetting.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Setting\GlobalSettingController::getSetting
 * @see app/Http/Controllers/Setting/GlobalSettingController.php:79
 * @route '/settings/get-setting'
 */
getSetting.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getSetting.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Setting\GlobalSettingController::getSetting
 * @see app/Http/Controllers/Setting/GlobalSettingController.php:79
 * @route '/settings/get-setting'
 */
getSetting.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: getSetting.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Setting\GlobalSettingController::getSetting
 * @see app/Http/Controllers/Setting/GlobalSettingController.php:79
 * @route '/settings/get-setting'
 */
    const getSettingForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: getSetting.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Setting\GlobalSettingController::getSetting
 * @see app/Http/Controllers/Setting/GlobalSettingController.php:79
 * @route '/settings/get-setting'
 */
        getSettingForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: getSetting.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Setting\GlobalSettingController::getSetting
 * @see app/Http/Controllers/Setting/GlobalSettingController.php:79
 * @route '/settings/get-setting'
 */
        getSettingForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: getSetting.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    getSetting.form = getSettingForm
/**
* @see \App\Http\Controllers\Setting\GlobalSettingController::time
 * @see app/Http/Controllers/Setting/GlobalSettingController.php:35
 * @route '/settings/time'
 */
export const time = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: time.url(options),
    method: 'get',
})

time.definition = {
    methods: ["get","head"],
    url: '/settings/time',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Setting\GlobalSettingController::time
 * @see app/Http/Controllers/Setting/GlobalSettingController.php:35
 * @route '/settings/time'
 */
time.url = (options?: RouteQueryOptions) => {
    return time.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Setting\GlobalSettingController::time
 * @see app/Http/Controllers/Setting/GlobalSettingController.php:35
 * @route '/settings/time'
 */
time.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: time.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Setting\GlobalSettingController::time
 * @see app/Http/Controllers/Setting/GlobalSettingController.php:35
 * @route '/settings/time'
 */
time.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: time.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Setting\GlobalSettingController::time
 * @see app/Http/Controllers/Setting/GlobalSettingController.php:35
 * @route '/settings/time'
 */
    const timeForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: time.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Setting\GlobalSettingController::time
 * @see app/Http/Controllers/Setting/GlobalSettingController.php:35
 * @route '/settings/time'
 */
        timeForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: time.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Setting\GlobalSettingController::time
 * @see app/Http/Controllers/Setting/GlobalSettingController.php:35
 * @route '/settings/time'
 */
        timeForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: time.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    time.form = timeForm
/**
* @see \App\Http\Controllers\Setting\GlobalSettingController::updateTime
 * @see app/Http/Controllers/Setting/GlobalSettingController.php:49
 * @route '/settings/time'
 */
export const updateTime = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updateTime.url(options),
    method: 'post',
})

updateTime.definition = {
    methods: ["post"],
    url: '/settings/time',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Setting\GlobalSettingController::updateTime
 * @see app/Http/Controllers/Setting/GlobalSettingController.php:49
 * @route '/settings/time'
 */
updateTime.url = (options?: RouteQueryOptions) => {
    return updateTime.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Setting\GlobalSettingController::updateTime
 * @see app/Http/Controllers/Setting/GlobalSettingController.php:49
 * @route '/settings/time'
 */
updateTime.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updateTime.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Setting\GlobalSettingController::updateTime
 * @see app/Http/Controllers/Setting/GlobalSettingController.php:49
 * @route '/settings/time'
 */
    const updateTimeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: updateTime.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Setting\GlobalSettingController::updateTime
 * @see app/Http/Controllers/Setting/GlobalSettingController.php:49
 * @route '/settings/time'
 */
        updateTimeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: updateTime.url(options),
            method: 'post',
        })
    
    updateTime.form = updateTimeForm
const GlobalSettingController = { index, updateGeneral, mediaUpload, getSetting, time, updateTime }

export default GlobalSettingController