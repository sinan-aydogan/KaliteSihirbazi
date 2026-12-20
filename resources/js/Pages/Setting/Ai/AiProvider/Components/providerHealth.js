/* The look of a service health result: shared by the services list and the agent cards. */
export const healthStyle = (result, checking = false) => {
    if (checking) return {dot: 'bg-slate-400', text: 'text-slate-500'}
    switch (result?.status) {
        case 'ok': return {dot: 'bg-emerald-500', text: 'text-emerald-600'}
        case 'warn': return {dot: 'bg-amber-500', text: 'text-amber-600'}
        case 'down': return {dot: 'bg-rose-500', text: 'text-rose-600'}
        default: return {dot: 'bg-slate-300 dark:bg-slate-500', text: 'text-slate-500'}
    }
}
