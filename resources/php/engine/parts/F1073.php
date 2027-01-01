<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1073 {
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
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0;
$l4 = ($__bloodpdfEngineG0 - 704) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
namespace\f65(($l4 + 256) & 0xFFFFFFFF, $l1);
namespace\__storeI64($l4 + 648, (namespace\__loadI64($l4 + 272)));
namespace\__storeI64($l4 + 640, (namespace\__loadI64($l4 + 264)));
namespace\__storeI64($l4 + 632, (namespace\__loadI64($l4 + 256)));
F884::run(($l4 + 232) & 0xFFFFFFFF, ($l4 + 632) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l4 + 248));
namespace\__storeI64($l4 + 624, $l5);
$l6 = (namespace\__loadI64($l4 + 240));
namespace\__storeI64($l4 + 616, $l6);
namespace\__storeI32($l4 + 612, (namespace\__loadI32($l4 + 236)));
$l7 = (namespace\__loadI32($l4 + 232));
namespace\__storeI32($l4 + 608, $l7);
$l1 = 0;
$l8 = (int)(($l5 < -6917529027641081856));
if ((((($l8) ? (((($l5 >> 56) & 255)) & 31) : $l6) !== 4))) { goto B39; }
$l1 = (int)(((namespace\__loadI32((($l8) ? (($l4 + 608) & 0xFFFFFFFF) : $l7))) === 1701736302));
B39:
if ((($l5 < 1))) { goto B46; }
namespace\f64(($l4 + 608) & 0xFFFFFFFF);
B46:
$l8 = ($l0 + 8) & 0xFFFFFFFF;
if ((($l1 === 0))) { goto B53; }
if ((((namespace\__loadI64($l4 + 648)) < 1))) { goto B56; }
namespace\f64(($l4 + 632) & 0xFFFFFFFF);
B56:
namespace\__zero24($l8);
namespace\__storeI328($l0, 1);
goto B52;
B53:
$l5 = (namespace\__loadI64($l4 + 648));
$t14 = namespace\__loadI64($l4 + 640);
$l6 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t14;
if ((($l6 !== 0))) { goto B68; }
if ((($l5 < 1))) { goto B75; }
namespace\f64(($l4 + 632) & 0xFFFFFFFF);
B75:
namespace\__storeI328($l0, 0);
goto B52;
B68:
namespace\__zero24($l4 + 584);
$l5 = 0;
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B96; }
$t18 = namespace\__loadI32($l4 + 632);
$l10 = (namespace\__loadI64($l4 + 648));
$l1 = (((($l10 < -6917529027641081856)) ? (($l4 + 632) & 0xFFFFFFFF) : $t18) + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === $l5))) { goto B104; }
$l11 = (namespace\__loadI648U($l1));
if ((((32 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B103; }
if (((((((namespace\__shru64(4294981120, $l11)) & 0xFFFFFFFF)) & 1) === 0))) { goto B103; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
continue 1;
}
B104:
if ((($l10 >= 1))) { goto B94; }
goto B93;
B103:
$t25 = namespace\__loadI64($l4 + 592);
if ((((31 ^ \PHP_INT_MIN) < ($t25 ^ \PHP_INT_MIN)))) { goto B95; }
$l10 = ((($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l5;
$l11 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l12 = (int)(!(($l11 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)));
if (($l12)) { goto B90; }
$l7 = (namespace\__loadI328U($l1));
if ((($l7 === 40))) { goto B91; }
if ((($l7 > 32))) { goto B138; }
if (((((namespace\__shru64(4294981120, $l7)) & 0xFFFFFFFF)) & 1)) { goto B91; }
B138:
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
continue 1;
}
B96:
if ((((namespace\__loadI64($l4 + 648)) < 1))) { goto B93; }
goto B94;
B95:
if ((($l10 < 1))) { goto B92; }
B94:
namespace\f64(($l4 + 632) & 0xFFFFFFFF);
B93:
if ((((namespace\__loadI64($l4 + 592)) !== 0))) { goto B92; }
if ((((namespace\__loadI64($l4 + 600)) === 0))) { goto B162; }
namespace\f85((namespace\__loadI6432U($l4 + 584)));
B162:
namespace\__storeI328($l0, 0);
goto B52;
B92:
namespace\__storeI328($l0, 1);
namespace\__storeI64($l8, (namespace\__loadI64($l4 + 584)));
namespace\__storeI64($l8 + 8, (namespace\__loadI64($l4 + 592)));
namespace\__storeI64($l8 + 16, (namespace\__loadI64($l4 + 600)));
goto B52;
B91:
$l10 = $l11;
B90:
namespace\f67(($l4 + 208) & 0xFFFFFFFF, ($l4 + 632) & 0xFFFFFFFF, $l5, $l10);
$l5 = (namespace\__loadI64($l4 + 224));
namespace\__storeI64($l4 + 480, $l5);
namespace\__storeI64($l4 + 472, (namespace\__loadI64($l4 + 216)));
namespace\__storeI64($l4 + 464, (namespace\__loadI64($l4 + 208)));
F884::run(($l4 + 184) & 0xFFFFFFFF, ($l4 + 464) & 0xFFFFFFFF);
$l11 = (namespace\__loadI64($l4 + 200));
namespace\__storeI64($l4 + 576, $l11);
namespace\__storeI64($l4 + 568, (namespace\__loadI64($l4 + 192)));
namespace\__storeI64($l4 + 560, (namespace\__loadI64($l4 + 184)));
if ((($l5 < 1))) { goto B199; }
namespace\f64(($l4 + 464) & 0xFFFFFFFF);
B199:
if (($l12)) { goto B205; }
$t51 = namespace\__loadI32($l4 + 632);
$l7 = (((namespace\__loadI64($l4 + 648)) < -6917529027641081856)) ? (($l4 + 632) & 0xFFFFFFFF) : $t51;
if ((((namespace\__loadI328U((($l7 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF))) === 40))) { goto B204; }
B205:
if ((($l11 < 1))) { goto B215; }
namespace\f64(($l4 + 560) & 0xFFFFFFFF);
B215:
if ((((namespace\__loadI64($l4 + 600)) === 0))) { goto B220; }
namespace\f85((namespace\__loadI6432U($l4 + 584)));
B220:
if ((((namespace\__loadI64($l4 + 648)) < 1))) { goto B227; }
namespace\f64(($l4 + 632) & 0xFFFFFFFF);
B227:
namespace\__storeI328($l0, 0);
goto B52;
B204:
$l1 = 1;
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l5 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 === 0))) { goto B239; }
if ((!(($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B239; }
$t64 = ((namespace\__loadI328U((($l7 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF))) + 4294967256) & 0xFFFFFFFF;
if ($t64 === 0) { goto B248; } elseif ($t64 === 1) { goto B247; } else { goto B246; }
B248:
$l1 = ($l1 + 1) & 0xFFFFFFFF;
if (($l1)) { goto B246; }
namespace\f45(980890993, 150);
namespace\__trap();
B247:
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
B246:
$l5 = namespace\__add64($l5, (((int)(($l1 !== 0)))));
continue 1;
}
B239:
namespace\f67(($l4 + 160) & 0xFFFFFFFF, ($l4 + 632) & 0xFFFFFFFF, $l10, $l5);
namespace\__storeI64($l4 + 456, (namespace\__loadI64($l4 + 176)));
namespace\__storeI64($l4 + 448, (namespace\__loadI64($l4 + 168)));
namespace\__storeI64($l4 + 440, (namespace\__loadI64($l4 + 160)));
namespace\f65(($l4 + 136) & 0xFFFFFFFF, ($l4 + 440) & 0xFFFFFFFF);
$l10 = (namespace\__loadI64($l4 + 152));
$l13 = (namespace\__loadI64($l4 + 144));
$l1 = (namespace\__loadI32($l4 + 140));
$l7 = (namespace\__loadI32($l4 + 136));
if ((((namespace\__loadI64($l4 + 456)) < 1))) { goto B281; }
namespace\f64(($l4 + 440) & 0xFFFFFFFF);
B281:
namespace\__storeI64($l4 + 552, $l10);
namespace\__storeI64($l4 + 544, $l13);
namespace\__storeI32($l4 + 540, $l1);
namespace\__storeI32($l4 + 536, $l7);
$l10 = ((int)((($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))));
$l1 = (namespace\f63(1228872, ($l4 + 560) & 0xFFFFFFFF));
if ((($l11 < 1))) { goto B294; }
namespace\f64(($l4 + 560) & 0xFFFFFFFF);
B294:
$l5 = (\is_int($v64 = $l5 + $l10) ? $v64 : namespace\__add64($l5, $l10));
$t77 = $l1;
if ($t77 === 0) { goto B317; } elseif ($t77 === 1) { goto B317; } elseif ($t77 === 2) { goto B317; } elseif ($t77 === 3) { goto B317; } elseif ($t77 === 4) { goto B317; } elseif ($t77 === 5) { goto B317; } elseif ($t77 === 6) { goto B317; } elseif ($t77 === 7) { goto B315; } elseif ($t77 === 8) { goto B314; } elseif ($t77 === 9) { goto B316; } else { goto B313; }
B317:
namespace\f65(($l4 + 64) & 0xFFFFFFFF, ($l4 + 536) & 0xFFFFFFFF);
$l11 = (namespace\__loadI64($l4 + 80));
namespace\__storeI64($l4 + 696, $l11);
$l10 = (namespace\__loadI64($l4 + 72));
namespace\__storeI64($l4 + 688, $l10);
namespace\__storeI64($l4 + 680, (namespace\__loadI64($l4 + 64)));
$l10 = (($l11 < -6917529027641081856)) ? (((($l11 >> 56) & 255)) & 31) : $l10;
if ((($l10 !== 0))) { goto B330; }
$l10 = 1;
$l13 = 4607182418800017408;
if ((($l11 < 1))) { goto B300; }
namespace\f64(($l4 + 680) & 0xFFFFFFFF);
goto B300;
B330:
if (((namespace\f885(($l4 + 680) & 0xFFFFFFFF, 1246968)) & 1)) { goto B302; }
F887::run(($l4 + 48) & 0xFFFFFFFF, ($l4 + 680) & 0xFFFFFFFF);
$l13 = (namespace\__loadI64($l4 + 56));
$l10 = (namespace\__loadI64($l4 + 48));
if ((((namespace\__loadI64($l4 + 696)) >= 1))) { goto B301; }
goto B300;
B316:
namespace\f931(($l4 + 512) & 0xFFFFFFFF, ($l4 + 536) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 552)) < 1))) { goto B355; }
namespace\f64(($l4 + 536) & 0xFFFFFFFF);
B355:
$l11 = 0;
namespace\__zero24($l4 + 488);
$l14 = (namespace\__loadI64($l4 + 528));
$l13 = (namespace\__loadI64($l4 + 520));
$l7 = (namespace\__loadI32($l4 + 512));
$l12 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = ($l7 + (namespace\__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === $l11))) { goto B372; }
F1080::run(($l4 + 120) & 0xFFFFFFFF, $l1, $l3);
if ((((namespace\__loadI64($l4 + 120)) !== 1))) { goto B381; }
$l10 = (namespace\__loadI64($l4 + 128));
namespace\__storeI64((namespace\f74(($l4 + 488) & 0xFFFFFFFF, 8, 1961781987)), $l10);
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
B381:
break;
}
$l10 = (F1098::run($l1, $l2));
if (((($l10 & 255) !== 1))) { goto B395; }
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l12 = (((($l10 >> 8) & 72057594037927935)) & 0xFFFFFFFF);
continue 1;
B395:
break;
}
namespace\f346($l7, $l13, $l14);
if ((((namespace\__loadI64($l4 + 504)) === 0))) { goto B407; }
namespace\f85((namespace\__loadI6432U($l4 + 488)));
B407:
if ((((namespace\__loadI64($l4 + 600)) === 0))) { goto B414; }
namespace\f85((namespace\__loadI6432U($l4 + 584)));
B414:
if ((((namespace\__loadI64($l4 + 648)) < 1))) { goto B421; }
namespace\f64(($l4 + 632) & 0xFFFFFFFF);
B421:
namespace\__storeI328($l0, 0);
goto B52;
B372:
namespace\f346($l7, $l13, $l14);
$l11 = (namespace\__loadI64($l4 + 496));
if (((($l11 & 281474976710654) === 2))) { goto B431; }
if ((((namespace\__loadI64($l4 + 504)) === 0))) { goto B436; }
namespace\f85((namespace\__loadI6432U($l4 + 488)));
B436:
if ((((namespace\__loadI64($l4 + 600)) === 0))) { goto B443; }
namespace\f85((namespace\__loadI6432U($l4 + 584)));
B443:
if ((((namespace\__loadI64($l4 + 648)) < 1))) { goto B450; }
namespace\f64(($l4 + 632) & 0xFFFFFFFF);
B450:
namespace\__storeI328($l0, 0);
goto B52;
B431:
$l15 = 0.0;
if (((($l11 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN)))) { goto B460; }
$l15 = (namespace\__loadF64((((namespace\__loadI32($l4 + 488)) + 16) & 0xFFFFFFFF)));
if (((((int)(($l15 >= (0.0)))) === 0))) { goto B463; }
if ((($l15 != (0.0)))) { goto B460; }
B463:
$l15 = 0.0;
B460:
if ((($l9 > 7))) { goto B474; }
$l1 = (namespace\__loadI32($l4 + 488));
$l16 = (namespace\__loadF64((($l1 + 8) & 0xFFFFFFFF)));
$l17 = (namespace\__loadF64($l1));
if ((((namespace\__loadI64($l4 + 504)) === 0))) { goto B483; }
namespace\f85($l1);
B483:
$l9 = ($l9 + 1) & 0xFFFFFFFF;
namespace\__storeI32($l4 + 312, $l12);
namespace\__storeF64($l4 + 304, $l15);
namespace\__storeF64($l4 + 296, $l16);
namespace\__storeF64($l4 + 288, $l17);
namespace\__storeI328($l4 + 280, 9);
F2069::run(($l4 + 584) & 0xFFFFFFFF, ($l4 + 280) & 0xFFFFFFFF);
continue 1;
B474:
if ((((namespace\__loadI64($l4 + 504)) === 0))) { continue 1; }
namespace\f85((namespace\__loadI6432U($l4 + 488)));
continue 1;
B315:
$l11 = (namespace\__loadI64($l4 + 552));
$t134 = namespace\__loadI64($l4 + 544);
if (((((($l11 < -6917529027641081856)) ? (((($l11 >> 56) & 255)) & 31) : $t134) === 0))) { goto B306; }
F883::run(($l4 + 88) & 0xFFFFFFFF, ($l4 + 536) & 0xFFFFFFFF);
$l10 = (namespace\__loadI64($l4 + 96));
$l11 = (namespace\__loadI64($l4 + 88));
if ((((namespace\__loadI64($l4 + 552)) >= 1))) { goto B305; }
goto B304;
B314:
$l11 = (namespace\__loadI64($l4 + 552));
$t141 = namespace\__loadI64($l4 + 544);
if (((((($l11 < -6917529027641081856)) ? (((($l11 >> 56) & 255)) & 31) : $t141) === 0))) { goto B312; }
F1080::run(($l4 + 104) & 0xFFFFFFFF, ($l4 + 536) & 0xFFFFFFFF, $l3);
$l10 = (namespace\__loadI64($l4 + 112));
$l11 = (namespace\__loadI64($l4 + 104));
if ((((namespace\__loadI64($l4 + 552)) >= 1))) { goto B311; }
goto B310;
B313:
if ((((namespace\__loadI64($l4 + 552)) < 1))) { goto B535; }
namespace\f64(($l4 + 536) & 0xFFFFFFFF);
B535:
if ((((namespace\__loadI64($l4 + 600)) === 0))) { goto B541; }
namespace\f85((namespace\__loadI6432U($l4 + 584)));
B541:
if ((((namespace\__loadI64($l4 + 648)) < 1))) { goto B548; }
namespace\f64(($l4 + 632) & 0xFFFFFFFF);
B548:
namespace\__storeI328($l0, 0);
goto B52;
B312:
$l15 = 0.0;
if ((($l11 < 1))) { goto B309; }
namespace\f64(($l4 + 536) & 0xFFFFFFFF);
goto B309;
B311:
namespace\f64(($l4 + 536) & 0xFFFFFFFF);
B310:
if ((($l11 !== 1))) { goto B307; }
$l15 = \unpack('e', \pack('q', $l10))[1];
if ((($l15 < (0.0)))) { goto B308; }
B309:
namespace\__storeF64($l4 + 328, $l15);
namespace\__storeI328($l4 + 320, 8);
F2069::run(($l4 + 584) & 0xFFFFFFFF, ($l4 + 320) & 0xFFFFFFFF);
continue 1;
B308:
if ((((namespace\__loadI64($l4 + 600)) === 0))) { goto B576; }
namespace\f85((namespace\__loadI6432U($l4 + 584)));
B576:
if ((((namespace\__loadI64($l4 + 648)) < 1))) { goto B583; }
namespace\f64(($l4 + 632) & 0xFFFFFFFF);
B583:
namespace\__storeI328($l0, 0);
goto B52;
B307:
if ((((namespace\__loadI64($l4 + 600)) === 0))) { goto B592; }
namespace\f85((namespace\__loadI6432U($l4 + 584)));
B592:
if ((((namespace\__loadI64($l4 + 648)) < 1))) { goto B599; }
namespace\f64(($l4 + 632) & 0xFFFFFFFF);
B599:
namespace\__storeI328($l0, 0);
goto B52;
B306:
$l10 = 0;
if ((($l11 < 1))) { goto B303; }
namespace\f64(($l4 + 536) & 0xFFFFFFFF);
goto B303;
B305:
namespace\f64(($l4 + 536) & 0xFFFFFFFF);
B304:
if ((($l11 === 1))) { goto B303; }
if ((((namespace\__loadI64($l4 + 600)) === 0))) { goto B618; }
namespace\f85((namespace\__loadI6432U($l4 + 584)));
B618:
if ((((namespace\__loadI64($l4 + 648)) < 1))) { goto B625; }
namespace\f64(($l4 + 632) & 0xFFFFFFFF);
B625:
namespace\__storeI328($l0, 0);
goto B52;
B303:
namespace\__storeI64($l4 + 368, $l10);
namespace\__storeI328($l4 + 360, 7);
F2069::run(($l4 + 584) & 0xFFFFFFFF, ($l4 + 360) & 0xFFFFFFFF);
continue 1;
B302:
namespace\f67(($l4 + 24) & 0xFFFFFFFF, ($l4 + 680) & 0xFFFFFFFF, 0, (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1)));
$l11 = (namespace\__loadI64($l4 + 40));
namespace\__storeI64($l4 + 672, $l11);
namespace\__storeI64($l4 + 664, (namespace\__loadI64($l4 + 32)));
namespace\__storeI64($l4 + 656, (namespace\__loadI64($l4 + 24)));
if ((((namespace\__loadI64($l4 + 696)) < 1))) { goto B647; }
namespace\f64(($l4 + 680) & 0xFFFFFFFF);
B647:
F887::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 656) & 0xFFFFFFFF);
$l18 = (namespace\__loadI64($l4 + 16));
$l14 = (namespace\__loadI64($l4 + 8));
if ((($l11 < 1))) { goto B658; }
namespace\f64(($l4 + 656) & 0xFFFFFFFF);
B658:
$l10 = 0;
$l13 = 0;
if ((($l14 !== 1))) { goto B300; }
$l13 = \unpack('q', \pack('e', (namespace\__fdiv((\unpack('e', \pack('q', $l18))[1]), (100.0)))))[1];
$l10 = 1;
goto B300;
B301:
namespace\f64(($l4 + 680) & 0xFFFFFFFF);
B300:
if ((((namespace\__loadI64($l4 + 552)) < 1))) { goto B673; }
namespace\f64(($l4 + 536) & 0xFFFFFFFF);
B673:
if ((($l10 !== 1))) { goto B687; }
$l15 = \unpack('e', \pack('q', $l13))[1];
if (((((int)(($l15 < (0.0)))) === 0))) { goto B690; }
if ((((namespace\__loadI64($l4 + 600)) === 0))) { goto B694; }
namespace\f85((namespace\__loadI6432U($l4 + 584)));
B694:
if ((((namespace\__loadI64($l4 + 648)) < 1))) { goto B701; }
namespace\f64(($l4 + 632) & 0xFFFFFFFF);
B701:
namespace\__storeI328($l0, 0);
goto B52;
B690:
$l7 = 0;
$l16 = (namespace\f374($l15, 0.0, 1.0));
$t193 = $l1;
if ($t193 === 0) { goto B679; } elseif ($t193 === 1) { goto B680; } elseif ($t193 === 2) { goto B682; } elseif ($t193 === 3) { goto B683; } elseif ($t193 === 4) { goto B684; } elseif ($t193 === 5) { goto B685; } else { goto B686; }
B687:
if ((((namespace\__loadI64($l4 + 600)) === 0))) { goto B716; }
namespace\f85((namespace\__loadI6432U($l4 + 584)));
B716:
if ((((namespace\__loadI64($l4 + 648)) < 1))) { goto B723; }
namespace\f64(($l4 + 632) & 0xFFFFFFFF);
B723:
namespace\__storeI328($l0, 0);
goto B52;
B686:
$l7 = 6;
goto B681;
B685:
$l7 = 5;
goto B679;
B684:
$l7 = 4;
goto B679;
B683:
$l7 = 3;
goto B681;
B682:
$l7 = 2;
B681:
$l16 = $l15;
goto B679;
B680:
$l7 = 1;
B679:
namespace\__storeF64($l4 + 408, $l16);
namespace\__storeI328($l4 + 400, $l7);
F2069::run(($l4 + 584) & 0xFFFFFFFF, ($l4 + 400) & 0xFFFFFFFF);
continue 1;
}
B52:
$__bloodpdfEngineG0 = ($l4 + 704) & 0xFFFFFFFF;
}
}
