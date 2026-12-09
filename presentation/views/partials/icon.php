<?php
function mr_icon(string $name, string $class = ''): string
{
  $v = filemtime(__DIR__ . '/../../assets/images/icons.svg');
  return '<svg class="mr-i' . ($class ? " $class" : '') . '" aria-hidden="true"><use href="presentation/assets/images/icons.svg?v=' . $v . '#' . $name . '"/></svg>';
}
