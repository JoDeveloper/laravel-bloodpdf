<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F620 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l4 = 0.0;
$l5 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = namespace\__loadI64($l0 + 2648);
$l3 = (namespace\__loadI32($l0 + 3224));
if ((!(($l3 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B6; }
$l3 = ((namespace\__loadI32($l0 + 2640)) + ((($l3 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t4 = namespace\__loadF64($l3 + 888);
$t5 = namespace\__loadF64($l3 + 896);
$t6 = namespace\__loadI64($l3 + 744);
F616::run($l2, $l0, $l1, $t4, $t5, $t6);
$l4 = 0.0;
$t7 = namespace\__loadF64($l2);
$t8 = namespace\__loadF64($l3 + 888);
$l5 = $t7 - $t8;
if (((((int)(($l5 >= (0.0)))) === 0))) { goto B19; }
$l4 = $l5;
if ((($l5 != (0.0)))) { goto B19; }
$l4 = 0.0;
B19:
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
$s0 = $l4;
return $s0;
B6:
namespace\f48(1824182690, 1);
namespace\__trap();
}
}
