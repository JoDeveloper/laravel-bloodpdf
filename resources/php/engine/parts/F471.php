<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F471 {
public static function run($l0) {
$l2 = 0.0;
$l3 = 0.0;
$t0 = namespace\__loadI64($l0 + 2648);
$l1 = (namespace\__loadI32($l0 + 3224));
if ((!(($l1 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B3; }
$l2 = 0.0;
$l1 = ((namespace\__loadI32($l0 + 2640)) + ((($l1 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t4 = namespace\__loadF64($l1 + 856);
$t5 = namespace\__loadF64($l1 + 888);
$t6 = namespace\__loadF64($l0 + 3152);
$t7 = namespace\__loadF64($l0 + 3160);
$l3 = (($t4 - $t5) - $t6) - $t7;
if (((((int)(($l3 >= (0.0)))) === 0))) { goto B10; }
$l2 = $l3;
if ((($l3 != (0.0)))) { goto B10; }
$l2 = 0.0;
B10:
$s0 = $l2;
return $s0;
B3:
namespace\f48(1971653516, 1);
namespace\__trap();
}
}
