<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2283 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l4 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if (((namespace\__loadI328U($l0 + 457)))) { goto B18; }
if (((namespace\__loadI328U($l0 + 458)) & 1)) { goto B18; }
if (((((namespace\__loadI328U($l0 + 459)) & 1) === 0))) { goto B17; }
B18:
if (((($l3 & 1) === 0))) { goto B30; }
$l5 = (namespace\__loadI64($l1 + 672));
$t8 = namespace\__loadI64($l1 + 664);
$l6 = (int)(($l5 < -6917529027641081856));
$l7 = ($l6) ? (((($l5 >> 56) & 255)) & 31) : $t8;
$l8 = ($l1 + 656) & 0xFFFFFFFF;
$l5 = (namespace\__loadI64($l1 + 752));
$l9 = 0;
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l5 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B50; }
$t11 = namespace\__loadI32($l8);
$l3 = ($l6) ? $l8 : $t11;
$l1 = ($l3 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l1)) === 60))) { goto B53; }
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
continue 1;
B53:
$l11 = (\is_int($v64 = $l5 + 3) ? $v64 : namespace\__add64($l5, 3));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B63; }
if ((((namespace\__loadI328U((($l1 + 1) & 0xFFFFFFFF))) !== 33))) { goto B63; }
if ((((namespace\__loadI328U((($l1 + 2) & 0xFFFFFFFF))) !== 45))) { goto B63; }
if ((((namespace\__loadI328U((($l3 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 45))) { goto B63; }
$l11 = (\is_int($v64 = $l5 + 6) ? $v64 : namespace\__add64($l5, 6));
$l11 = namespace\__add64((((($l11 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? $l7 : $l11), -2);
$l5 = (\is_int($v64 = $l5 + 4) ? $v64 : namespace\__add64($l5, 4));
$l1 = ($l1 + 4) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!namespace\__ltu64(((\is_int($v64 = $l5 + 2) ? $v64 : namespace\__add64($l5, 2))), $l7))) { goto B83; }
if ((((namespace\__loadI328U($l1)) !== 45))) { goto B82; }
if ((((namespace\__loadI328U((($l1 + 1) & 0xFFFFFFFF))) !== 45))) { goto B82; }
if ((((namespace\__loadI328U((($l1 + 2) & 0xFFFFFFFF))) !== 62))) { goto B82; }
$l11 = $l5;
B83:
$l5 = (\is_int($v64 = $l11 + 3) ? $v64 : namespace\__add64($l11, 3));
continue 2;
B82:
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
continue 1;
}
B63:
$l12 = 0;
$l13 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l14 = $l13;
if ((!(($l13 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B108; }
$l12 = (int)(((namespace\__loadI328U((($l3 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF))) === 47));
$l14 = ($l12) ? ((\is_int($v64 = $l5 + 2) ? $v64 : namespace\__add64($l5, 2))) : $l13;
B108:
$l11 = ((($l14 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? $l7 : $l14;
$l15 = ($l14 & 0xFFFFFFFF);
$l1 = ($l3 + $l15) & 0xFFFFFFFF;
$l5 = $l14;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === $l5))) { goto B50; }
$l16 = (namespace\__loadI328S($l1));
if (((((F2287::run($l16)) & 1) === 0))) { goto B123; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
continue 1;
B123:
break;
}
if ((($l14 === $l7))) { goto B135; }
$t35 = namespace\__loadI328S((($l3 + $l15) & 0xFFFFFFFF));
if (((($t35 >= 0x80000000 ? $t35 - 0x100000000 : $t35) <= namespace\__s32(4294967231)))) { goto B49; }
B135:
if (((($l16 >= 0x80000000 ? $l16 - 0x100000000 : $l16) <= namespace\__s32(4294967231)))) { goto B48; }
namespace\__storeI64($l4 + 120, -5764607523034234880);
namespace\__storeI32($l4 + 108, 0);
$l11 = (\is_int($v64 = $l5 - $l14) ? $v64 : namespace\__sub64($l5, $l14));
namespace\__storeI64($l4 + 112, $l11);
$l3 = ($l3 + $l15) & 0xFFFFFFFF;
namespace\__storeI32($l4 + 104, $l3);
if (((((F299::run(($l4 + 104) & 0xFFFFFFFF, 1248048)) & 1) === 0))) { goto B152; }
if ((($l12 === 0))) { goto B151; }
if ((($l9 === 0))) { goto B29; }
$l9 = ($l9 + 4294967295) & 0xFFFFFFFF;
goto B45;
B152:
if (($l9)) { goto B45; }
if ((($l12 === 0))) { goto B150; }
goto B46;
B151:
$l9 = ($l9 + 1) & 0xFFFFFFFF;
if (($l9)) { goto B45; }
namespace\f45(920717665, 194);
namespace\__trap();
B150:
namespace\__storeI64($l4 + 72, -5764607523034234880);
namespace\__storeI64($l4 + 64, $l11);
namespace\__storeI32($l4 + 60, 0);
namespace\__storeI32($l4 + 56, $l3);
if (((((F299::run(($l4 + 56) & 0xFFFFFFFF, 1248264)) & 1) === 0))) { goto B46; }
$l10 = ($l10 + 1) & 0xFFFFFFFF;
if ((($l10 === 0))) { goto B47; }
$l9 = 0;
if ((($l10 > 511))) { goto B29; }
goto B45;
B50:
$l10 = (($l10 > 1)) ? $l10 : 1;
goto B29;
B49:
namespace\f52(920717665, 168);
namespace\__trap();
B48:
namespace\f52(920717665, 168);
namespace\__trap();
B47:
namespace\f45(920717665, 211);
namespace\__trap();
B46:
namespace\__storeI64($l4 + 96, -5764607523034234880);
namespace\__storeI64($l4 + 88, $l11);
namespace\__storeI32($l4 + 84, 0);
namespace\__storeI32($l4 + 80, $l3);
if (((F299::run(($l4 + 80) & 0xFFFFFFFF, 1247952)) & 1)) { goto B29; }
namespace\__storeI64($l4 + 48, -5764607523034234880);
namespace\__storeI64($l4 + 40, $l11);
namespace\__storeI32($l4 + 36, 0);
namespace\__storeI32($l4 + 32, $l3);
if (((F299::run(($l4 + 32) & 0xFFFFFFFF, 1247880)) & 1)) { goto B29; }
namespace\__storeI64($l4 + 24, -5764607523034234880);
namespace\__storeI64($l4 + 16, $l11);
$l9 = 0;
namespace\__storeI32($l4 + 12, 0);
namespace\__storeI32($l4 + 8, $l3);
if (((F299::run(($l4 + 8) & 0xFFFFFFFF, 1248072)) & 1)) { goto B29; }
B45:
$l11 = ((($l5 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? $l7 : $l5;
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l5 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B232; }
$l16 = (namespace\__loadI328U($l1));
$l12 = $l3 & 255;
if ((($l12 === 0))) { goto B237; }
$l3 = (($l16 === $l12)) ? 0 : $l3;
goto B229;
B237:
if ((($l16 === 34))) { goto B230; }
if ((($l16 === 39))) { goto B230; }
if ((($l16 !== 62))) { goto B231; }
$l11 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
B232:
$l5 = ((($l13 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))) ? $l11 : $l13;
continue 2;
B231:
$l3 = 0;
goto B229;
B230:
$l3 = $l16;
B229:
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
continue 1;
}
break;
}
B30:
$l5 = (namespace\__loadI64($l1 + 672));
$t62 = namespace\__loadI64($l1 + 664);
$l6 = (int)(($l5 < -6917529027641081856));
$l7 = ($l6) ? (((($l5 >> 56) & 255)) & 31) : $t62;
$l3 = ($l1 + 656) & 0xFFFFFFFF;
$l5 = (namespace\__loadI64($l1 + 752));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l5 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B277; }
$l10 = 0;
goto B29;
B277:
$t65 = namespace\__loadI32($l3);
$l16 = ($l6) ? $l3 : $t65;
$l8 = ($l16 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l12 = (namespace\__loadI328U($l8));
$l1 = ($l12 + 4294967287) & 0xFFFFFFFF;
if ((($l1 > 23))) { goto B283; }
if ((((((1 << ($l1 & 31)) & 0xFFFFFFFF) & 8388635) === 0))) { goto B283; }
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
continue 1;
B283:
$l10 = 1;
if ((($l12 !== 60))) { goto B29; }
$l11 = (\is_int($v64 = $l5 + 3) ? $v64 : namespace\__add64($l5, 3));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B300; }
if ((((namespace\__loadI328U((($l8 + 1) & 0xFFFFFFFF))) !== 33))) { goto B300; }
if ((((namespace\__loadI328U((($l8 + 2) & 0xFFFFFFFF))) !== 45))) { goto B300; }
if ((((namespace\__loadI328U((($l16 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 45))) { goto B300; }
$l11 = (\is_int($v64 = $l5 + 6) ? $v64 : namespace\__add64($l5, 6));
$l11 = namespace\__add64((((($l11 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? $l7 : $l11), -2);
$l5 = (\is_int($v64 = $l5 + 4) ? $v64 : namespace\__add64($l5, 4));
$l1 = ($l8 + 4) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!namespace\__ltu64(((\is_int($v64 = $l5 + 2) ? $v64 : namespace\__add64($l5, 2))), $l7))) { goto B320; }
if ((((namespace\__loadI328U($l1)) !== 45))) { goto B319; }
if ((((namespace\__loadI328U((($l1 + 1) & 0xFFFFFFFF))) !== 45))) { goto B319; }
if ((((namespace\__loadI328U((($l1 + 2) & 0xFFFFFFFF))) !== 62))) { goto B319; }
$l11 = $l5;
B320:
$l5 = (\is_int($v64 = $l11 + 3) ? $v64 : namespace\__add64($l11, 3));
continue 2;
B319:
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
continue 1;
}
B300:
$l11 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B29; }
if ((((namespace\__loadI328U((($l16 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 47))) { goto B29; }
$l1 = ($l8 + 2) & 0xFFFFFFFF;
$l11 = (\is_int($v64 = $l5 + 2) ? $v64 : namespace\__add64($l5, 2));
$l5 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 !== $l5))) { goto B354; }
$l5 = $l7;
goto B351;
B354:
if (((((F2287::run((namespace\__loadI328U($l1)))) & 1) === 0))) { goto B351; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
continue 1;
}
B351:
if ((($l11 === $l7))) { goto B369; }
$t92 = namespace\__loadI328S((($l16 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t92 >= 0x80000000 ? $t92 - 0x100000000 : $t92) > namespace\__s32(4294967231)))) { goto B369; }
namespace\f52(256496657, 160);
namespace\__trap();
B369:
if ((($l5 === $l7))) { goto B379; }
$t95 = namespace\__loadI328S((($l16 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t95 >= 0x80000000 ? $t95 - 0x100000000 : $t95) <= namespace\__s32(4294967231)))) { goto B378; }
B379:
namespace\__storeI64($l4 + 120, -5764607523034234880);
$l10 = 0;
namespace\__storeI32($l4 + 108, 0);
$l14 = (\is_int($v64 = $l5 - $l11) ? $v64 : namespace\__sub64($l5, $l11));
namespace\__storeI64($l4 + 112, $l14);
$l1 = ($l16 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI32($l4 + 104, $l1);
if (((F299::run(($l4 + 104) & 0xFFFFFFFF, 1248288)) & 1)) { goto B29; }
namespace\__storeI64($l4 + 96, -5764607523034234880);
namespace\__storeI64($l4 + 88, $l14);
$l10 = 0;
namespace\__storeI32($l4 + 84, 0);
namespace\__storeI32($l4 + 80, $l1);
if (((F299::run(($l4 + 80) & 0xFFFFFFFF, 1248024)) & 1)) { goto B29; }
$l11 = ((($l5 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? $l7 : $l5;
$l1 = ($l16 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === $l5))) { goto B409; }
if ((((namespace\__loadI328U($l1)) !== 62))) { goto B408; }
$l11 = $l5;
B409:
$l5 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
continue 2;
B408:
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
continue 1;
}
B378:
break;
}
namespace\f52(256496657, 160);
namespace\__trap();
B29:
namespace\__storeI32($l0 + 2836, $l10);
namespace\__storeI32($l0 + 2832, ($l10) ? $l2 : 4294967295);
B17:
$__bloodpdfEngineG0 = ($l4 + 128) & 0xFFFFFFFF;
}
}
