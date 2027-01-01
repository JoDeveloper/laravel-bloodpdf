<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F810 {
public static function run($l0, $l1) {
$l3 = 0.0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$t0 = namespace\__loadI64($l1 + 136);
$l2 = (namespace\__loadI32($l0 + 88));
if ((!(($l2 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B5; }
$l3 = 0.0;
$l1 = ((namespace\__loadI32($l1 + 128)) + ((($l2 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l4 = (namespace\__loadF64($l1 + 16));
$l5 = 0.0;
$l6 = (namespace\__loadF64($l1));
if (((((int)(($l6 >= (0.0)))) === 0))) { goto B17; }
$l5 = $l6;
if ((($l6 != (0.0)))) { goto B17; }
$l5 = 0.0;
B17:
$l6 = (namespace\__loadF64($l0 + 24));
if (((((int)(($l4 >= (0.0)))) === 0))) { goto B29; }
$l3 = $l4;
if ((($l4 != (0.0)))) { goto B29; }
$l3 = 0.0;
B29:
$s0 = ($l5 + $l6) + $l3;
return $s0;
B5:
namespace\f48(707554122, 1);
namespace\__trap();
}
}
