<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2606 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
if (((($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B6; }
if (((($l1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B6; }
if (((($l4 ^ \PHP_INT_MIN) < (32 ^ \PHP_INT_MIN)))) { goto B11; }
$l5 = 0;
if (((($l4 ^ \PHP_INT_MIN) < (64 ^ \PHP_INT_MIN)))) { goto B15; }
$l6 = ((($l3 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN))) ? $l3 : $l1;
$l1 = (\is_int($v64 = $l4 + -64) ? $v64 : namespace\__add64($l4, -64));
$l5 = 0;
$l7 = $l2;
$l8 = $l0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B15; }
$l3 = (\is_int($v64 = $l5 + 64) ? $v64 : namespace\__add64($l5, 64));
if (((($l6 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B15; }
if (($addr = $l7 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l8 + 24, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l8 + 16, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l8 + 8, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l8, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
$t10 = namespace\__loadI64((($l7 + 56) & 0xFFFFFFFF));
namespace\__storeI64((($l8 + 56) & 0xFFFFFFFF), $t10);
$t11 = namespace\__loadI64((($l7 + 48) & 0xFFFFFFFF));
namespace\__storeI64((($l8 + 48) & 0xFFFFFFFF), $t11);
$t12 = namespace\__loadI64((($l7 + 40) & 0xFFFFFFFF));
namespace\__storeI64((($l8 + 40) & 0xFFFFFFFF), $t12);
$t13 = namespace\__loadI64((($l7 + 32) & 0xFFFFFFFF));
namespace\__storeI64((($l8 + 32) & 0xFFFFFFFF), $t13);
$l7 = ($l7 + 64) & 0xFFFFFFFF;
$l8 = ($l8 + 64) & 0xFFFFFFFF;
$l5 = $l3;
continue 1;
}
B15:
$l3 = $l5 | 32;
if ((!(($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B57; }
$l3 = $l5;
goto B56;
B57:
$l8 = ($l5 & 0xFFFFFFFF);
$l7 = ($l0 + $l8) & 0xFFFFFFFF;
$l8 = ($l2 + $l8) & 0xFFFFFFFF;
namespace\__storeI64($l7 + 24, (namespace\__loadI64($l8 + 24)));
namespace\__storeI64($l7 + 16, (namespace\__loadI64($l8 + 16)));
namespace\__storeI64($l7 + 8, (namespace\__loadI64($l8 + 8)));
namespace\__storeI64($l7, (namespace\__loadI64($l8)));
B56:
if ((!(($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B6; }
$l8 = ((($l4 & 0xFFFFFFFF)) + 4294967264) & 0xFFFFFFFF;
$l7 = ($l0 + $l8) & 0xFFFFFFFF;
$l8 = ($l2 + $l8) & 0xFFFFFFFF;
namespace\__storeI64($l7 + 24, (namespace\__loadI64($l8 + 24)));
namespace\__storeI64($l7 + 16, (namespace\__loadI64($l8 + 16)));
namespace\__storeI64($l7 + 8, (namespace\__loadI64($l8 + 8)));
namespace\__storeI64($l7, (namespace\__loadI64($l8)));
return;
B11:
if (((($l4 ^ \PHP_INT_MIN) < (16 ^ \PHP_INT_MIN)))) { goto B91; }
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l0, (namespace\__loadI64($l2)));
$l7 = ((($l4 & 0xFFFFFFFF)) + 4294967280) & 0xFFFFFFFF;
$l8 = ($l0 + $l7) & 0xFFFFFFFF;
$l7 = ($l2 + $l7) & 0xFFFFFFFF;
namespace\__storeI64($l8, (namespace\__loadI64($l7)));
namespace\__storeI64($l8 + 8, (namespace\__loadI64($l7 + 8)));
return;
B91:
if (((($l4 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN)))) { goto B107; }
namespace\__storeI64($l0, (namespace\__loadI64($l2)));
$l7 = ((($l4 & 0xFFFFFFFF)) + 4294967288) & 0xFFFFFFFF;
$t31 = namespace\__loadI64((($l2 + $l7) & 0xFFFFFFFF));
namespace\__storeI64((($l0 + $l7) & 0xFFFFFFFF), $t31);
return;
B107:
if (((($l4 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN)))) { goto B117; }
namespace\__storeI32($l0, (namespace\__loadI32($l2)));
$l7 = ((($l4 & 0xFFFFFFFF)) + 4294967292) & 0xFFFFFFFF;
$t34 = namespace\__loadI32((($l2 + $l7) & 0xFFFFFFFF));
namespace\__storeI32((($l0 + $l7) & 0xFFFFFFFF), $t34);
return;
B117:
if (((($l4 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B127; }
namespace\__storeI3216($l0, (namespace\__loadI3216U($l2)));
$l7 = ((($l4 & 0xFFFFFFFF)) + 4294967295) & 0xFFFFFFFF;
$t37 = namespace\__loadI328U((($l2 + $l7) & 0xFFFFFFFF));
namespace\__storeI328((($l0 + $l7) & 0xFFFFFFFF), $t37);
return;
B127:
if ((($l4 !== 1))) { goto B6; }
namespace\__storeI328($l0, (namespace\__loadI328U($l2)));
B6:
}
}
