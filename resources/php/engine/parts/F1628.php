<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1628 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0.0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if (((((F1376::run($l0, $l1, $l3)) & 1) === 0))) { goto B14; }
if (($addr = $l2 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 2824) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 3102) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2 + 3103) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$l5 = (F1187::run($l0, $l1, $l3, $t2, $t3, $t4, $t5));
goto B13;
B14:
$l6 = (namespace\__loadI64($l3 + 16));
$t8 = namespace\__loadI64($l3 + 8);
$l7 = (int)(($l6 < -6917529027641081856));
$l8 = ($l7) ? (((($l6 >> 56) & 255)) & 31) : $t8;
$t9 = namespace\__loadI32($l3);
$l9 = ($l7) ? $l3 : $t9;
$l5 = 0.0;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l6 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B13; }
F120::run(($l4 + 48) & 0xFFFFFFFF, $l3, $l6);
$l7 = (namespace\__loadI32($l4 + 48));
if ((((($l7 + 4294839301) & 0xFFFFFFFF) < 5))) { goto B46; }
if ((($l7 !== 8419))) { goto B45; }
B46:
$l6 = (namespace\__loadI64($l4 + 56));
continue 1;
B45:
F1378::run(($l4 + 24) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l6);
$l10 = (namespace\__loadI64($l4 + 32));
$l7 = (namespace\__loadI32($l4 + 24));
$l11 = (namespace\__loadI3216U($l4 + 40));
if ((($l11 === 0))) { goto B65; }
$t19 = namespace\__loadF64($l2 + 2808);
$t20 = namespace\__loadF64($l2 + 2824);
$l12 = (F124::run($l0, $l7, $l11, $t19, $t20));
goto B64;
B65:
if (((($l10 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B77; }
if ((!(($l8 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B76; }
B77:
namespace\f48(646608537, 82);
namespace\__trap();
B76:
$l11 = ($l9 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t24 = namespace\__loadI328S($l11);
if (((($t24 >= 0x80000000 ? $t24 - 0x100000000 : $t24) <= namespace\__s32(4294967231)))) { goto B63; }
if ((($l10 === $l8))) { goto B90; }
$t27 = namespace\__loadI328S((($l9 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t27 >= 0x80000000 ? $t27 - 0x100000000 : $t27) <= namespace\__s32(4294967231)))) { goto B39; }
B90:
namespace\__storeI64($l4 + 16, -5764607523034234880);
namespace\__storeI32($l4 + 4, 0);
namespace\__storeI32($l4, $l11);
namespace\__storeI64($l4 + 8, (\is_int($v64 = $l10 - $l6) ? $v64 : namespace\__sub64($l10, $l6)));
$t29 = namespace\__loadF64($l2 + 2808);
$t30 = namespace\__loadF64($l2 + 2824);
$t31 = namespace\__loadI328U($l2 + 3102);
$t32 = namespace\__loadI328U($l2 + 3103);
$l12 = (F1187::run($l0, $l7, $l4, $t29, $t30, $t31, $t32));
B64:
$l5 = $l5 + $l12;
$l6 = $l10;
continue 1;
B63:
break;
}
namespace\f52(646608537, 82);
namespace\__trap();
B39:
namespace\f52(646608537, 82);
namespace\__trap();
B13:
$__bloodpdfEngineG0 = ($l4 + 64) & 0xFFFFFFFF;
return $l5;
}
}
