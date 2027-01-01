<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1024 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l3 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
namespace\__zero24($l3 + 120);
$l5 = (namespace\__loadI64($l1 + 16));
$t1 = namespace\__loadI64($l1 + 8);
$l6 = (int)(($l5 < -6917529027641081856));
$l7 = ($l6) ? (((($l5 >> 56) & 255)) & 31) : $t1;
$t2 = namespace\__loadI32($l1);
$l8 = ($l6) ? $l1 : $t2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l7 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B26; }
$l5 = (F1682::run($l1, $l4, $l2, 0));
if (((($l5 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B32; }
$l6 = ($l4 & 0xFFFFFFFF);
if ((($l7 === $l4))) { goto B38; }
$t7 = namespace\__loadI328S((($l8 + $l6) & 0xFFFFFFFF));
if (((($t7 >= 0x80000000 ? $t7 - 0x100000000 : $t7) <= namespace\__s32(4294967231)))) { goto B25; }
B38:
namespace\__storeI64($l3 + 88, -5764607523034234880);
namespace\__storeI32($l3 + 76, 0);
namespace\__storeI64($l3 + 80, (\is_int($v64 = $l7 - $l4) ? $v64 : namespace\__sub64($l7, $l4)));
namespace\__storeI32($l3 + 72, ($l8 + $l6) & 0xFFFFFFFF);
namespace\f65(($l3 + 24) & 0xFFFFFFFF, ($l3 + 72) & 0xFFFFFFFF);
$l4 = (namespace\__loadI64($l3 + 40));
namespace\__storeI64($l3 + 112, $l4);
$l5 = (namespace\__loadI64($l3 + 32));
namespace\__storeI64($l3 + 104, $l5);
namespace\__storeI64($l3 + 96, (namespace\__loadI64($l3 + 24)));
$t12 = namespace\__loadI64($l3 + 128);
if ((((((($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $l5) | $t12) === 0))) { goto B31; }
$l6 = (namespace\f74(($l3 + 120) & 0xFFFFFFFF, 24, 2361527943));
namespace\__storeI64($l6 + 16, (namespace\__loadI64($l3 + 112)));
namespace\__storeI64($l6 + 8, (namespace\__loadI64($l3 + 104)));
namespace\__storeI64($l6, (namespace\__loadI64($l3 + 96)));
goto B26;
B32:
if (((($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B24; }
$l6 = ($l8 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t19 = namespace\__loadI328S($l6);
if (((($t19 >= 0x80000000 ? $t19 - 0x100000000 : $t19) <= namespace\__s32(4294967231)))) { goto B23; }
$t21 = namespace\__loadI328S((($l8 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t21 >= 0x80000000 ? $t21 - 0x100000000 : $t21) <= namespace\__s32(4294967231)))) { goto B22; }
namespace\__storeI64($l3 + 64, -5764607523034234880);
namespace\__storeI32($l3 + 52, 0);
namespace\__storeI32($l3 + 48, $l6);
namespace\__storeI64($l3 + 56, (\is_int($v64 = $l5 - $l4) ? $v64 : namespace\__sub64($l5, $l4)));
namespace\f65($l3, ($l3 + 48) & 0xFFFFFFFF);
$l4 = (namespace\__loadI64($l3));
$l9 = (namespace\__loadI64($l3 + 8));
$l10 = (namespace\__loadI64($l3 + 16));
$l6 = (namespace\f74(($l3 + 120) & 0xFFFFFFFF, 24, 2361527943));
namespace\__storeI64($l6 + 16, $l10);
namespace\__storeI64($l6 + 8, $l9);
namespace\__storeI64($l6, $l4);
$l4 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
continue 1;
B31:
break;
}
if ((($l4 < 1))) { goto B26; }
namespace\f64(($l3 + 96) & 0xFFFFFFFF);
B26:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l3 + 136)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l3 + 128)));
namespace\__storeI64($l0, (namespace\__loadI64($l3 + 120)));
$__bloodpdfEngineG0 = ($l3 + 144) & 0xFFFFFFFF;
return;
B25:
namespace\f52(1180763971, 39);
namespace\__trap();
B24:
namespace\f48(1180763971, 28);
namespace\__trap();
B23:
namespace\f52(1180763971, 28);
namespace\__trap();
B22:
namespace\f52(1180763971, 28);
namespace\__trap();
}
}
