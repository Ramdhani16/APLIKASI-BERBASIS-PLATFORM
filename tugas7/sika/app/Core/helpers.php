<?php

/** Output encoding untuk konteks teks dan atribut HTML. */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
