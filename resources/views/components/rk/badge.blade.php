@props(['status'])

<span @class([
    'inline-flex whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-semibold',
    'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-400' => in_array($status, ['Complete', 'Completed', 'Success', 'Active', 'In Stock', 'Delivered']),
    'bg-warning-50 text-warning-800 dark:bg-warning-500/15 dark:text-warning-300' => in_array($status, ['Pending', 'In Progress']),
    'bg-rose-50 text-rose-700 dark:bg-rose-500/15 dark:text-rose-400' => in_array($status, ['Cancelled', 'Failed', 'Low Stock', 'On Leave']),
    'bg-primary-50 text-primary-700 dark:bg-primary-500/15 dark:text-primary-300' => $status === 'Onboarding',
])>{{ $status }}</span>
