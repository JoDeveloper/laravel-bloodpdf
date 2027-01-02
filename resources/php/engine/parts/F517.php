<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F517 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l6 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
if ((($l5 >= 256))) { goto B8; }
$l7 = (namespace\__loadI32($l0 + 92));
if ((($l7 === 4294967295))) { goto B11; }
if ((!(($l7 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B11; }
$l7 = ($l1 + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t4 = namespace\__loadI64((($l7 + 272) & 0xFFFFFFFF));
$t5 = namespace\__loadI64((($l7 + 280) & 0xFFFFFFFF));
if (((((F524::run($l0, $t4, $t5)) & 1) === 0))) { goto B11; }
$l7 = ($l7 + 264) & 0xFFFFFFFF;
if (((namespace\f66($l7, 1241304)) & 1)) { goto B11; }
$l8 = ($l6 + 32) & 0xFFFFFFFF;
namespace\__storeI64($l8 + 16, (namespace\__loadI64($l7 + 16)));
namespace\__storeI64($l8, (namespace\__loadI64($l7)));
namespace\__storeI64($l8 + 8, (namespace\__loadI64($l7 + 8)));
namespace\__storeI64($l6 + 24, (namespace\__loadI64($l0 + 24)));
namespace\__storeI64($l6 + 16, (namespace\__loadI64($l0 + 16)));
namespace\__storeI64($l6 + 8, (namespace\__loadI64($l0 + 8)));
namespace\__storeI64($l6, (namespace\__loadI64($l0)));
$l9 = (namespace\__loadI64($l6 + 48));
if ((($l9 > 0))) { goto B44; }
if ((($l9 !== -5764607523034234880))) { goto B43; }
B44:
namespace\f115($l8);
B43:
namespace\__storeI32($l6 + 60, $l3);
namespace\__storeI32($l6 + 56, 0);
$t20 = F247::run($l4, 64, 1235903021);
namespace\__copy($__bloodpdfEngineM, $t20, $l6, 64);
B11:
$l7 = ($l5 + 1) & 0xFFFFFFFF;
$l9 = (namespace\__loadI64($l0 + 40));
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === 0))) { goto B8; }
F517::run(((namespace\__loadI32($l0 + 32)) + $l5) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l7);
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
$l5 = ($l5 + 112) & 0xFFFFFFFF;
continue 1;
}
B8:
$__bloodpdfEngineG0 = ($l6 + 64) & 0xFFFFFFFF;
}
}
