@props(['align' => 'right', 'width' => '48', 'contentClasses' => ''])

<div class="dropdown-root" x-data="{ open: false }" @click.outside="open = false" @close.stop="open = false">
    <div @click="open = ! open">
        {{ $trigger }}
    </div>

    <div x-show="open"
            x-transition:enter="dropdown-enter"
            x-transition:enter-start="dropdown-enter-start"
            x-transition:enter-end="dropdown-enter-end"
            x-transition:leave="dropdown-leave"
            x-transition:leave-start="dropdown-leave-start"
            x-transition:leave-end="dropdown-leave-end"
            x-cloak
            @class([
                'dropdown-menu',
                'dropdown-menu--align-left' => $align === 'left',
                'dropdown-menu--align-top' => $align === 'top',
                'dropdown-menu--align-right' => ! in_array($align, ['left', 'top'], true),
                'dropdown-menu--width-standard' => $width === '48',
                $width => $width !== '48',
            ])
            @click="open = false">
        <div class="dropdown-content {{ $contentClasses }}">
            {{ $content }}
        </div>
    </div>
</div>
