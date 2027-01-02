<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2032 {
public static function run($l0) {
$l1 = \abs($l0);
if (((((int)(($l1 <= (0.04045)))) === 0))) { goto B0; }
$s0 = namespace\__fdiv($l0, (12.92));
return $s0;
B0:
$l1 = (F2226::run(namespace\__fdiv(($l1 + (0.055)), (1.055)), 2.4));
return (($l0 < (0.0))) ? (-$l1) : $l1;
}
}
