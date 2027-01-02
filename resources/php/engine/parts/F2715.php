<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2715 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0;
$l6 = 0;
if (((($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B4; }
if (((($l1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B4; }
if (((($l4 ^ \PHP_INT_MIN) < (32 ^ \PHP_INT_MIN)))) { goto B9; }
$l3 = 0;
if (((($l4 ^ \PHP_INT_MIN) < (64 ^ \PHP_INT_MIN)))) { goto B13; }
$l1 = (\is_int($v64 = $l4 + -64) ? $v64 : namespace\__add64($l4, -64));
$l3 = 0;
$l5 = $l2;
$l6 = $l0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l1 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B13; }
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l6 + 24, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l6 + 16, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l6 + 8, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l6, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
$t9 = namespace\__loadI64((($l5 + 56) & 0xFFFFFFFF));
namespace\__storeI64((($l6 + 56) & 0xFFFFFFFF), $t9);
$t10 = namespace\__loadI64((($l5 + 48) & 0xFFFFFFFF));
namespace\__storeI64((($l6 + 48) & 0xFFFFFFFF), $t10);
$t11 = namespace\__loadI64((($l5 + 40) & 0xFFFFFFFF));
namespace\__storeI64((($l6 + 40) & 0xFFFFFFFF), $t11);
$t12 = namespace\__loadI64((($l5 + 32) & 0xFFFFFFFF));
namespace\__storeI64((($l6 + 32) & 0xFFFFFFFF), $t12);
$l5 = ($l5 + 64) & 0xFFFFFFFF;
$l6 = ($l6 + 64) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + 64) ? $v64 : namespace\__add64($l3, 64));
continue 1;
}
B13:
$l1 = $l3 | 32;
if ((!(($l4 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B51; }
$l1 = $l3;
goto B50;
B51:
$l6 = ($l3 & 0xFFFFFFFF);
$l5 = ($l0 + $l6) & 0xFFFFFFFF;
$l6 = ($l2 + $l6) & 0xFFFFFFFF;
namespace\__storeI64($l5 + 24, (namespace\__loadI64($l6 + 24)));
namespace\__storeI64($l5 + 16, (namespace\__loadI64($l6 + 16)));
namespace\__storeI64($l5 + 8, (namespace\__loadI64($l6 + 8)));
namespace\__storeI64($l5, (namespace\__loadI64($l6)));
B50:
if ((!(($l1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B4; }
$l6 = ((($l4 & 0xFFFFFFFF)) + 4294967264) & 0xFFFFFFFF;
$l5 = ($l0 + $l6) & 0xFFFFFFFF;
$l6 = ($l2 + $l6) & 0xFFFFFFFF;
namespace\__storeI64($l5 + 24, (namespace\__loadI64($l6 + 24)));
namespace\__storeI64($l5 + 16, (namespace\__loadI64($l6 + 16)));
namespace\__storeI64($l5 + 8, (namespace\__loadI64($l6 + 8)));
namespace\__storeI64($l5, (namespace\__loadI64($l6)));
return;
B9:
if (((($l4 ^ \PHP_INT_MIN) < (16 ^ \PHP_INT_MIN)))) { goto B85; }
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l0, (namespace\__loadI64($l2)));
$l5 = ((($l4 & 0xFFFFFFFF)) + 4294967280) & 0xFFFFFFFF;
$l6 = ($l0 + $l5) & 0xFFFFFFFF;
$l5 = ($l2 + $l5) & 0xFFFFFFFF;
namespace\__storeI64($l6, (namespace\__loadI64($l5)));
namespace\__storeI64($l6 + 8, (namespace\__loadI64($l5 + 8)));
return;
B85:
if (((($l4 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN)))) { goto B101; }
namespace\__storeI64($l0, (namespace\__loadI64($l2)));
$l5 = ((($l4 & 0xFFFFFFFF)) + 4294967288) & 0xFFFFFFFF;
$t30 = namespace\__loadI64((($l2 + $l5) & 0xFFFFFFFF));
namespace\__storeI64((($l0 + $l5) & 0xFFFFFFFF), $t30);
return;
B101:
if (((($l4 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN)))) { goto B111; }
namespace\__storeI32($l0, (namespace\__loadI32($l2)));
$l5 = ((($l4 & 0xFFFFFFFF)) + 4294967292) & 0xFFFFFFFF;
$t33 = namespace\__loadI32((($l2 + $l5) & 0xFFFFFFFF));
namespace\__storeI32((($l0 + $l5) & 0xFFFFFFFF), $t33);
return;
B111:
if (((($l4 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B121; }
namespace\__storeI3216($l0, (namespace\__loadI3216U($l2)));
$l5 = ((($l4 & 0xFFFFFFFF)) + 4294967295) & 0xFFFFFFFF;
$t36 = namespace\__loadI328U((($l2 + $l5) & 0xFFFFFFFF));
namespace\__storeI328((($l0 + $l5) & 0xFFFFFFFF), $t36);
return;
B121:
if ((($l4 !== 1))) { goto B4; }
namespace\__storeI328($l0, (namespace\__loadI328U($l2)));
B4:
}
}
