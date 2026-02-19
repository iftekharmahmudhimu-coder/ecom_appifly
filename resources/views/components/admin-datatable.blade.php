@props(['title' => null, 'id' => null])

<x-datatable :title="$title" :id="$id" {{ $attributes }}>
    {{ $slot }}
</x-datatable>
