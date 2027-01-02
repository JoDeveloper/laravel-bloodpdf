<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1801 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineG0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0;
$l7 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = 0;
$l9 = (F1802::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, 0));
$t1 = namespace\__loadI64($l0 + 2432);
if ((!(($l2 ^ \PHP_INT_MIN) < ($t1 ^ \PHP_INT_MIN)))) { goto B12; }
$l8 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B12:
$t5 = namespace\__loadI64($l0 + 736);
if ((!(($l8 ^ \PHP_INT_MIN) < ($t5 ^ \PHP_INT_MIN)))) { goto B20; }
$l0 = ((namespace\__loadI32($l0 + 728)) + ((($l8 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F138::run(($l7 + 32) & 0xFFFFFFFF, $l0, $l3);
F139::run(($l7 + 64) & 0xFFFFFFFF, $l0);
namespace\f562(($l7 + 16) & 0xFFFFFFFF, ($l0 + 1496) & 0xFFFFFFFF, $l4);
$l10 = (namespace\__loadF64($l7 + 32));
$l11 = (namespace\__loadF64($l7 + 48));
$l12 = (namespace\__loadF64($l7 + 64));
$l13 = (namespace\__loadF64($l7 + 80));
$l3 = (($l10 + $l11) + $l12) + $l13;
if ((((namespace\__loadI64($l7 + 16)) !== 1))) { goto B40; }
$l14 = (namespace\__loadI64($l7 + 24));
goto B39;
B40:
F1596::run($l7, $l0, $l9 - $l3, $l4, $l3);
if ((((namespace\__loadI64($l7)) !== 1))) { goto B38; }
$l14 = (namespace\__loadI64($l7 + 8));
B39:
$t19 = F1254::run((namespace\__loadI328U((($l0 + 3061) & 0xFFFFFFFF))), \unpack('e', \pack('q', $l14))[1], $l10, $l11, $l12, $l13);
$l9 = $l3 + $t19;
B38:
$__bloodpdfEngineG0 = ($l7 + 96) & 0xFFFFFFFF;
$s0 = $l9;
return $s0;
B20:
namespace\f48(456604350, 11);
namespace\__trap();
}
}
