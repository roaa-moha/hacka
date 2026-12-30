@props(['name' => 'search', 'placeholder' => 'ابحث...'])
<x-input :name="$name" type="search" :placeholder="$placeholder" icon-start="search" {{ $attributes }} />
