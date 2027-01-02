<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F445 {
public static function run($l0, $l1, $l2, $l3, $l4) {
$l5 = 0;
$l6 = 0;
$t0 = namespace\__loadI64($l0 + 2872);
if ((!(($l2 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B3; }
$l5 = 4294967295;
$t2 = namespace\__loadI64($l0 + 2352);
$l6 = (namespace\__loadI32((($l1 + 96) & 0xFFFFFFFF)));
if ((!(($l6 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN)))) { goto B8; }
$l5 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2344)) + ((($l6 * 88) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 84));
B8:
$t8 = namespace\__loadF64((((namespace\__loadI32($l0 + 2864)) + ((($l2 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 808);
$t9 = namespace\__loadF64($l1);
F668::run($l0, $l5, $l2, ($l3 + $t8) + $t9, $l4);
return;
B3:
namespace\f48(832608729, 9);
namespace\__trap();
}
}
