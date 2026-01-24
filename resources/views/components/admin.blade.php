
@props(['title' => null, 'breadcrumb' => []])

<x-admin-layout :breadcrumb="$breadcrumb ?? []">
	{{ $slot }}
</x-admin-layout>
