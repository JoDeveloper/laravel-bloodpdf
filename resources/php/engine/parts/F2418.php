<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2418 {
public static function run($l0, $l1, $l2) {
$l3 = 1.0E-6;
$l2 = $l2 - $l1;
if ((($l2 < (1.0E-6)))) { goto B1; }
if ((($l2 != $l2))) { goto B1; }
$l3 = $l2;
if ((($l2 != (1.0E-6)))) { goto B1; }
$l3 = 1.0E-6;
B1:
$l2 = \floor((((namespace\f372(namespace\__fdiv(($l0 - $l1), $l3), 0.0, 1.0)) * (65535.0)) + (0.5)));
return (($l2 != $l2)) ? 0 : (namespace\__sat_u32((namespace\__fmin((namespace\__fmax($l2, (0.0))), (65535.0)))));
}
}
