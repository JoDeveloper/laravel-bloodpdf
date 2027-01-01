<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2737 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l8 = 0;
$l5 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = $l0;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === $l7))) { goto B10; }
if ((($l1 === $l7))) { goto B9; }
$t2 = namespace\__loadI64($l6);
namespace\f20($l5, $t2, 0, $l3, 0);
$t3 = namespace\__loadI64($l5);
$l8 = (\is_int($v64 = $l4 + $t3) ? $v64 : namespace\__add64($l4, $t3));
namespace\__storeI64($l6, $l8);
$l6 = ($l6 + 8) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$t4 = namespace\__loadI64($l5 + 8);
$l4 = namespace\__add64((((int)((($l8 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))))), $t4);
continue 1;
}
B10:
if ((($l4 === 0))) { goto B29; }
if ((!(($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B8; }
namespace\__storeI64((($l0 + (((($l2 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l4);
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
B29:
$__bloodpdfEngineG0 = ($l5 + 16) & 0xFFFFFFFF;
$s0 = $l2;
return $s0;
B9:
namespace\f48(1070558568, 11);
namespace\__trap();
B8:
namespace\f48(1070558568, 53);
namespace\__trap();
}
}
