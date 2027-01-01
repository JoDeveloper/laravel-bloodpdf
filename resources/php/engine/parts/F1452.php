<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1452 {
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
$l33 = 0.0;
$l34 = 0;
$l35 = 0.0;
$l9 = ($__bloodpdfEngineG0 - 800) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
$l10 = (namespace\__loadI64((($l4 + 56) & 0xFFFFFFFF)));
if ((($l10 === 0))) { goto B45; }
if (((namespace\__loadI328U($l1 + 274)) & 1)) { goto B45; }
$l11 = (namespace\__loadI32($l1 + 268));
if ((($l11 === 0))) { goto B53; }
if (((namespace\__loadI328U($l1 + 275)) & 1)) { goto B45; }
B53:
$l12 = 0;
namespace\__zero24($l9 + 664);
namespace\__storeI64($l9 + 656, 0);
if ((($l11 === 0))) { goto B68; }
$l8 = ($l0 + 128) & 0xFFFFFFFF;
$l13 = (namespace\__loadI32($l4 + 48));
$l6 = ($l13 + 48) & 0xFFFFFFFF;
$l14 = (namespace\__loadI32($l4 + 280));
$l15 = (namespace\__loadI32($l0 + 128));
$l16 = (namespace\__loadI64($l0 + 136));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l17 = $l12;
if ((($l17 === $l16))) { goto B82; }
$l12 = (\is_int($v64 = $l17 + 1) ? $v64 : namespace\__add64($l17, 1));
$l18 = ($l17 & 0xFFFFFFFF);
$l19 = ($l15 + ((($l18 * 40) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI32((($l19 + 32) & 0xFFFFFFFF))) !== $l14))) { continue 1; }
$l20 = 0;
$l7 = $l10;
$l11 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B97; }
$t17 = namespace\__loadI32($l19);
$l21 = (namespace\__loadI64((($l19 + 8) & 0xFFFFFFFF)));
$t19 = namespace\__loadI32($l11);
$t20 = F2496::run((($l21 === 0)) ? 1299392 : $t17, $l21, $t19);
$l20 = namespace\__add64($l20, (((int)((($t20 & 255) === 0)))));
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l11 = ($l11 + 80) & 0xFFFFFFFF;
continue 1;
}
B97:
$l7 = (namespace\__loadI64((($l19 + 8) & 0xFFFFFFFF)));
$l20 = (\is_int($v64 = $l7 + $l20) ? $v64 : namespace\__add64($l7, $l20));
if (((($l20 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B44; }
if ((!(($l20 ^ \PHP_INT_MIN) < (255 ^ \PHP_INT_MIN)))) { continue 1; }
goto B81;
}
B82:
$l19 = (F100::run($l0));
$l7 = (namespace\__loadI64($l1 + 200));
namespace\__storeI32((namespace\f74(($l1 + 192) & 0xFFFFFFFF, 4, 613034541)), $l19);
$l17 = (namespace\__loadI64($l0 + 136));
$l11 = (namespace\f74($l8, 40, 613034541));
namespace\__zero24($l11);
namespace\__storeI32($l11 + 36, $l19);
namespace\__storeI32($l11 + 32, $l14);
namespace\__storeI64($l11 + 24, $l7);
$l18 = ($l17 & 0xFFFFFFFF);
B81:
namespace\f97(($l9 + 752) & 0xFFFFFFFF, $l10);
$l19 = (($l18 * 40) & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B143; }
$t30 = namespace\__loadI64($l0 + 136);
if ((!(($l17 ^ \PHP_INT_MIN) < ($t30 ^ \PHP_INT_MIN)))) { goto B43; }
$l11 = ((namespace\__loadI32($l8)) + $l19) & 0xFFFFFFFF;
$t33 = namespace\__loadI32($l11);
$l7 = (namespace\__loadI64($l11 + 8));
$l14 = (namespace\__loadI32((($l13 + 48) & 0xFFFFFFFF)));
$l20 = (F2496::run((($l7 === 0)) ? 1299392 : $t33, $l7, $l14));
if (((($l20 & 255) === 1))) { goto B152; }
$l15 = (F2497::run($l0, $l13));
$l20 = (namespace\__loadI64($l0 + 136));
if ((!(($l17 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B42; }
$l11 = ((($l7 & 0xFFFFFFFF)) + 1) & 0xFFFFFFFF;
$l6 = (namespace\__loadI32((($l13 + 72) & 0xFFFFFFFF)));
$l22 = (namespace\__loadI32((($l13 + 68) & 0xFFFFFFFF)));
$l23 = (namespace\__loadI32((($l13 + 64) & 0xFFFFFFFF)));
$l24 = (namespace\__loadI32((($l13 + 60) & 0xFFFFFFFF)));
$l25 = (namespace\__loadI32((($l13 + 56) & 0xFFFFFFFF)));
$l26 = (namespace\__loadI32((($l13 + 52) & 0xFFFFFFFF)));
$l7 = (namespace\__loadI64((($l13 + 40) & 0xFFFFFFFF)));
namespace\__storeI64($l9 + 704, $l7);
namespace\__storeI64($l9 + 696, (namespace\__loadI64((($l13 + 32) & 0xFFFFFFFF))));
namespace\__storeI64($l9 + 688, (namespace\__loadI64((($l13 + 24) & 0xFFFFFFFF))));
if ((($l7 > 0))) { goto B191; }
if ((($l7 !== -5764607523034234880))) { goto B190; }
B191:
namespace\f73(($l9 + 688) & 0xFFFFFFFF);
B190:
namespace\__storeI328($l9 + 744, $l11);
namespace\__storeI32($l9 + 712, $l14);
namespace\__storeI32($l9 + 740, $l6);
namespace\__storeI32($l9 + 736, $l22);
namespace\__storeI32($l9 + 732, $l23);
namespace\__storeI32($l9 + 728, $l24);
namespace\__storeI32($l9 + 724, $l25);
namespace\__storeI32($l9 + 720, $l26);
namespace\__storeI32($l9 + 716, $l15);
$l14 = (namespace\__loadI32($l0 + 128));
if ((((namespace\__loadI64($l0 + 144)) !== 0))) { goto B210; }
namespace\__store24($l9 + 776, 0, $l20, $l14);
F2498::run(($l9 + 776) & 0xFFFFFFFF, $l20, $l20);
$l14 = (namespace\__loadI32($l9 + 776));
$l7 = (namespace\__loadI64($l9 + 784));
namespace\__store24($l0 + 128, (namespace\__loadI64($l9 + 792)), $l7, $l14);
B210:
$t58 = F68::run(($l14 + $l19) & 0xFFFFFFFF, 64, 2263002861);
namespace\__copy($__bloodpdfEngineM, $t58, ($l9 + 688) & 0xFFFFFFFF, 64);
goto B151;
B152:
$l11 = (((($l20 >> 8) & 72057594037927935)) & 0xFFFFFFFF);
B151:
namespace\__storeI328((namespace\f74(($l9 + 752) & 0xFFFFFFFF, 1, 613034541)), $l11);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l13 = ($l13 + 80) & 0xFFFFFFFF;
continue 1;
}
B143:
$t60 = namespace\__loadI64($l0 + 136);
if ((!(($l17 ^ \PHP_INT_MIN) < ($t60 ^ \PHP_INT_MIN)))) { goto B41; }
$l7 = (namespace\__loadI64((((((namespace\__loadI32($l8)) + ((($l18 * 40) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF)));
$l21 = (namespace\__loadI64($l9 + 760));
$l8 = (namespace\__loadI32($l9 + 752));
$l22 = (int)(((namespace\__loadI64($l9 + 768)) === 0));
goto B67;
B68:
$l11 = (namespace\__loadI32($l4 + 48));
F257::run(($l9 + 8) & 0xFFFFFFFF, 64, $l10, 3271776333);
namespace\__storeI64($l9 + 784, 0);
namespace\__storeI32($l9 + 780, 0);
namespace\__storeI64($l9 + 792, (namespace\__loadI64($l9 + 16)));
namespace\__storeI6432($l9 + 776, (namespace\__loadI64($l9 + 8)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B265; }
$l19 = (F2497::run($l0, $l11));
$l7 = (namespace\__loadI64((($l11 + 40) & 0xFFFFFFFF)));
namespace\__storeI64($l9 + 704, $l7);
namespace\__storeI64($l9 + 688, (namespace\__loadI64((($l11 + 24) & 0xFFFFFFFF))));
namespace\__storeI64($l9 + 696, (namespace\__loadI64((($l11 + 32) & 0xFFFFFFFF))));
$l13 = (namespace\__loadI32((($l11 + 72) & 0xFFFFFFFF)));
$l14 = (namespace\__loadI32((($l11 + 68) & 0xFFFFFFFF)));
$l8 = (namespace\__loadI32((($l11 + 64) & 0xFFFFFFFF)));
$l15 = (namespace\__loadI32((($l11 + 60) & 0xFFFFFFFF)));
$l6 = (namespace\__loadI32((($l11 + 56) & 0xFFFFFFFF)));
$l22 = (namespace\__loadI32((($l11 + 52) & 0xFFFFFFFF)));
$l23 = (namespace\__loadI328U((($l11 + 76) & 0xFFFFFFFF)));
$l24 = (namespace\__loadI32((($l11 + 48) & 0xFFFFFFFF)));
if ((($l7 > 0))) { goto B296; }
if ((($l7 !== -5764607523034234880))) { goto B295; }
B296:
namespace\f73(($l9 + 688) & 0xFFFFFFFF);
B295:
namespace\__storeI328($l9 + 744, $l23);
namespace\__storeI32($l9 + 712, $l24);
namespace\__storeI32($l9 + 740, $l13);
namespace\__storeI32($l9 + 736, $l14);
namespace\__storeI32($l9 + 732, $l8);
namespace\__storeI32($l9 + 728, $l15);
namespace\__storeI32($l9 + 724, $l6);
namespace\__storeI32($l9 + 720, $l22);
namespace\__storeI32($l9 + 716, $l19);
$t85 = F68::run(($l9 + 776) & 0xFFFFFFFF, 64, 3271776333);
namespace\__copy($__bloodpdfEngineM, $t85, ($l9 + 688) & 0xFFFFFFFF, 64);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l11 = ($l11 + 80) & 0xFFFFFFFF;
continue 1;
}
B265:
$l22 = 1;
$l11 = (namespace\__loadI32($l9 + 776));
$l7 = (namespace\__loadI64($l9 + 784));
F2499::run(($l9 + 752) & 0xFFFFFFFF, $l0, (($l7 === 0)) ? 1299392 : $l11, $l7, 1);
$t88 = namespace\__loadI64($l9 + 792);
F2500::run($l11, $l7, $t88);
$l11 = (F903::run($l0, ($l9 + 752) & 0xFFFFFFFF));
$l7 = (namespace\__loadI64($l1 + 200));
namespace\__storeI32((namespace\f74(($l1 + 192) & 0xFFFFFFFF, 4, 2195142141)), $l11);
$l8 = 0;
$l21 = 0;
B67:
F426::run($l3, $l2);
namespace\f98($l2, 1094709, 2);
$t92 = namespace\__loadI328U((($l4 + 296) & 0xFFFFFFFF));
F1438::run($l0, $l1, $l2, $t92);
$l11 = ($l4 + 293) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l4 + 299)))) { goto B40; }
$l15 = 0;
if ((((namespace\__loadI328U($l4 + 298)) !== 1))) { goto B35; }
$l20 = (namespace\__loadI64((($l4 + 136) & 0xFFFFFFFF)));
$t98 = namespace\__loadI64((($l4 + 128) & 0xFFFFFFFF));
if (((((($l20 < -6917529027641081856)) ? (((($l20 >> 56) & 255)) & 31) : $t98) === 0))) { goto B35; }
F2501::run($l2, ($l4 + 120) & 0xFFFFFFFF);
goto B36;
B45:
$l23 = ($l4 + 293) & 0xFFFFFFFF;
$l13 = 0;
$l11 = (namespace\__loadI328U((($l4 + 296) & 0xFFFFFFFF)));
$l14 = (int)(($l11 !== 0));
if (($addr = $l4 + 288) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B363; }
$l15 = 0;
$l22 = $l11;
if (($addr = $l4 + 303) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$t103 = \ord($__bloodpdfEngineM[$addr]);
if (((($l14 & $t103) !== 1))) { goto B362; }
$l13 = (namespace\__loadI32($l23));
$l22 = $l13 >> (24 & 31);
$l15 = 1;
goto B362;
B363:
$l20 = (namespace\__loadI6432U($l4 + 288));
$l19 = (($l20 & 0xFFFFFFFF)) & 255;
$l15 = (int)(($l19 === 1));
$t107 = namespace\__loadI648U((($l4 + 292) & 0xFFFFFFFF));
$l13 = ((namespace\__shru64(($l20 | ($t107 << (32 & 63))), 8)) & 0xFFFFFFFF);
if (($l19)) { goto B39; }
$l22 = $l11;
B362:
$l25 = 1;
if (($addr = $l4 + 303) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l19 = (\ord($__bloodpdfEngineM[$addr]));
if (((($l14 & $l19) !== 1))) { goto B391; }
$l27 = (namespace\__loadF64($l4 + 232)) * (0.03125);
goto B37;
B391:
$l27 = 0.0;
if (($l19 & 1)) { goto B37; }
goto B38;
B44:
namespace\f45(306517270, 47);
namespace\__trap();
B43:
namespace\f48(306517270, 110);
namespace\__trap();
B42:
namespace\f48(306517270, 140);
namespace\__trap();
B41:
namespace\f48(306517270, 166);
namespace\__trap();
B40:
namespace\f98($l2, 1095640, 39);
goto B36;
B39:
$l27 = (namespace\__loadF64($l4 + 264));
$l22 = $l11;
B38:
if (($addr = $l4 + 301) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l25 = (\ord($__bloodpdfEngineM[$addr]));
B37:
if (($addr = $l4 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l28 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
$l20 = (namespace\__loadI64((($l4 + 136) & 0xFFFFFFFF)));
$t117 = namespace\__loadI64((($l4 + 128) & 0xFFFFFFFF));
$l20 = (($l20 < -6917529027641081856)) ? (((($l20 >> 56) & 255)) & 31) : $t117;
if ((($l20 !== 0))) { goto B432; }
if ((((namespace\__loadI64((($l4 + 152) & 0xFFFFFFFF))) === 0))) { goto B34; }
B432:
$l19 = ($l15 & ((int)(($l13 > 16777215)))) & ((int)(($l27 > (0.0))));
if (($addr = $l4 + 302) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$t121 = \ord($__bloodpdfEngineM[$addr]);
if (((($l19 & ($l14 & $t121)) !== 1))) { goto B443; }
namespace\__copy($__bloodpdfEngineM, ($l9 + 344) & 0xFFFFFFFF, $l4, 312);
F1428::run(($l9 + 344) & 0xFFFFFFFF);
namespace\__storeI328($l9 + 646, 0);
namespace\__storeI32($l9 + 637, 0);
F1452::run($l0, $l1, $l2, $l3, ($l9 + 344) & 0xFFFFFFFF, $l5, $l6, $l7, $l8);
F126::run(($l9 + 344) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l9 + 32) & 0xFFFFFFFF, $l4, 312);
F1428::run(($l9 + 32) & 0xFFFFFFFF);
namespace\__storeI32($l9 + 321, 0);
namespace\__storeI328($l9 + 320, 0);
namespace\__storeI328($l9 + 334, 0);
namespace\__storeI64($l9 + 296, 0);
F1452::run($l0, $l1, $l2, $l3, ($l9 + 32) & 0xFFFFFFFF, $l5, $l6, $l7, $l8);
F126::run(($l9 + 32) & 0xFFFFFFFF);
goto B34;
B443:
$l29 = 1.0;
$l30 = 1.0;
if ((($l11 === 0))) { goto B467; }
$l30 = namespace\__fdiv(((float)$l22), (255.0));
B467:
$l24 = 1;
if (((($l15 & $l19) !== 1))) { goto B473; }
$l29 = namespace\__fdiv(((float)($l13 >> (24 & 31))), (255.0));
B473:
$l14 = $l19 ^ 1;
$l15 = (int)(($l11 === 0));
if ((($l11 === 0))) { goto B481; }
if ((($l22 !== 255))) { goto B480; }
B481:
$l24 = $l19 & ((int)(($l29 < (0.999))));
B480:
$l22 = $l15 & $l14;
$l31 = \abs($l28);
$l14 = 1;
if (($addr = $l4 + 299) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l32 = (\ord($__bloodpdfEngineM[$addr]));
if (($l32)) { goto B492; }
if (($addr = $l4 + 298) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$t129 = \ord($__bloodpdfEngineM[$addr]);
$l14 = ((int)(($l20 !== 0))) & $t129;
B492:
$l15 = $l22 | $l24;
$l26 = (int)(($l31 > (0.0001)));
$l18 = ($l19 | $l15) | $l26;
$l15 = ($l19 | ($l15 | $l14)) | $l26;
if ((($l15 !== 1))) { goto B506; }
F426::run($l3, $l2);
if ((($l18 === 0))) { goto B511; }
namespace\f98($l2, 1094709, 2);
B511:
if ((($l24 === 0))) { goto B516; }
$t133 = F897::run($l0, $l1, $l30, $l29);
F1430::run($l2, $t133);
B516:
if ((($l14 === 0))) { goto B522; }
if ((($l32 === 0))) { goto B525; }
namespace\f98($l2, 1095640, 39);
goto B522;
B525:
F2501::run($l2, ($l4 + 120) & 0xFFFFFFFF);
B522:
if ((($l11 === 0))) { goto B533; }
F1446::run($l2, $l23);
B533:
if ((($l19 === 0))) { goto B538; }
namespace\__storeI32($l9 + 28, $l13);
F1449::run($l2, ($l9 + 28) & 0xFFFFFFFF);
F716::run($l2, $l27);
namespace\f98($l2, 1094630, 3);
$t138 = namespace\__loadI32((($l25 << (2 & 31)) & 0xFFFFFFFF) + 1245136);
namespace\f98($l2, $t138, 4);
B538:
$l13 = (namespace\__loadI32($l4 + 280));
$l29 = (namespace\__loadF64($l4 + 232));
F2502::run($l2, 1244840, $l13, $l29);
if ((($l22 === 0))) { goto B553; }
namespace\f98($l2, 1094682, 5);
goto B505;
B553:
if ((($l19 === 0))) { goto B505; }
namespace\f98($l2, ($l11) ? 1094688 : 1094694, 5);
goto B505;
B506:
F1474::run($l3, $l2, $l23);
if (($addr = $l4 + 280) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l13 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l4 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l29 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
F2232::run($l3, $l2, $l13, $l29);
B505:
if (($addr = $l1 + 272) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$t145 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l1 + 273) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$t146 = \ord($__bloodpdfEngineM[$addr]);
$l22 = $t145 & ($t146 ^ 1);
if (((($l22 & 1) === 0))) { goto B573; }
$t148 = namespace\__loadI32($l4 + 284);
F1420::run($l1, $l2, $t148);
B573:
if (($addr = $l4 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l27 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if ((($l27 == (0.0)))) { goto B584; }
F1459::run($l2, $l27);
namespace\f98($l2, 1095514, 4);
B584:
if ((($l8 === 0))) { goto B596; }
if ((($l13 < 14))) { goto B594; }
if ((($l13 < $l8))) { goto B595; }
goto B594;
B596:
if (((((F1421::run($l6, $l7, $l13)) & 1) === 0))) { goto B594; }
B595:
$l11 = 1;
if ((((namespace\__loadI64((($l4 + 152) & 0xFFFFFFFF))) !== 0))) { goto B593; }
B594:
$l11 = 0;
if (($addr = $l4 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l30 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if ((($l30 == (0.0)))) { goto B593; }
F716::run($l2, $l30);
namespace\f98($l2, 1094625, 4);
B593:
if ((($l15 === 0))) { goto B624; }
if (((((int)(($l31 > (0.0001)))) === 0))) { goto B628; }
namespace\f98($l2, 1094557, 4);
F716::run($l2, $l28);
namespace\f98($l2, 1094336, 3);
goto B627;
B628:
namespace\f98($l2, 1094331, 8);
B627:
$l28 = (namespace\__loadF64($l4 + 224));
$l31 = (namespace\__loadF64($l4 + 216));
F716::run($l2, $l31);
namespace\f99($l2, 32);
F716::run($l2, $l5 - $l28);
namespace\f98($l2, 1094770, 4);
goto B623;
B624:
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l31 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l4 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l28 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
F2233::run($l3, $l2, $l31, $l5 - $l28);
B623:
F1472::run($l2, $l4, $l11, 0);
if ((($l27 == (0.0)))) { goto B657; }
namespace\f98($l2, 1095513, 5);
B657:
if (($l11)) { goto B664; }
if (($addr = $l4 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('e', $__bloodpdfEngineM, $addr)[1]) == (0.0)))) { goto B662; }
$l11 = 1094624;
goto B663;
B664:
if ((((namespace\__loadI328U($l4 + 300)) !== 1))) { goto B662; }
$l7 = (namespace\__loadI64((($l4 + 200) & 0xFFFFFFFF)));
if ((($l7 === 0))) { goto B662; }
$l11 = 0;
if ((((namespace\__loadI64((($l4 + 8) & 0xFFFFFFFF))) === 0))) { goto B682; }
if ((((namespace\__loadI328U((namespace\__loadI32($l4)))) !== 1))) { goto B682; }
namespace\f98($l2, 1094682, 5);
$l11 = 1;
B682:
$l27 = $l5 - $l28;
if ((($l15 === 0))) { goto B695; }
F1473::run($l2, $l4, $l27);
goto B694;
B695:
$t180 = namespace\__loadI32($l4 + 192);
F1481::run($l3, $l2, $t180, $l7, $l31, $l27);
B694:
if ((($l11 === 0))) { goto B662; }
$l11 = 1094703;
B663:
namespace\f98($l2, $l11, 5);
B662:
if (((($l22 & 1) === 0))) { goto B710; }
namespace\f98($l2, 1095620, 4);
B710:
if ((($l15 === 0))) { goto B715; }
if ((($l19 === 0))) { goto B718; }
namespace\f98($l2, 1094703, 5);
B718:
namespace\f98($l2, 1095523, 3);
if ((($l14 === 0))) { goto B724; }
namespace\f98($l2, 1095620, 4);
B724:
if ((($l18 === 0))) { goto B729; }
namespace\f98($l2, 1095569, 2);
goto B715;
B729:
namespace\__storeI3216($l3 + 52, 257);
namespace\__storeI32($l3 + 48, $l13);
namespace\__storeF64($l3 + 24, $l29);
namespace\__storeI328($l3 + 56, (namespace\__loadI328U($l4 + 293)));
namespace\__storeI3216($l3 + 57, (namespace\__loadI3216U($l4 + 294)));
B715:
$l7 = (namespace\__loadI64((($l4 + 32) & 0xFFFFFFFF)));
if ((($l7 === 0))) { goto B34; }
$t191 = namespace\__loadI328U($l1 + 272);
$t192 = namespace\__loadI328U($l1 + 273);
$l19 = $t191 & ($t192 ^ 1);
if (((($l19 & 1) === 0))) { goto B747; }
namespace\f98($l3, 1095625, 14);
B747:
$l11 = (namespace\__loadI32($l4 + 24));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B757; }
F1451::run($l0, $l1, $l3, $l11, $l5);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l11 = ($l11 + 616) & 0xFFFFFFFF;
continue 1;
}
B757:
if (((($l19 & 1) === 0))) { goto B768; }
namespace\f98($l3, 1095620, 4);
B768:
if (((namespace\__loadI328U($l3 + 54)))) { goto B34; }
$t199 = namespace\__loadI32($l3);
$l7 = (namespace\__loadI64($l3 + 8));
$l11 = (int)(($l7 === 0));
namespace\f213($l2, ($l11) ? 1299392 : $t199, $l7);
if (($l11)) { goto B34; }
namespace\__storeI64($l3 + 8, 0);
goto B34;
B36:
$l15 = 1;
B35:
F1446::run($l2, $l11);
F1449::run($l2, $l11);
$l31 = (namespace\__loadF64($l4 + 232));
F2502::run($l2, 1244960, $l7, $l31);
$t203 = namespace\__loadI328U($l1 + 272);
$t204 = namespace\__loadI328U($l1 + 273);
$l23 = $t203 & ($t204 ^ 1);
if (((($l23 & 1) === 0))) { goto B793; }
$t206 = namespace\__loadI32($l4 + 284);
F1420::run($l1, $l2, $t206);
B793:
$l33 = (namespace\__loadF64($l4 + 240));
if ((($l33 == (0.0)))) { goto B802; }
F1459::run($l2, $l33);
namespace\f98($l2, 1095514, 4);
B802:
namespace\f98($l2, 1094331, 8);
$l29 = (namespace\__loadF64($l4 + 216));
$t210 = namespace\__loadF64($l4 + 224);
$l30 = $l5 - $t210;
F430::run($l2, $l29, $l30, 1244912);
$l7 = (namespace\__loadI64($l4 + 80));
F1604::run(($l9 + 656) & 0xFFFFFFFF, $l4, $l7);
$l34 = (namespace\__loadI64($l9 + 680));
$l16 = (namespace\__loadI64($l9 + 672));
$l14 = (namespace\__loadI32($l9 + 664));
$l0 = (namespace\__loadI328U($l9 + 656));
$l11 = (namespace\__loadI32($l4 + 168));
$l17 = (namespace\__loadI64($l4 + 176));
$l19 = (F1620::run((($l17 === 0)) ? 1299392 : $l11, $l17));
$l6 = (namespace\__loadI328U($l4 + 300));
if (($l6)) { goto B834; }
$l12 = (namespace\__loadI64((($l4 + 200) & 0xFFFFFFFF)));
if ((($l12 === 0))) { goto B834; }
$l35 = 0.0;
$l3 = $l0 & 1;
if ((($l3 === 0))) { goto B844; }
$l35 = namespace\__fdiv(((namespace\__loadF64($l4 + 248)) * (1000.0)), $l31);
B844:
$l1 = (($l21 === 0)) ? 1299392 : $l8;
$l0 = 0;
$l20 = 0;
$l13 = 0;
$l19 = 0;
$l27 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === $l20))) { goto B863; }
$l5 = 0.0;
if ((!(($l20 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B867; }
$t228 = namespace\__loadF32((((namespace\__loadI32($l4 + 192)) + $l13) & 0xFFFFFFFF));
$l5 = namespace\__fdiv(($l31 * $t228), (1000.0));
B867:
if (((((int)(((\abs(($l5 - $l27))) > (0.001)))) === 0))) { goto B862; }
if (((($l0 & 1) === 0))) { goto B876; }
namespace\f98($l2, 1095586, 5);
B876:
F716::run($l2, $l5);
namespace\f98($l2, 1094640, 4);
$l27 = $l5;
goto B861;
B863:
if ((($l34 === 0))) { goto B886; }
namespace\f85($l14);
B886:
if (((($l0 & 1) === 0))) { goto B891; }
namespace\f98($l2, 1095586, 5);
B891:
if (((((int)(((\abs($l27)) > (0.001)))) === 0))) { goto B833; }
namespace\f98($l2, 1094639, 5);
goto B833;
B862:
if (($l0 & 1)) { goto B860; }
B861:
namespace\f98($l2, 1068939, 2);
goto B859;
B860:
namespace\f99($l2, 60);
B859:
$t237 = F2503::run((namespace\__loadI328U((((namespace\__loadI32($l4 + 72)) + $l19) & 0xFFFFFFFF))), $l1, $l21);
F1792::run($l2, $t237);
namespace\f99($l2, 62);
$l10 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B914; }
$l28 = 0.0;
$l5 = 0.0;
if ((!(($l20 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B920; }
$l5 = (namespace\__loadF64($l11));
B920:
if ((($l3 === 0))) { goto B926; }
if ((!(($l20 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B33; }
$l28 = ((namespace\__loadI328U((($l14 + $l19) & 0xFFFFFFFF)))) ? $l35 : (0.0);
B926:
$l5 = $l5 + $l28;
if (((((int)(((\abs($l5)) > (0.001)))) === 0))) { goto B914; }
namespace\f99($l2, 32);
F716::run($l2, -$l5);
namespace\f99($l2, 32);
B914:
$l13 = ($l13 + 4) & 0xFFFFFFFF;
$l11 = ($l11 + 8) & 0xFFFFFFFF;
$l0 = 1;
$l19 = ($l19 + 1) & 0xFFFFFFFF;
$l20 = $l10;
continue 1;
}
B834:
if (($l19 & 1)) { goto B952; }
if (($l0 & 1)) { goto B951; }
if ((($l34 === 0))) { goto B957; }
namespace\f85($l14);
B957:
namespace\f99($l2, 60);
$l19 = (($l21 === 0)) ? 1299392 : $l8;
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B949; }
$t251 = F2503::run((namespace\__loadI328U((((namespace\__loadI32($l4 + 72)) + $l11) & 0xFFFFFFFF))), $l19, $l21);
F1792::run($l2, $t251);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l11 = ($l11 + 1) & 0xFFFFFFFF;
continue 1;
}
B952:
$l28 = 0.0;
if (((($l0 & 1) === 0))) { goto B950; }
B951:
$l28 = namespace\__fdiv(((namespace\__loadF64($l4 + 248)) * (1000.0)), $l31);
B950:
namespace\f98($l2, 1068939, 2);
$l13 = (($l21 === 0)) ? 1299392 : $l8;
$l20 = 0;
$l19 = 0;
$l0 = $l0 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 !== $l20))) { goto B992; }
if ((($l34 === 0))) { goto B995; }
namespace\f85($l14);
B995:
namespace\f98($l2, 1095578, 6);
goto B833;
B992:
$t258 = F2503::run((namespace\__loadI328U((((namespace\__loadI32($l4 + 72)) + $l19) & 0xFFFFFFFF))), $l13, $l21);
F1792::run($l2, $t258);
$l10 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B1007; }
$l27 = 0.0;
$l5 = 0.0;
if ((!(($l20 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B1013; }
$l5 = (namespace\__loadF64($l11));
B1013:
if ((($l0 === 0))) { goto B1019; }
if ((!(($l20 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B32; }
$l27 = ((namespace\__loadI328U((($l14 + $l19) & 0xFFFFFFFF)))) ? $l28 : (0.0);
B1019:
$l5 = $l5 + $l27;
if (((((int)(((\abs($l5)) > (0.001)))) === 0))) { goto B1007; }
namespace\f98($l2, 1094222, 2);
F716::run($l2, -$l5);
namespace\f98($l2, 1069070, 2);
B1007:
$l11 = ($l11 + 8) & 0xFFFFFFFF;
$l19 = ($l19 + 1) & 0xFFFFFFFF;
$l20 = $l10;
continue 1;
}
B949:
namespace\f98($l2, 1094827, 5);
B833:
if ((($l33 == (0.0)))) { goto B1042; }
namespace\f98($l2, 1095513, 5);
B1042:
if ((($l6 === 0))) { goto B1047; }
$l16 = (namespace\__loadI64((($l4 + 200) & 0xFFFFFFFF)));
if ((($l16 === 0))) { goto B1047; }
$l7 = (namespace\__loadI64((($l4 + 104) & 0xFFFFFFFF)));
if ((($l7 === 0))) { goto B1047; }
$l0 = (($l21 === 0)) ? 1299392 : $l8;
$l34 = (\is_int($v64 = $l7 * 3) ? $v64 : namespace\__mul64($l7, 3));
$l19 = 0;
$l11 = 4;
$l17 = (F1480::run($l29));
$l12 = (F1480::run($l30));
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!namespace\__ltu64(((\is_int($v64 = $l7 + 2) ? $v64 : namespace\__add64($l7, 2))), $l16))) { goto B1047; }
if ((($l34 === $l7))) { goto B1047; }
$l13 = ((namespace\__loadI32($l4 + 192)) + $l11) & 0xFFFFFFFF;
$t277 = namespace\__loadF32((($l13 + 4294967292) & 0xFFFFFFFF));
$l20 = (F1480::run($l29 + $t277));
$t279 = namespace\__loadF32($l13);
$l10 = (F1480::run($l30 + $t279));
$t281 = (int)(($l20 < $l17));
$l17 = (\is_int($v64 = $l20 - $l17) ? $v64 : namespace\__sub64($l20, $l17));
if ((($t281 !== ((int)(($l17 < 0)))))) { goto B31; }
F2077::run($l2, $l17);
namespace\f99($l2, 32);
$l17 = (\is_int($v64 = $l10 - $l12) ? $v64 : namespace\__sub64($l10, $l12));
if (((((int)(($l10 < $l12))) !== ((int)(($l17 < 0)))))) { goto B30; }
F2077::run($l2, $l17);
namespace\f98($l2, 1068929, 4);
$t286 = F2503::run((namespace\__loadI328U((((namespace\__loadI32($l4 + 96)) + $l19) & 0xFFFFFFFF))), $l0, $l21);
F1792::run($l2, $t286);
namespace\f98($l2, 1094822, 4);
$l11 = ($l11 + 12) & 0xFFFFFFFF;
$l19 = ($l19 + 1) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l7 + 3) ? $v64 : namespace\__add64($l7, 3));
$l12 = $l10;
$l17 = $l20;
continue 1;
}
B1047:
if (($l22)) { goto B1105; }
namespace\f85($l8);
B1105:
if (((($l23 & 1) === 0))) { goto B1110; }
namespace\f98($l2, 1095620, 4);
B1110:
namespace\f98($l2, 1095523, 3);
if ((($l15 === 0))) { goto B1116; }
namespace\f98($l2, 1095620, 4);
B1116:
namespace\f98($l2, 1095569, 2);
B34:
$__bloodpdfEngineG0 = ($l9 + 800) & 0xFFFFFFFF;
return;
B33:
namespace\f48(1097571070, 271);
namespace\__trap();
B32:
namespace\f48(1097571070, 371);
namespace\__trap();
B31:
namespace\f45(1097571070, 499);
namespace\__trap();
B30:
namespace\f45(1097571070, 507);
namespace\__trap();
}
}
