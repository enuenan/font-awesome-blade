<?php

namespace Enuenan\FontAwesomeBlade\Components;

use Illuminate\View\Component;

class Fa extends Component
{
    public function __construct(
        public string $icon,
        public ?string $style = null,
        public ?string $family = null,
        public ?string $tag = 'i',

        public bool $spin = false,
        public bool $pulse = false,
        public bool $fw = false,
        public ?string $size = null,
        public ?string $rotate = null,
        public ?string $flip = null,

        public bool $beat = false,
        public bool $fade = false,
        public bool $bounce = false,
        public bool $shake = false,
        public ?string $mode = null

    ) {
        //
    }

    public function render()
    {
        return view('font-awesome-blade::components.fa');
    }
}
