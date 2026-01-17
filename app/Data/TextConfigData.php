<?php

namespace App\Data;

class TextConfigData extends PropertyConfigData
{
    public function __construct(
        public PropertyDiplayOptionsData $displayOptions,
    ) {
    }
}
