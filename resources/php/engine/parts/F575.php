<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F575 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l10 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
if (((((int)(($l4 === 0))) === 0))) { goto B10; }
$l11 = 0;
goto B9;
B10:
$l11 = ((namespace\f266($l4, 16, 3891308017)) & 0xFFFFFFFF);
B9:
if ((!(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B19; }
$l12 = ($l7 + (($l9 & 1) ? 2752 : 2720)) & 0xFFFFFFFF;
$l1 = ($l1 + (((($l3 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l13 = (namespace\__loadI64($l1 + 8));
$l2 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === $l13))) { goto B19; }
$l3 = 0;
$l9 = ((namespace\__loadI32($l1)) + (namespace\__mul32((($l2 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
$l7 = (namespace\__loadI32($l9));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B32; }
$l3 = (namespace\__loadI6432U((($l5 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B32:
$l14 = (namespace\__loadI6416U($l9 + 20));
$l9 = (namespace\__loadI32($l9 + 4));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B47; }
F576::run(($l10 + 16) & 0xFFFFFFFF, ($l12 + (namespace\__mul32((($l3 & 0xFFFFFFFF)), 3152))) & 0xFFFFFFFF);
goto B46;
B47:
namespace\__storeI64($l10 + 23, 0);
namespace\__storeI64($l10 + 16, 0);
B46:
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
$l3 = $l9;
$l14 = (\is_int($v64 = $l14 + $l3) ? $v64 : namespace\__add64($l14, $l3));
$l14 = ((($l14 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? $l14 : $l4;
$l3 = (\is_int($v64 = $l14 - $l3) ? $v64 : namespace\__sub64($l14, $l3));
$l3 = ((($l14 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN))) ? 0 : $l3;
$l9 = ($l11 + (($l9 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { continue 2; }
F577::run($l10, $l9, ($l10 + 16) & 0xFFFFFFFF);
namespace\__storeI64($l9 + 8, (namespace\__loadI64($l10 + 8)));
namespace\__storeI64($l9, (namespace\__loadI64($l10)));
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l9 = ($l9 + 16) & 0xFFFFFFFF;
continue 1;
}
break;
}
B19:
namespace\__store24($l0, $l4, $l4, $l11);
$__bloodpdfEngineG0 = ($l10 + 32) & 0xFFFFFFFF;
}
}
