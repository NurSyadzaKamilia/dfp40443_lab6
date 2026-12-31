<?php
/** Papar teks dengan selamat | Display text safely */
function escape(string|int|null $text): string
{
 return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}