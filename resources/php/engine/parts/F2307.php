<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2307 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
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
$l57 = 0;
$l58 = 0;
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
$l16 = ($__bloodpdfEngineG0 - 3072) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l16;
namespace\__zero24($l16 + 2320);
namespace\__storeI64($l16 + 2312, 0);
namespace\__fill($__bloodpdfEngineM, ($l16 + 1128) & 0xFFFFFFFF, 0, 48);
if ((($l6 >= 65))) { goto B65; }
$l17 = (namespace\__loadI64($l2 + 16));
$t2 = namespace\__loadI64($l2 + 8);
$l18 = (($l17 < -6917529027641081856)) ? (((($l17 >> 56) & 255)) & 31) : $t2;
$l17 = (namespace\__loadI64($l0 + 16));
$t4 = namespace\__loadI64($l0 + 8);
$l19 = (int)(($l17 < -6917529027641081856));
$l20 = ($l19) ? (((($l17 >> 56) & 255)) & 31) : $t4;
$t5 = namespace\__loadI32($l0);
$l21 = ($l19) ? $l0 : $t5;
$l22 = ($l6 + 1) & 0xFFFFFFFF;
$l23 = ((($l16 + 1248) & 0xFFFFFFFF) + 72) & 0xFFFFFFFF;
$l24 = ((($l16 + 2416) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l25 = ((($l16 + 1248) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF;
$l26 = ((($l16 + 1248) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l27 = (($l16 + 3024) & 0xFFFFFFFF) | 4;
$l28 = (($l16 + 3048) & 0xFFFFFFFF) | 4;
$l29 = (($l16 + 2592) & 0xFFFFFFFF) | 4;
$l30 = ((($l16 + 1176) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF;
$l31 = ((($l16 + 1176) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l32 = ($l16 + 1008) & 0xFFFFFFFF;
$l33 = ($l16 + 984) & 0xFFFFFFFF;
$l34 = ((($l16 + 904) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF;
$l35 = ((($l16 + 904) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l36 = ((($l16 + 2800) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l37 = ((($l16 + 2592) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l38 = ((($l16 + 2624) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l39 = (($l16 + 2976) & 0xFFFFFFFF) | 4;
$l40 = ((($l16 + 904) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l41 = (($l16 + 2472) & 0xFFFFFFFF) | 4;
$l42 = ((($l16 + 2312) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l43 = (($l16 + 2368) & 0xFFFFFFFF) | 4;
$l44 = ($l16 + 1060) & 0xFFFFFFFF;
$l45 = (($l16 + 1032) & 0xFFFFFFFF) | 4;
$l46 = ((($l16 + 664) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l47 = ((($l16 + 1128) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l17 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l17 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B65; }
$l6 = ($l21 + (($l17 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l20 === $l17))) { goto B65; }
$l19 = (namespace\__loadI328U($l6));
if ((($l19 > 32))) { goto B121; }
if (((((namespace\__shru64(4294981120, $l19)) & 0xFFFFFFFF)) & 1)) { goto B120; }
B121:
if ((($l19 === 59))) { goto B120; }
if ((($l19 === 64))) { goto B119; }
$l48 = 0;
$l49 = $l17;
goto B114;
B120:
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l17 = (\is_int($v64 = $l17 + 1) ? $v64 : namespace\__add64($l17, 1));
continue 1;
B119:
break;
}
$l50 = ((($l17 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN))) ? $l20 : $l17;
$l49 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l49 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B148; }
$l49 = $l50;
goto B145;
B148:
$l19 = (namespace\__loadI328U($l6));
if ((($l19 > 32))) { goto B154; }
if (((((namespace\__shru64(4294981120, $l19)) & 0xFFFFFFFF)) & 1)) { goto B145; }
B154:
$l48 = ($l19 + 4294967256) & 0xFFFFFFFF;
if ((($l48 > 19))) { goto B162; }
if ((((1 << ($l48 & 31)) & 0xFFFFFFFF) & 786433)) { goto B145; }
B162:
if ((($l19 === 123))) { goto B145; }
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l49 = (\is_int($v64 = $l49 + 1) ? $v64 : namespace\__add64($l49, 1));
continue 1;
}
B145:
namespace\f67(($l16 + 640) & 0xFFFFFFFF, $l0, $l17, $l49);
$l17 = (namespace\__loadI64($l16 + 656));
namespace\__storeI64($l16 + 776, $l17);
namespace\__storeI64($l16 + 768, (namespace\__loadI64($l16 + 648)));
namespace\__storeI64($l16 + 760, (namespace\__loadI64($l16 + 640)));
F884::run(($l16 + 616) & 0xFFFFFFFF, ($l16 + 760) & 0xFFFFFFFF);
$l51 = (namespace\__loadI64($l16 + 632));
$l52 = (namespace\__loadI64($l16 + 624));
$l6 = (namespace\__loadI32($l16 + 620));
$l53 = (namespace\__loadI32($l16 + 616));
if ((($l17 < 1))) { goto B193; }
namespace\f64(($l16 + 760) & 0xFFFFFFFF);
B193:
namespace\__storeI64($l16 + 2584, $l51);
namespace\__storeI64($l16 + 2576, $l52);
namespace\__storeI32($l16 + 2572, $l6);
namespace\__storeI32($l16 + 2568, $l53);
$l54 = 0;
$l50 = $l49;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l55 = $l50;
$l6 = ($l21 + (($l55 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l48 = $l54 & 255;
$l17 = $l55;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l17 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B214; }
$l55 = $l17;
goto B210;
B214:
$l19 = (namespace\__loadI328U($l6));
if ((($l48 === 0))) { goto B211; }
$l50 = (\is_int($v64 = $l17 + 1) ? $v64 : namespace\__add64($l17, 1));
if ((($l19 !== 92))) { goto B225; }
if ((!(($l50 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B225; }
$l6 = ($l6 + 2) & 0xFFFFFFFF;
$l17 = (\is_int($v64 = $l17 + 2) ? $v64 : namespace\__add64($l17, 2));
continue 1;
B225:
break;
}
$l54 = (($l19 === $l48)) ? 0 : $l54;
continue 1;
B211:
$l50 = (\is_int($v64 = $l55 + 1) ? $v64 : namespace\__add64($l55, 1));
if ((($l19 !== 92))) { goto B240; }
if ((!(($l50 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B240; }
$l50 = (\is_int($v64 = $l55 + 2) ? $v64 : namespace\__add64($l55, 2));
$l54 = 0;
continue 1;
B240:
$l54 = $l19;
if ((($l19 === 34))) { continue 1; }
$l54 = $l19;
if ((($l19 === 39))) { continue 1; }
$l54 = 0;
if (((($l19 & 191) !== 59))) { continue 1; }
B210:
break;
}
namespace\f67(($l16 + 592) & 0xFFFFFFFF, $l0, $l49, $l55);
namespace\__storeI64($l16 + 752, (namespace\__loadI64($l16 + 608)));
namespace\__storeI64($l16 + 744, (namespace\__loadI64($l16 + 600)));
namespace\__storeI64($l16 + 736, (namespace\__loadI64($l16 + 592)));
namespace\f65(($l16 + 568) & 0xFFFFFFFF, ($l16 + 736) & 0xFFFFFFFF);
$l50 = (namespace\__loadI64($l16 + 584));
$l49 = (namespace\__loadI64($l16 + 576));
$l6 = (namespace\__loadI32($l16 + 572));
$l19 = (namespace\__loadI32($l16 + 568));
if ((((namespace\__loadI64($l16 + 752)) < 1))) { goto B277; }
namespace\f64(($l16 + 736) & 0xFFFFFFFF);
B277:
namespace\__storeI64($l16 + 2560, $l50);
namespace\__storeI64($l16 + 2552, $l49);
namespace\__storeI32($l16 + 2548, $l6);
namespace\__storeI32($l16 + 2544, $l19);
if (((($l17 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B287; }
if ((($l50 < 1))) { goto B290; }
namespace\f64(($l16 + 2544) & 0xFFFFFFFF);
B290:
if ((($l51 < 1))) { goto B65; }
namespace\f64(($l16 + 2568) & 0xFFFFFFFF);
goto B65;
B287:
if ((((namespace\__loadI328U((($l21 + (($l55 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 59))) { goto B113; }
$l6 = 0;
$l19 = (int)(($l51 < -6917529027641081856));
if ((((($l19) ? (((($l51 >> 56) & 255)) & 31) : $l52) !== 6))) { goto B304; }
$l6 = (int)(((namespace\f21(($l19) ? (($l16 + 2568) & 0xFFFFFFFF) : $l53, 1053660, 6)) === 0));
B304:
if ((($l51 < 1))) { goto B311; }
namespace\f64(($l16 + 2568) & 0xFFFFFFFF);
B311:
if ((($l6 === 0))) { goto B112; }
F1024::run(($l16 + 2520) & 0xFFFFFFFF, ($l16 + 2544) & 0xFFFFFFFF, 44);
if ((((namespace\__loadI64($l16 + 2560)) < 1))) { goto B319; }
namespace\f64(($l16 + 2544) & 0xFFFFFFFF);
B319:
$l51 = (namespace\__loadI64($l16 + 2536));
$l52 = (namespace\__loadI64($l16 + 2528));
$l50 = $l52;
$l48 = (namespace\__loadI32($l16 + 2520));
$l6 = $l48;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l50 === 0))) { goto B339; }
namespace\f65(($l16 + 96) & 0xFFFFFFFF, $l6);
$l17 = (namespace\__loadI64($l16 + 112));
namespace\__storeI64($l16 + 2512, $l17);
$l49 = (namespace\__loadI64($l16 + 104));
namespace\__storeI64($l16 + 2504, $l49);
namespace\__storeI64($l16 + 2496, (namespace\__loadI64($l16 + 96)));
if (((((($l17 < -6917529027641081856)) ? (((($l17 >> 56) & 255)) & 31) : $l49) === 0))) { goto B352; }
if (((((int)(($l18 === 0))) === 0))) { goto B351; }
$l19 = ($l16 + 2496) & 0xFFFFFFFF;
goto B337;
B352:
if ((($l17 < 1))) { goto B335; }
$l19 = ($l16 + 2496) & 0xFFFFFFFF;
goto B336;
B351:
namespace\__storeI64($l41, 0);
namespace\__storeI64($l41 + 8, 0);
namespace\__storeI32($l41 + 16, 0);
namespace\__storeI32($l16 + 2472, 1097744);
namespace\f192($l2, ($l16 + 2472) & 0xFFFFFFFF);
namespace\f187(($l16 + 2472) & 0xFFFFFFFF, 1089019, 1, 1244111001);
namespace\f192(($l16 + 2496) & 0xFFFFFFFF, ($l16 + 2472) & 0xFFFFFFFF);
$l19 = ($l16 + 2472) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l16 + 2512)) > 0))) { goto B338; }
goto B337;
B339:
namespace\f346($l48, $l52, $l51);
goto B111;
B338:
namespace\f64(($l16 + 2496) & 0xFFFFFFFF);
B337:
namespace\__storeI64($l16 + 2464, (namespace\__loadI64($l19 + 16)));
namespace\__storeI64($l16 + 2456, (namespace\__loadI64($l19 + 8)));
namespace\__storeI64($l16 + 2448, (namespace\__loadI64($l19)));
F2299::run(($l16 + 2416) & 0xFFFFFFFF, $l13, $l14, $l15, ($l16 + 2448) & 0xFFFFFFFF, $l2);
$l19 = $l24;
if ((((namespace\__loadI64($l16 + 2464)) < 1))) { goto B336; }
namespace\f64(($l16 + 2448) & 0xFFFFFFFF);
$l19 = $l24;
B336:
namespace\f64($l19);
B335:
$l50 = (\is_int($v64 = $l50 + -1) ? $v64 : namespace\__add64($l50, -1));
$l6 = ($l6 + 24) & 0xFFFFFFFF;
continue 1;
}
B114:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l55 = $l49;
$l6 = ($l21 + (($l55 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l50 = $l55;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l50 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B65; }
$l19 = (namespace\__loadI328U($l6));
$l54 = $l48 & 255;
if ((($l54 === 0))) { goto B409; }
$l49 = (\is_int($v64 = $l50 + 1) ? $v64 : namespace\__add64($l50, 1));
if ((($l19 !== 92))) { goto B420; }
$l6 = ($l6 + 2) & 0xFFFFFFFF;
$l50 = (\is_int($v64 = $l50 + 2) ? $v64 : namespace\__add64($l50, 2));
if (((($l49 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { continue 1; }
B420:
break;
}
$l48 = (($l19 === $l54)) ? 0 : $l48;
continue 1;
B409:
$l49 = (\is_int($v64 = $l55 + 1) ? $v64 : namespace\__add64($l55, 1));
if ((($l19 !== 92))) { goto B436; }
if ((!(($l49 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B436; }
$l49 = (\is_int($v64 = $l55 + 2) ? $v64 : namespace\__add64($l55, 2));
goto B435;
B436:
$l48 = $l19;
if ((($l19 === 34))) { continue 1; }
$l48 = $l19;
if ((($l19 === 39))) { continue 1; }
if ((($l19 === 123))) { goto B434; }
B435:
$l48 = 0;
continue 1;
B434:
break;
}
namespace\f67(($l16 + 72) & 0xFFFFFFFF, $l0, $l17, $l55);
namespace\__storeI64($l16 + 728, (namespace\__loadI64($l16 + 88)));
namespace\__storeI64($l16 + 720, (namespace\__loadI64($l16 + 80)));
namespace\__storeI64($l16 + 712, (namespace\__loadI64($l16 + 72)));
namespace\f65(($l16 + 48) & 0xFFFFFFFF, ($l16 + 712) & 0xFFFFFFFF);
$l17 = (namespace\__loadI64($l16 + 64));
$l50 = (namespace\__loadI64($l16 + 56));
$l6 = (namespace\__loadI32($l16 + 52));
$l19 = (namespace\__loadI32($l16 + 48));
if ((((namespace\__loadI64($l16 + 728)) < 1))) { goto B474; }
namespace\f64(($l16 + 712) & 0xFFFFFFFF);
B474:
namespace\__storeI64($l16 + 896, $l17);
namespace\__storeI64($l16 + 888, $l50);
namespace\__storeI32($l16 + 884, $l6);
namespace\__storeI32($l16 + 880, $l19);
$l17 = (F1756::run($l0, $l55));
namespace\f67(($l16 + 24) & 0xFFFFFFFF, $l0, $l49, $l17);
$l49 = (namespace\__loadI64($l16 + 40));
namespace\__storeI64($l16 + 872, $l49);
namespace\__storeI64($l16 + 864, (namespace\__loadI64($l16 + 32)));
namespace\__storeI64($l16 + 856, (namespace\__loadI64($l16 + 24)));
$l17 = ((($l17 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN))) ? ((\is_int($v64 = $l17 + 1) ? $v64 : namespace\__add64($l17, 1))) : $l20;
$l50 = (namespace\__loadI64($l16 + 896));
$t99 = namespace\__loadI64($l16 + 888);
if (((((($l50 < -6917529027641081856)) ? (((($l50 >> 56) & 255)) & 31) : $t99) !== 0))) { goto B495; }
if ((($l49 < 1))) { goto B501; }
namespace\f64(($l16 + 856) & 0xFFFFFFFF);
$l50 = (namespace\__loadI64($l16 + 896));
B501:
if ((($l50 < 1))) { continue 1; }
namespace\f64(($l16 + 880) & 0xFFFFFFFF);
continue 1;
B495:
F1024::run(($l16 + 832) & 0xFFFFFFFF, ($l16 + 880) & 0xFFFFFFFF, 44);
if ((((namespace\__loadI64($l16 + 896)) < 1))) { goto B514; }
namespace\f64(($l16 + 880) & 0xFFFFFFFF);
B514:
namespace\__zero24($l16 + 808);
$l51 = (namespace\__loadI64($l16 + 848));
$l52 = (namespace\__loadI64($l16 + 840));
$l49 = $l52;
$l48 = (namespace\__loadI32($l16 + 832));
$l6 = $l48;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l49 === 0))) { goto B531; }
namespace\f65($l16, $l6);
$l50 = (namespace\__loadI64($l16 + 16));
namespace\__storeI64($l16 + 800, $l50);
$l55 = (namespace\__loadI64($l16 + 8));
namespace\__storeI64($l16 + 792, $l55);
namespace\__storeI64($l16 + 784, (namespace\__loadI64($l16)));
if (((((($l50 < -6917529027641081856)) ? (((($l50 >> 56) & 255)) & 31) : $l55) === 0))) { goto B546; }
$l19 = (namespace\f74(($l16 + 808) & 0xFFFFFFFF, 24, 1244111001));
namespace\__storeI64($l19 + 16, (namespace\__loadI64($l16 + 800)));
namespace\__storeI64($l19 + 8, (namespace\__loadI64($l16 + 792)));
namespace\__storeI64($l19, (namespace\__loadI64($l16 + 784)));
goto B545;
B546:
if ((($l50 < 1))) { goto B545; }
namespace\f64(($l16 + 784) & 0xFFFFFFFF);
B545:
$l49 = (\is_int($v64 = $l49 + -1) ? $v64 : namespace\__add64($l49, -1));
$l6 = ($l6 + 24) & 0xFFFFFFFF;
continue 1;
}
B531:
namespace\f346($l48, $l52, $l51);
if ((((namespace\__loadI64($l16 + 816)) === 0))) { goto B569; }
$t121 = namespace\__loadI64($l7 + 8);
F2308::run(($l16 + 808) & 0xFFFFFFFF, ($l16 + 856) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l22, (\is_int($v64 = $t121 + 4096) ? $v64 : namespace\__add64($t121, 4096)), $l7, $l12);
$t122 = namespace\__loadI32($l16 + 808);
$t123 = namespace\__loadI64($l16 + 816);
$t124 = namespace\__loadI64($l16 + 824);
namespace\f346($t122, $t123, $t124);
if ((((namespace\__loadI64($l16 + 872)) < 1))) { continue 1; }
namespace\f64(($l16 + 856) & 0xFFFFFFFF);
continue 1;
B569:
$t127 = namespace\__loadI32($l16 + 808);
$t128 = namespace\__loadI64($l16 + 824);
namespace\f346($t127, 0, $t128);
if ((((namespace\__loadI64($l16 + 872)) < 1))) { continue 1; }
namespace\f64(($l16 + 856) & 0xFFFFFFFF);
continue 1;
B113:
$l17 = (F1756::run($l0, $l55));
namespace\f67(($l16 + 544) & 0xFFFFFFFF, $l0, (\is_int($v64 = $l55 + 1) ? $v64 : namespace\__add64($l55, 1)), $l17);
namespace\__storeI64($l16 + 2408, (namespace\__loadI64($l16 + 560)));
namespace\__storeI64($l16 + 2400, (namespace\__loadI64($l16 + 552)));
namespace\__storeI64($l16 + 2392, (namespace\__loadI64($l16 + 544)));
$l6 = (int)((($l17 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)));
$l17 = (\is_int($v64 = $l17 + 1) ? $v64 : namespace\__add64($l17, 1));
$l19 = (namespace\f63(1232968, ($l16 + 2568) & 0xFFFFFFFF));
if ((($l51 < 1))) { goto B607; }
namespace\f64(($l16 + 2568) & 0xFFFFFFFF);
B607:
$l17 = ($l6) ? $l17 : $l20;
$t137 = $l19;
if ($t137 === 0) { goto B630; } elseif ($t137 === 1) { goto B629; } elseif ($t137 === 2) { goto B626; } elseif ($t137 === 3) { goto B628; } elseif ($t137 === 4) { goto B625; } elseif ($t137 === 5) { goto B622; } elseif ($t137 === 6) { goto B627; } elseif ($t137 === 7) { goto B623; } else { goto B624; }
B630:
$l6 = (F1907::run(($l16 + 2544) & 0xFFFFFFFF, $l4, $l5));
if ((((namespace\__loadI64($l16 + 2560)) < 1))) { goto B636; }
namespace\f64(($l16 + 2544) & 0xFFFFFFFF);
B636:
if (((($l6 & 1) === 0))) { goto B642; }
F2307::run(($l16 + 2392) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l22, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15);
if ((((namespace\__loadI64($l16 + 2408)) < 1))) { continue 1; }
namespace\f64(($l16 + 2392) & 0xFFFFFFFF);
continue 1;
B642:
if ((((namespace\__loadI64($l16 + 2408)) < 1))) { continue 1; }
namespace\f64(($l16 + 2392) & 0xFFFFFFFF);
continue 1;
B629:
$l6 = (F1816::run(($l16 + 2544) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l16 + 2560)) < 1))) { goto B660; }
namespace\f64(($l16 + 2544) & 0xFFFFFFFF);
B660:
if (((($l6 & 1) === 0))) { goto B666; }
F2307::run(($l16 + 2392) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l22, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15);
if ((((namespace\__loadI64($l16 + 2408)) < 1))) { continue 1; }
namespace\f64(($l16 + 2392) & 0xFFFFFFFF);
continue 1;
B666:
if ((((namespace\__loadI64($l16 + 2408)) < 1))) { continue 1; }
namespace\f64(($l16 + 2392) & 0xFFFFFFFF);
continue 1;
B628:
$t154 = namespace\__loadI32($l7);
$l50 = (namespace\__loadI64($l7 + 8));
F363::run(($l16 + 2264) & 0xFFFFFFFF, (($l50 === 0)) ? 1299072 : $t154, $l50);
$l6 = (namespace\__loadI32($l16 + 2264));
$l50 = (namespace\__loadI64($l16 + 2272));
F364::run(($l16 + 1344) & 0xFFFFFFFF, ($l16 + 2544) & 0xFFFFFFFF, ($l16 + 2392) & 0xFFFFFFFF, (($l50 === 0)) ? 1299072 : $l6, $l50, 12.0, $l4, $l5);
$t158 = namespace\__loadI64($l16 + 2280);
namespace\f346($l6, $l50, $t158);
if ((((namespace\__loadI64($l16 + 2408)) < 1))) { goto B693; }
namespace\f64(($l16 + 2392) & 0xFFFFFFFF);
B693:
if ((((namespace\__loadI64($l16 + 2560)) < 1))) { goto B699; }
namespace\f64(($l16 + 2544) & 0xFFFFFFFF);
B699:
if ((((namespace\__loadI328U($l16 + 2248)) !== 1))) { goto B705; }
$t165 = namespace\f74($l8, 920, 1244111001);
namespace\__copy($__bloodpdfEngineM, $t165, ($l16 + 1344) & 0xFFFFFFFF, 920);
continue 1;
B705:
F365::run(($l16 + 1344) & 0xFFFFFFFF);
continue 1;
B627:
F1376::run(($l16 + 1128) & 0xFFFFFFFF, ($l16 + 2544) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l16 + 2560)) < 1))) { goto B717; }
namespace\f64(($l16 + 2544) & 0xFFFFFFFF);
B717:
$l55 = (namespace\__loadI64($l47));
namespace\__storeI64($l47, 0);
$l49 = (namespace\__loadI64($l47 + 8));
namespace\__storeI64($l47 + 8, 0);
$l50 = (namespace\__loadI64($l47 + 16));
namespace\__storeI64($l47 + 16, 0);
namespace\__storeI64($l16 + 1120, (namespace\__loadI64($l16 + 1144)));
namespace\__storeI64($l16 + 1112, (namespace\__loadI64($l16 + 1136)));
namespace\__storeI64($l16 + 1104, (namespace\__loadI64($l16 + 1128)));
namespace\__storeI64($l16 + 1128, 0);
namespace\__storeI64($l16 + 1136, 0);
namespace\__storeI64($l16 + 1144, 0);
namespace\__storeI64($l16 + 1080, $l55);
namespace\__storeI64($l16 + 1088, $l49);
namespace\__storeI64($l16 + 1096, $l50);
if (((((($l50 < -6917529027641081856)) ? (((($l50 >> 56) & 255)) & 31) : $l49) === 0))) { goto B746; }
namespace\__storeI64($l46, (namespace\__loadI64($l16 + 1080)));
namespace\__storeI64($l46 + 8, (namespace\__loadI64($l16 + 1088)));
namespace\__storeI64($l46 + 16, (namespace\__loadI64($l16 + 1096)));
namespace\__storeI64($l16 + 680, (namespace\__loadI64($l16 + 1120)));
namespace\__storeI64($l16 + 672, (namespace\__loadI64($l16 + 1112)));
namespace\__storeI64($l16 + 664, (namespace\__loadI64($l16 + 1104)));
$t181 = namespace\f74($l3, 48, 1244111001);
namespace\__copy($__bloodpdfEngineM, $t181, ($l16 + 664) & 0xFFFFFFFF, 48);
F2307::run(($l16 + 2392) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l22, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15);
if ((((namespace\__loadI64($l16 + 2408)) < 1))) { goto B764; }
namespace\f64(($l16 + 2392) & 0xFFFFFFFF);
B764:
$l50 = (namespace\__loadI64($l3 + 8));
if ((($l50 === 0))) { goto B745; }
$l50 = (\is_int($v64 = $l50 + -1) ? $v64 : namespace\__add64($l50, -1));
namespace\__storeI64($l3 + 8, $l50);
$t186 = namespace\__loadI32($l3);
namespace\__copy($__bloodpdfEngineM, ($l16 + 1032) & 0xFFFFFFFF, ($t186 + (namespace\__mul32((($l50 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF, 48);
goto B744;
B746:
if ((($l50 < 1))) { goto B780; }
namespace\f64(($l16 + 1080) & 0xFFFFFFFF);
B780:
if ((((namespace\__loadI64($l16 + 1120)) < 1))) { goto B785; }
namespace\f64(($l16 + 1104) & 0xFFFFFFFF);
B785:
if ((((namespace\__loadI64($l16 + 2408)) < 1))) { continue 1; }
namespace\f64(($l16 + 2392) & 0xFFFFFFFF);
continue 1;
B745:
namespace\__storeI64($l45, 0);
namespace\__storeI64($l45 + 8, 0);
namespace\__storeI32($l45 + 16, 0);
namespace\__storeI64($l44, 0);
namespace\__storeI64($l44 + 8, 0);
namespace\__storeI32($l44 + 16, 0);
namespace\__storeI32($l16 + 1032, 1097744);
namespace\__storeI32($l16 + 1056, 1097744);
B744:
F2309::run(($l16 + 1032) & 0xFFFFFFFF);
continue 1;
B626:
$l50 = (namespace\__loadI64($l16 + 2560));
$l49 = (namespace\__loadI64($l16 + 2552));
if (((((($l50 < -6917529027641081856)) ? (((($l50 >> 56) & 255)) & 31) : $l49) === 0))) { goto B614; }
if (((((int)(($l18 === 0))) === 0))) { goto B615; }
$l6 = (namespace\__loadI32($l16 + 2548));
$l19 = (namespace\__loadI32($l16 + 2544));
goto B613;
B625:
if ((((namespace\__loadI64($l16 + 2560)) < 1))) { goto B823; }
namespace\f64(($l16 + 2544) & 0xFFFFFFFF);
B823:
F985::run(($l16 + 2624) & 0xFFFFFFFF, ($l16 + 2392) & 0xFFFFFFFF);
$l52 = 0;
namespace\__storeI64($l29, 0);
namespace\__storeI64($l29 + 8, 0);
$l54 = 0;
namespace\__storeI32($l29 + 16, 0);
namespace\__storeI64($l28, 0);
namespace\__storeI64($l28 + 8, 0);
namespace\__storeI32($l28 + 16, 0);
namespace\__storeI64($l27, 0);
namespace\__storeI64($l27 + 8, 0);
namespace\__storeI32($l27 + 16, 0);
namespace\__storeI32($l16 + 2592, 1097744);
namespace\__storeI32($l16 + 3048, 1097744);
namespace\__storeI32($l16 + 3024, 1097744);
$l53 = 400;
$l56 = 4636737291354636288;
$l57 = (namespace\__loadI64($l16 + 2640));
$l58 = (namespace\__loadI64($l16 + 2632));
$l50 = $l58;
$l59 = (namespace\__loadI32($l16 + 2624));
$l6 = $l59;
$l51 = 0;
$l60 = 400;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l50 === 0))) { goto B860; }
$l49 = (namespace\__loadI64((($l6 + 16) & 0xFFFFFFFF)));
$t205 = namespace\__loadI64((($l6 + 8) & 0xFFFFFFFF));
$l19 = (int)(($l49 < -6917529027641081856));
$l49 = namespace\__add64((($l19) ? (((($l49 >> 56) & 255)) & 31) : $t205), -3);
if ((((9 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN)))) { goto B858; }
$t207 = namespace\__loadI32($l6);
$l19 = ($l19) ? $l6 : $t207;
$t208 = ($l49 & 0xFFFFFFFF);
if ($t208 === 0) { goto B872; } elseif ($t208 === 1) { goto B858; } elseif ($t208 === 2) { goto B858; } elseif ($t208 === 3) { goto B858; } elseif ($t208 === 4) { goto B858; } elseif ($t208 === 5) { goto B858; } elseif ($t208 === 6) { goto B858; } elseif ($t208 === 7) { goto B877; } elseif ($t208 === 8) { goto B878; } elseif ($t208 === 9) { goto B876; } else { goto B872; }
B878:
$l48 = (namespace\__loadI328U((($l19 + 5) & 0xFFFFFFFF)));
if ((($l48 === 119))) { goto B882; }
if ((($l48 !== 102))) { goto B858; }
if (((namespace\f21($l19, 1049983, 11)))) { goto B858; }
F1655::run(($l16 + 168) & 0xFFFFFFFF, ($l6 + 24) & 0xFFFFFFFF);
$l19 = (int)(($l51 < 1));
$l51 = (namespace\__loadI64($l16 + 184));
$l52 = (namespace\__loadI64($l16 + 176));
$l48 = (namespace\__loadI32($l16 + 172));
$l61 = (namespace\__loadI32($l16 + 168));
if (($l19)) { goto B902; }
namespace\f64(($l16 + 2592) & 0xFFFFFFFF);
B902:
namespace\__storeI64($l16 + 2608, $l51);
namespace\__storeI64($l16 + 2600, $l52);
namespace\__storeI32($l16 + 2596, $l48);
namespace\__storeI32($l16 + 2592, $l61);
goto B858;
B882:
if (((namespace\f21($l19, 1051868, 11)))) { goto B858; }
namespace\f931(($l16 + 2928) & 0xFFFFFFFF, ($l6 + 24) & 0xFFFFFFFF);
$l49 = (namespace\__loadI64($l16 + 2944));
$l19 = (namespace\__loadI32($l16 + 2928));
$l62 = (namespace\__loadI64($l16 + 2936));
$l55 = (\is_int($v64 = $l62 + -1) ? $v64 : namespace\__add64($l62, -1));
if ((((1 ^ \PHP_INT_MIN) < ($l55 ^ \PHP_INT_MIN)))) { goto B874; }
$t225 = ($l55 & 0xFFFFFFFF);
if ($t225 === 0) { goto B875; } elseif ($t225 === 1) { goto B873; } else { goto B875; }
B877:
if (((namespace\f21($l19, 1058434, 10)))) { goto B858; }
F1099::run(($l16 + 2800) & 0xFFFFFFFF, ($l6 + 24) & 0xFFFFFFFF);
$t228 = namespace\__loadI328U($l16 + 2808);
$l19 = (((namespace\__loadI328U($l16 + 2800)) === 1)) ? $t228 : 3;
$l54 = ((($l19 & 255) === 3)) ? $l54 : $l19;
goto B858;
B876:
if (((namespace\f21($l19, 1056775, 12)))) { goto B858; }
F1075::run(($l16 + 240) & 0xFFFFFFFF, ($l6 + 24) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l16 + 240)) !== 1))) { goto B858; }
$l56 = (namespace\__loadI64($l16 + 248));
goto B858;
B875:
namespace\f65(($l16 + 216) & 0xFFFFFFFF, $l19);
$l62 = (namespace\__loadI64($l16 + 232));
namespace\__storeI64($l16 + 2968, $l62);
namespace\__storeI64($l16 + 2960, (namespace\__loadI64($l16 + 224)));
namespace\__storeI64($l16 + 2952, (namespace\__loadI64($l16 + 216)));
F884::run(($l16 + 192) & 0xFFFFFFFF, ($l16 + 2952) & 0xFFFFFFFF);
$l55 = (namespace\__loadI64($l16 + 208));
namespace\__storeI64($l16 + 2920, $l55);
$l63 = (namespace\__loadI64($l16 + 200));
namespace\__storeI64($l16 + 2912, $l63);
namespace\__storeI32($l16 + 2908, (namespace\__loadI32($l16 + 196)));
$l61 = (namespace\__loadI32($l16 + 192));
namespace\__storeI32($l16 + 2904, $l61);
if ((($l62 < 1))) { goto B970; }
namespace\f64(($l16 + 2952) & 0xFFFFFFFF);
B970:
$l48 = 0;
$l64 = (int)(($l55 < -6917529027641081856));
if ((((($l64) ? (((($l55 >> 56) & 255)) & 31) : $l63) !== 4))) { goto B976; }
$l48 = (int)(((namespace\__loadI32((($l64) ? (($l16 + 2904) & 0xFFFFFFFF) : $l61))) === 1869903201));
B976:
if ((($l55 < 1))) { goto B983; }
namespace\f64(($l16 + 2904) & 0xFFFFFFFF);
B983:
if ((($l48 === 0))) { goto B988; }
namespace\f346($l19, 1, $l49);
$l53 = 400;
$l60 = 400;
goto B858;
B988:
$l55 = (F1937::run($l19));
namespace\f346($l19, 1, $l49);
if (((($l55 & 255) !== 1))) { goto B858; }
$l53 = (((($l55 >> 16) & 281474976710655)) & 0xFFFFFFFF);
$l60 = $l53;
goto B858;
B874:
namespace\f346($l19, $l62, $l49);
goto B858;
B873:
$l55 = (F1937::run($l19));
if (((($l55 & 255) === 1))) { goto B859; }
namespace\f346($l19, 2, $l49);
goto B858;
B872:
$t251 = namespace\__loadI6416U($l19);
$t252 = namespace\__loadI648U((($l19 + 2) & 0xFFFFFFFF));
if (((($t251 | ($t252 << (16 & 63))) !== 6517363))) { goto B858; }
$l19 = ($l6 + 24) & 0xFFFFFFFF;
F1058::run(($l16 + 144) & 0xFFFFFFFF, $l19, 1);
$l49 = (namespace\__loadI64($l16 + 160));
namespace\__storeI64($l16 + 3016, $l49);
$l55 = (namespace\__loadI64($l16 + 152));
namespace\__storeI64($l16 + 3008, $l55);
namespace\__storeI64($l16 + 3000, (namespace\__loadI64($l16 + 144)));
if (((((($l49 < -6917529027641081856)) ? (((($l49 >> 56) & 255)) & 31) : $l55) === 0))) { goto B1029; }
if ((((namespace\__loadI64($l16 + 3064)) < 1))) { goto B1032; }
namespace\f64(($l16 + 3048) & 0xFFFFFFFF);
B1032:
namespace\__storeI64($l16 + 3064, (namespace\__loadI64($l16 + 3016)));
namespace\__storeI64($l16 + 3056, (namespace\__loadI64($l16 + 3008)));
namespace\__storeI64($l16 + 3048, (namespace\__loadI64($l16 + 3000)));
goto B858;
B1029:
if ((($l49 < 1))) { goto B1046; }
namespace\f64(($l16 + 3000) & 0xFFFFFFFF);
B1046:
F1058::run(($l16 + 120) & 0xFFFFFFFF, $l19, 0);
$l49 = (namespace\__loadI64($l16 + 136));
namespace\__storeI64($l16 + 2992, $l49);
$l55 = (namespace\__loadI64($l16 + 128));
namespace\__storeI64($l16 + 2984, $l55);
namespace\__storeI64($l16 + 2976, (namespace\__loadI64($l16 + 120)));
if (((((($l49 < -6917529027641081856)) ? (((($l49 >> 56) & 255)) & 31) : $l55) === 0))) { goto B1060; }
if ((((namespace\__loadI64($l16 + 3040)) < 1))) { goto B1063; }
namespace\f64(($l16 + 3024) & 0xFFFFFFFF);
B1063:
namespace\__storeI64($l16 + 3040, (namespace\__loadI64($l16 + 2992)));
namespace\__storeI64($l16 + 3032, (namespace\__loadI64($l16 + 2984)));
namespace\__storeI64($l16 + 3024, (namespace\__loadI64($l16 + 2976)));
goto B858;
B1060:
if ((($l49 < 1))) { goto B858; }
namespace\f64(($l16 + 2976) & 0xFFFFFFFF);
goto B858;
B860:
F252::run($l59, $l58, $l57);
$l6 = (int)((((($l51 < -6917529027641081856)) ? (((($l51 >> 56) & 255)) & 31) : $l52) === 0));
if (($l6)) { goto B1084; }
namespace\__zero24($l23);
namespace\__storeI64($l26, (namespace\__loadI64($l16 + 3048)));
namespace\__storeI64($l26 + 8, (namespace\__loadI64($l16 + 3056)));
namespace\__storeI64($l26 + 16, (namespace\__loadI64($l16 + 3064)));
namespace\__storeI64($l25, (namespace\__loadI64($l16 + 3024)));
namespace\__storeI64($l25 + 8, (namespace\__loadI64($l16 + 3032)));
namespace\__storeI64($l25 + 16, (namespace\__loadI64($l16 + 3040)));
namespace\__storeI64($l16 + 1248, (namespace\__loadI64($l16 + 2592)));
namespace\__storeI64($l16 + 1256, (namespace\__loadI64($l16 + 2600)));
namespace\__storeI64($l16 + 1264, (namespace\__loadI64($l16 + 2608)));
$l65 = $l56;
$l66 = $l60;
$l67 = $l53;
$l68 = $l54;
goto B1083;
B1084:
if ((((namespace\__loadI64($l16 + 3040)) < 1))) { goto B1115; }
namespace\f64(($l16 + 3024) & 0xFFFFFFFF);
B1115:
if ((((namespace\__loadI64($l16 + 3064)) < 1))) { goto B1121; }
namespace\f64(($l16 + 3048) & 0xFFFFFFFF);
B1121:
if ((($l51 < 1))) { goto B1083; }
namespace\f64(($l16 + 2592) & 0xFFFFFFFF);
B1083:
if ((((namespace\__loadI64($l16 + 2408)) >= 1))) { goto B617; }
goto B616;
B859:
$l62 = (F1937::run(($l19 + 24) & 0xFFFFFFFF));
namespace\f346($l19, 2, $l49);
$l49 = (($l55 >> 16) & 281474976710655);
$l55 = (($l62 >> 16) & 281474976710655);
$l19 = ((int)((($l62 & 255) !== 1))) | ((int)((($l55 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN))));
$l60 = ($l19) ? $l60 : (($l49 & 0xFFFFFFFF));
$l53 = ($l19) ? $l53 : (($l55 & 0xFFFFFFFF));
B858:
$l50 = (\is_int($v64 = $l50 + -1) ? $v64 : namespace\__add64($l50, -1));
$l6 = ($l6 + 56) & 0xFFFFFFFF;
continue 1;
}
B624:
if ((((namespace\__loadI64($l16 + 2408)) < 1))) { goto B1150; }
namespace\f64(($l16 + 2392) & 0xFFFFFFFF);
B1150:
if ((((namespace\__loadI64($l16 + 2560)) < 1))) { continue 1; }
namespace\f64(($l16 + 2544) & 0xFFFFFFFF);
continue 1;
B623:
namespace\__storeI64($l16 + 2624, 0);
namespace\__storeI64($l16 + 2632, 0);
namespace\__storeI64($l16 + 2640, 0);
namespace\__storeI64($l16 + 2648, 0);
namespace\__storeI64($l16 + 2592, 0);
namespace\__storeI64($l16 + 2600, 0);
namespace\__storeI64($l16 + 2608, 0);
namespace\__storeI64($l16 + 2616, 0);
namespace\f65(($l16 + 520) & 0xFFFFFFFF, ($l16 + 2544) & 0xFFFFFFFF);
$l57 = (namespace\__loadI64($l16 + 536));
namespace\__storeI64($l16 + 3064, $l57);
$l50 = (namespace\__loadI64($l16 + 528));
namespace\__storeI64($l16 + 3056, $l50);
namespace\__storeI64($l16 + 3048, (namespace\__loadI64($l16 + 520)));
if (((((($l57 < -6917529027641081856)) ? (((($l57 >> 56) & 255)) & 31) : $l50) !== 0))) { goto B1180; }
$l19 = 0;
$l6 = 1;
if ((($l57 < 1))) { goto B1179; }
namespace\f64(($l16 + 3048) & 0xFFFFFFFF);
goto B1179;
B1180:
$l55 = 0;
namespace\__storeI64($l39, 0);
namespace\__storeI64($l39 + 8, 0);
namespace\__storeI32($l39 + 16, 0);
namespace\__store24($l16 + 3024, 0, 8, 1060340);
namespace\__storeI64($l16 + 3000, 0);
namespace\__storeI64($l16 + 3008, 0);
namespace\__storeI64($l16 + 3016, 0);
namespace\__storeI32($l16 + 2976, 1097744);
namespace\__store24($l16 + 2952, 0, 2, 1094297);
F985::run(($l16 + 2928) & 0xFFFFFFFF, ($l16 + 2392) & 0xFFFFFFFF);
$l58 = (namespace\__loadI64($l16 + 2944));
$l52 = (namespace\__loadI64($l16 + 2936));
$l54 = (namespace\__loadI32($l16 + 2928));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l55 === $l52))) { goto B1219; }
$l19 = ($l54 + (namespace\__mul32((($l55 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
namespace\f65(($l16 + 496) & 0xFFFFFFFF, $l19);
$l51 = (namespace\__loadI64($l16 + 512));
namespace\__storeI64($l16 + 2744, $l51);
namespace\__storeI64($l16 + 2736, (namespace\__loadI64($l16 + 504)));
namespace\__storeI64($l16 + 2728, (namespace\__loadI64($l16 + 496)));
F884::run(($l16 + 472) & 0xFFFFFFFF, ($l16 + 2728) & 0xFFFFFFFF);
$l50 = (namespace\__loadI64($l16 + 488));
$l49 = (namespace\__loadI64($l16 + 480));
$l48 = (namespace\__loadI32($l16 + 476));
$l6 = (namespace\__loadI32($l16 + 472));
if ((($l51 < 1))) { goto B1240; }
namespace\f64(($l16 + 2728) & 0xFFFFFFFF);
B1240:
$l55 = (\is_int($v64 = $l55 + 1) ? $v64 : namespace\__add64($l55, 1));
namespace\__storeI32($l16 + 2908, $l48);
namespace\__storeI32($l16 + 2904, $l6);
namespace\__storeI64($l16 + 2912, $l49);
namespace\__storeI64($l16 + 2920, $l50);
namespace\f65(($l16 + 448) & 0xFFFFFFFF, ($l19 + 24) & 0xFFFFFFFF);
namespace\__storeI64($l16 + 2896, (namespace\__loadI64($l16 + 464)));
namespace\__storeI64($l16 + 2888, (namespace\__loadI64($l16 + 456)));
namespace\__storeI64($l16 + 2880, (namespace\__loadI64($l16 + 448)));
$l19 = 0;
$l48 = (int)(($l50 < -6917529027641081856));
$l49 = namespace\__add64((($l48) ? (((($l50 >> 56) & 255)) & 31) : $l49), -6);
if ((((1 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN)))) { goto B1216; }
$t317 = ($l49 & 0xFFFFFFFF);
if ($t317 === 0) { goto B1264; } elseif ($t317 === 1) { goto B1263; } else { goto B1264; }
B1264:
$l6 = ($l48) ? (($l16 + 2904) & 0xFFFFFFFF) : $l6;
if ((((namespace\f21($l6, 1055375, 6)) === 0))) { goto B1215; }
if ((((namespace\f21($l6, 1050276, 6)) === 0))) { goto B1262; }
$l19 = (int)(((namespace\f21($l6, 1050269, 6)) === 0));
goto B1216;
B1263:
if (((namespace\f21(($l48) ? (($l16 + 2904) & 0xFFFFFFFF) : $l6, 1052937, 7)))) { goto B1216; }
if ((($l50 < 1))) { goto B1282; }
namespace\f64(($l16 + 2904) & 0xFFFFFFFF);
B1282:
namespace\f931(($l16 + 2832) & 0xFFFFFFFF, ($l16 + 2880) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l16 + 2896)) < 1))) { goto B1288; }
namespace\f64(($l16 + 2880) & 0xFFFFFFFF);
B1288:
$l51 = (namespace\__loadI64($l16 + 2848));
$l56 = (namespace\__loadI64($l16 + 2840));
$l50 = $l56;
$l53 = (namespace\__loadI32($l16 + 2832));
$l19 = $l53;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l50 === 0))) { goto B1218; }
F1070::run(($l16 + 2800) & 0xFFFFFFFF, $l19);
$l6 = $l36;
if (((namespace\__loadI328U($l16 + 2800)))) { goto B1308; }
$l49 = (namespace\__loadI64($l19 + 16));
namespace\__storeI64($l16 + 2672, $l49);
namespace\__storeI64($l16 + 2664, (namespace\__loadI64($l19 + 8)));
namespace\__storeI64($l16 + 2656, (namespace\__loadI64($l19)));
$l6 = ($l16 + 2656) & 0xFFFFFFFF;
if ((($l49 > 0))) { goto B1320; }
if ((($l49 !== -5764607523034234880))) { goto B1308; }
B1320:
namespace\f73(($l16 + 2656) & 0xFFFFFFFF);
B1308:
$l48 = (namespace\f74(($l16 + 3000) & 0xFFFFFFFF, 24, 3672777425));
namespace\__storeI64($l48 + 16, (namespace\__loadI64($l6 + 16)));
namespace\__storeI64($l48 + 8, (namespace\__loadI64($l6 + 8)));
namespace\__storeI64($l48, (namespace\__loadI64($l6)));
$l50 = (\is_int($v64 = $l50 + -1) ? $v64 : namespace\__add64($l50, -1));
$l19 = ($l19 + 24) & 0xFFFFFFFF;
continue 1;
}
B1262:
if ((($l50 < 1))) { goto B1341; }
namespace\f64(($l16 + 2904) & 0xFFFFFFFF);
B1341:
F1070::run(($l16 + 2624) & 0xFFFFFFFF, ($l16 + 2880) & 0xFFFFFFFF);
if (((namespace\__loadI328U($l16 + 2624)))) { goto B1348; }
namespace\__zero24($l16 + 2632);
namespace\__storeI64($l16 + 2624, 0);
namespace\__storeI64($l16 + 2776, (namespace\__loadI64($l16 + 2880)));
namespace\__storeI64($l16 + 2784, (namespace\__loadI64($l16 + 2888)));
$l50 = (namespace\__loadI64($l16 + 2896));
namespace\__storeI64($l16 + 2792, $l50);
if ((($l50 > 0))) { goto B1364; }
if ((($l50 !== -5764607523034234880))) { goto B1363; }
B1364:
namespace\f73(($l16 + 2776) & 0xFFFFFFFF);
B1363:
if ((((namespace\__loadI64($l16 + 2896)) < 1))) { goto B1347; }
namespace\f64(($l16 + 2880) & 0xFFFFFFFF);
goto B1347;
B1348:
if ((((namespace\__loadI64($l16 + 2896)) < 1))) { goto B1378; }
namespace\f64(($l16 + 2880) & 0xFFFFFFFF);
B1378:
namespace\__storeI64($l16 + 2624, 0);
namespace\__storeI64($l16 + 2792, (namespace\__loadI64($l38 + 16)));
namespace\__storeI64($l16 + 2784, (namespace\__loadI64($l38 + 8)));
namespace\__storeI64($l16 + 2776, (namespace\__loadI64($l38)));
namespace\__storeI64($l16 + 2632, 0);
namespace\__storeI64($l16 + 2640, 0);
namespace\__storeI64($l16 + 2648, 0);
B1347:
if ((((namespace\__loadI64($l16 + 2992)) < 1))) { goto B1395; }
namespace\f64(($l16 + 2976) & 0xFFFFFFFF);
B1395:
namespace\__storeI64($l16 + 2992, (namespace\__loadI64($l16 + 2792)));
namespace\__storeI64($l16 + 2984, (namespace\__loadI64($l16 + 2784)));
namespace\__storeI64($l16 + 2976, (namespace\__loadI64($l16 + 2776)));
continue 1;
B1219:
F252::run($l54, $l52, $l58);
if ((((namespace\__loadI64($l16 + 3008)) === 0))) { goto B1217; }
namespace\__storeI64($l40 + 16, (namespace\__loadI64($l16 + 3064)));
namespace\__storeI64($l40 + 8, (namespace\__loadI64($l16 + 3056)));
namespace\__storeI64($l40, (namespace\__loadI64($l16 + 3048)));
$l50 = (namespace\__loadI64($l16 + 928));
if ((($l50 > 0))) { goto B1420; }
if ((($l50 !== -5764607523034234880))) { goto B1419; }
B1420:
namespace\f73($l40);
B1419:
if ((($l57 < 1))) { goto B1430; }
namespace\f64(($l16 + 3048) & 0xFFFFFFFF);
B1430:
namespace\__storeI64($l35 + 16, (namespace\__loadI64($l16 + 3040)));
namespace\__storeI64($l35 + 8, (namespace\__loadI64($l16 + 3032)));
namespace\__storeI64($l35, (namespace\__loadI64($l16 + 3024)));
namespace\__storeI64($l34, (namespace\__loadI64($l16 + 3000)));
namespace\__storeI64($l34 + 8, (namespace\__loadI64($l16 + 3008)));
namespace\__storeI64($l34 + 16, (namespace\__loadI64($l16 + 3016)));
namespace\__storeI64($l33, (namespace\__loadI64($l16 + 2976)));
namespace\__storeI64($l33 + 8, (namespace\__loadI64($l16 + 2984)));
namespace\__storeI64($l33 + 16, (namespace\__loadI64($l16 + 2992)));
namespace\__storeI64($l32 + 16, (namespace\__loadI64($l16 + 2968)));
namespace\__storeI64($l32 + 8, (namespace\__loadI64($l16 + 2960)));
namespace\__storeI64($l32, (namespace\__loadI64($l16 + 2952)));
$l19 = 1;
$l6 = 0;
goto B1179;
B1218:
namespace\f346($l53, $l56, $l51);
continue 1;
B1217:
if ((((namespace\__loadI64($l16 + 2968)) < 1))) { goto B1466; }
namespace\f64(($l16 + 2952) & 0xFFFFFFFF);
B1466:
if ((((namespace\__loadI64($l16 + 2992)) < 1))) { goto B1472; }
namespace\f64(($l16 + 2976) & 0xFFFFFFFF);
B1472:
$t388 = namespace\__loadI32($l16 + 3000);
$t389 = namespace\__loadI64($l16 + 3016);
namespace\f346($t388, 0, $t389);
if ((((namespace\__loadI64($l16 + 3040)) < 1))) { goto B1481; }
namespace\f64(($l16 + 3024) & 0xFFFFFFFF);
B1481:
$l19 = 0;
$l6 = 1;
if ((($l57 < 1))) { goto B1179; }
namespace\f64(($l16 + 3048) & 0xFFFFFFFF);
goto B1179;
B1216:
if ((($l50 < 1))) { goto B1494; }
namespace\f64(($l16 + 2904) & 0xFFFFFFFF);
B1494:
if ((($l19 === 0))) { goto B1501; }
F1070::run(($l16 + 2592) & 0xFFFFFFFF, ($l16 + 2880) & 0xFFFFFFFF);
if (((namespace\__loadI328U($l16 + 2592)))) { goto B1500; }
namespace\__zero24($l16 + 2600);
namespace\__storeI64($l16 + 2592, 0);
namespace\__storeI64($l16 + 2752, (namespace\__loadI64($l16 + 2880)));
namespace\__storeI64($l16 + 2760, (namespace\__loadI64($l16 + 2888)));
$l50 = (namespace\__loadI64($l16 + 2896));
namespace\__storeI64($l16 + 2768, $l50);
if ((($l50 > 0))) { goto B1520; }
if ((($l50 !== -5764607523034234880))) { goto B1519; }
B1520:
namespace\f73(($l16 + 2752) & 0xFFFFFFFF);
B1519:
if ((((namespace\__loadI64($l16 + 2896)) < 1))) { goto B1499; }
namespace\f64(($l16 + 2880) & 0xFFFFFFFF);
goto B1499;
B1501:
if ((((namespace\__loadI64($l16 + 2896)) < 1))) { continue 1; }
namespace\f64(($l16 + 2880) & 0xFFFFFFFF);
continue 1;
B1500:
if ((((namespace\__loadI64($l16 + 2896)) < 1))) { goto B1540; }
namespace\f64(($l16 + 2880) & 0xFFFFFFFF);
B1540:
namespace\__storeI64($l16 + 2592, 0);
namespace\__storeI64($l16 + 2768, (namespace\__loadI64($l37 + 16)));
namespace\__storeI64($l16 + 2760, (namespace\__loadI64($l37 + 8)));
namespace\__storeI64($l16 + 2752, (namespace\__loadI64($l37)));
namespace\__storeI64($l16 + 2600, 0);
namespace\__storeI64($l16 + 2608, 0);
namespace\__storeI64($l16 + 2616, 0);
B1499:
if ((((namespace\__loadI64($l16 + 2968)) < 1))) { goto B1557; }
namespace\f64(($l16 + 2952) & 0xFFFFFFFF);
B1557:
namespace\__storeI64($l16 + 2968, (namespace\__loadI64($l16 + 2768)));
namespace\__storeI64($l16 + 2960, (namespace\__loadI64($l16 + 2760)));
namespace\__storeI64($l16 + 2952, (namespace\__loadI64($l16 + 2752)));
continue 1;
B1215:
if ((($l50 < 1))) { goto B1571; }
namespace\f64(($l16 + 2904) & 0xFFFFFFFF);
B1571:
F884::run(($l16 + 424) & 0xFFFFFFFF, ($l16 + 2880) & 0xFFFFFFFF);
$l50 = (namespace\__loadI64($l16 + 440));
$l49 = (namespace\__loadI64($l16 + 432));
$l6 = (namespace\__loadI32($l16 + 428));
$l19 = (namespace\__loadI32($l16 + 424));
if ((((namespace\__loadI64($l16 + 2896)) < 1))) { goto B1585; }
namespace\f64(($l16 + 2880) & 0xFFFFFFFF);
B1585:
namespace\__storeI64($l16 + 2720, $l50);
namespace\__storeI64($l16 + 2712, $l49);
namespace\__storeI32($l16 + 2708, $l6);
namespace\__storeI32($l16 + 2704, $l19);
namespace\f931(($l16 + 2856) & 0xFFFFFFFF, ($l16 + 2704) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l16 + 2720)) < 1))) { goto B1596; }
namespace\f64(($l16 + 2704) & 0xFFFFFFFF);
B1596:
$l6 = (namespace\__loadI32($l16 + 2856));
$l49 = (namespace\__loadI64($l16 + 2864));
if ((($l49 === 0))) { goto B1604; }
$l50 = (namespace\__loadI64($l6 + 16));
namespace\__storeI64($l16 + 2696, $l50);
namespace\__storeI64($l16 + 2688, (namespace\__loadI64($l6 + 8)));
namespace\__storeI64($l16 + 2680, (namespace\__loadI64($l6)));
if ((($l50 > 0))) { goto B1617; }
if ((($l50 !== -5764607523034234880))) { goto B1616; }
B1617:
namespace\f73(($l16 + 2680) & 0xFFFFFFFF);
B1616:
$t433 = namespace\__loadI64($l16 + 2872);
namespace\f346($l6, $l49, $t433);
if ((((namespace\__loadI64($l16 + 3040)) < 1))) { goto B1627; }
namespace\f64(($l16 + 3024) & 0xFFFFFFFF);
B1627:
namespace\__storeI64($l16 + 3040, (namespace\__loadI64($l16 + 2696)));
namespace\__storeI64($l16 + 3032, (namespace\__loadI64($l16 + 2688)));
namespace\__storeI64($l16 + 3024, (namespace\__loadI64($l16 + 2680)));
continue 1;
B1604:
$t439 = namespace\__loadI64($l16 + 2872);
namespace\f346($l6, 0, $t439);
continue 1;
}
B1179:
namespace\__storeI328($l16 + 904, $l19);
if ((((namespace\__loadI64($l16 + 2408)) >= 1))) { goto B621; }
goto B620;
B622:
namespace\f65(($l16 + 400) & 0xFFFFFFFF, ($l16 + 2544) & 0xFFFFFFFF);
$l51 = (namespace\__loadI64($l16 + 416));
namespace\__storeI64($l16 + 2816, $l51);
$l50 = (namespace\__loadI64($l16 + 408));
namespace\__storeI64($l16 + 2808, $l50);
namespace\__storeI64($l16 + 2800, (namespace\__loadI64($l16 + 400)));
if (((((namespace\f66(($l16 + 2800) & 0xFFFFFFFF, 1241032)) & 1) === 0))) { goto B1663; }
if ((namespace\__ltu64(2, ((($l51 < -6917529027641081856)) ? (((($l51 >> 56) & 255)) & 31) : $l50)))) { goto B1662; }
B1663:
$l6 = 1;
if ((($l51 < 1))) { goto B1661; }
namespace\f64(($l16 + 2800) & 0xFFFFFFFF);
goto B1661;
B1662:
F985::run(($l16 + 2624) & 0xFFFFFFFF, ($l16 + 2392) & 0xFFFFFFFF);
$l56 = 0;
namespace\__storeI64($l29, 0);
namespace\__storeI64($l29 + 8, 0);
$l64 = 0;
namespace\__storeI32($l29 + 16, 0);
namespace\__storeI64($l28, 0);
namespace\__storeI64($l28 + 8, 0);
namespace\__storeI32($l28 + 16, 0);
$l60 = 1097744;
namespace\__storeI32($l16 + 2592, 1097744);
namespace\__storeI32($l16 + 3048, 1097744);
$l62 = (namespace\__loadI64($l16 + 2640));
$l63 = (namespace\__loadI64($l16 + 2632));
$l50 = $l63;
$l69 = (namespace\__loadI32($l16 + 2624));
$l6 = $l69;
$l52 = 0;
$l57 = 0;
$l53 = 0;
$l59 = 0;
$l54 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l50 === 0))) { goto B1706; }
$l49 = (namespace\__loadI64((($l6 + 16) & 0xFFFFFFFF)));
$t454 = namespace\__loadI64((($l6 + 8) & 0xFFFFFFFF));
$l19 = (int)(($l49 < -6917529027641081856));
$l55 = ($l19) ? (((($l49 >> 56) & 255)) & 31) : $t454;
$l49 = (\is_int($v64 = $l55 + -6) ? $v64 : namespace\__add64($l55, -6));
if ((!((2 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN)))) { goto B1709; }
if ((($l55 !== 13))) { goto B1703; }
$t457 = namespace\__loadI32($l6);
if (((namespace\f21(($l19) ? $l6 : $t457, 1057710, 13)))) { goto B1703; }
namespace\f65(($l16 + 376) & 0xFFFFFFFF, ($l6 + 24) & 0xFFFFFFFF);
$l19 = (int)(($l57 < 1));
$l57 = (namespace\__loadI64($l16 + 392));
$l49 = (namespace\__loadI64($l16 + 384));
$l48 = (namespace\__loadI32($l16 + 380));
$l61 = (namespace\__loadI32($l16 + 376));
if (($l19)) { goto B1734; }
namespace\f64(($l16 + 3048) & 0xFFFFFFFF);
B1734:
namespace\__storeI64($l16 + 3064, $l57);
namespace\__storeI64($l16 + 3056, $l49);
namespace\__storeI32($l16 + 3052, $l48);
namespace\__storeI32($l16 + 3048, $l61);
$l64 = 1;
goto B1703;
B1709:
$t465 = ($l49 & 0xFFFFFFFF);
if ($t465 === 0) { goto B1747; } elseif ($t465 === 1) { goto B1703; } elseif ($t465 === 2) { goto B1746; } else { goto B1747; }
B1747:
$t466 = namespace\__loadI32($l6);
if (((namespace\f21(($l19) ? $l6 : $t466, 1050327, 6)))) { goto B1703; }
namespace\f65(($l16 + 304) & 0xFFFFFFFF, ($l6 + 24) & 0xFFFFFFFF);
namespace\__storeI64($l16 + 3016, (namespace\__loadI64($l16 + 320)));
namespace\__storeI64($l16 + 3008, (namespace\__loadI64($l16 + 312)));
namespace\__storeI64($l16 + 3000, (namespace\__loadI64($l16 + 304)));
F1655::run(($l16 + 280) & 0xFFFFFFFF, ($l16 + 3000) & 0xFFFFFFFF);
$l49 = (namespace\__loadI64($l16 + 296));
$l55 = (namespace\__loadI64($l16 + 288));
$l19 = (namespace\__loadI32($l16 + 284));
$l48 = (namespace\__loadI32($l16 + 280));
if ((((namespace\__loadI64($l16 + 3016)) < 1))) { goto B1771; }
namespace\f64(($l16 + 3000) & 0xFFFFFFFF);
B1771:
namespace\__storeI64($l16 + 2992, $l49);
namespace\__storeI64($l16 + 2984, $l55);
namespace\__storeI32($l16 + 2980, $l19);
namespace\__storeI32($l16 + 2976, $l48);
namespace\f65(($l16 + 256) & 0xFFFFFFFF, ($l16 + 2976) & 0xFFFFFFFF);
$l49 = (namespace\__loadI64($l16 + 272));
$l52 = (namespace\__loadI64($l16 + 264));
$l19 = (namespace\__loadI32($l16 + 260));
$l60 = (namespace\__loadI32($l16 + 256));
if ((((namespace\__loadI64($l16 + 2992)) < 1))) { goto B1790; }
namespace\f64(($l16 + 2976) & 0xFFFFFFFF);
B1790:
if ((($l56 < 1))) { goto B1796; }
namespace\f64(($l16 + 2592) & 0xFFFFFFFF);
B1796:
namespace\__storeI32($l16 + 2596, $l19);
namespace\__storeI32($l16 + 2592, $l60);
namespace\__storeI64($l16 + 2608, $l49);
namespace\__storeI64($l16 + 2600, $l52);
$l54 = ((int)((((($l49 < -6917529027641081856)) ? (((($l49 >> 56) & 255)) & 31) : $l52) !== 0))) | $l54;
$l56 = $l49;
goto B1703;
B1746:
$t485 = namespace\__loadI32($l6);
if ((((namespace\__loadI64((($l19) ? $l6 : $t485))) !== 8319390351708679785))) { goto B1703; }
namespace\f65(($l16 + 352) & 0xFFFFFFFF, ($l6 + 24) & 0xFFFFFFFF);
$l58 = (namespace\__loadI64($l16 + 368));
namespace\__storeI64($l16 + 2968, $l58);
namespace\__storeI64($l16 + 2960, (namespace\__loadI64($l16 + 360)));
namespace\__storeI64($l16 + 2952, (namespace\__loadI64($l16 + 352)));
F884::run(($l16 + 328) & 0xFFFFFFFF, ($l16 + 2952) & 0xFFFFFFFF);
$l49 = (namespace\__loadI64($l16 + 344));
$l55 = (namespace\__loadI64($l16 + 336));
$l19 = (namespace\__loadI32($l16 + 332));
$l48 = (namespace\__loadI32($l16 + 328));
if ((($l58 < 1))) { goto B1830; }
namespace\f64(($l16 + 2952) & 0xFFFFFFFF);
B1830:
namespace\__storeI32($l16 + 3028, $l19);
namespace\__storeI32($l16 + 3024, $l48);
namespace\__storeI64($l16 + 3040, $l49);
namespace\__storeI64($l16 + 3032, $l55);
$l19 = 0;
$l61 = (int)(($l49 < -6917529027641081856));
$l55 = namespace\__add64((($l61) ? (((($l49 >> 56) & 255)) & 31) : $l55), -4);
if ((((1 ^ \PHP_INT_MIN) < ($l55 ^ \PHP_INT_MIN)))) { goto B1704; }
$t497 = ($l55 & 0xFFFFFFFF);
if ($t497 === 0) { goto B1844; } elseif ($t497 === 1) { goto B1845; } else { goto B1844; }
B1845:
$l19 = (int)(((namespace\f21(($l61) ? (($l16 + 3024) & 0xFFFFFFFF) : $l48, 1058010, 5)) === 0));
goto B1704;
B1844:
if ((((namespace\__loadI32((($l61) ? (($l16 + 3024) & 0xFFFFFFFF) : $l48))) !== 1702195828))) { goto B1704; }
$l53 = 1;
if ((($l49 < 1))) { goto B1705; }
namespace\f64(($l16 + 3024) & 0xFFFFFFFF);
goto B1705;
B1706:
F252::run($l69, $l63, $l62);
if ((($l54 & $l53) & 1)) { goto B1863; }
if ((($l57 < 1))) { goto B1866; }
namespace\f64(($l16 + 3048) & 0xFFFFFFFF);
B1866:
if ((($l56 < 1))) { goto B1871; }
namespace\f64(($l16 + 2592) & 0xFFFFFFFF);
B1871:
$l6 = 1;
if ((($l51 < 1))) { goto B1661; }
namespace\f64(($l16 + 2800) & 0xFFFFFFFF);
goto B1661;
B1863:
$l6 = (int)(($l56 < -6917529027641081856));
if ((((($l6) ? (((($l56 >> 56) & 255)) & 31) : $l52) !== 1))) { goto B1884; }
if (((((((int)(((namespace\__loadI328U((($l6) ? (($l16 + 2592) & 0xFFFFFFFF) : $l60))) === 42))) | $l64) & 1) === 0))) { goto B1883; }
goto B1882;
B1884:
if (($l64 & 1)) { goto B1882; }
B1883:
if ((($l57 < 1))) { goto B1896; }
namespace\f64(($l16 + 3048) & 0xFFFFFFFF);
B1896:
if ((($l56 < 1))) { goto B1901; }
namespace\f64(($l16 + 2592) & 0xFFFFFFFF);
B1901:
$l6 = 1;
if ((($l51 < 1))) { goto B1661; }
namespace\f64(($l16 + 2800) & 0xFFFFFFFF);
goto B1661;
B1882:
namespace\__storeI64($l31, (namespace\__loadI64($l16 + 2592)));
namespace\__storeI64($l31 + 8, (namespace\__loadI64($l16 + 2600)));
namespace\__storeI64($l31 + 16, (namespace\__loadI64($l16 + 2608)));
namespace\__storeI64($l30, (namespace\__loadI64($l16 + 3048)));
namespace\__storeI64($l30 + 8, (namespace\__loadI64($l16 + 3056)));
namespace\__storeI64($l30 + 16, (namespace\__loadI64($l16 + 3064)));
namespace\__storeI64($l16 + 1192, (namespace\__loadI64($l16 + 2816)));
namespace\__storeI64($l16 + 1184, (namespace\__loadI64($l16 + 2808)));
namespace\__storeI64($l16 + 1176, (namespace\__loadI64($l16 + 2800)));
$l70 = $l64 & 1;
$l71 = $l59 & 1;
$l6 = 0;
goto B1661;
B1705:
$l59 = 1;
goto B1703;
B1704:
if ((($l49 < 1))) { goto B1938; }
namespace\f64(($l16 + 3024) & 0xFFFFFFFF);
B1938:
$l53 = $l19 | $l53;
$l59 = ($l19 ^ 1) & $l59;
B1703:
$l50 = (\is_int($v64 = $l50 + -1) ? $v64 : namespace\__add64($l50, -1));
$l6 = ($l6 + 56) & 0xFFFFFFFF;
continue 1;
}
B1661:
if ((((namespace\__loadI64($l16 + 2408)) >= 1))) { goto B619; }
goto B618;
B621:
namespace\f64(($l16 + 2392) & 0xFFFFFFFF);
B620:
if ((((namespace\__loadI64($l16 + 2560)) < 1))) { goto B1958; }
namespace\f64(($l16 + 2544) & 0xFFFFFFFF);
B1958:
if (($l6)) { continue 1; }
$t528 = namespace\f74($l11, 120, 1244111001);
namespace\__copy($__bloodpdfEngineM, $t528, $l40, 120);
continue 1;
B619:
namespace\f64(($l16 + 2392) & 0xFFFFFFFF);
B618:
if ((((namespace\__loadI64($l16 + 2560)) < 1))) { goto B1972; }
namespace\f64(($l16 + 2544) & 0xFFFFFFFF);
B1972:
if (($l6)) { continue 1; }
$l6 = (namespace\f74($l10, 80, 1244111001));
namespace\__copy($__bloodpdfEngineM, $l6, ($l16 + 1176) & 0xFFFFFFFF, 72);
namespace\__storeI328($l6 + 73, $l70);
namespace\__storeI328($l6 + 72, $l71);
continue 1;
B617:
namespace\f64(($l16 + 2392) & 0xFFFFFFFF);
B616:
if (($l6)) { continue 1; }
$l6 = (namespace\f74($l9, 112, 1244111001));
namespace\__copy($__bloodpdfEngineM, $l6, ($l16 + 1248) & 0xFFFFFFFF, 96);
namespace\__storeI328($l6 + 108, $l68);
namespace\__storeI3216($l6 + 106, $l67);
namespace\__storeI3216($l6 + 104, $l66);
namespace\__storeI64($l6 + 96, $l65);
continue 1;
B615:
namespace\__storeI64($l43, 0);
namespace\__storeI64($l43 + 8, 0);
namespace\__storeI32($l43 + 16, 0);
namespace\__storeI32($l16 + 2368, 1097744);
namespace\f192($l2, ($l16 + 2368) & 0xFFFFFFFF);
namespace\f187(($l16 + 2368) & 0xFFFFFFFF, 1089019, 1, 1244111001);
namespace\f192(($l16 + 2544) & 0xFFFFFFFF, ($l16 + 2368) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l16 + 2560)) < 1))) { goto B2007; }
namespace\f64(($l16 + 2544) & 0xFFFFFFFF);
B2007:
$l50 = (namespace\__loadI64($l16 + 2384));
$l49 = (namespace\__loadI64($l16 + 2376));
$l6 = (namespace\__loadI32($l16 + 2372));
$l19 = (namespace\__loadI32($l16 + 2368));
goto B613;
B614:
$l49 = 0;
$l6 = 0;
$l19 = 1097744;
if ((($l50 < 1))) { goto B2026; }
namespace\f64(($l16 + 2544) & 0xFFFFFFFF);
B2026:
$l50 = 0;
B613:
namespace\__storeI64($l16 + 2352, $l49);
namespace\__storeI32($l16 + 2348, $l6);
namespace\__storeI32($l16 + 2344, $l19);
namespace\__storeI64($l16 + 2360, $l50);
F2299::run(($l16 + 2312) & 0xFFFFFFFF, $l13, $l14, $l15, ($l16 + 2344) & 0xFFFFFFFF, $l2);
if ((($l50 < 1))) { goto B2038; }
namespace\f64(($l16 + 2344) & 0xFFFFFFFF);
B2038:
$l50 = (namespace\__loadI64($l42));
namespace\__storeI64($l42, 0);
$l49 = (namespace\__loadI64($l42 + 8));
namespace\__storeI64($l42 + 8, 0);
$l55 = (namespace\__loadI64($l42 + 16));
namespace\__storeI64($l42 + 16, 0);
namespace\__storeI64($l16 + 2288, $l50);
namespace\__storeI64($l16 + 2296, $l49);
namespace\__storeI64($l16 + 2304, $l55);
$t546 = namespace\__loadI32($l16 + 2312);
F2307::run(($l16 + 2392) & 0xFFFFFFFF, $t546, ($l16 + 2288) & 0xFFFFFFFF, $l3, $l4, $l5, $l22, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15);
if ((((namespace\__loadI64($l16 + 2304)) < 1))) { goto B2057; }
namespace\f64(($l16 + 2288) & 0xFFFFFFFF);
B2057:
if ((((namespace\__loadI64($l16 + 2408)) < 1))) { continue 1; }
namespace\f64(($l16 + 2392) & 0xFFFFFFFF);
continue 1;
B112:
if ((((namespace\__loadI64($l16 + 2560)) < 1))) { goto B111; }
namespace\f64(($l16 + 2544) & 0xFFFFFFFF);
B111:
$l17 = (\is_int($v64 = $l55 + 1) ? $v64 : namespace\__add64($l55, 1));
continue 1;
}
B65:
$__bloodpdfEngineG0 = ($l16 + 3072) & 0xFFFFFFFF;
}
}
