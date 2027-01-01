<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F377 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l6 = ($__bloodpdfEngineG0 - 3152) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$t0 = namespace\__loadI64($l0 + 32);
$l7 = (\is_int($v64 = $t0 + 1) ? $v64 : namespace\__add64($t0, 1));
$l8 = ((namespace\__loadI32($l0 + 24)) + 648) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
if ((($l7 === 0))) { goto B10; }
$l9 = (namespace\__loadI64($l8));
$l8 = ($l8 + 920) & 0xFFFFFFFF;
if ((($l9 === 0))) { continue 1; }
break;
}
$l7 = (F438::run($l1, 1248728));
if (((($l7 & 255) !== 1))) { goto B24; }
$l8 = (((($l7 >> 32) & 4294967295)) & 0xFFFFFFFF);
goto B23;
B24:
$l8 = (namespace\__loadI32($l1 + 272));
B23:
if ((!(($l8 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B10; }
$l8 = (namespace\__loadI32((($l4 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((!(($l8 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B10; }
namespace\__copy($__bloodpdfEngineM, ($l6 + 24) & 0xFFFFFFFF, ($l2 + ((($l8 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3128);
F136::run(($l6 + 24) & 0xFFFFFFFF);
namespace\f75(($l6 + 8) & 0xFFFFFFFF, 0, 0, 0, 3128, 953767719);
$l7 = (namespace\__loadI64($l6 + 16));
$l8 = (namespace\__loadI32($l6 + 8));
namespace\__copy($__bloodpdfEngineM, $l8, ($l6 + 24) & 0xFFFFFFFF, 3128);
$t13 = namespace\__loadI32($l0 + 144);
$t14 = namespace\__loadI64($l0 + 152);
$t15 = namespace\__loadI64($l0 + 160);
F439::run($t13, $t14, $t15);
namespace\__store24($l0 + 144, $l7, 1, $l8);
B10:
$__bloodpdfEngineG0 = ($l6 + 3152) & 0xFFFFFFFF;
}
}
