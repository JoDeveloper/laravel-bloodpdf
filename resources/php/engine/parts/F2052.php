<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2052 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l5 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
if ((($l4 > 255))) { goto B9; }
$l6 = ($l5 + 24) & 0xFFFFFFFF;
$l7 = ($l4 + 1) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === 0))) { goto B9; }
$t2 = namespace\__loadI64($l0 + 264);
$l4 = (namespace\__loadI32((($l1 + 84) & 0xFFFFFFFF)));
if ((!(($l4 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN)))) { goto B8; }
$l4 = ((namespace\__loadI32($l0 + 256)) + ((($l4 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l8 = (namespace\__loadI64((($l4 + 1320) & 0xFFFFFFFF)));
$t7 = namespace\__loadI64((($l4 + 1312) & 0xFFFFFFFF));
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t7) === 0))) { goto B23; }
if ((((namespace\__loadI328U((($l1 + 106) & 0xFFFFFFFF))) === 3))) { goto B23; }
$l4 = ($l4 + 1304) & 0xFFFFFFFF;
$l8 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l5 + 16, $l8);
namespace\__storeI64($l5 + 8, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l5, (namespace\__loadI64($l4)));
if ((($l8 > 0))) { goto B43; }
if ((($l8 !== -5764607523034234880))) { goto B42; }
B43:
namespace\f115($l5);
B42:
namespace\__storeI64($l6 + 24, (namespace\__loadI64($l1 + 24)));
namespace\__storeI64($l6 + 16, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l6 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l6, (namespace\__loadI64($l1)));
namespace\__storeI32($l5 + 56, (namespace\__loadI32((($l1 + 92) & 0xFFFFFFFF))));
$t21 = F247::run($l3, 64, 1448219727);
namespace\__copy($__bloodpdfEngineM, $t21, $l5, 64);
B23:
$t22 = namespace\__loadI32((($l1 + 32) & 0xFFFFFFFF));
$l8 = (namespace\__loadI64((($l1 + 40) & 0xFFFFFFFF)));
F2052::run($l0, (($l8 === 0)) ? 1299584 : $t22, $l8, $l3, $l7);
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
$l1 = ($l1 + 112) & 0xFFFFFFFF;
continue 1;
}
B9:
$__bloodpdfEngineG0 = ($l5 + 64) & 0xFFFFFFFF;
return;
B8:
namespace\f48(724109863, 17);
namespace\__trap();
}
}
