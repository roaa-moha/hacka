@props(['paginator'])
@if($paginator->hasPages())
    <nav aria-label="ترقيم الصفحات" {{ $attributes->class(['mt-4']) }}>{{ $paginator->links() }}</nav>
@endif
