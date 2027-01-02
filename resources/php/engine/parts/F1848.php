<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1848 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l3 = ($__bloodpdfEngineG0 - 1984) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = (namespace\__loadI64($l1 + 8));
$l5 = (\is_int($v64 = $l4 - $l2) ? $v64 : namespace\__sub64($l4, $l2));
if (((($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B8; }
$l6 = 0;
$l7 = 0;
if ((($l5 === 0))) { goto B16; }
namespace\f73(($l3 + 32) & 0xFFFFFFFF, 0, 0, 0, 624, $l5, 0, 406923017);
$l7 = (namespace\__loadI32($l3 + 32));
$l6 = (namespace\__loadI64($l3 + 48));
B16:
namespace\__store24($l3 + 1960, $l6, 0, $l7);
$l7 = ($l3 + 64) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B30; }
F1991::run(($l3 + 56) & 0xFFFFFFFF, $l1);
if (((namespace\__loadI328U($l3 + 56)))) { goto B36; }
namespace\__copy($__bloodpdfEngineM, ($l3 + 1336) & 0xFFFFFFFF, $l7, 624);
F60::run(($l3 + 1960) & 0xFFFFFFFF, ($l3 + 1336) & 0xFFFFFFFF);
B36:
$l4 = (namespace\__loadI64($l1 + 8));
continue 1;
}
B30:
$l2 = 0;
$l1 = 0;
$l4 = (namespace\__loadI64($l3 + 1968));
if ((($l4 === 0))) { goto B50; }
namespace\f73(($l3 + 8) & 0xFFFFFFFF, 0, 0, 0, 624, $l4, 0, 406923017);
$l1 = (namespace\__loadI32($l3 + 8));
$l2 = (namespace\__loadI64($l3 + 24));
B50:
namespace\__store24($l3 + 1312, $l2, 0, $l1);
$l1 = ($l3 + 64) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { goto B7; }
F1991::run(($l3 + 56) & 0xFFFFFFFF, ($l3 + 1960) & 0xFFFFFFFF);
if (((namespace\__loadI328U($l3 + 56)))) { goto B71; }
namespace\__copy($__bloodpdfEngineM, ($l3 + 688) & 0xFFFFFFFF, $l1, 624);
F60::run(($l3 + 1312) & 0xFFFFFFFF, ($l3 + 688) & 0xFFFFFFFF);
B71:
$l4 = (namespace\__loadI64($l3 + 1968));
continue 1;
}
B8:
namespace\f45(203461508, 2);
namespace\__trap();
B7:
$t17 = namespace\__loadI32($l3 + 1960);
$t18 = namespace\__loadI64($l3 + 1976);
F300::run($t17, 0, $t18);
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l3 + 1328)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l3 + 1320)));
namespace\__storeI64($l0, (namespace\__loadI64($l3 + 1312)));
$__bloodpdfEngineG0 = ($l3 + 1984) & 0xFFFFFFFF;
}
}
