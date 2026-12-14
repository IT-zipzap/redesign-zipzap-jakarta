@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-slate-200 bg-white text-slate-900 focus:border-zipzap-red focus:ring-zipzap-red rounded-xl shadow-sm py-3 px-4']) }}>
