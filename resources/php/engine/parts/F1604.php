<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1604 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l6 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = 0;
if ((((128 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B24; }
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) === 0))) { goto B24; }
if (($addr = $l0 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l2 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN)))) { goto B24; }
if (($addr = $l0 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l8 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l8 + 26) & 0xFFFFFFFF))) !== 1))) { goto B24; }
$l9 = (namespace\__loadI64((($l3 + 16) & 0xFFFFFFFF)));
$t9 = namespace\__loadI64((($l3 + 8) & 0xFFFFFFFF));
if (((((($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $t9) === 0))) { goto B41; }
if (((((F1605::run($l0, $l2, $l3)) & 1) === 0))) { goto B24; }
B41:
$l10 = ($l0 + 192) & 0xFFFFFFFF;
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l11 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === 0))) { goto B60; }
$l12 = (namespace\__loadI32($l3 + 24));
$t16 = namespace\__loadI32($l1 + 216);
F977::run(($l6 + 216) & 0xFFFFFFFF, $l0, $l2, $t16);
if ((((namespace\__loadI328U($l6 + 216)) !== 1))) { goto B56; }
$l9 = (namespace\__loadI64($l6 + 232));
$l13 = (namespace\__loadI64($l6 + 224));
if (((($l9 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B72; }
$l14 = (namespace\__loadI64($l0 + 208));
$t23 = namespace\__loadI64($l0 + 200);
$l15 = (int)(($l14 < -6917529027641081856));
$l14 = ($l15) ? (((($l14 >> 56) & 255)) & 31) : $t23;
if (((($l14 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B72; }
$t25 = namespace\__loadI32($l0 + 192);
$l15 = ($l15) ? $l10 : $t25;
if ((($l13 === $l14))) { goto B88; }
$t27 = namespace\__loadI328S((($l15 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t27 >= 0x80000000 ? $t27 - 0x100000000 : $t27) <= namespace\__s32(4294967231)))) { goto B58; }
B88:
if ((($l9 === $l14))) { goto B95; }
$t30 = namespace\__loadI328S((($l15 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t30 >= 0x80000000 ? $t30 - 0x100000000 : $t30) <= namespace\__s32(4294967231)))) { goto B59; }
B95:
$l16 = (\is_int($v64 = $l9 - $l13) ? $v64 : namespace\__sub64($l9, $l13));
$l12 = ($l12 + $l7) & 0xFFFFFFFF;
$l14 = (namespace\__loadI64((($l12 + 16) & 0xFFFFFFFF)));
$t33 = namespace\__loadI64((($l12 + 8) & 0xFFFFFFFF));
$l17 = (int)(($l14 < -6917529027641081856));
if ((($l16 !== (($l17) ? (((($l14 >> 56) & 255)) & 31) : $t33)))) { goto B56; }
if ((($l9 === $l13))) { goto B110; }
$t36 = namespace\__loadI32($l12);
if (((namespace\f21(($l15 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF, ($l17) ? $l12 : $t36, ($l16 & 0xFFFFFFFF))))) { goto B56; }
B110:
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$l7 = ($l7 + 24) & 0xFFFFFFFF;
continue 1;
B72:
break;
}
namespace\f48(1241794622, 9);
namespace\__trap();
B60:
if (($addr = $l3 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l18 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l19 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l19 === $l18))) { goto B57; }
$l7 = (namespace\__loadI32($l3 + 48));
$t42 = namespace\__loadI32($l1 + 220);
F977::run(($l6 + 216) & 0xFFFFFFFF, $l0, $l2, $t42);
if ((((namespace\__loadI328U($l6 + 216)) !== 1))) { goto B56; }
$l13 = (namespace\__loadI64($l6 + 224));
$l9 = (namespace\__loadI64($l6 + 232));
if (((($l9 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B23; }
$l11 = (namespace\__loadI64($l0 + 208));
$t49 = namespace\__loadI64($l0 + 200);
if ((namespace\__ltu64(((($l11 < -6917529027641081856)) ? (((($l11 >> 56) & 255)) & 31) : $t49), $l9))) { goto B23; }
namespace\f521(($l6 + 72) & 0xFFFFFFFF, $l10, $l13, $l9, 0, 2008008859);
$l20 = (namespace\__loadI64($l6 + 88));
namespace\__storeI64($l6 + 208, $l20);
$l9 = (namespace\__loadI64($l6 + 80));
namespace\__storeI64($l6 + 200, $l9);
namespace\__storeI32($l6 + 196, (namespace\__loadI32($l6 + 76)));
$l12 = (namespace\__loadI32($l6 + 72));
namespace\__storeI32($l6 + 192, $l12);
$l7 = ($l7 + (namespace\__mul32((($l19 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l13 = (namespace\__loadI64($l7 + 16));
$t56 = namespace\__loadI64($l7 + 8);
$l15 = (int)(($l13 < -6917529027641081856));
$l21 = ($l15) ? (((($l13 >> 56) & 255)) & 31) : $t56;
$l17 = (int)(($l20 < -6917529027641081856));
$l14 = ($l17) ? (((($l20 >> 56) & 255)) & 31) : $l9;
$t57 = namespace\__loadI32($l7);
$l22 = ($l15) ? $l7 : $t57;
$l12 = ($l17) ? (($l6 + 192) & 0xFFFFFFFF) : $l12;
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l17 = (int)(!(($l9 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)));
if (($l17)) { goto B183; }
$l7 = ($l12 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 !== $l9))) { goto B190; }
$l16 = $l14;
goto B181;
B190:
$l13 = (namespace\__loadI648U($l7));
if ((((32 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B182; }
if (((((((namespace\__shru64(4294981120, $l13)) & 0xFFFFFFFF)) & 1) === 0))) { goto B182; }
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
continue 1;
}
B183:
if ((($l20 < 1))) { goto B56; }
goto B178;
B182:
$l16 = $l9;
B181:
$l9 = ((($l16 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN))) ? $l14 : $l16;
$l15 = ($l16 & 0xFFFFFFFF);
$l7 = ($l12 + $l15) & 0xFFFFFFFF;
$l13 = $l16;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === $l13))) { goto B220; }
$l11 = (namespace\__loadI648U($l7));
if ((((32 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B219; }
if (((((((namespace\__shru64(4294981120, $l11)) & 0xFFFFFFFF)) & 1) === 0))) { goto B219; }
$l9 = $l13;
B220:
if ((!(($l16 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { continue 2; }
if (((((\is_int($v64 = $l9 - $l16) ? $v64 : namespace\__sub64($l9, $l16))) !== $l21))) { continue 2; }
if (((((F867::run(($l12 + $l15) & 0xFFFFFFFF, $l21, $l22, $l21)) & 1) === 0))) { continue 2; }
if ((($l20 > 0))) { goto B178; }
goto B177;
B219:
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
continue 1;
}
break;
}
B178:
namespace\f64(($l6 + 192) & 0xFFFFFFFF);
if (($l17)) { goto B56; }
B177:
$l19 = (\is_int($v64 = $l19 + 1) ? $v64 : namespace\__add64($l19, 1));
continue 1;
}
B59:
namespace\f52(1241794622, 9);
namespace\__trap();
B58:
namespace\f52(1241794622, 9);
namespace\__trap();
B57:
if (($addr = $l3 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l21 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l22 = ($l8 + 26) & 0xFFFFFFFF;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === $l21))) { goto B274; }
if (($addr = $l22) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) !== 1))) { goto B56; }
if (($addr = $l8 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l12 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((($l12 === 0))) { goto B56; }
if (($addr = $l3 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l17 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (namespace\__mul32((($l16 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
if (($addr = $l8 + 27) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l23 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l8 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l15 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l7 = (($l15 * 12) & 0xFFFFFFFF);
$l9 = $l12;
$l13 = $l15;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === 0))) { goto B56; }
if (($addr = $l0 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l13 ^ \PHP_INT_MIN) < ($t84 ^ \PHP_INT_MIN)))) { goto B56; }
if (($addr = $l0 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l12 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + $l7) & 0xFFFFFFFF;
if (($addr = $l12) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l15 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((!(($l15 ^ \PHP_INT_MIN) < ($t86 ^ \PHP_INT_MIN)))) { goto B307; }
$l11 = (namespace\__loadI6432U((($l12 + 4) & 0xFFFFFFFF)));
$l14 = (namespace\__loadI6432U((($l12 + 8) & 0xFFFFFFFF)));
if (($addr = $l0 + 216) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((F299::run(((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l15 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l17)) & 1)) { goto B306; }
B307:
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
$l7 = ($l7 + 12) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
continue 1;
B306:
break;
}
$l24 = (namespace\__loadI328U($l17 + 48));
if ((($l24 === 0))) { goto B270; }
$l9 = (\is_int($v64 = $l11 + $l14) ? $v64 : namespace\__add64($l11, $l14));
$l13 = (namespace\__loadI64($l0 + 208));
$t98 = namespace\__loadI64($l0 + 200);
$l12 = (int)(($l13 < -6917529027641081856));
$l20 = ($l12) ? (((($l13 >> 56) & 255)) & 31) : $t98;
$l7 = (int)((($l20 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)));
$l13 = ($l7) ? 0 : $l9;
$l9 = ($l7) ? 0 : $l11;
$l15 = 1;
$t100 = ((namespace\__loadI328U($l17 + 49)) + 4294967295) & 0xFFFFFFFF;
if ($t100 === 0) { goto B271; } elseif ($t100 === 1) { goto B272; } else { goto B273; }
B274:
$l9 = (namespace\__loadI64((($l3 + 104) & 0xFFFFFFFF)));
if (((((int)(($l9 === 0))) === 0))) { goto B353; }
$l7 = 1;
goto B24;
B353:
$t103 = namespace\__loadI32($l3 + 96);
$l7 = (F1606::run($l0, $l1, $l2, $t103, $l9, $l4, $l5));
goto B24;
B273:
if (($l23 & 1)) { goto B272; }
namespace\__store24($l6 + 96, 0, 335, 1079278);
$l15 = (namespace\f383(($l6 + 96) & 0xFFFFFFFF, $l17));
goto B271;
B272:
$l15 = 0;
B271:
if (((($l13 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B382; }
$t108 = namespace\__loadI32($l10);
$l12 = ($l12) ? $l10 : $t108;
if ((($l9 === $l20))) { goto B387; }
$t110 = namespace\__loadI328S((($l12 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t110 >= 0x80000000 ? $t110 - 0x100000000 : $t110) <= namespace\__s32(4294967231)))) { goto B381; }
B387:
if ((($l13 === $l20))) { goto B394; }
$t113 = namespace\__loadI328S((($l12 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t113 >= 0x80000000 ? $t113 - 0x100000000 : $t113) <= namespace\__s32(4294967231)))) { goto B380; }
B394:
F642::run(($l6 + 48) & 0xFFFFFFFF, ($l12 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF, ($l7) ? 0 : $l14, 1722439437);
$l9 = (namespace\__loadI64($l6 + 64));
namespace\__storeI64($l6 + 232, $l9);
$l13 = (namespace\__loadI64($l6 + 56));
namespace\__storeI64($l6 + 224, $l13);
$l7 = (namespace\__loadI32($l6 + 52));
namespace\__storeI32($l6 + 220, $l7);
$l12 = (namespace\__loadI32($l6 + 48));
namespace\__storeI32($l6 + 216, $l12);
$l15 = $l15 & 1;
if ((($l15 === 0))) { goto B414; }
$l23 = (int)(($l9 < 1));
F670::run(($l6 + 24) & 0xFFFFFFFF, ($l6 + 216) & 0xFFFFFFFF);
$l9 = (namespace\__loadI64($l6 + 40));
$l13 = (namespace\__loadI64($l6 + 32));
$l7 = (namespace\__loadI32($l6 + 28));
$l12 = (namespace\__loadI32($l6 + 24));
if (($l23)) { goto B414; }
namespace\f64(($l6 + 216) & 0xFFFFFFFF);
B414:
namespace\__storeI64($l6 + 208, $l9);
namespace\__storeI64($l6 + 200, $l13);
namespace\__storeI32($l6 + 196, $l7);
namespace\__storeI32($l6 + 192, $l12);
$l7 = ($l17 + 24) & 0xFFFFFFFF;
if ((($l15 === 0))) { goto B437; }
F670::run($l6, $l7);
namespace\__storeI64($l6 + 136, (namespace\__loadI64($l6 + 16)));
namespace\__storeI64($l6 + 128, (namespace\__loadI64($l6 + 8)));
namespace\__storeI64($l6 + 120, (namespace\__loadI64($l6)));
goto B378;
B437:
$l9 = (namespace\__loadI64($l7 + 16));
namespace\__storeI64($l6 + 136, $l9);
namespace\__storeI64($l6 + 128, (namespace\__loadI64($l7 + 8)));
namespace\__storeI64($l6 + 120, (namespace\__loadI64($l7)));
if ((($l9 > 0))) { goto B379; }
if ((($l9 === -5764607523034234880))) { goto B379; }
goto B378;
B382:
namespace\f48(861219718, 147);
namespace\__trap();
B381:
namespace\f52(861219718, 147);
namespace\__trap();
B380:
namespace\f52(861219718, 147);
namespace\__trap();
B379:
namespace\f73(($l6 + 120) & 0xFFFFFFFF);
B378:
namespace\__storeI64($l6 + 184, (namespace\__loadI64($l6 + 136)));
namespace\__storeI64($l6 + 176, (namespace\__loadI64($l6 + 128)));
namespace\__storeI64($l6 + 168, (namespace\__loadI64($l6 + 120)));
$t137 = ($l24 + 4294967295) & 0xFFFFFFFF;
if ($t137 === 0) { goto B486; } elseif ($t137 === 1) { goto B491; } elseif ($t137 === 2) { goto B490; } elseif ($t137 === 3) { goto B489; } elseif ($t137 === 4) { goto B488; } elseif ($t137 === 5) { goto B487; } else { goto B486; }
B491:
$l9 = (namespace\__loadI64($l6 + 136));
$t139 = namespace\__loadI64($l6 + 128);
if (((((($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $t139) === 0))) { goto B483; }
namespace\f704(($l6 + 144) & 0xFFFFFFFF, ($l6 + 192) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l6 + 208)) < 1))) { goto B501; }
namespace\f64(($l6 + 192) & 0xFFFFFFFF);
B501:
$l12 = (namespace\__loadI32($l6 + 144));
$l9 = (namespace\__loadI64($l6 + 152));
$l7 = (F1607::run($l12, $l9, ($l6 + 120) & 0xFFFFFFFF));
$t146 = namespace\__loadI64($l6 + 160);
namespace\f344($l12, $l9, $t146);
if ((((namespace\__loadI64($l6 + 184)) < 1))) { goto B479; }
namespace\f64(($l6 + 120) & 0xFFFFFFFF);
if (($l7 & 1)) { goto B270; }
goto B56;
B490:
$t150 = namespace\__loadI32($l6 + 192);
$l9 = (namespace\__loadI64($l6 + 208));
$l7 = (int)(($l9 < -6917529027641081856));
$l12 = ($l7) ? (($l6 + 192) & 0xFFFFFFFF) : $t150;
$t152 = namespace\__loadI64($l6 + 200);
$l11 = ($l7) ? (((($l9 >> 56) & 255)) & 31) : $t152;
$l13 = (namespace\__loadI64($l6 + 184));
$t154 = namespace\__loadI64($l6 + 176);
$l7 = (int)(($l13 < -6917529027641081856));
$l14 = ($l7) ? (((($l13 >> 56) & 255)) & 31) : $t154;
if ((($l11 === $l14))) { goto B485; }
goto B484;
B489:
$l9 = (namespace\__loadI64($l6 + 136));
$t157 = namespace\__loadI64($l6 + 128);
if (((((($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $t157) === 0))) { goto B539; }
$l7 = (namespace\f66(($l6 + 192) & 0xFFFFFFFF, ($l6 + 120) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l6 + 184)) < 1))) { goto B547; }
namespace\f64(($l6 + 120) & 0xFFFFFFFF);
B547:
if ((((namespace\__loadI64($l6 + 208)) < 1))) { goto B479; }
namespace\f64(($l6 + 192) & 0xFFFFFFFF);
if (($l7 & 1)) { goto B270; }
goto B56;
B539:
if ((((namespace\__loadI64($l6 + 184)) < 1))) { goto B561; }
namespace\f64(($l6 + 120) & 0xFFFFFFFF);
B561:
if ((((namespace\__loadI64($l6 + 208)) >= 1))) { goto B482; }
goto B56;
B488:
$l9 = (namespace\__loadI64($l6 + 136));
$t170 = namespace\__loadI64($l6 + 128);
if (((((($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $t170) === 0))) { goto B572; }
$l7 = (namespace\f887(($l6 + 192) & 0xFFFFFFFF, ($l6 + 120) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l6 + 184)) < 1))) { goto B580; }
namespace\f64(($l6 + 120) & 0xFFFFFFFF);
B580:
if ((((namespace\__loadI64($l6 + 208)) < 1))) { goto B479; }
namespace\f64(($l6 + 192) & 0xFFFFFFFF);
if (((($l7 & 1) === 0))) { goto B56; }
goto B270;
B572:
if ((((namespace\__loadI64($l6 + 184)) < 1))) { goto B594; }
namespace\f64(($l6 + 120) & 0xFFFFFFFF);
B594:
if ((((namespace\__loadI64($l6 + 208)) < 1))) { goto B56; }
goto B482;
B487:
$l9 = (namespace\__loadI64($l6 + 136));
$t183 = namespace\__loadI64($l6 + 128);
if (((((($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $t183) === 0))) { goto B605; }
$l7 = (namespace\f341(($l6 + 192) & 0xFFFFFFFF, ($l6 + 120) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l6 + 184)) < 1))) { goto B613; }
namespace\f64(($l6 + 120) & 0xFFFFFFFF);
B613:
if ((((namespace\__loadI64($l6 + 208)) < 1))) { goto B479; }
namespace\f64(($l6 + 192) & 0xFFFFFFFF);
if (($l7 & 1)) { goto B270; }
goto B56;
B605:
if ((((namespace\__loadI64($l6 + 184)) < 1))) { goto B627; }
namespace\f64(($l6 + 120) & 0xFFFFFFFF);
B627:
if ((((namespace\__loadI64($l6 + 208)) >= 1))) { goto B482; }
goto B56;
B486:
$l9 = (namespace\__loadI64($l6 + 208));
$t196 = namespace\__loadI64($l6 + 200);
$l12 = (int)(($l9 < -6917529027641081856));
$l11 = ($l12) ? (((($l9 >> 56) & 255)) & 31) : $t196;
$l13 = (namespace\__loadI64($l6 + 184));
$t198 = namespace\__loadI64($l6 + 176);
$l7 = (int)(($l13 < -6917529027641081856));
if ((($l11 === (($l7) ? (((($l13 >> 56) & 255)) & 31) : $t198)))) { goto B481; }
$l7 = 0;
goto B480;
B485:
if ((($l11 === 0))) { goto B652; }
$t201 = namespace\__loadI32($l6 + 168);
if (((namespace\f21($l12, ($l7) ? (($l6 + 168) & 0xFFFFFFFF) : $t201, ($l11 & 0xFFFFFFFF))))) { goto B484; }
B652:
if ((($l13 < 1))) { goto B660; }
namespace\f64(($l6 + 120) & 0xFFFFFFFF);
$l9 = (namespace\__loadI64($l6 + 208));
B660:
if ((($l9 < 1))) { goto B270; }
namespace\f64(($l6 + 192) & 0xFFFFFFFF);
goto B270;
B484:
if (((((namespace\f66(($l6 + 192) & 0xFFFFFFFF, ($l6 + 120) & 0xFFFFFFFF)) & 1) === 0))) { goto B673; }
if ((!(($l14 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B672; }
if ((($l13 < 1))) { goto B679; }
namespace\f64(($l6 + 120) & 0xFFFFFFFF);
$l9 = (namespace\__loadI64($l6 + 208));
B679:
$l7 = (namespace\__loadI328U((($l12 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((($l9 < 1))) { goto B688; }
namespace\f64(($l6 + 192) & 0xFFFFFFFF);
B688:
if (((($l7 & 255) === 45))) { goto B270; }
goto B56;
B673:
if ((($l13 < 1))) { goto B697; }
namespace\f64(($l6 + 120) & 0xFFFFFFFF);
$l9 = (namespace\__loadI64($l6 + 208));
B697:
if ((($l9 >= 1))) { goto B482; }
goto B56;
B672:
if ((($l13 < 1))) { goto B708; }
namespace\f64(($l6 + 120) & 0xFFFFFFFF);
$l9 = (namespace\__loadI64($l6 + 208));
B708:
if ((($l9 >= 1))) { goto B482; }
goto B56;
B483:
if ((((namespace\__loadI64($l6 + 184)) < 1))) { goto B719; }
namespace\f64(($l6 + 120) & 0xFFFFFFFF);
B719:
if ((((namespace\__loadI64($l6 + 208)) < 1))) { goto B56; }
B482:
namespace\f64(($l6 + 192) & 0xFFFFFFFF);
goto B56;
B481:
if (((((int)(($l11 === 0))) === 0))) { goto B732; }
$l7 = 1;
goto B480;
B732:
$t226 = namespace\__loadI32($l6 + 192);
$t227 = namespace\__loadI32($l6 + 168);
$l7 = (int)(((namespace\f21(($l12) ? (($l6 + 192) & 0xFFFFFFFF) : $t226, ($l7) ? (($l6 + 168) & 0xFFFFFFFF) : $t227, ($l11 & 0xFFFFFFFF))) === 0));
B480:
if ((($l13 < 1))) { goto B743; }
namespace\f64(($l6 + 120) & 0xFFFFFFFF);
$l9 = (namespace\__loadI64($l6 + 208));
B743:
if ((($l9 < 1))) { goto B479; }
namespace\f64(($l6 + 192) & 0xFFFFFFFF);
if (($l7)) { goto B270; }
goto B56;
B479:
if (((($l7 & 1) === 0))) { goto B56; }
B270:
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
continue 1;
}
B56:
$l7 = 0;
B24:
$__bloodpdfEngineG0 = ($l6 + 240) & 0xFFFFFFFF;
$s0 = $l7;
return $s0;
B23:
namespace\f48(1004004429, 9);
namespace\__trap();
}
}
