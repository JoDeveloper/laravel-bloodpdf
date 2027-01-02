<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F527 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l4 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = (namespace\__loadI64($l0 + 8));
if ((!(($l1 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B6; }
$l4 = (namespace\__loadI32($l0));
if ((((namespace\__loadI64($l0 + 16)) === 0))) { goto B14; }
$l4 = ((((namespace\__mul32((($l1 & 0xFFFFFFFF)), 112)) + $l4) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 === $l3))) { goto B13; }
$t6 = namespace\__loadI32($l4);
$t7 = namespace\__loadI64($l4 + 8);
$t8 = namespace\__loadI64($l4 + 16);
namespace\f442($t6, $t7, $t8);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l4 = ($l4 + 112) & 0xFFFFFFFF;
continue 1;
}
B14:
if ((($l1 !== 0))) { goto B32; }
namespace\__zero24($l0);
goto B6;
B32:
namespace\__store24($l2 + 8, 0, $l1, $l4);
namespace\f528(($l2 + 8) & 0xFFFFFFFF, $l1, $l1, 3650428773);
$l4 = (namespace\__loadI32($l2 + 8));
$l3 = (namespace\__loadI64($l2 + 16));
namespace\__store24($l0, (namespace\__loadI64($l2 + 24)), $l3, $l4);
goto B6;
B13:
namespace\__storeI64($l0 + 8, $l1);
B6:
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
