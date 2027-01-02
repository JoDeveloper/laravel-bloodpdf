<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1055 {
public static function run($l0, $l1, $l2, $l3) {
$l4 = 0;
if ((($l1 >= 128))) { goto B3; }
$t1 = (($l3 & 255) + 4294967295) & 0xFFFFFFFF;
if ($t1 === 0) { goto B8; } elseif ($t1 === 1) { goto B9; } else { goto B3; }
B9:
$l4 = (namespace\__loadI64((($l0 + 336) & 0xFFFFFFFF)));
if ((($l4 === 0))) { goto B8; }
if ((!(($l1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B7; }
$l3 = (namespace\__loadI3216U((((namespace\__loadI32($l0 + 328)) + (($l1 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if (($l3)) { goto B2; }
B8:
$l4 = (namespace\__loadI64((($l0 + 312) & 0xFFFFFFFF)));
if ((($l4 === 0))) { goto B3; }
if ((!(($l1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B6; }
$l3 = (namespace\__loadI3216U((((namespace\__loadI32($l0 + 304)) + (($l1 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($l3 === 0))) { goto B3; }
goto B2;
B7:
namespace\f48(1194397170, 18);
namespace\__trap();
B6:
namespace\f48(1194397170, 45);
namespace\__trap();
B3:
$l3 = $l2;
B2:
return $l3;
}
}
