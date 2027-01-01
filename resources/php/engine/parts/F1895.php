<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1895 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
$t0 = namespace\__loadI64($l1 + 152);
if ((!(($l2 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B10; }
$l2 = ((namespace\__loadI32($l1 + 144)) + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l2 + 26) & 0xFFFFFFFF))) !== 1))) { goto B10; }
$l6 = (namespace\__loadI32($l2 + 16));
if ((($l6 === 0))) { goto B10; }
$l7 = (namespace\__loadI32($l2 + 12));
$l2 = (($l7 * 12) & 0xFFFFFFFF);
$l8 = $l6;
$l9 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B10; }
$t9 = namespace\__loadI64($l1 + 176);
if ((!(($l9 ^ \PHP_INT_MIN) < ($t9 ^ \PHP_INT_MIN)))) { goto B10; }
$t11 = namespace\__loadI64($l1 + 224);
$l6 = (namespace\__loadI32((((namespace\__loadI32($l1 + 168)) + $l2) & 0xFFFFFFFF)));
if ((!(($l6 ^ \PHP_INT_MIN) < ($t11 ^ \PHP_INT_MIN)))) { goto B35; }
if (((((F299::run(((namespace\__loadI32($l1 + 216)) + ((($l6 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l3)) & 1) === 0))) { goto B35; }
F2042::run(($l4 + 8) & 0xFFFFFFFF, $l1, $l9);
$l1 = (namespace\__loadI32($l4 + 8));
$l2 = (namespace\__loadI32($l4 + 12));
$l8 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l4 + 24)));
namespace\__storeI64($l0 + 16, $l8);
namespace\__storeI32($l0 + 12, $l2);
namespace\__storeI32($l0 + 8, $l1);
$l5 = 1;
goto B10;
B35:
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l2 = ($l2 + 12) & 0xFFFFFFFF;
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
continue 1;
}
B10:
namespace\__storeI328($l0, $l5);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
