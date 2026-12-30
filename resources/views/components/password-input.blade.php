@props(['name' => 'password', 'label' => 'كلمة المرور'])
<x-input :name="$name" :label="$label" type="password" icon-start="lock-keyhole" autocomplete="current-password" {{ $attributes }} />
