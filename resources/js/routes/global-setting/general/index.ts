import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Setting\GlobalSettingController::update
 * @see app/Http/Controllers/Setting/GlobalSettingController.php:64
 * @route '/settings/general'
 */
export const update = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(options),
    method: 'post',
})

update.definition = {
    methods: ["post"],
    url: '/settings/general',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Setting\GlobalSettingController::update
 * @see app/Http/Controllers/Setting/GlobalSettingController.php:64
 * @route '/settings/general'
 */
update.url = (options?: RouteQueryOptions) => {
    return update.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Setting\GlobalSettingController::update
 * @see app/Http/Controllers/Setting/GlobalSettingController.php:64
 * @route '/settings/general'
 */
update.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Setting\GlobalSettingController::update
 * @see app/Http/Controllers/Setting/GlobalSettingController.php:64
 * @route '/settings/general'
 */
    const updateForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Setting\GlobalSettingController::update
 * @see app/Http/Controllers/Setting/GlobalSettingController.php:64
 * @route '/settings/general'
 */
        updateForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: update.url(options),
            method: 'post',
        })
    
    update.form = updateForm
const general = {
    update: Object.assign(update, update),
}

export default general