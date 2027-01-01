<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F86 {
public static function run($l0, $l1, $l2) {
$l5 = 0;
$l3 = $l1 & 255;
$l4 = 0;
$t0 = (($l2 & 255) + 4294967295) & 0xFFFFFFFF;
if ($t0 === 0) { goto B7; } elseif ($t0 === 1) { goto B8; } else { goto B6; }
B8:
$l5 = (namespace\__loadI64((($l0 + 336) & 0xFFFFFFFF)));
if ((($l5 === 0))) { goto B7; }
if ((!(($l3 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B4; }
$l4 = 1;
if (((namespace\__loadI3216U((((namespace\__loadI32($l0 + 328)) + ((($l1 & 255) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))))) { goto B6; }
B7:
$l4 = 0;
$l5 = (namespace\__loadI64((($l0 + 312) & 0xFFFFFFFF)));
if ((($l5 === 0))) { goto B6; }
if ((!(($l3 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B5; }
$l4 = (int)(((namespace\__loadI3216U((((namespace\__loadI32($l0 + 304)) + ((($l1 & 255) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) !== 0));
B6:
$s0 = $l4;
return $s0;
B5:
namespace\f48(1538189855, 37);
namespace\__trap();
B4:
namespace\f48(1538189855, 15);
namespace\__trap();
}
}
