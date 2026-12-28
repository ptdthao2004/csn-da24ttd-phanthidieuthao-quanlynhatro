@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-gray-300 focus:border-[#F7F3EC]0 focus:ring-[#F7F3EC]0 rounded-md shadow-sm']) }}>
