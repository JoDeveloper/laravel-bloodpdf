<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2650 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l4 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = $l3 & 1;
if ((($l5 === 0))) { goto B24; }
$l6 = ((namespace\__loadI32($l0 + 600)) + 1) & 0xFFFFFFFF;
if ((($l6 === 0))) { goto B23; }
namespace\__storeI32($l0 + 600, $l6);
$t3 = namespace\__loadI64($l0 + 400);
if ((!namespace\__ltu64(($l2 & 65535), $t3))) { goto B22; }
if (((((F421::run(((namespace\__loadI32($l0 + 392)) + (namespace\__mul32(($l2 & 65535), 24))) & 0xFFFFFFFF, 1249352)) & 1) === 0))) { goto B18; }
$l6 = ((namespace\__loadI32($l0 + 604)) + 1) & 0xFFFFFFFF;
if ((($l6 === 0))) { goto B21; }
namespace\__storeI32($l0 + 604, $l6);
goto B18;
B24:
$l6 = $l2 & 65535;
if (($addr = $l0 + 638) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
$t10 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if ((($l6 === $t10))) { goto B19; }
if (($addr = $l0 + 640) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
$t12 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if ((($l6 !== $t12))) { goto B18; }
$l6 = ((namespace\__loadI32($l0 + 612)) + 1) & 0xFFFFFFFF;
if ((($l6 === 0))) { goto B20; }
namespace\__storeI32($l0 + 612, $l6);
goto B18;
B23:
namespace\f45(1698005900, 7);
namespace\__trap();
B22:
namespace\f48(1698005900, 13);
namespace\__trap();
B21:
namespace\f45(1698005900, 22);
namespace\__trap();
B20:
namespace\f45(1698005900, 47);
namespace\__trap();
B19:
$l6 = ((namespace\__loadI32($l0 + 608)) + 1) & 0xFFFFFFFF;
if ((($l6 === 0))) { goto B17; }
namespace\__storeI32($l0 + 608, $l6);
B18:
if (($addr = $l0 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l7 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if ((((127 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B81; }
namespace\__storeI32((namespace\f69(($l0 + 440) & 0xFFFFFFFF, 4, 3396011801)), $l1);
goto B14;
B81:
$l6 = $l2;
if (((($l3 & 1) === 0))) { goto B15; }
$t22 = namespace\__loadI64($l0 + 400);
if ((namespace\__ltu64(($l2 & 65535), $t22))) { goto B94; }
namespace\f48(1698005900, 70);
namespace\__trap();
B94:
$l6 = $l2;
$l1 = ((namespace\__loadI32($l0 + 392)) + (namespace\__mul32(($l2 & 65535), 24))) & 0xFFFFFFFF;
$l8 = (namespace\__loadI64($l1 + 16));
$t26 = namespace\__loadI64($l1 + 8);
if (((F2651::run($l1, 0, (($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t26)) & 1)) { goto B15; }
F284::run(($l4 + 8) & 0xFFFFFFFF, $l1);
$l8 = (namespace\__loadI64($l4 + 24));
namespace\__storeI64($l4 + 48, $l8);
namespace\__storeI64($l4 + 40, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l4 + 32, (namespace\__loadI64($l4 + 8)));
$l6 = (F2654::run($l0, ($l4 + 32) & 0xFFFFFFFF));
if ((($l8 > 0))) { goto B16; }
goto B15;
B17:
namespace\f45(1698005900, 35);
namespace\__trap();
B16:
namespace\f64(($l4 + 32) & 0xFFFFFFFF);
B15:
$l8 = (namespace\__loadI64($l0 + 496));
$l9 = $l6 & 65535;
if (((($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B129; }
$l1 = ($l0 + 488) & 0xFFFFFFFF;
F2294::run($l1, namespace\__add64(((\is_int($v64 = $l9 - $l8) ? $v64 : namespace\__sub64($l9, $l8))), 1));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l8 = (namespace\__loadI64($l0 + 496));
if (((($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B129; }
namespace\__storeI32((namespace\f69($l1, 4, 3396011801)), 4294967295);
continue 1;
}
B129:
if ((!(($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B13; }
$l1 = (namespace\__loadI32($l0 + 472));
$l10 = (namespace\__loadI32($l0 + 488));
$l11 = (($l6 & 65535) << (2 & 31)) & 0xFFFFFFFF;
$l12 = (namespace\__loadI32((($l10 + $l11) & 0xFFFFFFFF)));
if ((((namespace\__loadI64($l0 + 504)) !== 0))) { goto B157; }
namespace\__store24($l4 + 56, 0, $l8, $l10);
namespace\f579(($l4 + 56) & 0xFFFFFFFF, $l8, $l8, 3396011801);
$l10 = (namespace\__loadI32($l4 + 56));
$l8 = (namespace\__loadI64($l4 + 64));
namespace\__store24($l0 + 488, (namespace\__loadI64($l4 + 72)), $l8, $l10);
B157:
$l13 = ($l0 + 464) & 0xFFFFFFFF;
namespace\__storeI32((($l10 + $l11) & 0xFFFFFFFF), $l1);
$l10 = (namespace\__loadI32($l0 + 592));
if (($l3 & 1)) { goto B180; }
$t50 = namespace\__loadI3216U($l0 + 634);
if (((($l2 & 65535) !== ($t50 & 65535)))) { goto B180; }
namespace\__storeI32($l0 + 592, $l1);
B180:
$l0 = (namespace\f69($l13, 16, 3396011801));
namespace\__storeI328($l0 + 12, $l5);
namespace\__storeI3216($l0 + 10, $l6);
namespace\__storeI3216($l0 + 8, $l2);
namespace\__storeI32($l0 + 4, $l10);
namespace\__storeI32($l0, $l12);
B14:
$__bloodpdfEngineG0 = ($l4 + 80) & 0xFFFFFFFF;
$s0 = (int)((($l7 ^ \PHP_INT_MIN) < (128 ^ \PHP_INT_MIN)));
return $s0;
B13:
namespace\f48(1698005900, 131);
namespace\__trap();
}
}
