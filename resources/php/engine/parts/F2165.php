<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2165 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = (($l1 < 43799)) ? 0 : 8;
$t0 = $l3;
$l3 = $l3 | 4;
$t1 = namespace\__loadI32((((((($l3 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + 1250148) & 0xFFFFFFFF));
$l3 = (($l1 < $t1)) ? $t0 : $l3;
$t2 = $l3;
$l3 = $l3 | 2;
$t3 = namespace\__loadI32((((((($l3 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + 1250148) & 0xFFFFFFFF));
$l3 = (($l1 < $t3)) ? $t2 : $l3;
$t4 = $l3;
$l3 = $l3 | 1;
$t5 = namespace\__loadI32((((((($l3 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + 1250148) & 0xFFFFFFFF));
$l4 = (((($l1 < $t5)) ? $t4 : $l3) & 0xFFFFFFFF);
namespace\__storeI64($l2 + 8, (namespace\__loadI6416U((((($l4 << (1 & 31)) & 0xFFFFFFFF) + 1250212) & 0xFFFFFFFF))));
$l5 = (namespace\__loadI6432U((((($l4 << (2 & 31)) & 0xFFFFFFFF) + 1250148) & 0xFFFFFFFF)));
$l3 = (namespace\__loadI64($l0 + 16));
$t9 = namespace\__loadI64($l0 + 8);
$l4 = (int)(($l3 < -6917529027641081856));
$l3 = ($l4) ? (((($l3 >> 56) & 255)) & 31) : $t9;
$t10 = namespace\__loadI32($l0);
$l0 = ($l4) ? $l0 : $t10;
$l6 = $l1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = 0;
if ((!(((namespace\__loadI64($l2 + 8)) ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B34; }
$l7 = (F2594::run($l0, $l3, ($l2 + 8) & 0xFFFFFFFF));
$l8 = (F2594::run($l0, $l3, ($l2 + 8) & 0xFFFFFFFF));
$l5 = (\is_int($v64 = $l7 + $l5) ? $v64 : namespace\__add64($l7, $l5));
if (((($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B34; }
$l7 = (\is_int($v64 = $l5 + $l8) ? $v64 : namespace\__add64($l5, $l8));
$l5 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
if (((($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { continue 1; }
break;
}
$l1 = 1;
B34:
$__bloodpdfEngineG0 = ($l2 + 16) & 0xFFFFFFFF;
return $l1;
}
}
