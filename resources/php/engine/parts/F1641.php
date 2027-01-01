<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1641 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l6 = ($__bloodpdfEngineG0 - 272) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = (namespace\__loadI64($l1 + 152));
F1642::run(($l6 + 32) & 0xFFFFFFFF, $l0, $l1, $l3, $l4);
namespace\__zero24($l6 + 8);
$l4 = ($l7 & 0xFFFFFFFF);
$l3 = ($l4 + 4294967295) & 0xFFFFFFFF;
$l4 = (((($l4 * 28) & 0xFFFFFFFF)) + 4294967268) & 0xFFFFFFFF;
$l8 = $l2;
$l9 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l8 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B22; }
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
if ((!(($l9 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B21; }
$l10 = (namespace\__loadI32((((namespace\__loadI32($l1 + 144)) + $l4) & 0xFFFFFFFF)));
if ((($l10 >= $l2))) { goto B30; }
$l11 = (F1643::run($l0, $l1, $l10));
$l12 = (namespace\f74(($l6 + 8) & 0xFFFFFFFF, 16, 3861285433));
namespace\__storeI32($l12 + 12, $l11);
namespace\__storeI32($l12 + 8, 4);
namespace\__storeI32($l12 + 4, $l10);
namespace\__storeI32($l12, $l3);
B30:
$l4 = ($l4 + 4294967268) & 0xFFFFFFFF;
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
B22:
F1644::run($l0, $l1, ($l6 + 32) & 0xFFFFFFFF, $l5, ($l6 + 8) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l6 + 24)) === 0))) { goto B51; }
namespace\f85((namespace\__loadI6432U($l6 + 8)));
B51:
F1645::run(($l6 + 32) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l6 + 272) & 0xFFFFFFFF;
return;
B21:
namespace\f48(1930642716, 30);
namespace\__trap();
}
}
