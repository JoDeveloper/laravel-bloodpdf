<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1784 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0.0;
$l36 = 0;
$l37 = 0;
$l6 = ($__bloodpdfEngineG0 - 560) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = (namespace\__loadI64((($l3 + 528) & 0xFFFFFFFF)));
$l8 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B37; }
$l9 = 0;
$l10 = 0;
$l11 = 0;
if (((($l5 & 1) === 0))) { goto B45; }
$l10 = 1;
if (((namespace\__loadI328U($l3 + 320)))) { goto B49; }
$l10 = (namespace\__loadI328U($l3));
B49:
if ((((namespace\__loadI328U($l3 + 600)) !== 1))) { goto B56; }
if ((((namespace\__loadI32($l3 + 601)) <= 16777215))) { goto B56; }
if (((((int)(((namespace\__loadF64($l3 + 584)) > (0.0)))) === 0))) { goto B56; }
$l11 = 1;
goto B45;
B56:
$l11 = 0;
B45:
if (((($l8 & 1) === 0))) { goto B72; }
if (((namespace\__loadI328U($l3 + 400)))) { goto B76; }
if (((namespace\__loadI328U($l3 + 160)))) { goto B76; }
$l9 = 0;
goto B75;
B76:
$l9 = 0;
if (((((int)(((namespace\__loadF64($l3 + 568)) > (0.0)))) === 0))) { goto B75; }
if (((((int)(((namespace\__loadF64($l3 + 592)) > (0.0)))) === 0))) { goto B75; }
$l9 = 1;
B75:
if ((((namespace\__loadI328U($l3 + 605)) !== 1))) { goto B72; }
if ((((namespace\__loadI32($l3 + 606)) <= 16777215))) { goto B72; }
if (((((int)(((namespace\__loadF64($l3 + 568)) > (0.0)))) === 0))) { goto B72; }
if (((((int)(((namespace\__loadF64($l3 + 592)) > (0.0)))) === 0))) { goto B72; }
$l12 = 1;
goto B71;
B72:
if (((($l10 | ($l9 | $l11)) !== 1))) { goto B37; }
$l12 = 0;
B71:
$t30 = namespace\__loadI328U($l3 + 613);
if (((($l8 & ($l5 & (($l9 | $l12) & (($l10 | $l11) & $t30)))) !== 1))) { goto B114; }
$l8 = 0;
F1784::run($l0, $l1, $l2, $l3, $l4, 0);
$l5 = 1;
continue 1;
B114:
break;
}
$l13 = $l10 ^ 1;
$l10 = 0;
$l8 = 0;
if (((($l5 & 1) === 0))) { goto B128; }
if ((((namespace\__loadI328U($l3 + 320)) === 0))) { goto B137; }
$l8 = (namespace\__loadI32($l3 + 520));
F1785::run(($l6 + 528) & 0xFFFFFFFF, $l8, $l7);
$l10 = ($l3 + 328) & 0xFFFFFFFF;
F1422::run(($l6 + 344) & 0xFFFFFFFF, $l0, $l1, ($l6 + 528) & 0xFFFFFFFF, $l4, $l10);
if ((((namespace\__loadI328U($l6 + 344)) === 1))) { goto B136; }
$l14 = (namespace\__loadI64((($l3 + 336) & 0xFFFFFFFF)));
if ((($l14 === 0))) { goto B132; }
$l8 = (namespace\__loadI32((((((namespace\__loadI32($l10)) + (namespace\__mul32((($l14 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF)));
goto B134;
B137:
if (((namespace\__loadI328U($l3)))) { goto B135; }
goto B132;
B136:
$l15 = (namespace\__loadI32($l6 + 384));
$l16 = (namespace\__loadI32($l6 + 372));
$l17 = (namespace\__loadI328U($l6 + 368));
$l18 = (namespace\__loadF64($l6 + 360));
$l19 = (namespace\__loadI328U($l6 + 352));
namespace\f98($l2, 1094709, 2);
$l10 = 0;
$t49 = namespace\__loadF64($l3 + 584);
F1786::run($l0, $l1, $l2, $l19, $l18, $t49, 0, $l17, $l16);
F1435::run($l2, $l8, $l7, $l4);
$l8 = (namespace\__loadI328U($l3 + 610));
namespace\f98($l2, ($l8) ? 1094747 : 1094742, ($l8) ? 5 : 4);
F1478::run($l2, $l15);
goto B131;
B135:
$l10 = (namespace\__loadI32($l3 + 520));
F1785::run(($l6 + 496) & 0xFFFFFFFF, $l10, $l7);
F908::run(($l6 + 344) & 0xFFFFFFFF, $l0, $l1, ($l6 + 496) & 0xFFFFFFFF, $l4, ($l3 + 8) & 0xFFFFFFFF, 0.0);
if ((((namespace\__loadI328U($l6 + 344)) === 1))) { goto B133; }
$l14 = (namespace\__loadI64((($l3 + 72) & 0xFFFFFFFF)));
if ((($l14 === 0))) { goto B132; }
$l8 = (namespace\__loadI32((((((namespace\__loadI32($l3 + 64)) + (namespace\__mul32((($l14 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF)));
B134:
$l10 = 1;
goto B128;
B133:
$l8 = (namespace\__loadI328U($l6 + 352));
namespace\__copy($__bloodpdfEngineM, ($l6 + 441) & 0xFFFFFFFF, ($l6 + 353) & 0xFFFFFFFF, 55);
$l15 = (namespace\__loadI32($l6 + 432));
$l16 = (namespace\__loadI32($l6 + 428));
$l17 = (namespace\__loadI328U($l6 + 424));
$l18 = (namespace\__loadF64($l6 + 416));
$l19 = (namespace\__loadI328U($l6 + 408));
namespace\f98($l2, 1094709, 2);
F1435::run($l2, $l10, $l7, $l4);
$l10 = (namespace\__loadI328U($l3 + 610));
namespace\f98($l2, ($l10) ? 1094747 : 1094742, ($l10) ? 5 : 4);
$l10 = 0;
$t65 = namespace\__loadF64($l3 + 584);
F1786::run($l0, $l1, $l2, $l19, $l18, $t65, 0, $l17, $l16);
if ((($l8 !== 1))) { goto B223; }
namespace\__copy($__bloodpdfEngineM, ($l6 + 296) & 0xFFFFFFFF, ($l6 + 448) & 0xFFFFFFFF, 48);
F1434::run($l2, ($l6 + 296) & 0xFFFFFFFF);
B223:
F1478::run($l2, $l15);
goto B131;
B132:
$l10 = 0;
B131:
$l8 = 0;
B128:
if (((($l11 & $l13) !== 1))) { goto B236; }
$l14 = (namespace\__loadI6432U($l3 + 600));
$t69 = namespace\__loadI648U((($l3 + 604) & 0xFFFFFFFF));
$l8 = ((namespace\__shru64(($l14 | ($t69 << (32 & 63))), 8)) & 0xFFFFFFFF);
$l10 = ($l14 & 0xFFFFFFFF);
B236:
$l13 = $l9 ^ 1;
if (((($l5 & ((int)((($l10 & 255) === 1)))) !== 1))) { goto B249; }
if ((($l8 < 16777216))) { goto B249; }
$l18 = (namespace\__loadF64($l3 + 584));
if (((((int)(($l18 > (0.0)))) === 0))) { goto B249; }
$l11 = 1;
if (((($l12 & $l13) === 0))) { goto B259; }
$l5 = 1;
goto B248;
B259:
if (((namespace\__loadI328U($l3 + 480)))) { goto B265; }
$l5 = 0;
goto B248;
B265:
namespace\__storeI32($l6 + 292, $l8);
namespace\f98($l2, 1094709, 2);
$l10 = ($l3 + 488) & 0xFFFFFFFF;
$l18 = (namespace\__fdiv(((float)($l8 >> (24 & 31))), (255.0))) * $l18;
if (((((int)(($l18 < (0.999)))) === 0))) { goto B275; }
$t78 = F897::run($l0, $l1, $l18, $l18);
F1430::run($l2, $t78);
B275:
$t79 = namespace\__loadI32($l3 + 520);
F1435::run($l2, $t79, $l7, $l4);
$l3 = (namespace\__loadI328U($l3 + 610));
namespace\f98($l2, ($l3) ? 1094747 : 1094742, ($l3) ? 5 : 4);
F1446::run($l2, ($l6 + 292) & 0xFFFFFFFF);
namespace\__fill($__bloodpdfEngineM, ($l6 + 56) & 0xFFFFFFFF, 0, 64);
namespace\__storeI64($l6 + 96, -4647714812233515008);
namespace\__storeI64($l6 + 88, -4647714812233515008);
F1425::run($l2, $l10, ($l6 + 56) & 0xFFFFFFFF, $l4, 8);
namespace\f98($l2, 1095556, 4);
goto B37;
B249:
if (((($l12 & $l13) !== 1))) { goto B246; }
$l11 = 0;
$l5 = 1;
$l14 = (namespace\__loadI64((($l3 + 552) & 0xFFFFFFFF)));
if ((($l14 === 0))) { goto B248; }
if (((namespace\__loadI328U($l3 + 611)))) { goto B248; }
$l20 = (namespace\__loadF64($l3 + 568));
if (((((int)(($l20 > (0.0)))) === 0))) { goto B248; }
if (((((int)(($l20 <= (1.5)))) === 0))) { goto B248; }
if ((($l7 !== 2))) { goto B248; }
$l5 = 1;
if ((((namespace\__loadI328U($l3 + 605)) !== 1))) { goto B248; }
$l13 = (namespace\__loadI32($l3 + 606));
namespace\__storeI32($l6 + 288, $l13);
$l12 = (namespace\__loadI32($l3 + 520));
if (((namespace\__loadI328U($l12)))) { goto B248; }
$l5 = 1;
if ((((namespace\__loadI328U((($l12 + 56) & 0xFFFFFFFF))) !== 1))) { goto B248; }
$l21 = (namespace\__loadF64((($l12 + 72) & 0xFFFFFFFF)));
$l22 = (namespace\__loadF64($l12 + 16));
$l23 = \abs(($l21 - $l22));
$l24 = (namespace\__loadF64((($l12 + 64) & 0xFFFFFFFF)));
$l25 = (namespace\__loadF64($l12 + 8));
$l26 = \abs(($l24 - $l25));
$l15 = ((int)(($l23 < (0.0001)))) & ((int)(($l26 > (0.0001))));
if ((((int)(($l26 < (0.0001)))) & ((int)(($l23 > (0.0001)))))) { goto B341; }
if ((($l15 === 0))) { goto B248; }
B341:
$l13 = $l13 >> (24 & 31);
$l12 = (namespace\__loadI32($l3 + 544));
$l27 = $l14;
$l28 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 0))) { goto B352; }
$l18 = (namespace\__loadF64($l12));
if (((((int)(($l18 >= (0.0)))) === 0))) { goto B358; }
if ((($l18 != (0.0)))) { goto B357; }
B358:
$l18 = 0.0;
B357:
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l12 = ($l12 + 8) & 0xFFFFFFFF;
$l28 = $l28 + $l18;
continue 1;
}
B352:
if (((((int)(($l28 > (0.0001)))) === 0))) { goto B248; }
$l29 = (namespace\__loadF64($l3 + 592));
$l18 = (namespace\__loadF64($l3 + 576));
namespace\f98($l2, 1094709, 2);
$l18 = (F22::run($l18, $l28));
$l30 = (($l18 < (0.0))) ? ($l28 + $l18) : $l18;
$l28 = ($l15) ? $l26 : $l23;
$l10 = (int)(($l21 >= $l22));
$l11 = (int)(($l24 >= $l25));
$l18 = $l29 * (namespace\__fdiv(((float)$l13), (255.0)));
if (((((int)(($l18 < (0.999)))) === 0))) { goto B387; }
$t114 = F897::run($l0, $l1, $l18, $l18);
F1430::run($l2, $t114);
B387:
$l29 = ($l10) ? (1.0) : (-1.0);
$l31 = ($l11) ? (1.0) : (-1.0);
F1446::run($l2, ($l6 + 288) & 0xFFFFFFFF);
$l18 = $l20 * (0.5);
$l32 = $l18 + $l22;
$l33 = $l22 - $l18;
$l34 = $l18 + $l25;
$l35 = $l25 - $l18;
$l36 = \unpack('q', \pack('e', $l28))[1];
$l18 = -$l30;
$l10 = 0;
$l27 = 0;
$l37 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l18 < $l28))) === 0))) { goto B407; }
$l23 = 0.0;
$l26 = 0.0;
$l20 = (namespace\__loadF64((((namespace\__loadI32($l3 + 544)) + (((($l27 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if (((((int)(($l20 >= (0.0)))) === 0))) { goto B414; }
$l26 = $l20;
if ((($l20 != (0.0)))) { goto B414; }
$l26 = 0.0;
B414:
if (((((int)(($l18 >= (0.0)))) === 0))) { goto B425; }
$l23 = $l18;
if ((($l18 != (0.0)))) { goto B425; }
$l23 = 0.0;
B425:
$l20 = $l28;
$l18 = $l18 + $l26;
if ((($l28 < $l18))) { goto B434; }
$l20 = $l28;
if ((($l18 != $l18))) { goto B434; }
$l20 = $l18;
if ((($l28 != $l18))) { goto B434; }
$l20 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l18))[1]) | $l36)))[1];
B434:
if (((($l37 & 1) & 0xFFFFFFFF))) { goto B446; }
if (((((int)(($l20 > ($l23 + (0.0001))))) === 0))) { goto B446; }
if ((($l15 === 0))) { goto B453; }
$l23 = $l25 + ($l31 * $l23);
$l21 = $l23;
$l20 = $l25 + ($l31 * $l20);
if ((($l23 < $l20))) { goto B458; }
$l21 = $l23;
if ((($l20 != $l20))) { goto B458; }
$l21 = $l20;
if ((($l23 != $l20))) { goto B458; }
$l21 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l20))[1]) | (\unpack('q', \pack('e', $l23))[1]))))[1];
B458:
if ((($l23 > $l20))) { goto B452; }
if ((($l20 != $l20))) { goto B452; }
if ((($l23 == $l20))) { goto B474; }
$l24 = $l33;
$l23 = $l20;
$l26 = $l32;
goto B451;
B474:
$l23 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l20))[1]) & (\unpack('q', \pack('e', $l23))[1]))))[1];
goto B452;
B453:
$l26 = $l22 + ($l29 * $l23);
$l24 = $l26;
$l20 = $l22 + ($l29 * $l20);
if ((($l26 < $l20))) { goto B487; }
$l24 = $l26;
if ((($l20 != $l20))) { goto B487; }
$l24 = $l20;
if ((($l26 != $l20))) { goto B487; }
$l24 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l20))[1]) | (\unpack('q', \pack('e', $l26))[1]))))[1];
B487:
if ((($l26 > $l20))) { goto B499; }
if ((($l20 != $l20))) { goto B499; }
if ((($l26 == $l20))) { goto B504; }
$l21 = $l35;
$l23 = $l34;
$l26 = $l20;
goto B451;
B504:
$l26 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l20))[1]) & (\unpack('q', \pack('e', $l26))[1]))))[1];
B499:
$l21 = $l35;
$l23 = $l34;
goto B451;
B452:
$l24 = $l33;
$l26 = $l32;
B451:
$l20 = $l4 - $l24;
$l26 = $l4 - $l26;
F1442::run($l2, $l21, $l20, $l23, $l20, $l23, $l26, $l21, $l26, 1245056, 1244888, 1224792);
$l10 = 1;
B446:
$l27 = (\is_int($v64 = $l27 + 1) ? $v64 : namespace\__add64($l27, 1));
$l27 = (($l27 === $l14)) ? 0 : $l27;
$l37 = (\is_int($v64 = $l37 + 1) ? $v64 : namespace\__add64($l37, 1));
if ((($l37 !== 4097))) { continue 1; }
break;
}
B407:
if (((($l10 & 1) === 0))) { goto B247; }
namespace\f98($l2, 1094913, 2);
goto B247;
B248:
namespace\f98($l2, 1094709, 2);
$l20 = 1.0;
$l18 = 1.0;
if (((($l10 & 255) !== 1))) { goto B542; }
$t143 = namespace\__loadF64($l3 + 584);
$l18 = (namespace\__fdiv(((float)($l8 >> (24 & 31))), (255.0))) * $t143;
B542:
$l12 = (namespace\__loadI328U($l3 + 605));
if ((($l12 !== 1))) { goto B548; }
$t146 = namespace\__loadI328U($l3 + 609);
$t147 = namespace\__loadF64($l3 + 592);
$l20 = (namespace\__fdiv(((float)$t146), (255.0))) * $t147;
B548:
if (($l11 & ((int)(($l18 < (0.999)))))) { goto B558; }
if (((($l5 & ((int)(($l20 < (0.999))))) === 0))) { goto B557; }
B558:
$t150 = F897::run($l0, $l1, $l18, $l20);
F1430::run($l2, $t150);
B557:
if (((($l11 & ((int)((($l10 & 255) === 1)))) !== 1))) { goto B567; }
namespace\__storeI32($l6 + 284, $l8);
F1446::run($l2, ($l6 + 284) & 0xFFFFFFFF);
B567:
if ((($l5 === 0))) { goto B573; }
if ((($l12 !== 1))) { goto B576; }
namespace\__storeI32($l6 + 280, (namespace\__loadI32($l3 + 606)));
F1449::run($l2, ($l6 + 280) & 0xFFFFFFFF);
B576:
F1787::run($l2, $l3);
B573:
$t155 = namespace\__loadI32($l3 + 520);
F1435::run($l2, $t155, $l7, $l4);
if (($l5 & $l11)) { goto B589; }
if ((($l11 === 0))) { goto B588; }
if ((((namespace\__loadI328U($l3 + 610)) === 0))) { goto B587; }
namespace\f98($l2, 1097761, 3);
goto B247;
B589:
if ((((namespace\__loadI328U($l3 + 610)) !== 1))) { goto B600; }
namespace\f98($l2, 1097765, 3);
goto B247;
B600:
namespace\f98($l2, 1095680, 2);
goto B247;
B588:
namespace\f98($l2, 1095539, 2);
goto B247;
B587:
namespace\f98($l2, 1094913, 2);
B247:
namespace\f98($l2, 1095569, 2);
B246:
if ((($l9 === 0))) { goto B37; }
$l9 = (namespace\__loadI32($l3 + 520));
F1785::run(($l6 + 248) & 0xFFFFFFFF, $l9, $l7);
$l18 = (namespace\__loadF64($l3 + 568));
$l18 = ((namespace\__loadI328U($l3 + 612))) ? $l18 : ($l18 * (5.0));
if ((((namespace\__loadI328U($l3 + 400)) === 0))) { goto B627; }
$l20 = (namespace\__loadF64($l6 + 256));
$l10 = (namespace\__loadI328U($l3 + 473));
namespace\__storeF64($l6 + 224, ($l10) ? ($l20 - $l18) : $l20);
$l20 = (namespace\__loadF64($l6 + 248));
namespace\__storeF64($l6 + 216, ($l10) ? ($l20 - $l18) : $l20);
$l18 = $l18 + $l18;
$l20 = (namespace\__loadF64($l6 + 272));
namespace\__storeF64($l6 + 240, ($l10) ? ($l18 + $l20) : $l20);
$l20 = (namespace\__loadF64($l6 + 264));
namespace\__storeF64($l6 + 232, ($l10) ? ($l18 + $l20) : $l20);
$l10 = ($l3 + 408) & 0xFFFFFFFF;
F1422::run(($l6 + 344) & 0xFFFFFFFF, $l0, $l1, ($l6 + 216) & 0xFFFFFFFF, $l4, $l10);
if ((((namespace\__loadI328U($l6 + 344)) !== 1))) { goto B648; }
namespace\__storeI328($l6, 0);
$t175 = namespace\__loadI32($l6 + 384);
$t176 = namespace\__loadI328U($l6 + 352);
$t177 = namespace\__loadF64($l6 + 360);
$t178 = namespace\__loadI328U($l6 + 368);
$t179 = namespace\__loadI32($l6 + 372);
F1788::run($l0, $l1, $l2, $l3, $l4, $t175, $l6, $t176, $t177, $t178, $t179);
goto B37;
B648:
$l14 = (namespace\__loadI64((($l3 + 416) & 0xFFFFFFFF)));
if (((((int)(($l14 === 0))) === 0))) { goto B626; }
goto B37;
B627:
if ((((namespace\__loadI328U($l3 + 160)) === 0))) { goto B37; }
F908::run(($l6 + 344) & 0xFFFFFFFF, $l0, $l1, ($l6 + 248) & 0xFFFFFFFF, $l4, ($l3 + 168) & 0xFFFFFFFF, $l18);
if ((((namespace\__loadI328U($l6 + 344)) !== 1))) { goto B671; }
namespace\__copy($__bloodpdfEngineM, ($l6 + 128) & 0xFFFFFFFF, ($l6 + 352) & 0xFFFFFFFF, 88);
$t186 = namespace\__loadI32($l6 + 208);
$t187 = namespace\__loadI328U($l6 + 184);
$t188 = namespace\__loadF64($l6 + 192);
$t189 = namespace\__loadI328U($l6 + 200);
$t190 = namespace\__loadI32($l6 + 204);
F1788::run($l0, $l1, $l2, $l3, $l4, $t186, ($l6 + 128) & 0xFFFFFFFF, $t187, $t188, $t189, $t190);
goto B37;
B671:
$l14 = (namespace\__loadI64((($l3 + 232) & 0xFFFFFFFF)));
if ((($l14 === 0))) { goto B37; }
$l10 = ($l3 + 224) & 0xFFFFFFFF;
B626:
$l10 = (namespace\__loadI32((((((namespace\__loadI32($l10)) + (namespace\__mul32((($l14 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF)));
namespace\__storeI32($l6 + 124, $l10);
$l10 = $l10 >> (24 & 31);
if ((($l10 === 0))) { goto B37; }
$t196 = namespace\__loadF64($l3 + 592);
$l18 = (namespace\__fdiv(((float)$l10), (255.0))) * $t196;
if (((((int)(($l18 > (0.0)))) === 0))) { goto B37; }
namespace\f98($l2, 1094709, 2);
if (((((int)(($l18 < (0.999)))) === 0))) { goto B702; }
$t199 = F897::run($l0, $l1, 1.0, $l18);
F1430::run($l2, $t199);
B702:
F1449::run($l2, ($l6 + 124) & 0xFFFFFFFF);
F1787::run($l2, $l3);
F1435::run($l2, $l9, $l7, $l4);
namespace\f98($l2, 1095567, 4);
B37:
$__bloodpdfEngineG0 = ($l6 + 560) & 0xFFFFFFFF;
}
}
