import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../wayfinder'
/**
* @see \App\Http\Controllers\Setting\UserManagementController::index
 * @see app/Http/Controllers/Setting/UserManagementController.php:22
 * @route '/settings/users'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/settings/users',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Setting\UserManagementController::index
 * @see app/Http/Controllers/Setting/UserManagementController.php:22
 * @route '/settings/users'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Setting\UserManagementController::index
 * @see app/Http/Controllers/Setting/UserManagementController.php:22
 * @route '/settings/users'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Setting\UserManagementController::index
 * @see app/Http/Controllers/Setting/UserManagementController.php:22
 * @route '/settings/users'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Setting\UserManagementController::index
 * @see app/Http/Controllers/Setting/UserManagementController.php:22
 * @route '/settings/users'
 */
    const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Setting\UserManagementController::index
 * @see app/Http/Controllers/Setting/UserManagementController.php:22
 * @route '/settings/users'
 */
        indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Setting\UserManagementController::index
 * @see app/Http/Controllers/Setting/UserManagementController.php:22
 * @route '/settings/users'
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
* @see \App\Http\Controllers\Setting\UserManagementController::updateRoles
 * @see app/Http/Controllers/Setting/UserManagementController.php:57
 * @route '/settings/users/{user}/roles'
 */
export const updateRoles = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: updateRoles.url(args, options),
    method: 'put',
})

updateRoles.definition = {
    methods: ["put"],
    url: '/settings/users/{user}/roles',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Setting\UserManagementController::updateRoles
 * @see app/Http/Controllers/Setting/UserManagementController.php:57
 * @route '/settings/users/{user}/roles'
 */
updateRoles.url = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { user: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { user: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    user: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        user: typeof args.user === 'object'
                ? args.user.id
                : args.user,
                }

    return updateRoles.definition.url
            .replace('{user}', parsedArgs.user.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Setting\UserManagementController::updateRoles
 * @see app/Http/Controllers/Setting/UserManagementController.php:57
 * @route '/settings/users/{user}/roles'
 */
updateRoles.put = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: updateRoles.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\Setting\UserManagementController::updateRoles
 * @see app/Http/Controllers/Setting/UserManagementController.php:57
 * @route '/settings/users/{user}/roles'
 */
    const updateRolesForm = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: updateRoles.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Setting\UserManagementController::updateRoles
 * @see app/Http/Controllers/Setting/UserManagementController.php:57
 * @route '/settings/users/{user}/roles'
 */
        updateRolesForm.put = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: updateRoles.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    updateRoles.form = updateRolesForm
/**
* @see \App\Http\Controllers\Setting\UserManagementController::updateActive
 * @see app/Http/Controllers/Setting/UserManagementController.php:75
 * @route '/settings/users/{user}/active'
 */
export const updateActive = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: updateActive.url(args, options),
    method: 'put',
})

updateActive.definition = {
    methods: ["put"],
    url: '/settings/users/{user}/active',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Setting\UserManagementController::updateActive
 * @see app/Http/Controllers/Setting/UserManagementController.php:75
 * @route '/settings/users/{user}/active'
 */
updateActive.url = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { user: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { user: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    user: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        user: typeof args.user === 'object'
                ? args.user.id
                : args.user,
                }

    return updateActive.definition.url
            .replace('{user}', parsedArgs.user.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Setting\UserManagementController::updateActive
 * @see app/Http/Controllers/Setting/UserManagementController.php:75
 * @route '/settings/users/{user}/active'
 */
updateActive.put = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: updateActive.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\Setting\UserManagementController::updateActive
 * @see app/Http/Controllers/Setting/UserManagementController.php:75
 * @route '/settings/users/{user}/active'
 */
    const updateActiveForm = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: updateActive.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Setting\UserManagementController::updateActive
 * @see app/Http/Controllers/Setting/UserManagementController.php:75
 * @route '/settings/users/{user}/active'
 */
        updateActiveForm.put = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: updateActive.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    updateActive.form = updateActiveForm
/**
* @see \App\Http\Controllers\Setting\UserManagementController::resetPassword
 * @see app/Http/Controllers/Setting/UserManagementController.php:93
 * @route '/settings/users/{user}/reset-password'
 */
export const resetPassword = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: resetPassword.url(args, options),
    method: 'post',
})

resetPassword.definition = {
    methods: ["post"],
    url: '/settings/users/{user}/reset-password',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Setting\UserManagementController::resetPassword
 * @see app/Http/Controllers/Setting/UserManagementController.php:93
 * @route '/settings/users/{user}/reset-password'
 */
resetPassword.url = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { user: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { user: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    user: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        user: typeof args.user === 'object'
                ? args.user.id
                : args.user,
                }

    return resetPassword.definition.url
            .replace('{user}', parsedArgs.user.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Setting\UserManagementController::resetPassword
 * @see app/Http/Controllers/Setting/UserManagementController.php:93
 * @route '/settings/users/{user}/reset-password'
 */
resetPassword.post = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: resetPassword.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Setting\UserManagementController::resetPassword
 * @see app/Http/Controllers/Setting/UserManagementController.php:93
 * @route '/settings/users/{user}/reset-password'
 */
    const resetPasswordForm = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: resetPassword.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Setting\UserManagementController::resetPassword
 * @see app/Http/Controllers/Setting/UserManagementController.php:93
 * @route '/settings/users/{user}/reset-password'
 */
        resetPasswordForm.post = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: resetPassword.url(args, options),
            method: 'post',
        })
    
    resetPassword.form = resetPasswordForm
/**
* @see \App\Http\Controllers\Setting\UserManagementController::openAccounts
 * @see app/Http/Controllers/Setting/UserManagementController.php:106
 * @route '/settings/users/open-accounts'
 */
export const openAccounts = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: openAccounts.url(options),
    method: 'post',
})

openAccounts.definition = {
    methods: ["post"],
    url: '/settings/users/open-accounts',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Setting\UserManagementController::openAccounts
 * @see app/Http/Controllers/Setting/UserManagementController.php:106
 * @route '/settings/users/open-accounts'
 */
openAccounts.url = (options?: RouteQueryOptions) => {
    return openAccounts.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Setting\UserManagementController::openAccounts
 * @see app/Http/Controllers/Setting/UserManagementController.php:106
 * @route '/settings/users/open-accounts'
 */
openAccounts.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: openAccounts.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Setting\UserManagementController::openAccounts
 * @see app/Http/Controllers/Setting/UserManagementController.php:106
 * @route '/settings/users/open-accounts'
 */
    const openAccountsForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: openAccounts.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Setting\UserManagementController::openAccounts
 * @see app/Http/Controllers/Setting/UserManagementController.php:106
 * @route '/settings/users/open-accounts'
 */
        openAccountsForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: openAccounts.url(options),
            method: 'post',
        })
    
    openAccounts.form = openAccountsForm
const userManagement = {
    index: Object.assign(index, index),
updateRoles: Object.assign(updateRoles, updateRoles),
updateActive: Object.assign(updateActive, updateActive),
resetPassword: Object.assign(resetPassword, resetPassword),
openAccounts: Object.assign(openAccounts, openAccounts),
}

export default userManagement