<?php

$range = range(0, 100);

$some = [
    'p' => 'padding',
    'm' => 'margin',
    'pl' => 'padding-left',
    'pr' => 'padding-right',
    'pt' => 'padding-top',
    'pb' => 'padding-bottom',
    'ml' => 'margin-left',
    'mr' => 'margin-right',
    'mt' => 'margin-top',
    'mb' => 'margin-bottom',
    'px' => 'padding-block',
    'py' => 'padding-inline',
    'mx' => 'margin-block',
    'my' => 'margin-inline',
];

$result = "";

foreach($some as $alias => $css) {
    foreach ($range as $value) {
        $result .= ".{$alias}-{$value} { {$css}: {$value}px }";
    }
}
var_dump($result);
// file_put_contents('access/css/base.css', $result);

?>