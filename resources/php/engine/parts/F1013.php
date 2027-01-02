<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1013 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22, $l23, $l24, $l25, $l26, $l27, $l28, $l29, $l30, $l31, $l32, $l33, $l34, $l35, $l36, $l37, $l38, $l39, $l40, $l41, $l42, $l43, $l44) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l46 = 0;
$l47 = 0;
$l48 = 0;
$l49 = 0;
$l50 = 0;
$l51 = 0;
$l52 = 0;
$l53 = 0;
$l54 = 0;
$l55 = 0;
$l56 = 0;
$l57 = 0.0;
$l58 = 0.0;
$l59 = 0;
$l60 = 0;
$l61 = 0;
$l62 = 0;
$l63 = 0;
$l64 = 0;
$l65 = 0;
$l66 = 0;
$l67 = 0;
$l68 = 0;
$l69 = 0;
$l70 = 0;
$l71 = 0;
$l72 = 0;
$l73 = 0;
$l74 = 0;
$l75 = 0;
$l76 = 0.0;
$l77 = 0.0;
$l78 = 0.0;
$l79 = 0.0;
$l45 = ($__bloodpdfEngineG0 - 35280) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l45;
namespace\__fill($__bloodpdfEngineM, ($l45 + 28760) & 0xFFFFFFFF, 0, 56);
if (($addr = $l15 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l46 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if ((!(($l4 ^ \PHP_INT_MIN) < ($l46 ^ \PHP_INT_MIN)))) { goto B42; }
if (($addr = $l0 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l47 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l48 = $l3;
if ((!(($l48 ^ \PHP_INT_MIN) < ($l47 ^ \PHP_INT_MIN)))) { goto B48; }
$l49 = ($l4 << (2 & 31)) & 0xFFFFFFFF;
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l50 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l51 = 1;
if (($addr = $l0 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l52 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l53 = ($l52 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l53 + 24) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
$l54 = (\unpack('v', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l53 + 27) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l55 = (\ord($__bloodpdfEngineM[$addr]));
if (($l55 & 1)) { goto B68; }
if (($addr = $l1 + 228) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
$t9 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if ((($l54 === $t9))) { goto B67; }
B68:
if (($addr = $l0 + 276) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l51 = (int)(($l3 === $t11));
B67:
$l56 = ($l50 + $l49) & 0xFFFFFFFF;
$l57 = $l13;
$l58 = $l12;
$l59 = (int)(($l7 === 0));
if (($l59)) { goto B86; }
$l60 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l49 = ($l6 + (namespace\__mul32((($l7 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
$l58 = (namespace\__loadF64((($l49 + 4294967264) & 0xFFFFFFFF)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l60 = (\is_int($v64 = $l60 + -1) ? $v64 : namespace\__add64($l60, -1));
if ((($l60 >= 1))) { goto B96; }
$l57 = $l13;
goto B86;
B96:
$l61 = ($l49 + 4294967292) & 0xFFFFFFFF;
$l62 = ($l49 + 4294967240) & 0xFFFFFFFF;
$l49 = $l62;
if ((((namespace\__loadI328U($l61)) !== 1))) { continue 1; }
break;
}
$l57 = (namespace\__loadF64($l62 + 32));
B86:
if (($addr = $l56) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l56 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l8 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l45 + 35224, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l45 + 35216, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l45 + 35208, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l45 + 35200, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($l9 & 1)) { goto B130; }
$t24 = namespace\__loadI32($l26);
$l60 = (namespace\__loadI64($l26 + 8));
$t26 = namespace\__loadI32($l27);
$l63 = (namespace\__loadI64($l27 + 8));
$l49 = (F1014::run($l0, $l1, $l2, $l3, $l4, $l5, $l56, $l59, (($l60 === 0)) ? 1299584 : $t24, $l60, (($l63 === 0)) ? 1299584 : $t26, $l63, ($l45 + 35200) & 0xFFFFFFFF));
if ((($l49 === 4294967295))) { goto B130; }
if ((!(($l48 ^ \PHP_INT_MIN) < ($l46 ^ \PHP_INT_MIN)))) { goto B129; }
if ((((namespace\__loadI64($l15 + 16)) !== 0))) { goto B145; }
namespace\__store24($l45 + 368, 0, $l46, $l50);
namespace\f579(($l45 + 368) & 0xFFFFFFFF, $l46, $l46, 1011364563);
$l50 = (namespace\__loadI32($l45 + 368));
$l60 = (namespace\__loadI64($l45 + 376));
namespace\__store24($l15, (namespace\__loadI64($l45 + 384)), $l60, $l50);
B145:
namespace\__storeI32((($l50 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l49);
$l62 = 0;
goto B40;
B130:
if (($addr = $l28 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) === 0))) { goto B168; }
namespace\__storeI64($l28 + 8, 0);
B168:
if (($addr = $l29 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) === 0))) { goto B175; }
namespace\__storeI64($l29 + 8, 0);
B175:
if (($addr = $l30 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) === 0))) { goto B182; }
namespace\__storeI64($l30 + 8, 0);
B182:
if (($addr = $l31 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) === 0))) { goto B189; }
namespace\__storeI64($l31 + 8, 0);
B189:
if (($addr = $l32 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) === 0))) { goto B196; }
namespace\__storeI64($l32 + 8, 0);
B196:
if (($addr = $l33 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) === 0))) { goto B203; }
namespace\__storeI64($l33 + 8, 0);
B203:
if (($addr = $l34 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) === 0))) { goto B210; }
namespace\__storeI64($l34 + 8, 0);
B210:
if (($addr = $l35 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) === 0))) { goto B217; }
namespace\__storeI64($l35 + 8, 0);
B217:
namespace\__storeI328($l45 + 35199, 0);
if (($addr = $l1 + 216) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t52 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1015::run(($l45 + 368) & 0xFFFFFFFF, $l0, $l3, $t52);
if (($addr = $l45 + 368) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) !== 1))) { goto B232; }
$l60 = (namespace\__loadI64($l45 + 384));
$l63 = (namespace\__loadI64($l45 + 376));
if ((!(($l63 ^ \PHP_INT_MIN) < ($l60 ^ \PHP_INT_MIN)))) { goto B232; }
$l64 = (namespace\__loadI64($l0 + 208));
$t59 = namespace\__loadI64($l0 + 200);
$l49 = (int)(($l64 < -6917529027641081856));
$l64 = ($l49) ? (((($l64 >> 56) & 255)) & 31) : $t59;
if (((($l64 ^ \PHP_INT_MIN) < ($l60 ^ \PHP_INT_MIN)))) { goto B228; }
$t61 = namespace\__loadI32($l0 + 192);
$l61 = ($l49) ? (($l0 + 192) & 0xFFFFFFFF) : $t61;
$l49 = ($l61 + (($l63 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t62 = namespace\__loadI328S($l49);
if (((($t62 >= 0x80000000 ? $t62 - 0x100000000 : $t62) <= namespace\__s32(4294967231)))) { goto B229; }
if ((($l60 === $l64))) { goto B256; }
$t65 = namespace\__loadI328S((($l61 + (($l60 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t65 >= 0x80000000 ? $t65 - 0x100000000 : $t65) <= namespace\__s32(4294967231)))) { goto B230; }
B256:
namespace\__storeI64($l45 + 296, -5764607523034234880);
namespace\__storeI32($l45 + 284, 0);
namespace\__storeI32($l45 + 280, $l49);
namespace\__storeI64($l45 + 288, (\is_int($v64 = $l60 - $l63) ? $v64 : namespace\__sub64($l60, $l63)));
$l60 = (F334::run($l2, ($l45 + 280) & 0xFFFFFFFF));
if (((($l60 & 255) !== 1))) { goto B232; }
$l60 = (($l60 >> 32) & 4294967295);
$t69 = namespace\__loadI64($l2 + 416);
if ((!(($l60 ^ \PHP_INT_MIN) < ($t69 ^ \PHP_INT_MIN)))) { goto B231; }
$l49 = ((namespace\__loadI32($l2 + 408)) + (namespace\__mul32((($l60 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t72 = namespace\__loadI32($l49);
$l60 = (namespace\__loadI64((($l49 + 8) & 0xFFFFFFFF)));
F1016::run((($l60 === 0)) ? 1299584 : $t72, $l60, $l0, $l1, $l2, $l3, $l6, $l7, $l28, $l29, $l30, $l31, $l32, $l33, $l34, $l35, ($l45 + 35199) & 0xFFFFFFFF);
B232:
if (($addr = $l1 + 220) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t74 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1015::run(($l45 + 368) & 0xFFFFFFFF, $l0, $l3, $t74);
if (($addr = $l45 + 368) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) !== 1))) { goto B41; }
if (($addr = $l45 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l64 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l45 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l65 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l9 = ($l2 + 128) & 0xFFFFFFFF;
$l61 = ($l0 + 192) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l65 ^ \PHP_INT_MIN) < ($l64 ^ \PHP_INT_MIN)))) { goto B41; }
$l49 = ($l65 & 0xFFFFFFFF);
$l60 = $l65;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l64 === $l60))) { goto B41; }
if (($addr = $l0 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l63 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l0 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l62 = (int)(($l63 < -6917529027641081856));
$l66 = ($l62) ? (((($l63 >> 56) & 255)) & 31) : $t82;
if ((!(($l60 ^ \PHP_INT_MIN) < ($l66 ^ \PHP_INT_MIN)))) { goto B307; }
if (($addr = $l61) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t84 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = ($l62) ? $l61 : $t84;
$l8 = ($l4 + $l49) & 0xFFFFFFFF;
if (($addr = $l8) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l62 = (\ord($__bloodpdfEngineM[$addr]));
if ((($l62 > 32))) { goto B318; }
if (((((namespace\__shru64(4294981120, $l62)) & 0xFFFFFFFF)) & 1)) { goto B317; }
B318:
$l65 = ((($l60 ^ \PHP_INT_MIN) < ($l64 ^ \PHP_INT_MIN))) ? $l64 : $l60;
$l49 = $l8;
$l63 = $l60;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l63 ^ \PHP_INT_MIN) < ($l64 ^ \PHP_INT_MIN)))) { goto B342; }
if ((!(($l63 ^ \PHP_INT_MIN) < ($l66 ^ \PHP_INT_MIN)))) { goto B341; }
$l67 = (namespace\__loadI648U($l49));
if ((((32 ^ \PHP_INT_MIN) < ($l67 ^ \PHP_INT_MIN)))) { goto B340; }
if (((((((namespace\__shru64(4294981120, $l67)) & 0xFFFFFFFF)) & 1) === 0))) { goto B340; }
$l65 = $l63;
B342:
if (((($l65 ^ \PHP_INT_MIN) < ($l60 ^ \PHP_INT_MIN)))) { goto B337; }
if (((($l66 ^ \PHP_INT_MIN) < ($l65 ^ \PHP_INT_MIN)))) { goto B337; }
if (((namespace\__s32((namespace\__s8_32($l62 & 255))) <= namespace\__s32(4294967231)))) { goto B336; }
if ((($l65 === $l66))) { goto B361; }
$t97 = namespace\__loadI328S((($l4 + (($l65 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t97 >= 0x80000000 ? $t97 - 0x100000000 : $t97) <= namespace\__s32(4294967231)))) { goto B335; }
B361:
namespace\__storeI64($l45 + 272, -5764607523034234880);
namespace\__storeI32($l45 + 260, 0);
namespace\__storeI32($l45 + 256, $l8);
namespace\__storeI64($l45 + 264, (\is_int($v64 = $l65 - $l60) ? $v64 : namespace\__sub64($l65, $l60)));
$l60 = (F334::run($l9, ($l45 + 256) & 0xFFFFFFFF));
if (((($l60 & 255) !== 1))) { continue 3; }
$l60 = (($l60 >> 32) & 4294967295);
if (($addr = $l2 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t101 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (((($l60 ^ \PHP_INT_MIN) < ($t101 ^ \PHP_INT_MIN)))) { goto B334; }
namespace\f48(505682281, 275);
namespace\__trap();
B341:
namespace\f48(505682281, 248);
namespace\__trap();
B340:
$l49 = ($l49 + 1) & 0xFFFFFFFF;
$l63 = (\is_int($v64 = $l63 + 1) ? $v64 : namespace\__add64($l63, 1));
continue 1;
}
B337:
namespace\f48(505682281, 262);
namespace\__trap();
B336:
namespace\f52(505682281, 262);
namespace\__trap();
B335:
namespace\f52(505682281, 262);
namespace\__trap();
B334:
if (($addr = $l2 + 408) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l49 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (namespace\__mul32((($l60 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l49) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t104 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l60 = (namespace\__loadI64((($l49 + 8) & 0xFFFFFFFF)));
F1016::run((($l60 === 0)) ? 1299584 : $t104, $l60, $l0, $l1, $l2, $l3, $l6, $l7, $l28, $l29, $l30, $l31, $l32, $l33, $l34, $l35, ($l45 + 35199) & 0xFFFFFFFF);
continue 2;
B317:
$l49 = ($l49 + 1) & 0xFFFFFFFF;
$l60 = (\is_int($v64 = $l60 + 1) ? $v64 : namespace\__add64($l60, 1));
continue 1;
B307:
break;
}
break;
}
namespace\f48(505682281, 217);
namespace\__trap();
B231:
namespace\f48(505682281, 172);
namespace\__trap();
B230:
namespace\f52(505682281, 160);
namespace\__trap();
B229:
namespace\f52(505682281, 160);
namespace\__trap();
B228:
namespace\f48(505682281, 160);
namespace\__trap();
B129:
namespace\f48(505682281, 112);
namespace\__trap();
B48:
namespace\f48(505682281, 9);
namespace\__trap();
B42:
namespace\f48(505682281, 4);
namespace\__trap();
B41:
$l60 = $l54;
if (($l55 & 1)) { goto B448; }
if (($addr = $l1 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t107 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l60 ^ \PHP_INT_MIN) < ($t107 ^ \PHP_INT_MIN)))) { goto B446; }
if (($addr = $l1 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l49 = (namespace\__loadI32((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (($l54 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($l49 === 4294967295))) { goto B446; }
if (($addr = $l2 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t112 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (((($l49 ^ \PHP_INT_MIN) < ($t112 ^ \PHP_INT_MIN)))) { goto B447; }
namespace\f48(505682281, 324);
namespace\__trap();
B448:
$t114 = namespace\__loadI64($l0 + 224);
if (((($l60 ^ \PHP_INT_MIN) < ($t114 ^ \PHP_INT_MIN)))) { goto B468; }
namespace\f48(505682281, 347);
namespace\__trap();
B468:
$t116 = namespace\__loadI32($l0 + 216);
F284::run(($l45 + 184) & 0xFFFFFFFF, ($t116 + ((($l54 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF);
$l63 = (namespace\__loadI64($l45 + 200));
namespace\__storeI64($l45 + 35184, $l63);
namespace\__storeI64($l45 + 35176, (namespace\__loadI64($l45 + 192)));
namespace\__storeI64($l45 + 35168, (namespace\__loadI64($l45 + 184)));
$l60 = (F334::run(($l2 + 256) & 0xFFFFFFFF, ($l45 + 35168) & 0xFFFFFFFF));
if ((($l63 < 1))) { goto B486; }
namespace\f64(($l45 + 35168) & 0xFFFFFFFF);
B486:
if (((($l60 & 255) !== 1))) { goto B446; }
$l60 = (($l60 >> 32) & 4294967295);
$t123 = namespace\__loadI64($l2 + 416);
if ((!(($l60 ^ \PHP_INT_MIN) < ($t123 ^ \PHP_INT_MIN)))) { goto B445; }
$l49 = ($l60 & 0xFFFFFFFF);
B447:
if (($addr = $l2 + 408) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l49 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l49 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l49) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t126 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l60 = (namespace\__loadI64((($l49 + 8) & 0xFFFFFFFF)));
F1016::run((($l60 === 0)) ? 1299584 : $t126, $l60, $l0, $l1, $l2, $l3, $l6, $l7, $l28, $l29, $l30, $l31, $l32, $l33, $l34, $l35, ($l45 + 35199) & 0xFFFFFFFF);
B446:
$l60 = (namespace\__loadI64((($l2 + 440) & 0xFFFFFFFF)));
if ((($l60 === 0))) { goto B508; }
if (($addr = $l2 + 432) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
F1016::run((\unpack('V', $__bloodpdfEngineM, $addr)[1]), $l60, $l0, $l1, $l2, $l3, $l6, $l7, $l28, $l29, $l30, $l31, $l32, $l33, $l34, $l35, ($l45 + 35199) & 0xFFFFFFFF);
B508:
if (($addr = $l1 + 224) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t131 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1015::run(($l45 + 35144) & 0xFFFFFFFF, $l0, $l3, $t131);
if (($addr = $l45 + 35160) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l68 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l45 + 35144) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l6 = (\ord($__bloodpdfEngineM[$addr]));
$l67 = ($l6) ? $l68 : 0;
if (($addr = $l45 + 35152) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l69 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l66 = ($l6) ? $l69 : 0;
if (((($l67 ^ \PHP_INT_MIN) < ($l66 ^ \PHP_INT_MIN)))) { goto B520; }
if (($addr = $l0 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l60 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l0 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t137 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l49 = (int)(($l60 < -6917529027641081856));
$l65 = ($l49) ? (((($l60 >> 56) & 255)) & 31) : $t137;
if ((!(($l65 ^ \PHP_INT_MIN) < ($l67 ^ \PHP_INT_MIN)))) { goto B444; }
B520:
namespace\f48(505682281, 419);
namespace\__trap();
B445:
namespace\f48(505682281, 361);
namespace\__trap();
B444:
if (($addr = $l0 + 192) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t139 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = ($l49) ? (($l0 + 192) & 0xFFFFFFFF) : $t139;
if ((($l66 === $l65))) { goto B557; }
$t141 = namespace\__loadI328S((($l4 + (($l66 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t141 >= 0x80000000 ? $t141 - 0x100000000 : $t141) <= namespace\__s32(4294967231)))) { goto B556; }
B557:
if ((($l67 === $l65))) { goto B565; }
$t144 = namespace\__loadI328S((($l4 + (($l67 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t144 >= 0x80000000 ? $t144 - 0x100000000 : $t144) <= namespace\__s32(4294967231)))) { goto B564; }
B565:
if (($addr = $l45 + 35199) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l70 = (\ord($__bloodpdfEngineM[$addr]));
if (($l70)) { goto B572; }
if (($addr = $l2 + 384) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l49 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l60 = (namespace\__loadI64((($l2 + 392) & 0xFFFFFFFF)));
F1017::run($l49, $l60, $l29);
F1017::run($l49, $l60, $l30);
B572:
if (($addr = $l53) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l8 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l53 + 24) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
$l9 = (\unpack('v', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l53 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l61 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((($l61 === 0))) { goto B555; }
if (($addr = $l53 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l62 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l49 = (($l62 * 12) & 0xFFFFFFFF);
$l60 = $l61;
$l63 = $l62;
if (($addr = $l53 + 27) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l62 = (\ord($__bloodpdfEngineM[$addr])) & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l60 === 0))) { goto B555; }
if (($addr = $l0 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t157 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l63 ^ \PHP_INT_MIN) < ($t157 ^ \PHP_INT_MIN)))) { goto B555; }
if (($addr = $l0 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l61 = (namespace\__loadI32((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + $l49) & 0xFFFFFFFF)));
$l64 = $l61;
if ((($l62 === 0))) { goto B620; }
$t162 = namespace\__loadI64($l0 + 224);
if ((!(($l64 ^ \PHP_INT_MIN) < ($t162 ^ \PHP_INT_MIN)))) { goto B619; }
$t164 = namespace\__loadI32($l0 + 216);
F284::run(($l45 + 160) & 0xFFFFFFFF, ($t164 + ((($l61 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF);
namespace\__store24($l45 + 35256, 0, 118, 1086244);
$l64 = (namespace\__loadI64($l45 + 176));
namespace\__storeI64($l45 + 384, $l64);
$l71 = (namespace\__loadI64($l45 + 168));
namespace\__storeI64($l45 + 376, $l71);
namespace\__storeI32($l45 + 372, (namespace\__loadI32($l45 + 164)));
$l61 = (namespace\__loadI32($l45 + 160));
namespace\__storeI32($l45 + 368, $l61);
if (((((namespace\f341(($l45 + 35256) & 0xFFFFFFFF, ($l45 + 368) & 0xFFFFFFFF)) & 1) === 0))) { goto B643; }
$l59 = 1;
if ((($l64 < 1))) { goto B553; }
namespace\f64(($l45 + 368) & 0xFFFFFFFF);
goto B553;
B643:
namespace\__store24($l45 + 35232, 0, 400, 1075194);
if (((((namespace\f341(($l45 + 35232) & 0xFFFFFFFF, ($l45 + 368) & 0xFFFFFFFF)) & 1) === 0))) { goto B657; }
$l59 = 1;
if ((($l64 < 1))) { goto B553; }
namespace\f64(($l45 + 368) & 0xFFFFFFFF);
goto B553;
B657:
if (((((F536::run($l0, $l3, 1249256)) & 1) === 0))) { goto B670; }
$l59 = 0;
$l72 = (int)(($l64 < -6917529027641081856));
$l71 = namespace\__add64((($l72) ? (((($l64 >> 56) & 255)) & 31) : $l71), -5);
if ((((1 ^ \PHP_INT_MIN) < ($l71 ^ \PHP_INT_MIN)))) { goto B667; }
$l61 = ($l72) ? (($l45 + 368) & 0xFFFFFFFF) : $l61;
$t178 = ($l71 & 0xFFFFFFFF);
if ($t178 === 0) { goto B669; } elseif ($t178 === 1) { goto B668; } else { goto B669; }
B670:
if ((($l64 < 1))) { goto B619; }
namespace\f64(($l45 + 368) & 0xFFFFFFFF);
goto B619;
B669:
if (((namespace\f21($l61, 1056909, 5)))) { goto B667; }
$l59 = 1;
if ((($l64 < 1))) { goto B553; }
namespace\f64(($l45 + 368) & 0xFFFFFFFF);
goto B553;
B668:
$l59 = (int)(((namespace\f21($l61, 1051888, 6)) === 0));
B667:
if ((($l64 < 1))) { goto B700; }
namespace\f64(($l45 + 368) & 0xFFFFFFFF);
B700:
if ((($l59 === 0))) { goto B619; }
goto B554;
B620:
if (($addr = $l1 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t186 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l64 ^ \PHP_INT_MIN) < ($t186 ^ \PHP_INT_MIN)))) { goto B619; }
if (($addr = $l1 + 120) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((namespace\__loadI328U((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + $l61) & 0xFFFFFFFF))))) { goto B554; }
B619:
$l60 = (\is_int($v64 = $l60 + -1) ? $v64 : namespace\__add64($l60, -1));
$l49 = ($l49 + 12) & 0xFFFFFFFF;
$l63 = (\is_int($v64 = $l63 + 1) ? $v64 : namespace\__add64($l63, 1));
continue 1;
}
B564:
namespace\f52(505682281, 419);
namespace\__trap();
B556:
namespace\f52(505682281, 419);
namespace\__trap();
B555:
if (($addr = $l1 + 230) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
$t191 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if ((($l9 === $t191))) { goto B554; }
$l59 = 1;
if (((F1018::run($l0, $l3)) & 1)) { goto B553; }
if (($addr = $l1 + 236) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) !== 1))) { goto B742; }
$l64 = (namespace\__loadI64($l0 + 224));
if ((!(($l9 ^ \PHP_INT_MIN) < ($l64 ^ \PHP_INT_MIN)))) { goto B741; }
$l73 = (namespace\__loadI32($l0 + 216));
$t200 = namespace\__loadI3216U($l1 + 232);
$l74 = (int)(($l9 === $t200));
if (($l74)) { goto B753; }
$t202 = namespace\__loadI3216U($l1 + 234);
if ((($l9 === $t202))) { goto B753; }
$l49 = ($l73 + ((($l9 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l60 = (namespace\__loadI64($l49 + 16));
$t205 = namespace\__loadI64($l49 + 8);
$l61 = (int)(($l60 < -6917529027641081856));
$l60 = namespace\__add64((($l61) ? (((($l60 >> 56) & 255)) & 31) : $t205), -2);
if ((((3 ^ \PHP_INT_MIN) < ($l60 ^ \PHP_INT_MIN)))) { goto B742; }
$t207 = namespace\__loadI32($l49);
$l49 = ($l61) ? $l49 : $t207;
$t208 = ($l60 & 0xFFFFFFFF);
if ($t208 === 0) { goto B772; } elseif ($t208 === 1) { goto B742; } elseif ($t208 === 2) { goto B742; } elseif ($t208 === 3) { goto B771; } else { goto B772; }
B772:
if ((((namespace\__loadI6416U($l49)) === 29300))) { goto B753; }
goto B742;
B771:
$t211 = namespace\__loadI6432U((($l49 + 1) & 0xFFFFFFFF));
$t212 = namespace\__loadI6432U($l49);
$l60 = ($t211 << (32 & 63)) | $t212;
if ((($l60 === 7233173975518767220))) { goto B753; }
if ((($l60 === 8747238844642845300))) { goto B753; }
if ((($l60 !== 8390047116561442420))) { goto B742; }
B753:
$l62 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l61 = $l8;
if ((($l61 === 4294967295))) { goto B742; }
if ((($l62 > 3))) { goto B742; }
if ((!(($l61 ^ \PHP_INT_MIN) < ($l47 ^ \PHP_INT_MIN)))) { goto B740; }
$l49 = ($l52 + ((($l61 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l49 + 26)) !== 1))) { goto B742; }
$l59 = (namespace\__loadI3216U($l49 + 24));
if ((!(($l59 ^ \PHP_INT_MIN) < ($l64 ^ \PHP_INT_MIN)))) { goto B739; }
$l75 = (namespace\__loadI32($l49 + 16));
$l8 = (namespace\__loadI32($l49));
$l49 = ($l73 + ((($l59 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t225 = namespace\__loadI32($l49);
$l60 = (namespace\__loadI64($l49 + 16));
$l59 = (int)(($l60 < -6917529027641081856));
$l72 = ($l59) ? $l49 : $t225;
$t227 = namespace\__loadI64($l49 + 8);
$l60 = ($l59) ? (((($l60 >> 56) & 255)) & 31) : $t227;
if (($l74)) { goto B825; }
$t229 = namespace\__loadI3216U($l1 + 234);
if ((($l9 !== $t229))) { goto B824; }
B825:
$l63 = (\is_int($v64 = $l60 + -2) ? $v64 : namespace\__add64($l60, -2));
if ((((3 ^ \PHP_INT_MIN) < ($l63 ^ \PHP_INT_MIN)))) { goto B822; }
$t232 = ($l63 & 0xFFFFFFFF);
if ($t232 === 0) { goto B837; } elseif ($t232 === 1) { goto B822; } elseif ($t232 === 2) { goto B822; } elseif ($t232 === 3) { goto B836; } else { goto B837; }
B837:
if ((((namespace\__loadI6416U($l72)) === 29300))) { goto B835; }
goto B822;
B836:
$t235 = namespace\__loadI6432U((($l72 + 1) & 0xFFFFFFFF));
$t236 = namespace\__loadI6432U($l72);
$l63 = ($t235 << (32 & 63)) | $t236;
if ((($l63 === 7233173975518767220))) { goto B835; }
if ((($l63 === 8747238844642845300))) { goto B835; }
if ((($l63 !== 8390047116561442420))) { goto B823; }
B835:
if ((($l75 === 0))) { goto B824; }
$l59 = 1;
if (((F1019::run($l0, $l61, 1227856)) & 1)) { goto B553; }
B824:
if ((($l60 !== 5))) { goto B822; }
B823:
if ((((namespace\f21($l72, 1059228, 5)) === 0))) { goto B821; }
B822:
$l62 = ($l62 + 1) & 0xFFFFFFFF;
continue 1;
B821:
break;
}
if ((($l75 === 0))) { goto B742; }
$l59 = 1;
if (((F1019::run($l0, $l61, 1227280)) & 1)) { goto B553; }
$l59 = 1;
if (((F1019::run($l0, $l61, 1242000)) & 1)) { goto B553; }
$l59 = 1;
if (((F1019::run($l0, $l61, 1227160)) & 1)) { goto B553; }
B742:
$l59 = 0;
goto B553;
B741:
namespace\f48(414118551, 125);
namespace\__trap();
B740:
namespace\f48(414118551, 180);
namespace\__trap();
B739:
namespace\f48(414118551, 195);
namespace\__trap();
B554:
$l59 = 1;
B553:
$l64 = (\is_int($v64 = $l67 - $l66) ? $v64 : namespace\__sub64($l67, $l66));
$l75 = ($l4 + (($l66 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l72 = 0;
$l9 = 0;
if ((($l7 !== 0))) { goto B908; }
namespace\__storeI64($l45 + 248, -5764607523034234880);
namespace\__storeI64($l45 + 240, $l64);
$l72 = 0;
namespace\__storeI32($l45 + 236, 0);
namespace\__storeI32($l45 + 232, $l75);
$t254 = namespace\f325(($l45 + 232) & 0xFFFFFFFF, 1241568);
if ((($l59 | $t254) & 1)) { goto B916; }
if (($addr = $l29 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0))) { goto B916; }
if (($addr = $l30 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0))) { goto B916; }
if (($addr = $l31 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0))) { goto B916; }
$l9 = 0;
if (($addr = $l32 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0))) { goto B908; }
$l72 = 0;
$l9 = 0;
if (($addr = $l33 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t264 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (((($l70 | ($l55 & 1)) | ((int)(($t264 !== 0)))) | $l51)) { goto B908; }
if (($addr = $l28 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l7 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l60 = $l7 ^ (namespace\__mul64(((namespace\__mul64(($l56 ^ -3750763034362895579), 1099511628211)) ^ $l5), 1099511628211));
$l63 = $l7;
if (($addr = $l28) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t267 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l70 = (($l7 === 0)) ? 1299584 : $t267;
$l49 = $l70;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l60 = (\is_int($v64 = $l60 * 1099511628211) ? $v64 : namespace\__mul64($l60, 1099511628211));
if ((($l63 !== 0))) { goto B955; }
$l63 = $l67;
$l49 = $l75;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l66 === $l63))) { goto B960; }
$l63 = (\is_int($v64 = $l63 + -1) ? $v64 : namespace\__add64($l63, -1));
$t270 = namespace\__loadI648U($l49);
$l60 = namespace\__mul64(($l60 ^ $t270), 1099511628211);
$l49 = ($l49 + 1) & 0xFFFFFFFF;
continue 1;
}
B960:
$l72 = ((((($l60 >> 32) & 4294967295)) ^ $l60) & 0xFFFFFFFF);
F597::run(($l45 + 144) & 0xFFFFFFFF, $l24, $l72);
if (($addr = $l45 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l60 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l49 = ((($l60 & 255) === 0)) ? 4294967295 : ((((($l60 >> 32) & 4294967295)) & 0xFFFFFFFF));
$l63 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l73 = ($l64 & 0xFFFFFFFF);
if (($addr = $l25 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l9 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l25) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l52 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l49 !== 4294967295))) { goto B988; }
$l9 = 1;
goto B908;
B988:
if ((($l49 >= $l9))) { goto B1001; }
$l1 = ($l52 + (($l49 << (6 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l1 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) !== $l56))) { goto B994; }
if (($addr = $l1 + 52) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) !== $l5))) { goto B994; }
$l60 = (namespace\__loadI64((($l1 + 8) & 0xFFFFFFFF)));
if ((($l60 !== $l7))) { goto B994; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t282 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l49 = (($l60 === 0)) ? 1299584 : $t282;
$l60 = $l63;
$l61 = $l70;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l60 = (\is_int($v64 = $l60 + -1) ? $v64 : namespace\__add64($l60, -1));
if ((($l60 === 0))) { goto B1022; }
if (($addr = $l61) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l62 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l49) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l8 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l49 = ($l49 + 4) & 0xFFFFFFFF;
$l61 = ($l61 + 4) & 0xFFFFFFFF;
if ((($l8 === $l62))) { continue 1; }
goto B994;
}
B1022:
if (($addr = $l1 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l60 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t288 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l49 = (int)(($l60 < -6917529027641081856));
if ((((($l49) ? (((($l60 >> 56) & 255)) & 31) : $t288) !== $l64))) { goto B994; }
if ((($l67 === $l66))) { goto B1049; }
$t291 = namespace\__loadI32($l1 + 24);
if (((namespace\f21(($l49) ? (($l1 + 24) & 0xFFFFFFFF) : $t291, $l75, $l73)))) { goto B994; }
B1049:
if ((!(($l48 ^ \PHP_INT_MIN) < ($l46 ^ \PHP_INT_MIN)))) { goto B1000; }
if (($addr = $l1 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l2 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l15 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0))) { goto B1062; }
namespace\__store24($l45 + 368, 0, $l46, $l50);
namespace\f579(($l45 + 368) & 0xFFFFFFFF, $l46, $l46, 1011364563);
$l50 = (namespace\__loadI32($l45 + 368));
$l60 = (namespace\__loadI64($l45 + 376));
namespace\__store24($l15, (namespace\__loadI64($l45 + 384)), $l60, $l50);
B1062:
namespace\__storeI32((($l50 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l2);
$l62 = 0;
if (($addr = $l45 + 35230) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) !== 1))) { goto B40; }
if (($addr = $l45 + 35216) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l60 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l45 + 35208) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l63 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (((($l60 ^ \PHP_INT_MIN) < ($l63 ^ \PHP_INT_MIN)))) { goto B999; }
if (((($l65 ^ \PHP_INT_MIN) < ($l60 ^ \PHP_INT_MIN)))) { goto B999; }
if ((($l63 === $l65))) { goto B1098; }
$t308 = namespace\__loadI328S((($l4 + (($l63 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t308 >= 0x80000000 ? $t308 - 0x100000000 : $t308) <= namespace\__s32(4294967231)))) { goto B998; }
B1098:
if ((($l60 === $l65))) { goto B1105; }
$t311 = namespace\__loadI328S((($l4 + (($l60 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t311 >= 0x80000000 ? $t311 - 0x100000000 : $t311) <= namespace\__s32(4294967231)))) { goto B997; }
B1105:
F710::run(($l45 + 120) & 0xFFFFFFFF, ($l4 + (($l63 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l60 - $l63) ? $v64 : namespace\__sub64($l60, $l63)), 1011364563);
if (($addr = $l45 + 35200) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l60 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l26 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l66 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if ((!(($l60 ^ \PHP_INT_MIN) < ($l66 ^ \PHP_INT_MIN)))) { goto B996; }
if (($addr = $l1 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l49 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l45 + 35231) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l61 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l45 + 35228) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
$l36 = (\unpack('v', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l45 + 35224) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l0 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l45 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l63 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l45 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l64 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l45 + 124) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l8 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l45 + 120) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l37 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l26) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l38 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l39 = ($l60 & 0xFFFFFFFF);
$l2 = (namespace\__loadI32((($l38 + (($l39 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($l2 !== 4294967295))) { goto B1145; }
$l40 = (namespace\__loadI32($l27 + 8));
$l2 = (namespace\f69($l27, 48, 1011364563));
namespace\__storeI328($l2 + 44, $l61);
namespace\__storeI3216($l2 + 42, $l36);
namespace\__storeI3216($l2 + 40, $l54);
namespace\__storeI32($l2 + 36, $l49);
namespace\__storeI32($l2 + 32, $l5);
namespace\__storeI32($l2 + 28, $l0);
namespace\__storeI32($l2 + 24, $l56);
namespace\__storeI64($l2 + 16, $l63);
namespace\__storeI64($l2 + 8, $l64);
namespace\__storeI32($l2 + 4, $l8);
namespace\__storeI32($l2, $l37);
if (((((int)(((namespace\__loadI64($l26 + 16)) === 0))) === 0))) { goto B1169; }
namespace\__store24($l45 + 368, 0, $l66, $l38);
namespace\f579(($l45 + 368) & 0xFFFFFFFF, $l66, $l66, 1011364563);
$l38 = (namespace\__loadI32($l45 + 368));
$l60 = (namespace\__loadI64($l45 + 376));
namespace\__store24($l26, (namespace\__loadI64($l45 + 384)), $l60, $l38);
B1169:
namespace\__storeI32((($l38 + (($l39 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l40);
goto B40;
B1145:
if (($addr = $l27 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l60 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if ((!(($l2 ^ \PHP_INT_MIN) < ($l60 ^ \PHP_INT_MIN)))) { goto B995; }
if (($addr = $l27) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l38 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l27 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0))) { goto B1199; }
namespace\__store24($l45 + 368, 0, $l60, $l38);
F1020::run(($l45 + 368) & 0xFFFFFFFF, $l60, $l60);
$l38 = (namespace\__loadI32($l45 + 368));
$l60 = (namespace\__loadI64($l45 + 376));
namespace\__store24($l27, (namespace\__loadI64($l45 + 384)), $l60, $l38);
B1199:
$l2 = ($l38 + ((($l2 * 48) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\f64($l2);
namespace\__storeI328($l2 + 44, $l61);
namespace\__storeI3216($l2 + 42, $l36);
namespace\__storeI3216($l2 + 40, $l54);
namespace\__storeI32($l2 + 36, $l49);
namespace\__storeI32($l2 + 32, $l5);
namespace\__storeI32($l2 + 28, $l0);
namespace\__storeI32($l2 + 24, $l56);
namespace\__storeI64($l2 + 16, $l63);
namespace\__storeI64($l2 + 8, $l64);
namespace\__storeI32($l2 + 4, $l8);
namespace\__storeI32($l2, $l37);
goto B40;
B1001:
namespace\f48(505682281, 519);
namespace\__trap();
B1000:
namespace\f48(505682281, 545);
namespace\__trap();
B999:
namespace\f48(505682281, 557);
namespace\__trap();
B998:
namespace\f52(505682281, 557);
namespace\__trap();
B997:
namespace\f52(505682281, 557);
namespace\__trap();
B996:
namespace\f48(505682281, 583);
namespace\__trap();
B995:
namespace\f48(505682281, 591);
namespace\__trap();
B994:
$l49 = (namespace\__loadI32($l1 + 60));
continue 1;
}
B955:
$l63 = (\is_int($v64 = $l63 + -1) ? $v64 : namespace\__add64($l63, -1));
$t343 = namespace\__loadI6432U($l49);
$l60 = $l60 ^ $t343;
$l49 = ($l49 + 4) & 0xFFFFFFFF;
continue 1;
}
B916:
$l9 = 0;
B908:
F1021::run($l36);
F1021::run($l37);
F1021::run($l38);
F1021::run($l39);
F1021::run($l40);
F1021::run($l41);
F1021::run($l42);
F1021::run($l43);
$t344 = namespace\__loadI64($l14 + 264);
if ((!(($l56 ^ \PHP_INT_MIN) < ($t344 ^ \PHP_INT_MIN)))) { goto B1299; }
$t346 = namespace\__loadI32($l14 + 256);
namespace\__copy($__bloodpdfEngineM, ($l45 + 31992) & 0xFFFFFFFF, ($t346 + ((($l56 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3152);
F130::run(($l45 + 31992) & 0xFFFFFFFF);
F1022::run(($l45 + 28840) & 0xFFFFFFFF, ($l45 + 31992) & 0xFFFFFFFF);
if ((($l59 === 0))) { goto B1307; }
F1023::run($l0, $l3, ($l45 + 28840) & 0xFFFFFFFF, $l36);
B1307:
$l49 = (namespace\__loadI32($l28));
$l60 = (namespace\__loadI64($l28 + 8));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l60 === 0))) { goto B1316; }
$t351 = namespace\__loadI64($l2 + 392);
$l61 = (namespace\__loadI32($l49));
if ((!(($l61 ^ \PHP_INT_MIN) < ($t351 ^ \PHP_INT_MIN)))) { goto B1298; }
$t354 = namespace\__loadI32($l2 + 384);
F1024::run($l36, ($t354 + ((($l61 * 144) & 0xFFFFFFFF))) & 0xFFFFFFFF);
$l60 = (\is_int($v64 = $l60 + -1) ? $v64 : namespace\__add64($l60, -1));
$l49 = ($l49 + 4) & 0xFFFFFFFF;
continue 1;
}
B1316:
$l49 = (namespace\__loadI32($l29));
$l60 = (namespace\__loadI64($l29 + 8));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l60 === 0))) { goto B1337; }
$t358 = namespace\__loadI64($l2 + 392);
$l61 = (namespace\__loadI32($l49));
if ((!(($l61 ^ \PHP_INT_MIN) < ($t358 ^ \PHP_INT_MIN)))) { goto B1297; }
$t361 = namespace\__loadI32($l2 + 384);
F1024::run($l37, ($t361 + ((($l61 * 144) & 0xFFFFFFFF))) & 0xFFFFFFFF);
$l60 = (\is_int($v64 = $l60 + -1) ? $v64 : namespace\__add64($l60, -1));
$l49 = ($l49 + 4) & 0xFFFFFFFF;
continue 1;
}
B1337:
$l49 = (namespace\__loadI32($l30));
$l60 = (namespace\__loadI64($l30 + 8));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l60 === 0))) { goto B1358; }
$t365 = namespace\__loadI64($l2 + 392);
$l61 = (namespace\__loadI32($l49));
if ((!(($l61 ^ \PHP_INT_MIN) < ($t365 ^ \PHP_INT_MIN)))) { goto B1296; }
$t368 = namespace\__loadI32($l2 + 384);
F1024::run($l38, ($t368 + ((($l61 * 144) & 0xFFFFFFFF))) & 0xFFFFFFFF);
$l60 = (\is_int($v64 = $l60 + -1) ? $v64 : namespace\__add64($l60, -1));
$l49 = ($l49 + 4) & 0xFFFFFFFF;
continue 1;
}
B1358:
$l49 = (namespace\__loadI32($l31));
$l60 = (namespace\__loadI64($l31 + 8));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l60 === 0))) { goto B1379; }
$t372 = namespace\__loadI64($l2 + 392);
$l61 = (namespace\__loadI32($l49));
if ((!(($l61 ^ \PHP_INT_MIN) < ($t372 ^ \PHP_INT_MIN)))) { goto B1295; }
$t375 = namespace\__loadI32($l2 + 384);
F1024::run($l39, ($t375 + ((($l61 * 144) & 0xFFFFFFFF))) & 0xFFFFFFFF);
$l60 = (\is_int($v64 = $l60 + -1) ? $v64 : namespace\__add64($l60, -1));
$l49 = ($l49 + 4) & 0xFFFFFFFF;
continue 1;
}
B1379:
$l49 = (namespace\__loadI32($l32));
$l60 = (namespace\__loadI64($l32 + 8));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l60 === 0))) { goto B1400; }
$t379 = namespace\__loadI64($l2 + 392);
$l61 = (namespace\__loadI32($l49));
if ((!(($l61 ^ \PHP_INT_MIN) < ($t379 ^ \PHP_INT_MIN)))) { goto B1294; }
$t382 = namespace\__loadI32($l2 + 384);
F1024::run($l40, ($t382 + ((($l61 * 144) & 0xFFFFFFFF))) & 0xFFFFFFFF);
$l60 = (\is_int($v64 = $l60 + -1) ? $v64 : namespace\__add64($l60, -1));
$l49 = ($l49 + 4) & 0xFFFFFFFF;
continue 1;
}
B1400:
$l49 = (namespace\__loadI32($l33));
$l60 = (namespace\__loadI64($l33 + 8));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l60 === 0))) { goto B1421; }
$t386 = namespace\__loadI64($l2 + 392);
$l61 = (namespace\__loadI32($l49));
if ((!(($l61 ^ \PHP_INT_MIN) < ($t386 ^ \PHP_INT_MIN)))) { goto B1293; }
$t389 = namespace\__loadI32($l2 + 384);
F1024::run($l41, ($t389 + ((($l61 * 144) & 0xFFFFFFFF))) & 0xFFFFFFFF);
$l60 = (\is_int($v64 = $l60 + -1) ? $v64 : namespace\__add64($l60, -1));
$l49 = ($l49 + 4) & 0xFFFFFFFF;
continue 1;
}
B1421:
if ((($l6 !== 1))) { goto B1438; }
if ((!(($l69 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN)))) { goto B1438; }
if (((($l65 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN)))) { goto B1292; }
$l49 = ($l4 + (($l69 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t393 = namespace\__loadI328S($l49);
if (((($t393 >= 0x80000000 ? $t393 - 0x100000000 : $t393) <= namespace\__s32(4294967231)))) { goto B1291; }
if ((($l68 === $l65))) { goto B1449; }
$t396 = namespace\__loadI328S((($l4 + (($l68 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t396 >= 0x80000000 ? $t396 - 0x100000000 : $t396) <= namespace\__s32(4294967231)))) { goto B1290; }
B1449:
namespace\__storeI64($l45 + 224, -5764607523034234880);
namespace\__storeI32($l45 + 212, 0);
namespace\__storeI32($l45 + 208, $l49);
namespace\__storeI64($l45 + 216, (\is_int($v64 = $l68 - $l69) ? $v64 : namespace\__sub64($l68, $l69)));
F1025::run(($l45 + 28816) & 0xFFFFFFFF, ($l45 + 208) & 0xFFFFFFFF);
$l61 = ($l45 + 28784) & 0xFFFFFFFF;
$l66 = (namespace\__loadI64($l45 + 28824));
$l60 = $l66;
$l29 = (namespace\__loadI32($l45 + 28816));
$l62 = $l29;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l60 === 0))) { goto B1469; }
namespace\__copy($__bloodpdfEngineM, ($l45 + 28760) & 0xFFFFFFFF, $l62, 56);
F1026::run(($l45 + 28760) & 0xFFFFFFFF);
$l1 = (namespace\__loadI328U($l45 + 28808));
$l49 = (namespace\f249($l36, 80, 1011364563));
namespace\__storeI328($l49 + 72, ($l1) ? 5 : 3);
namespace\__storeI64($l49 + 16, (namespace\__loadI64($l45 + 28776)));
namespace\__storeI64($l49 + 8, (namespace\__loadI64($l45 + 28768)));
namespace\__storeI64($l49, (namespace\__loadI64($l45 + 28760)));
$l63 = (namespace\__loadI64($l61));
namespace\__storeI64($l61, 0);
namespace\__storeI64($l49 + 24, $l63);
$l63 = (namespace\__loadI64($l61 + 8));
namespace\__storeI64($l61 + 8, 0);
namespace\__storeI64($l49 + 32, $l63);
$l63 = (namespace\__loadI64($l61 + 16));
namespace\__storeI64($l61 + 16, 0);
namespace\__storeI64($l49 + 40, $l63);
namespace\__storeI64($l45 + 28760, 0);
namespace\__storeI64($l45 + 28768, 0);
namespace\__storeI64($l45 + 28776, 0);
namespace\__storeI32($l49 + 64, 0);
namespace\__storeI64($l49 + 56, 0);
namespace\__storeI64($l49 + 48, 0);
namespace\__storeI32($l49 + 68, $l8);
$t409 = namespace\__loadI64($l36 + 8);
namespace\__storeI64($l36 + 8, (\is_int($v64 = $t409 + 1) ? $v64 : namespace\__add64($t409, 1)));
$l60 = (\is_int($v64 = $l60 + -1) ? $v64 : namespace\__add64($l60, -1));
$l62 = ($l62 + 56) & 0xFFFFFFFF;
$l8 = ($l8 + 1) & 0xFFFFFFFF;
continue 1;
}
B1469:
$t410 = namespace\__loadI64($l45 + 28832);
F244::run($l29, $l66, $t410);
B1438:
namespace\__copy($__bloodpdfEngineM, ($l45 + 25608) & 0xFFFFFFFF, ($l45 + 28840) & 0xFFFFFFFF, 3152);
namespace\__zero24($l45 + 25584);
$l76 = (namespace\__loadF64($l10));
$l77 = (namespace\__loadF64($l11));
$l62 = (F1027::run(($l45 + 25608) & 0xFFFFFFFF, ($l45 + 31992) & 0xFFFFFFFF, $l36, $l0, $l3, $l23, $l76, $l77, $l12, $l13, $l58, $l57, ($l45 + 25584) & 0xFFFFFFFF, $l55, $l44));
if ((((namespace\__loadI64($l45 + 25592)) === 0))) { goto B1528; }
F781::run($l14, $l3, ($l45 + 25584) & 0xFFFFFFFF);
goto B1527;
B1528:
$t416 = namespace\__loadI32($l45 + 25584);
$t417 = namespace\__loadI64($l45 + 25600);
F482::run($t416, 0, $t417);
B1527:
if ((($l51 === 0))) { goto B1539; }
if ((((namespace\__loadI328U($l45 + 28682)) !== 1))) { goto B1543; }
$l78 = (namespace\__loadF64($l45 + 28440));
$t422 = namespace\__loadF64($l45 + 28448);
$l79 = $l78 * $t422;
goto B1542;
B1543:
$l78 = (namespace\__loadF64($l45 + 28440));
$l79 = (namespace\__loadF64($l45 + 28448));
B1542:
if ((($l79 != $l77))) { goto B1558; }
if ((($l78 == $l76))) { goto B1539; }
B1558:
namespace\__storeF64($l11, $l79);
namespace\__storeF64($l10, $l78);
namespace\f689($l24);
namespace\__fill($__bloodpdfEngineM, $l24, 0, 128);
$t427 = namespace\__loadI32($l25);
$t428 = namespace\__loadI64($l25 + 8);
$t429 = namespace\__loadI64($l25 + 16);
F1028::run($t427, $t428, $t429);
namespace\__zero24($l25);
$l63 = (namespace\__loadI64($l26 + 8));
$l61 = (namespace\__loadI32($l26));
$l49 = 0;
$l60 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l60 === 64))) { goto B1581; }
if ((!(($l60 ^ \PHP_INT_MIN) < ($l63 ^ \PHP_INT_MIN)))) { goto B1289; }
if ((((namespace\__loadI64($l26 + 16)) !== 0))) { goto B1588; }
namespace\__store24($l45 + 368, 0, $l63, $l61);
namespace\f579(($l45 + 368) & 0xFFFFFFFF, $l63, $l63, 1011364563);
$l61 = (namespace\__loadI32($l45 + 368));
$l63 = (namespace\__loadI64($l45 + 376));
namespace\__store24($l26, (namespace\__loadI64($l45 + 384)), $l63, $l61);
B1588:
namespace\__storeI32((($l61 + $l49) & 0xFFFFFFFF), 4294967295);
$l60 = (\is_int($v64 = $l60 + 1) ? $v64 : namespace\__add64($l60, 1));
$l49 = ($l49 + 4) & 0xFFFFFFFF;
continue 1;
}
B1581:
F165::run($l27);
$l46 = (namespace\__loadI64($l15 + 8));
$l50 = (namespace\__loadI32($l15));
B1539:
namespace\__storeI32($l45 + 28620, (F1029::run(($l45 + 31992) & 0xFFFFFFFF, $l56, ($l45 + 25608) & 0xFFFFFFFF)));
namespace\__copy($__bloodpdfEngineM, ($l45 + 368) & 0xFFFFFFFF, ($l45 + 25608) & 0xFFFFFFFF, 3152);
$l36 = (F134::run($l14, ($l45 + 368) & 0xFFFFFFFF));
if ((!(($l48 ^ \PHP_INT_MIN) < ($l46 ^ \PHP_INT_MIN)))) { goto B1288; }
if ((((namespace\__loadI64($l15 + 16)) !== 0))) { goto B1626; }
namespace\__store24($l45 + 368, 0, $l46, $l50);
namespace\f579(($l45 + 368) & 0xFFFFFFFF, $l46, $l46, 1011364563);
$l50 = (namespace\__loadI32($l45 + 368));
$l60 = (namespace\__loadI64($l45 + 376));
namespace\__store24($l15, (namespace\__loadI64($l45 + 384)), $l60, $l50);
B1626:
namespace\__storeI32((($l50 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l36);
if ((((namespace\__loadI64($l37 + 8)) === 0))) { goto B1646; }
$t451 = namespace\__loadI64($l14 + 264);
if ((!(($l36 ^ \PHP_INT_MIN) < ($t451 ^ \PHP_INT_MIN)))) { goto B1287; }
$l49 = ((namespace\__loadI32($l14 + 256)) + ((($l36 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F1022::run(($l45 + 22432) & 0xFFFFFFFF, $l49);
$t454 = namespace\__loadF64($l10);
$t455 = namespace\__loadF64($l11);
F1030::run(($l45 + 22432) & 0xFFFFFFFF, $l49, $l37, $l0, $l3, $l23, $t454, $t455, $l12, $l13, $l58, $l57, $l44);
if ((((namespace\__loadI328U($l45 + 25542)) !== 1))) { goto B1659; }
namespace\__storeI32($l45 + 25444, (F1029::run($l49, $l36, ($l45 + 22432) & 0xFFFFFFFF)));
namespace\__copy($__bloodpdfEngineM, ($l45 + 368) & 0xFFFFFFFF, ($l45 + 22432) & 0xFFFFFFFF, 3152);
$t459 = F134::run($l14, ($l45 + 368) & 0xFFFFFFFF);
F264::run($l16, $l3, $t459);
goto B1646;
B1659:
namespace\f888(($l45 + 22432) & 0xFFFFFFFF);
B1646:
if ((((namespace\__loadI64($l38 + 8)) === 0))) { goto B1672; }
$t462 = namespace\__loadI64($l14 + 264);
if ((!(($l36 ^ \PHP_INT_MIN) < ($t462 ^ \PHP_INT_MIN)))) { goto B1286; }
$l49 = ((namespace\__loadI32($l14 + 256)) + ((($l36 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F1022::run(($l45 + 19280) & 0xFFFFFFFF, $l49);
$t465 = namespace\__loadF64($l10);
$t466 = namespace\__loadF64($l11);
F1030::run(($l45 + 19280) & 0xFFFFFFFF, $l49, $l38, $l0, $l3, $l23, $t465, $t466, $l12, $l13, $l58, $l57, $l44);
if ((((namespace\__loadI328U($l45 + 22390)) !== 1))) { goto B1685; }
namespace\__storeI32($l45 + 22292, (F1029::run($l49, $l36, ($l45 + 19280) & 0xFFFFFFFF)));
namespace\__copy($__bloodpdfEngineM, ($l45 + 368) & 0xFFFFFFFF, ($l45 + 19280) & 0xFFFFFFFF, 3152);
$t470 = F134::run($l14, ($l45 + 368) & 0xFFFFFFFF);
F264::run($l17, $l3, $t470);
goto B1672;
B1685:
namespace\f888(($l45 + 19280) & 0xFFFFFFFF);
B1672:
if ((((namespace\__loadI64($l39 + 8)) === 0))) { goto B1698; }
$t473 = namespace\__loadI64($l14 + 264);
if ((!(($l36 ^ \PHP_INT_MIN) < ($t473 ^ \PHP_INT_MIN)))) { goto B1285; }
$l49 = ((namespace\__loadI32($l14 + 256)) + ((($l36 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F1022::run(($l45 + 16128) & 0xFFFFFFFF, $l49);
$t476 = namespace\__loadF64($l10);
$t477 = namespace\__loadF64($l11);
F1030::run(($l45 + 16128) & 0xFFFFFFFF, $l49, $l39, $l0, $l3, $l23, $t476, $t477, $l12, $l13, $l58, $l57, $l44);
namespace\__copy($__bloodpdfEngineM, ($l45 + 368) & 0xFFFFFFFF, ($l45 + 16128) & 0xFFFFFFFF, 3152);
$t478 = F134::run($l14, ($l45 + 368) & 0xFFFFFFFF);
F264::run($l18, $l3, $t478);
B1698:
if ((((namespace\__loadI64($l40 + 8)) === 0))) { goto B1715; }
$t481 = namespace\__loadI64($l14 + 264);
if ((!(($l36 ^ \PHP_INT_MIN) < ($t481 ^ \PHP_INT_MIN)))) { goto B1284; }
$l49 = ((namespace\__loadI32($l14 + 256)) + ((($l36 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F1022::run(($l45 + 12976) & 0xFFFFFFFF, $l49);
$t484 = namespace\__loadF64($l10);
$t485 = namespace\__loadF64($l11);
F1030::run(($l45 + 12976) & 0xFFFFFFFF, $l49, $l40, $l0, $l3, $l23, $t484, $t485, $l12, $l13, $l58, $l57, $l44);
namespace\__storeI32($l45 + 15988, (F1029::run($l49, $l36, ($l45 + 12976) & 0xFFFFFFFF)));
namespace\__copy($__bloodpdfEngineM, ($l45 + 368) & 0xFFFFFFFF, ($l45 + 12976) & 0xFFFFFFFF, 3152);
$t487 = F134::run($l14, ($l45 + 368) & 0xFFFFFFFF);
F264::run($l19, $l3, $t487);
B1715:
if ((((namespace\__loadI64($l41 + 8)) === 0))) { goto B1734; }
F597::run(($l45 + 104) & 0xFFFFFFFF, $l19, $l3);
$t490 = namespace\__loadI64($l14 + 264);
$l60 = (namespace\__loadI64($l45 + 104));
$l49 = ((($l60 & 255) === 0)) ? $l36 : ((((($l60 >> 32) & 4294967295)) & 0xFFFFFFFF));
if ((!(($l49 ^ \PHP_INT_MIN) < ($t490 ^ \PHP_INT_MIN)))) { goto B1283; }
$l61 = ((namespace\__loadI32($l14 + 256)) + ((($l49 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F1022::run(($l45 + 9824) & 0xFFFFFFFF, $l61);
$t494 = namespace\__loadF64($l10);
$t495 = namespace\__loadF64($l11);
F1030::run(($l45 + 9824) & 0xFFFFFFFF, $l61, $l41, $l0, $l3, $l23, $t494, $t495, $l12, $l13, $l58, $l57, $l44);
$l8 = 4294967295;
if (((namespace\__loadI328U($l45 + 12935)))) { goto B1752; }
$l8 = (F1029::run($l61, $l49, ($l45 + 9824) & 0xFFFFFFFF));
B1752:
namespace\__storeI32($l45 + 12836, $l8);
namespace\__copy($__bloodpdfEngineM, ($l45 + 368) & 0xFFFFFFFF, ($l45 + 9824) & 0xFFFFFFFF, 3152);
$t499 = F134::run($l14, ($l45 + 368) & 0xFFFFFFFF);
F264::run($l20, $l3, $t499);
B1734:
$t500 = namespace\__loadI64($l14 + 264);
$l63 = $l36;
if ((!(($l63 ^ \PHP_INT_MIN) < ($t500 ^ \PHP_INT_MIN)))) { goto B1282; }
if ((((namespace\__loadI328U((((namespace\__loadI32($l14 + 256)) + ((($l36 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3139)) !== 1))) { goto B1281; }
$l49 = (namespace\__loadI32($l34));
$l60 = (namespace\__loadI64($l34 + 8));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l60 === 0))) { goto B1776; }
$t508 = namespace\__loadI64($l2 + 392);
$l61 = (namespace\__loadI32($l49));
if ((!(($l61 ^ \PHP_INT_MIN) < ($t508 ^ \PHP_INT_MIN)))) { goto B1280; }
$t511 = namespace\__loadI32($l2 + 384);
F1024::run($l42, ($t511 + ((($l61 * 144) & 0xFFFFFFFF))) & 0xFFFFFFFF);
$l60 = (\is_int($v64 = $l60 + -1) ? $v64 : namespace\__add64($l60, -1));
$l49 = ($l49 + 4) & 0xFFFFFFFF;
continue 1;
}
B1776:
F1022::run(($l45 + 6672) & 0xFFFFFFFF, ($l45 + 31992) & 0xFFFFFFFF);
namespace\f70(($l45 + 88) & 0xFFFFFFFF, 0, 0, 0, 112, 1011364563);
$l60 = (namespace\__loadI64($l45 + 96));
$l49 = (namespace\__loadI32($l45 + 88));
namespace\__storeI328($l49 + 32, 4);
namespace\__store24($l49 + 8, 0, 8, 1058167);
namespace\__storeI328($l49, 5);
$t514 = namespace\__loadI32($l45 + 8840);
$t515 = namespace\__loadI64($l45 + 8848);
$t516 = namespace\__loadI64($l45 + 8856);
F911::run($t514, $t515, $t516);
namespace\__storeI328($l45 + 9782, 1);
namespace\__store24($l45 + 8840, $l60, 1, $l49);
namespace\__storeI328($l45 + 9754, 7);
namespace\__storeI3216($l45 + 9746, 0);
namespace\__storeI64($l45 + 9512, 0);
namespace\__storeF64($l45 + 9504, (namespace\__loadF64($l45 + 34824)) * (0.75));
if ((((namespace\__loadI64($l42 + 8)) === 0))) { goto B1819; }
$l49 = (namespace\__loadI32($l53));
$t521 = namespace\__loadF64($l10);
$t522 = namespace\__loadF64($l11);
F1030::run(($l45 + 6672) & 0xFFFFFFFF, ($l45 + 31992) & 0xFFFFFFFF, $l42, $l0, (($l49 === 4294967295)) ? $l3 : $l49, $l23, $t521, $t522, $l12, $l13, $l58, $l57, $l44);
B1819:
namespace\f888(($l45 + 31992) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l45 + 368) & 0xFFFFFFFF, ($l45 + 6672) & 0xFFFFFFFF, 3152);
$t523 = F134::run($l14, ($l45 + 368) & 0xFFFFFFFF);
F264::run($l21, $l3, $t523);
$l49 = (namespace\__loadI32($l35));
$l60 = (namespace\__loadI64($l35 + 8));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l60 === 0))) { goto B1837; }
$t527 = namespace\__loadI64($l2 + 392);
$l61 = (namespace\__loadI32($l49));
if ((!(($l61 ^ \PHP_INT_MIN) < ($t527 ^ \PHP_INT_MIN)))) { goto B1279; }
$t530 = namespace\__loadI32($l2 + 384);
F1024::run($l43, ($t530 + ((($l61 * 144) & 0xFFFFFFFF))) & 0xFFFFFFFF);
$l60 = (\is_int($v64 = $l60 + -1) ? $v64 : namespace\__add64($l60, -1));
$l49 = ($l49 + 4) & 0xFFFFFFFF;
continue 1;
}
B1837:
$t531 = namespace\__loadI64($l14 + 264);
if ((!(($l63 ^ \PHP_INT_MIN) < ($t531 ^ \PHP_INT_MIN)))) { goto B1278; }
$l49 = ((namespace\__loadI32($l14 + 256)) + ((($l36 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F1022::run(($l45 + 3520) & 0xFFFFFFFF, $l49);
namespace\f70(($l45 + 72) & 0xFFFFFFFF, 0, 1, 0, 112, 1011364563);
$l60 = (namespace\__loadI64($l45 + 80));
$l2 = (namespace\__loadI32($l45 + 72));
namespace\__storeI328($l2 + 32, 4);
namespace\__store24($l2 + 8, 0, 8, 1058167);
namespace\__storeI328($l2, 5);
namespace\__storeI64((($l2 + 136) & 0xFFFFFFFF), 0);
namespace\__storeI64((($l2 + 128) & 0xFFFFFFFF), 2);
namespace\__storeI32((($l2 + 124) & 0xFFFFFFFF), 0);
namespace\__storeI32((($l2 + 120) & 0xFFFFFFFF), 1094846);
namespace\__storeI328((($l2 + 112) & 0xFFFFFFFF), 0);
$t536 = namespace\__loadI32($l45 + 5688);
$t537 = namespace\__loadI64($l45 + 5696);
$t538 = namespace\__loadI64($l45 + 5704);
F911::run($t536, $t537, $t538);
namespace\__storeI328($l45 + 6630, 1);
namespace\__store24($l45 + 5688, $l60, 2, $l2);
if ((((namespace\__loadI64($l43 + 8)) === 0))) { goto B1885; }
$t541 = namespace\__loadF64($l10);
$t542 = namespace\__loadF64($l11);
F1030::run(($l45 + 3520) & 0xFFFFFFFF, $l49, $l43, $l0, $l3, $l23, $t541, $t542, $l12, $l13, $l58, $l57, $l44);
B1885:
namespace\__copy($__bloodpdfEngineM, ($l45 + 368) & 0xFFFFFFFF, ($l45 + 3520) & 0xFFFFFFFF, 3152);
$t543 = F134::run($l14, ($l45 + 368) & 0xFFFFFFFF);
F264::run($l22, $l3, $t543);
goto B1277;
B1299:
namespace\f48(505682281, 651);
namespace\__trap();
B1298:
namespace\f48(505682281, 673);
namespace\__trap();
B1297:
namespace\f48(505682281, 686);
namespace\__trap();
B1296:
namespace\f48(505682281, 699);
namespace\__trap();
B1295:
namespace\f48(505682281, 712);
namespace\__trap();
B1294:
namespace\f48(505682281, 725);
namespace\__trap();
B1293:
namespace\f48(505682281, 738);
namespace\__trap();
B1292:
namespace\f48(505682281, 755);
namespace\__trap();
B1291:
namespace\f52(505682281, 755);
namespace\__trap();
B1290:
namespace\f52(505682281, 755);
namespace\__trap();
B1289:
namespace\f48(505682281, 859);
namespace\__trap();
B1288:
namespace\f48(505682281, 881);
namespace\__trap();
B1287:
namespace\f48(505682281, 891);
namespace\__trap();
B1286:
namespace\f48(505682281, 946);
namespace\__trap();
B1285:
namespace\f48(505682281, 1001);
namespace\__trap();
B1284:
namespace\f48(505682281, 1040);
namespace\__trap();
B1283:
namespace\f48(505682281, 1096);
namespace\__trap();
B1282:
namespace\f48(505682281, 1151);
namespace\__trap();
B1281:
namespace\f888(($l45 + 31992) & 0xFFFFFFFF);
goto B1277;
B1280:
namespace\f48(505682281, 1162);
namespace\__trap();
B1279:
namespace\f48(505682281, 1258);
namespace\__trap();
B1278:
namespace\f48(505682281, 1268);
namespace\__trap();
B1277:
if ((($l9 === 0))) { goto B40; }
$t545 = namespace\__loadI64($l14 + 264);
if ((!(($l63 ^ \PHP_INT_MIN) < ($t545 ^ \PHP_INT_MIN)))) { goto B1971; }
if (((namespace\__loadI328U((((namespace\__loadI32($l14 + 256)) + ((($l36 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3139)))) { goto B40; }
F597::run(($l45 + 56) & 0xFFFFFFFF, $l24, $l72);
$l2 = (namespace\__loadI32($l25 + 8));
$l60 = (namespace\__loadI64($l45 + 56));
F710::run(($l45 + 32) & 0xFFFFFFFF, $l75, $l64, 1011364563);
namespace\__storeI64($l45 + 344, (namespace\__loadI64($l45 + 48)));
namespace\__storeI64($l45 + 336, (namespace\__loadI64($l45 + 40)));
namespace\__storeI64($l45 + 328, (namespace\__loadI64($l45 + 32)));
namespace\__storeI64($l45 + 304, (namespace\__loadI64($l28)));
namespace\__storeI64($l45 + 312, (namespace\__loadI64($l28 + 8)));
namespace\__storeI64($l45 + 320, (namespace\__loadI64($l28 + 16)));
F556::run(($l45 + 304) & 0xFFFFFFFF);
namespace\__storeI32($l45 + 364, ((($l60 & 255) === 0)) ? 4294967295 : ((((($l60 >> 32) & 4294967295)) & 0xFFFFFFFF)));
namespace\__storeI32($l45 + 360, $l36);
namespace\__storeI32($l45 + 356, $l5);
namespace\__storeI32($l45 + 352, $l56);
$t558 = F247::run($l25, 64, 1011364563);
namespace\__copy($__bloodpdfEngineM, $t558, ($l45 + 304) & 0xFFFFFFFF, 64);
F264::run($l24, $l72, $l2);
if ((((namespace\__loadI328U($l45 + 35230)) !== 1))) { goto B40; }
$l60 = (namespace\__loadI64($l45 + 35216));
$l63 = (namespace\__loadI64($l45 + 35208));
if (((($l60 ^ \PHP_INT_MIN) < ($l63 ^ \PHP_INT_MIN)))) { goto B1970; }
if (((($l65 ^ \PHP_INT_MIN) < ($l60 ^ \PHP_INT_MIN)))) { goto B1970; }
if ((($l63 === $l65))) { goto B2016; }
$t566 = namespace\__loadI328S((($l4 + (($l63 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t566 >= 0x80000000 ? $t566 - 0x100000000 : $t566) <= namespace\__s32(4294967231)))) { goto B1969; }
B2016:
if ((($l60 === $l65))) { goto B2023; }
$t569 = namespace\__loadI328S((($l4 + (($l60 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t569 >= 0x80000000 ? $t569 - 0x100000000 : $t569) <= namespace\__s32(4294967231)))) { goto B1968; }
B2023:
F710::run(($l45 + 8) & 0xFFFFFFFF, ($l4 + (($l63 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l60 - $l63) ? $v64 : namespace\__sub64($l60, $l63)), 1011364563);
$l60 = (namespace\__loadI64($l45 + 35200));
$l66 = (namespace\__loadI64($l26 + 8));
if ((!(($l60 ^ \PHP_INT_MIN) < ($l66 ^ \PHP_INT_MIN)))) { goto B1967; }
$l49 = (namespace\__loadI328U($l45 + 35231));
$l61 = (namespace\__loadI3216U($l45 + 35228));
$l0 = (namespace\__loadI32($l45 + 35224));
$l63 = (namespace\__loadI64($l45 + 24));
$l64 = (namespace\__loadI64($l45 + 16));
$l8 = (namespace\__loadI32($l45 + 12));
$l37 = (namespace\__loadI32($l45 + 8));
$l38 = (namespace\__loadI32($l26));
$l39 = ($l60 & 0xFFFFFFFF);
$l2 = (namespace\__loadI32((($l38 + (($l39 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($l2 !== 4294967295))) { goto B2051; }
$l40 = (namespace\__loadI32($l27 + 8));
$l2 = (namespace\f69($l27, 48, 1011364563));
namespace\__storeI328($l2 + 44, $l49);
namespace\__storeI3216($l2 + 42, $l61);
namespace\__storeI3216($l2 + 40, $l54);
namespace\__storeI32($l2 + 36, $l36);
namespace\__storeI32($l2 + 32, $l5);
namespace\__storeI32($l2 + 28, $l0);
namespace\__storeI32($l2 + 24, $l56);
namespace\__storeI64($l2 + 16, $l63);
namespace\__storeI64($l2 + 8, $l64);
namespace\__storeI32($l2 + 4, $l8);
namespace\__storeI32($l2, $l37);
if (((((int)(((namespace\__loadI64($l26 + 16)) === 0))) === 0))) { goto B2074; }
namespace\__store24($l45 + 368, 0, $l66, $l38);
namespace\f579(($l45 + 368) & 0xFFFFFFFF, $l66, $l66, 1011364563);
$l38 = (namespace\__loadI32($l45 + 368));
$l60 = (namespace\__loadI64($l45 + 376));
namespace\__store24($l26, (namespace\__loadI64($l45 + 384)), $l60, $l38);
B2074:
namespace\__storeI32((($l38 + (($l39 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l40);
goto B40;
B2051:
$l60 = (namespace\__loadI64($l27 + 8));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l60 ^ \PHP_INT_MIN)))) { goto B1966; }
$l38 = (namespace\__loadI32($l27));
if ((((namespace\__loadI64($l27 + 16)) !== 0))) { goto B2102; }
namespace\__store24($l45 + 368, 0, $l60, $l38);
F1020::run(($l45 + 368) & 0xFFFFFFFF, $l60, $l60);
$l38 = (namespace\__loadI32($l45 + 368));
$l60 = (namespace\__loadI64($l45 + 376));
namespace\__store24($l27, (namespace\__loadI64($l45 + 384)), $l60, $l38);
B2102:
$l2 = ($l38 + ((($l2 * 48) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\f64($l2);
namespace\__storeI328($l2 + 44, $l49);
namespace\__storeI3216($l2 + 42, $l61);
namespace\__storeI3216($l2 + 40, $l54);
namespace\__storeI32($l2 + 36, $l36);
namespace\__storeI32($l2 + 32, $l5);
namespace\__storeI32($l2 + 28, $l0);
namespace\__storeI32($l2 + 24, $l56);
namespace\__storeI64($l2 + 16, $l63);
namespace\__storeI64($l2 + 8, $l64);
namespace\__storeI32($l2 + 4, $l8);
namespace\__storeI32($l2, $l37);
goto B40;
B1971:
namespace\f48(505682281, 1324);
namespace\__trap();
B1970:
namespace\f48(505682281, 1360);
namespace\__trap();
B1969:
namespace\f52(505682281, 1360);
namespace\__trap();
B1968:
namespace\f52(505682281, 1360);
namespace\__trap();
B1967:
namespace\f48(505682281, 1383);
namespace\__trap();
B1966:
namespace\f48(505682281, 1391);
namespace\__trap();
B40:
$__bloodpdfEngineG0 = ($l45 + 35280) & 0xFFFFFFFF;
return $l62;
}
}
