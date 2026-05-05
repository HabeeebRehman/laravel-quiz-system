{{-- Render an option's body (text + optional image) inside a label.
     Used by both binary, single_choice, and multiple_choice attempt partials. --}}
<span style="display: inline-flex; gap: 8px; align-items: center;">
    @if ($option->imageUrl())
        <img src="{{ $option->imageUrl() }}" style="max-width: 80px; max-height: 60px; border-radius: 4px;" alt="">
    @endif
    @if ($option->label)
        <span>{{ $option->label }}</span>
    @endif
</span>
