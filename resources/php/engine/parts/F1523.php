<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1523 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l25 = 0;
$l26 = 0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0;
$l33 = 0;
$l34 = 0.0;
$l35 = 0;
$l36 = 0.0;
$l9 = ($__bloodpdfEngineG0 - 800) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
$l10 = (namespace\__loadI64((($l4 + 56) & 0xFFFFFFFF)));
if ((($l10 === 0))) { goto B47; }
if (((namespace\__loadI328U($l1 + 274)) & 1)) { goto B47; }
$l11 = (namespace\__loadI32($l1 + 268));
if ((($l11 === 0))) { goto B55; }
if (((namespace\__loadI328U($l1 + 275)) & 1)) { goto B47; }
B55:
$l12 = 0;
namespace\__zero24($l9 + 664);
namespace\__storeI64($l9 + 656, 0);
if ((($l11 === 0))) { goto B70; }
$l13 = ($l0 + 128) & 0xFFFFFFFF;
$l14 = (namespace\__loadI32($l4 + 48));
$l15 = ($l14 + 48) & 0xFFFFFFFF;
$l8 = (namespace\__loadI32($l4 + 280));
$l6 = (namespace\__loadI32($l0 + 128));
$l16 = (namespace\__loadI64($l0 + 136));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l17 = $l12;
if ((($l17 === $l16))) { goto B84; }
$l12 = (\is_int($v64 = $l17 + 1) ? $v64 : namespace\__add64($l17, 1));
$l18 = ($l17 & 0xFFFFFFFF);
$l19 = ($l6 + ((($l18 * 40) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI32($l19 + 32)) !== $l8))) { continue 1; }
$l20 = 0;
$l7 = $l10;
$l11 = $l15;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B99; }
$t17 = namespace\__loadI32($l19);
$l21 = (namespace\__loadI64($l19 + 8));
$t19 = namespace\__loadI32($l11);
$t20 = F2599::run((($l21 === 0)) ? 1299584 : $t17, $l21, $t19);
$l20 = namespace\__add64($l20, (((int)((($t20 & 255) === 0)))));
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l11 = ($l11 + 80) & 0xFFFFFFFF;
continue 1;
}
B99:
$l7 = (namespace\__loadI64($l19 + 8));
$l20 = (\is_int($v64 = $l7 + $l20) ? $v64 : namespace\__add64($l7, $l20));
if (((($l20 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B46; }
if ((!(($l20 ^ \PHP_INT_MIN) < (255 ^ \PHP_INT_MIN)))) { continue 1; }
goto B83;
}
B84:
$l19 = (F96::run($l0));
$l7 = (namespace\__loadI64($l1 + 200));
namespace\__storeI32((namespace\f69(($l1 + 192) & 0xFFFFFFFF, 4, 613034541)), $l19);
$l17 = (namespace\__loadI64($l0 + 136));
$l11 = (namespace\f69($l13, 40, 613034541));
namespace\__zero24($l11);
namespace\__storeI32($l11 + 36, $l19);
namespace\__storeI32($l11 + 32, $l8);
namespace\__storeI64($l11 + 24, $l7);
$l18 = ($l17 & 0xFFFFFFFF);
B83:
namespace\f93(($l9 + 752) & 0xFFFFFFFF, $l10);
$l19 = (($l18 * 40) & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B145; }
$t30 = namespace\__loadI64($l0 + 136);
if ((!(($l17 ^ \PHP_INT_MIN) < ($t30 ^ \PHP_INT_MIN)))) { goto B45; }
$l11 = ((namespace\__loadI32($l13)) + $l19) & 0xFFFFFFFF;
$t33 = namespace\__loadI32($l11);
$l7 = (namespace\__loadI64($l11 + 8));
$l8 = (namespace\__loadI32((($l14 + 48) & 0xFFFFFFFF)));
$l20 = (F2599::run((($l7 === 0)) ? 1299584 : $t33, $l7, $l8));
if (((($l20 & 255) === 1))) { goto B154; }
$l6 = (F2600::run($l0, $l14));
$l20 = (namespace\__loadI64($l0 + 136));
if ((!(($l17 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B44; }
$l11 = ((($l7 & 0xFFFFFFFF)) + 1) & 0xFFFFFFFF;
$l15 = (namespace\__loadI32((($l14 + 64) & 0xFFFFFFFF)));
$l22 = (namespace\__loadI32((($l14 + 60) & 0xFFFFFFFF)));
$l23 = (namespace\__loadI32((($l14 + 56) & 0xFFFFFFFF)));
$l24 = (namespace\__loadI32((($l14 + 52) & 0xFFFFFFFF)));
$l25 = (namespace\__loadI32((($l14 + 72) & 0xFFFFFFFF)));
$l26 = (namespace\__loadI32((($l14 + 68) & 0xFFFFFFFF)));
$l7 = (namespace\__loadI64((($l14 + 40) & 0xFFFFFFFF)));
namespace\__storeI64($l9 + 704, $l7);
namespace\__storeI64($l9 + 696, (namespace\__loadI64((($l14 + 32) & 0xFFFFFFFF))));
namespace\__storeI64($l9 + 688, (namespace\__loadI64((($l14 + 24) & 0xFFFFFFFF))));
if ((($l7 > 0))) { goto B193; }
if ((($l7 !== -5764607523034234880))) { goto B192; }
B193:
namespace\f115(($l9 + 688) & 0xFFFFFFFF);
B192:
namespace\__storeI32($l9 + 720, $l24);
namespace\__storeI328($l9 + 744, $l11);
namespace\__storeI32($l9 + 712, $l8);
namespace\__storeI32($l9 + 740, $l25);
namespace\__storeI32($l9 + 736, $l26);
namespace\__storeI32($l9 + 716, $l6);
namespace\__storeI32($l9 + 724, $l23);
namespace\__storeI32($l9 + 728, $l22);
namespace\__storeI32($l9 + 732, $l15);
$l8 = (namespace\__loadI32($l0 + 128));
if ((((namespace\__loadI64($l0 + 144)) !== 0))) { goto B212; }
namespace\__store24($l9 + 776, 0, $l20, $l8);
F2601::run(($l9 + 776) & 0xFFFFFFFF, $l20, $l20);
$l8 = (namespace\__loadI32($l9 + 776));
$l7 = (namespace\__loadI64($l9 + 784));
namespace\__store24($l0 + 128, (namespace\__loadI64($l9 + 792)), $l7, $l8);
B212:
$t58 = F247::run(($l8 + $l19) & 0xFFFFFFFF, 64, 2263002861);
namespace\__copy($__bloodpdfEngineM, $t58, ($l9 + 688) & 0xFFFFFFFF, 64);
goto B153;
B154:
$l11 = (((($l20 >> 8) & 72057594037927935)) & 0xFFFFFFFF);
B153:
namespace\__storeI328((namespace\f69(($l9 + 752) & 0xFFFFFFFF, 1, 613034541)), $l11);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l14 = ($l14 + 80) & 0xFFFFFFFF;
continue 1;
}
B145:
$t60 = namespace\__loadI64($l0 + 136);
if ((!(($l17 ^ \PHP_INT_MIN) < ($t60 ^ \PHP_INT_MIN)))) { goto B43; }
$l7 = (namespace\__loadI64((((namespace\__loadI32($l13)) + ((($l18 * 40) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24));
$l21 = (namespace\__loadI64($l9 + 760));
$l13 = (namespace\__loadI32($l9 + 752));
$l22 = (int)(((namespace\__loadI64($l9 + 768)) === 0));
goto B69;
B70:
$l11 = (namespace\__loadI32($l4 + 48));
F251::run(($l9 + 8) & 0xFFFFFFFF, 64, $l10, 3271776333);
namespace\__storeI64($l9 + 784, 0);
namespace\__storeI32($l9 + 780, 0);
namespace\__storeI64($l9 + 792, (namespace\__loadI64($l9 + 16)));
namespace\__storeI6432($l9 + 776, (namespace\__loadI64($l9 + 8)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B267; }
$l19 = (F2600::run($l0, $l11));
$l7 = (namespace\__loadI64((($l11 + 40) & 0xFFFFFFFF)));
namespace\__storeI64($l9 + 704, $l7);
namespace\__storeI64($l9 + 688, (namespace\__loadI64((($l11 + 24) & 0xFFFFFFFF))));
namespace\__storeI64($l9 + 696, (namespace\__loadI64((($l11 + 32) & 0xFFFFFFFF))));
$l14 = (namespace\__loadI32((($l11 + 64) & 0xFFFFFFFF)));
$l8 = (namespace\__loadI32((($l11 + 60) & 0xFFFFFFFF)));
$l13 = (namespace\__loadI32((($l11 + 56) & 0xFFFFFFFF)));
$l6 = (namespace\__loadI32((($l11 + 52) & 0xFFFFFFFF)));
$l15 = (namespace\__loadI32((($l11 + 72) & 0xFFFFFFFF)));
$l22 = (namespace\__loadI32((($l11 + 68) & 0xFFFFFFFF)));
$l23 = (namespace\__loadI328U((($l11 + 76) & 0xFFFFFFFF)));
$l24 = (namespace\__loadI32((($l11 + 48) & 0xFFFFFFFF)));
if ((($l7 > 0))) { goto B298; }
if ((($l7 !== -5764607523034234880))) { goto B297; }
B298:
namespace\f115(($l9 + 688) & 0xFFFFFFFF);
B297:
namespace\__storeI32($l9 + 720, $l6);
namespace\__storeI328($l9 + 744, $l23);
namespace\__storeI32($l9 + 712, $l24);
namespace\__storeI32($l9 + 740, $l15);
namespace\__storeI32($l9 + 736, $l22);
namespace\__storeI32($l9 + 716, $l19);
namespace\__storeI32($l9 + 724, $l13);
namespace\__storeI32($l9 + 728, $l8);
namespace\__storeI32($l9 + 732, $l14);
$t85 = F247::run(($l9 + 776) & 0xFFFFFFFF, 64, 3271776333);
namespace\__copy($__bloodpdfEngineM, $t85, ($l9 + 688) & 0xFFFFFFFF, 64);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l11 = ($l11 + 80) & 0xFFFFFFFF;
continue 1;
}
B267:
$l22 = 1;
$l11 = (namespace\__loadI32($l9 + 776));
$l7 = (namespace\__loadI64($l9 + 784));
F2602::run(($l9 + 752) & 0xFFFFFFFF, $l0, (($l7 === 0)) ? 1299584 : $l11, $l7, 1);
$t88 = namespace\__loadI64($l9 + 792);
F2603::run($l11, $l7, $t88);
$l11 = (F938::run($l0, ($l9 + 752) & 0xFFFFFFFF));
$l7 = (namespace\__loadI64($l1 + 200));
namespace\__storeI32((namespace\f69(($l1 + 192) & 0xFFFFFFFF, 4, 2195142141)), $l11);
$l13 = 0;
$l21 = 0;
B69:
F407::run($l3, $l2);
namespace\f94($l2, 1094942, 2);
$t92 = namespace\__loadI328U((($l4 + 296) & 0xFFFFFFFF));
F1509::run($l0, $l1, $l2, $t92);
$l11 = ($l4 + 293) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l4 + 299)))) { goto B42; }
$l6 = 0;
if ((((namespace\__loadI328U($l4 + 298)) !== 1))) { goto B36; }
$l20 = (namespace\__loadI64((($l4 + 136) & 0xFFFFFFFF)));
$t98 = namespace\__loadI64((($l4 + 128) & 0xFFFFFFFF));
if (((((($l20 < -6917529027641081856)) ? (((($l20 >> 56) & 255)) & 31) : $t98) === 0))) { goto B36; }
F2604::run($l2, ($l4 + 120) & 0xFFFFFFFF);
goto B37;
B47:
$l23 = ($l4 + 293) & 0xFFFFFFFF;
$l13 = 0;
$l19 = (namespace\__loadI328U((($l4 + 296) & 0xFFFFFFFF)));
$l14 = (int)(($l19 !== 0));
if (($addr = $l4 + 288) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B364; }
$l15 = 0;
$l22 = $l19;
if (($addr = $l4 + 303) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$t103 = \ord($__bloodpdfEngineM[$addr]);
if (((($l14 & $t103) !== 1))) { goto B41; }
$l13 = (namespace\__loadI32($l23));
$l22 = $l13 >> (24 & 31);
$l15 = 1;
goto B41;
B364:
$l20 = (namespace\__loadI6432U($l4 + 288));
$l11 = (($l20 & 0xFFFFFFFF)) & 255;
$l15 = (int)(($l11 === 1));
$t107 = namespace\__loadI648U((($l4 + 292) & 0xFFFFFFFF));
$l13 = ((namespace\__shru64(($l20 | ($t107 << (32 & 63))), 8)) & 0xFFFFFFFF);
if (($l11)) { goto B387; }
$l22 = $l19;
goto B41;
B387:
$l24 = (namespace\__loadI328U($l4 + 301));
$l27 = (namespace\__loadF64($l4 + 264));
if ((($l11 !== 1))) { goto B397; }
$l22 = $l19;
goto B40;
B397:
$l11 = 0;
$l22 = $l19;
goto B38;
B46:
namespace\f45(306517270, 47);
namespace\__trap();
B45:
namespace\f48(306517270, 110);
namespace\__trap();
B44:
namespace\f48(306517270, 140);
namespace\__trap();
B43:
namespace\f48(306517270, 166);
namespace\__trap();
B42:
namespace\f94($l2, 1095873, 39);
goto B37;
B41:
$l24 = 1;
if (($addr = $l4 + 303) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l11 = (\ord($__bloodpdfEngineM[$addr]));
if (((($l14 & $l11) !== 1))) { goto B423; }
$l27 = (namespace\__loadF64($l4 + 232)) * (0.03125);
if (($l15)) { goto B40; }
goto B39;
B423:
if (($l11 & 1)) { goto B435; }
if (($addr = $l4 + 301) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l24 = (\ord($__bloodpdfEngineM[$addr]));
$l27 = 0.0;
if ((($l15 === 0))) { goto B39; }
goto B40;
B435:
$l27 = 0.0;
$l24 = 1;
if ((($l15 === 0))) { goto B39; }
B40:
$l11 = ((int)(($l13 > 16777215))) & ((int)(($l27 > (0.0))));
goto B38;
B39:
$l11 = 0;
B38:
if (($addr = $l4 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l28 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
$l20 = (namespace\__loadI64((($l4 + 136) & 0xFFFFFFFF)));
$t122 = namespace\__loadI64((($l4 + 128) & 0xFFFFFFFF));
$l20 = (($l20 < -6917529027641081856)) ? (((($l20 >> 56) & 255)) & 31) : $t122;
if ((($l20 !== 0))) { goto B459; }
if ((((namespace\__loadI64((($l4 + 152) & 0xFFFFFFFF))) === 0))) { goto B35; }
B459:
if (($addr = $l4 + 302) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$t126 = \ord($__bloodpdfEngineM[$addr]);
if (((($l11 & ($l14 & $t126)) !== 1))) { goto B470; }
namespace\__copy($__bloodpdfEngineM, ($l9 + 344) & 0xFFFFFFFF, $l4, 312);
F1499::run(($l9 + 344) & 0xFFFFFFFF);
namespace\__storeI328($l9 + 646, 0);
namespace\__storeI32($l9 + 637, 0);
F1523::run($l0, $l1, $l2, $l3, ($l9 + 344) & 0xFFFFFFFF, $l5, $l6, $l7, $l8);
F120::run(($l9 + 344) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l9 + 32) & 0xFFFFFFFF, $l4, 312);
F1499::run(($l9 + 32) & 0xFFFFFFFF);
namespace\__storeI32($l9 + 321, 0);
namespace\__storeI328($l9 + 320, 0);
namespace\__storeI328($l9 + 334, 0);
namespace\__storeI64($l9 + 296, 0);
F1523::run($l0, $l1, $l2, $l3, ($l9 + 32) & 0xFFFFFFFF, $l5, $l6, $l7, $l8);
F120::run(($l9 + 32) & 0xFFFFFFFF);
goto B35;
B470:
$l29 = 1.0;
$l30 = 1.0;
if ((($l19 === 0))) { goto B493; }
$l30 = namespace\__fdiv(((float)$l22), (255.0));
B493:
if ((($l11 === 0))) { goto B498; }
$l29 = namespace\__fdiv(((float)($l13 >> (24 & 31))), (255.0));
B498:
$l14 = $l11 ^ 1;
$l26 = (int)(($l19 === 0));
if ((($l19 === 0))) { goto B506; }
$l25 = 1;
if ((($l22 !== 255))) { goto B505; }
B506:
$l25 = $l11 & ((int)(($l29 < (0.999))));
B505:
$l26 = $l26 & $l14;
$l31 = \abs($l28);
$l14 = 1;
if (($addr = $l4 + 299) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l32 = (\ord($__bloodpdfEngineM[$addr]));
if (($l32)) { goto B518; }
if (($addr = $l4 + 298) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$t134 = \ord($__bloodpdfEngineM[$addr]);
$l14 = ((int)(($l20 !== 0))) & $t134;
B518:
$l22 = $l26 | $l25;
$l18 = (int)(($l31 > (0.0001)));
$l33 = ($l11 | $l22) | $l18;
$l22 = ($l11 | ($l22 | $l14)) | $l18;
if ((($l22 !== 1))) { goto B532; }
F407::run($l3, $l2);
if ((($l33 === 0))) { goto B537; }
namespace\f94($l2, 1094942, 2);
B537:
if ((($l25 === 0))) { goto B542; }
$t138 = F932::run($l0, $l1, $l30, $l29);
F1501::run($l2, $t138);
B542:
if ((($l14 === 0))) { goto B548; }
if ((($l32 === 0))) { goto B551; }
namespace\f94($l2, 1095873, 39);
goto B548;
B551:
F2604::run($l2, ($l4 + 120) & 0xFFFFFFFF);
B548:
if ((($l19 === 0))) { goto B559; }
F1517::run($l2, $l23);
B559:
if ((($l11 === 0))) { goto B564; }
if ((($l15 === 0))) { goto B567; }
namespace\__storeI32($l9 + 28, $l13);
F1520::run($l2, ($l9 + 28) & 0xFFFFFFFF);
B567:
F741::run($l2, $l27);
namespace\f94($l2, 1094863, 3);
$t144 = namespace\__loadI32((($l24 << (2 & 31)) & 0xFFFFFFFF) + 1245376);
namespace\f94($l2, $t144, 4);
B564:
$l13 = (namespace\__loadI32($l4 + 280));
$l29 = (namespace\__loadF64($l4 + 232));
F2605::run($l2, 1245080, $l13, $l29);
if ((($l26 === 0))) { goto B583; }
namespace\f94($l2, 1094915, 5);
goto B531;
B583:
if ((($l11 === 0))) { goto B531; }
namespace\f94($l2, ($l19) ? 1094921 : 1094927, 5);
goto B531;
B532:
F1545::run($l3, $l2, $l23);
if (($addr = $l4 + 280) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l13 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l4 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l29 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
F2281::run($l3, $l2, $l13, $l29);
B531:
if (($addr = $l1 + 272) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$t151 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l1 + 273) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$t152 = \ord($__bloodpdfEngineM[$addr]);
$l15 = $t151 & ($t152 ^ 1);
if (((($l15 & 1) === 0))) { goto B603; }
$t154 = namespace\__loadI32($l4 + 284);
F1488::run($l1, $l2, $t154);
B603:
if (($addr = $l4 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l27 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if ((($l27 == (0.0)))) { goto B614; }
F1530::run($l2, $l27);
namespace\f94($l2, 1095747, 4);
B614:
if ((($l8 === 0))) { goto B626; }
if ((($l13 < 14))) { goto B624; }
if ((($l13 < $l8))) { goto B625; }
goto B624;
B626:
if (((((F1492::run($l6, $l7, $l13)) & 1) === 0))) { goto B624; }
B625:
$l19 = 1;
if ((((namespace\__loadI64((($l4 + 152) & 0xFFFFFFFF))) !== 0))) { goto B623; }
B624:
$l19 = 0;
if (($addr = $l4 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l30 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if ((($l30 == (0.0)))) { goto B623; }
F741::run($l2, $l30);
namespace\f94($l2, 1094858, 4);
B623:
if ((($l22 === 0))) { goto B654; }
if (((((int)(($l31 > (0.0001)))) === 0))) { goto B658; }
namespace\f94($l2, 1094790, 4);
F741::run($l2, $l28);
namespace\f94($l2, 1094569, 3);
goto B657;
B658:
namespace\f94($l2, 1094564, 8);
B657:
$l28 = (namespace\__loadF64($l4 + 224));
$l31 = (namespace\__loadF64($l4 + 216));
F741::run($l2, $l31);
namespace\f95($l2, 32);
F741::run($l2, $l5 - $l28);
namespace\f94($l2, 1095003, 4);
goto B653;
B654:
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l31 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l4 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l28 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
F2282::run($l3, $l2, $l31, $l5 - $l28);
B653:
F1543::run($l2, $l4, $l19, 0);
if ((($l27 == (0.0)))) { goto B687; }
namespace\f94($l2, 1095746, 5);
B687:
if (($l19)) { goto B694; }
if (($addr = $l4 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('e', $__bloodpdfEngineM, $addr)[1]) == (0.0)))) { goto B692; }
$l19 = 1094857;
goto B693;
B694:
if ((((namespace\__loadI328U($l4 + 300)) !== 1))) { goto B692; }
$l7 = (namespace\__loadI64((($l4 + 200) & 0xFFFFFFFF)));
if ((($l7 === 0))) { goto B692; }
$l19 = 0;
if ((((namespace\__loadI64((($l4 + 8) & 0xFFFFFFFF))) === 0))) { goto B712; }
if ((((namespace\__loadI328U((namespace\__loadI32($l4)))) !== 1))) { goto B712; }
namespace\f94($l2, 1094915, 5);
$l19 = 1;
B712:
$l27 = $l5 - $l28;
if ((($l22 === 0))) { goto B725; }
F1544::run($l2, $l4, $l27);
goto B724;
B725:
$t186 = namespace\__loadI32($l4 + 192);
F1552::run($l3, $l2, $t186, $l7, $l31, $l27);
B724:
if ((($l19 === 0))) { goto B692; }
$l19 = 1094936;
B693:
namespace\f94($l2, $l19, 5);
B692:
if (((($l15 & 1) === 0))) { goto B740; }
namespace\f94($l2, 1095853, 4);
B740:
if ((($l22 === 0))) { goto B745; }
if ((($l11 === 0))) { goto B748; }
namespace\f94($l2, 1094936, 5);
B748:
namespace\f94($l2, 1095756, 3);
if ((($l14 === 0))) { goto B754; }
namespace\f94($l2, 1095853, 4);
B754:
if ((($l33 === 0))) { goto B759; }
namespace\f94($l2, 1095802, 2);
goto B745;
B759:
namespace\__storeI3216($l3 + 52, 257);
namespace\__storeI32($l3 + 48, $l13);
namespace\__storeF64($l3 + 24, $l29);
namespace\__storeI328($l3 + 56, (namespace\__loadI328U($l4 + 293)));
namespace\__storeI3216($l3 + 57, (namespace\__loadI3216U($l4 + 294)));
B745:
$l7 = (namespace\__loadI64((($l4 + 32) & 0xFFFFFFFF)));
if ((($l7 === 0))) { goto B35; }
$t197 = namespace\__loadI328U($l1 + 272);
$t198 = namespace\__loadI328U($l1 + 273);
$l19 = $t197 & ($t198 ^ 1);
if (((($l19 & 1) === 0))) { goto B777; }
namespace\f94($l3, 1095858, 14);
B777:
$l11 = (namespace\__loadI32($l4 + 24));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B787; }
F1522::run($l0, $l1, $l3, $l11, $l5);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l11 = ($l11 + 616) & 0xFFFFFFFF;
continue 1;
}
B787:
if (((($l19 & 1) === 0))) { goto B798; }
namespace\f94($l3, 1095853, 4);
B798:
if (((namespace\__loadI328U($l3 + 54)))) { goto B35; }
$t205 = namespace\__loadI32($l3);
$l7 = (namespace\__loadI64($l3 + 8));
$l11 = (int)(($l7 === 0));
namespace\f205($l2, ($l11) ? 1299584 : $t205, $l7);
if (($l11)) { goto B35; }
namespace\__storeI64($l3 + 8, 0);
goto B35;
B37:
$l6 = 1;
B36:
F1517::run($l2, $l11);
F1520::run($l2, $l11);
$l31 = (namespace\__loadF64($l4 + 232));
F2605::run($l2, 1245200, $l7, $l31);
$t209 = namespace\__loadI328U($l1 + 272);
$t210 = namespace\__loadI328U($l1 + 273);
$l23 = $t209 & ($t210 ^ 1);
if (((($l23 & 1) === 0))) { goto B823; }
$t212 = namespace\__loadI32($l4 + 284);
F1488::run($l1, $l2, $t212);
B823:
$l34 = (namespace\__loadF64($l4 + 240));
if ((($l34 == (0.0)))) { goto B832; }
F1530::run($l2, $l34);
namespace\f94($l2, 1095747, 4);
B832:
namespace\f94($l2, 1094564, 8);
$l29 = (namespace\__loadF64($l4 + 216));
$t216 = namespace\__loadF64($l4 + 224);
$l30 = $l5 - $t216;
F411::run($l2, $l29, $l30, 1245152);
$l7 = (namespace\__loadI64($l4 + 80));
F1672::run(($l9 + 656) & 0xFFFFFFFF, $l4, $l7);
$l35 = (namespace\__loadI64($l9 + 680));
$l16 = (namespace\__loadI64($l9 + 672));
$l8 = (namespace\__loadI32($l9 + 664));
$l0 = (namespace\__loadI328U($l9 + 656));
$l11 = (namespace\__loadI32($l4 + 168));
$l17 = (namespace\__loadI64($l4 + 176));
$l19 = (F1688::run((($l17 === 0)) ? 1299584 : $l11, $l17));
$l15 = (namespace\__loadI328U($l4 + 300));
if (($l15)) { goto B864; }
$l12 = (namespace\__loadI64((($l4 + 200) & 0xFFFFFFFF)));
if ((($l12 === 0))) { goto B864; }
$l36 = 0.0;
$l3 = $l0 & 1;
if ((($l3 === 0))) { goto B874; }
$l36 = namespace\__fdiv(((namespace\__loadF64($l4 + 248)) * (1000.0)), $l31);
B874:
$l1 = (($l21 === 0)) ? 1299584 : $l13;
$l0 = 0;
$l20 = 0;
$l14 = 0;
$l19 = 0;
$l27 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === $l20))) { goto B893; }
$l5 = 0.0;
if ((!(($l20 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B897; }
$t234 = namespace\__loadF32((((namespace\__loadI32($l4 + 192)) + $l14) & 0xFFFFFFFF));
$l5 = namespace\__fdiv(($l31 * $t234), (1000.0));
B897:
if (((((int)(((\abs(($l5 - $l27))) > (0.001)))) === 0))) { goto B892; }
if (((($l0 & 1) === 0))) { goto B906; }
namespace\f94($l2, 1095819, 5);
B906:
F741::run($l2, $l5);
namespace\f94($l2, 1094873, 4);
$l27 = $l5;
goto B891;
B893:
if ((($l35 === 0))) { goto B916; }
namespace\f80($l8);
B916:
if (((($l0 & 1) === 0))) { goto B921; }
namespace\f94($l2, 1095819, 5);
B921:
if (((((int)(((\abs($l27)) > (0.001)))) === 0))) { goto B863; }
namespace\f94($l2, 1094872, 5);
goto B863;
B892:
if (($l0 & 1)) { goto B890; }
B891:
namespace\f94($l2, 1069169, 2);
goto B889;
B890:
namespace\f95($l2, 60);
B889:
$t243 = F2606::run((namespace\__loadI328U((((namespace\__loadI32($l4 + 72)) + $l19) & 0xFFFFFFFF))), $l1, $l21);
F1800::run($l2, $t243);
namespace\f95($l2, 62);
$l10 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B944; }
$l28 = 0.0;
$l5 = 0.0;
if ((!(($l20 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B950; }
$l5 = (namespace\__loadF64($l11));
B950:
if ((($l3 === 0))) { goto B956; }
if ((!(($l20 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B34; }
$l28 = ((namespace\__loadI328U((($l8 + $l19) & 0xFFFFFFFF)))) ? $l36 : (0.0);
B956:
$l5 = $l5 + $l28;
if (((((int)(((\abs($l5)) > (0.001)))) === 0))) { goto B944; }
namespace\f95($l2, 32);
F741::run($l2, -$l5);
namespace\f95($l2, 32);
B944:
$l14 = ($l14 + 4) & 0xFFFFFFFF;
$l11 = ($l11 + 8) & 0xFFFFFFFF;
$l0 = 1;
$l19 = ($l19 + 1) & 0xFFFFFFFF;
$l20 = $l10;
continue 1;
}
B864:
if (($l19 & 1)) { goto B982; }
if (($l0 & 1)) { goto B981; }
if ((($l35 === 0))) { goto B987; }
namespace\f80($l8);
B987:
namespace\f95($l2, 60);
$l19 = (($l21 === 0)) ? 1299584 : $l13;
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B979; }
$t257 = F2606::run((namespace\__loadI328U((((namespace\__loadI32($l4 + 72)) + $l11) & 0xFFFFFFFF))), $l19, $l21);
F1800::run($l2, $t257);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l11 = ($l11 + 1) & 0xFFFFFFFF;
continue 1;
}
B982:
$l28 = 0.0;
if (((($l0 & 1) === 0))) { goto B980; }
B981:
$l28 = namespace\__fdiv(((namespace\__loadF64($l4 + 248)) * (1000.0)), $l31);
B980:
namespace\f94($l2, 1069169, 2);
$l14 = (($l21 === 0)) ? 1299584 : $l13;
$l20 = 0;
$l19 = 0;
$l0 = $l0 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 !== $l20))) { goto B1022; }
if ((($l35 === 0))) { goto B1025; }
namespace\f80($l8);
B1025:
namespace\f94($l2, 1095811, 6);
goto B863;
B1022:
$t264 = F2606::run((namespace\__loadI328U((((namespace\__loadI32($l4 + 72)) + $l19) & 0xFFFFFFFF))), $l14, $l21);
F1800::run($l2, $t264);
$l10 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B1037; }
$l27 = 0.0;
$l5 = 0.0;
if ((!(($l20 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B1043; }
$l5 = (namespace\__loadF64($l11));
B1043:
if ((($l0 === 0))) { goto B1049; }
if ((!(($l20 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B33; }
$l27 = ((namespace\__loadI328U((($l8 + $l19) & 0xFFFFFFFF)))) ? $l28 : (0.0);
B1049:
$l5 = $l5 + $l27;
if (((((int)(((\abs($l5)) > (0.001)))) === 0))) { goto B1037; }
namespace\f94($l2, 1094455, 2);
F741::run($l2, -$l5);
namespace\f94($l2, 1069300, 2);
B1037:
$l11 = ($l11 + 8) & 0xFFFFFFFF;
$l19 = ($l19 + 1) & 0xFFFFFFFF;
$l20 = $l10;
continue 1;
}
B979:
namespace\f94($l2, 1095060, 5);
B863:
if ((($l34 == (0.0)))) { goto B1072; }
namespace\f94($l2, 1095746, 5);
B1072:
if ((($l15 === 0))) { goto B1077; }
$l16 = (namespace\__loadI64((($l4 + 200) & 0xFFFFFFFF)));
if ((($l16 === 0))) { goto B1077; }
$l7 = (namespace\__loadI64((($l4 + 104) & 0xFFFFFFFF)));
if ((($l7 === 0))) { goto B1077; }
$l0 = (($l21 === 0)) ? 1299584 : $l13;
$l35 = (\is_int($v64 = $l7 * 3) ? $v64 : namespace\__mul64($l7, 3));
$l19 = 0;
$l11 = 4;
$l17 = (F1551::run($l29));
$l12 = (F1551::run($l30));
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!namespace\__ltu64(((\is_int($v64 = $l7 + 2) ? $v64 : namespace\__add64($l7, 2))), $l16))) { goto B1077; }
if ((($l35 === $l7))) { goto B1077; }
$l14 = ((namespace\__loadI32($l4 + 192)) + $l11) & 0xFFFFFFFF;
$t283 = namespace\__loadF32((($l14 + 4294967292) & 0xFFFFFFFF));
$l20 = (F1551::run($l29 + $t283));
$t285 = namespace\__loadF32($l14);
$l10 = (F1551::run($l30 + $t285));
$t287 = (int)(($l17 > 0));
$l17 = (\is_int($v64 = $l20 - $l17) ? $v64 : namespace\__sub64($l20, $l17));
if ((($t287 !== ((int)(($l17 < $l20)))))) { goto B32; }
F2107::run($l2, $l17);
namespace\f95($l2, 32);
$l17 = (\is_int($v64 = $l10 - $l12) ? $v64 : namespace\__sub64($l10, $l12));
if (((((int)(($l12 > 0))) !== ((int)(($l17 < $l10)))))) { goto B31; }
F2107::run($l2, $l17);
namespace\f94($l2, 1069159, 4);
$t292 = F2606::run((namespace\__loadI328U((((namespace\__loadI32($l4 + 96)) + $l19) & 0xFFFFFFFF))), $l0, $l21);
F1800::run($l2, $t292);
namespace\f94($l2, 1095055, 4);
$l11 = ($l11 + 12) & 0xFFFFFFFF;
$l19 = ($l19 + 1) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l7 + 3) ? $v64 : namespace\__add64($l7, 3));
$l12 = $l10;
$l17 = $l20;
continue 1;
}
B1077:
if (($l22)) { goto B1135; }
namespace\f80($l13);
B1135:
if (((($l23 & 1) === 0))) { goto B1140; }
namespace\f94($l2, 1095853, 4);
B1140:
namespace\f94($l2, 1095756, 3);
if ((($l6 === 0))) { goto B1146; }
namespace\f94($l2, 1095853, 4);
B1146:
namespace\f94($l2, 1095802, 2);
B35:
$__bloodpdfEngineG0 = ($l9 + 800) & 0xFFFFFFFF;
return;
B34:
namespace\f48(1097571070, 271);
namespace\__trap();
B33:
namespace\f48(1097571070, 371);
namespace\__trap();
B32:
namespace\f45(1097571070, 499);
namespace\__trap();
B31:
namespace\f45(1097571070, 507);
namespace\__trap();
}
}
