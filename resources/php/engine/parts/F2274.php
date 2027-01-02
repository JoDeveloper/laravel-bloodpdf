<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2274 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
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
$l5 = ($__bloodpdfEngineG0 - 720) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
F285::run(($l5 + 688) & 0xFFFFFFFF, $l1, $l2, 1230888);
$l6 = 0;
$l7 = 1098293;
if ((((namespace\__loadI328U($l5 + 688)) === 0))) { goto B21; }
namespace\__storeI64($l5 + 680, (namespace\__loadI64($l5 + 712)));
namespace\__storeI64($l5 + 672, (namespace\__loadI64($l5 + 704)));
namespace\__storeI64($l5 + 664, (namespace\__loadI64($l5 + 696)));
namespace\f65(($l5 + 152) & 0xFFFFFFFF, ($l5 + 664) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l5 + 168));
namespace\__storeI64($l5 + 656, $l8);
$l9 = (namespace\__loadI64($l5 + 160));
namespace\__storeI64($l5 + 648, $l9);
namespace\__storeI64($l5 + 640, (namespace\__loadI64($l5 + 152)));
if ((((namespace\__loadI64($l5 + 680)) < 1))) { goto B40; }
namespace\f64(($l5 + 664) & 0xFFFFFFFF);
B40:
$l10 = 0;
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l9) !== 0))) { goto B47; }
if ((($l8 < 1))) { goto B20; }
namespace\f64(($l5 + 640) & 0xFFFFFFFF);
goto B21;
B47:
if (((namespace\__loadI328U($l4)))) { goto B55; }
$l11 = ($l5 + 592) & 0xFFFFFFFF;
$l9 = (namespace\__loadI64($l1 + 152));
$l7 = 0;
$l6 = 26;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === 0))) { goto B64; }
if ((((namespace\__loadI328U((((namespace\__loadI32($l1 + 144)) + $l6) & 0xFFFFFFFF))) !== 1))) { goto B69; }
F285::run(($l5 + 584) & 0xFFFFFFFF, $l1, $l7, 1235160);
if ((((namespace\__loadI328U($l5 + 584)) === 0))) { goto B69; }
namespace\__storeI64($l5 + 632, (namespace\__loadI64($l11 + 16)));
namespace\__storeI64($l5 + 624, (namespace\__loadI64($l11 + 8)));
namespace\__storeI64($l5 + 616, (namespace\__loadI64($l11)));
namespace\f65(($l5 + 128) & 0xFFFFFFFF, ($l5 + 616) & 0xFFFFFFFF);
$l10 = (namespace\__loadI64($l5 + 144));
$l12 = (namespace\__loadI64($l5 + 136));
$l13 = (namespace\__loadI32($l5 + 132));
$l14 = (namespace\__loadI32($l5 + 128));
if ((((namespace\__loadI64($l5 + 632)) < 1))) { goto B93; }
namespace\f64(($l5 + 616) & 0xFFFFFFFF);
B93:
namespace\__storeI32($l5 + 564, $l13);
namespace\__storeI32($l5 + 560, $l14);
namespace\__storeI64($l5 + 576, $l10);
namespace\__storeI64($l5 + 568, $l12);
if (((((($l10 < -6917529027641081856)) ? (((($l10 >> 56) & 255)) & 31) : $l12) === 0))) { goto B104; }
if (((((int)((((F334::run($l3, ($l5 + 560) & 0xFFFFFFFF)) & 255) === 0))) === 0))) { goto B103; }
F338::run($l3, $l14, $l13, $l12, $l10, $l7);
goto B69;
B104:
if ((($l10 < 1))) { goto B69; }
namespace\f64(($l5 + 560) & 0xFFFFFFFF);
goto B69;
B103:
if ((($l10 < 1))) { goto B69; }
namespace\f64(($l5 + 560) & 0xFFFFFFFF);
B69:
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
$l6 = ($l6 + 28) & 0xFFFFFFFF;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
continue 1;
}
B64:
namespace\__storeI328($l4, 1);
B55:
namespace\__zero24($l5 + 536);
namespace\__storeI64($l5 + 512, 0);
namespace\__storeI64($l5 + 520, 0);
namespace\__storeI64($l5 + 528, 0);
F1068::run(($l5 + 488) & 0xFFFFFFFF, ($l5 + 640) & 0xFFFFFFFF);
if ((($l8 < 1))) { goto B137; }
namespace\f64(($l5 + 640) & 0xFFFFFFFF);
B137:
$l14 = ($l5 + 416) & 0xFFFFFFFF;
$l13 = (namespace\__loadI32($l5 + 488));
$l10 = (namespace\__loadI64($l5 + 496));
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l9 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B156; }
$l15 = (namespace\__loadI64($l5 + 520));
if (((($l15 ^ \PHP_INT_MIN) < (64 ^ \PHP_INT_MIN)))) { goto B155; }
if ((((namespace\__loadI64($l5 + 504)) === 0))) { goto B163; }
namespace\f80($l13);
B163:
if (((((int)(((namespace\__loadI64($l5 + 528)) === 0))) === 0))) { goto B150; }
goto B148;
B156:
if ((((namespace\__loadI64($l5 + 504)) === 0))) { goto B174; }
namespace\f80($l13);
B174:
if ((((namespace\__loadI64($l5 + 528)) === 0))) { goto B148; }
goto B150;
B155:
$l16 = (namespace\__loadI64($l5 + 544));
if ((((8191 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B151; }
$l6 = ($l13 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 !== $l9))) { goto B195; }
$l8 = $l10;
$l9 = $l8;
goto B194;
B195:
$l7 = (namespace\__loadI328U($l6));
if ((($l7 === 32))) { goto B193; }
if ((($l7 === 9))) { goto B193; }
if ((($l7 === 10))) { goto B193; }
if ((($l7 === 13))) { goto B193; }
$l8 = $l9;
B194:
$l12 = ((($l10 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? $l8 : $l10;
$l11 = ($l8 & 0xFFFFFFFF);
$l7 = ($l13 + $l11) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 !== $l9))) { goto B219; }
$l9 = $l10;
goto B190;
B219:
$l6 = (namespace\__loadI328U($l7));
if ((($l6 === 32))) { goto B190; }
if ((($l6 === 9))) { goto B190; }
if ((($l6 === 10))) { goto B190; }
if ((($l6 === 13))) { goto B190; }
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
continue 1;
}
B193:
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
continue 1;
}
B190:
if ((!(($l8 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { continue 1; }
if (((((int)(($l10 === 0))) === 0))) { goto B248; }
$l6 = 1299584;
goto B247;
B248:
$l6 = ($l13 + $l11) & 0xFFFFFFFF;
B247:
F2358::run(($l5 + 280) & 0xFFFFFFFF, $l6, (\is_int($v64 = $l9 - $l8) ? $v64 : namespace\__sub64($l9, $l8)));
if ((((namespace\__loadI328U($l5 + 280)) === 0))) { goto B258; }
$l8 = 0;
$l6 = 0;
$l7 = 1098293;
$l12 = 0;
goto B257;
B258:
$l12 = (namespace\__loadI64($l5 + 304));
$l8 = (namespace\__loadI64($l5 + 296));
$l6 = (namespace\__loadI32($l5 + 292));
$l7 = (namespace\__loadI32($l5 + 288));
B257:
namespace\__storeI64($l5 + 472, $l8);
namespace\__storeI32($l5 + 468, $l6);
namespace\__storeI32($l5 + 464, $l7);
namespace\__storeI64($l5 + 480, $l12);
$l8 = (F334::run($l3, ($l5 + 464) & 0xFFFFFFFF));
if ((($l12 < 1))) { goto B283; }
namespace\f64(($l5 + 464) & 0xFFFFFFFF);
B283:
if (((($l8 & 255) !== 1))) { continue 1; }
$l11 = (((($l8 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l12 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
$l6 = (namespace\__loadI32($l5 + 512));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : namespace\__add64($l12, -1));
if ((($l12 === 0))) { goto B294; }
$l7 = (namespace\__loadI32($l6));
$l6 = ($l6 + 4) & 0xFFFFFFFF;
if ((($l7 === $l11))) { continue 2; }
continue 1;
}
B294:
namespace\__storeI32((namespace\f69(($l5 + 512) & 0xFFFFFFFF, 4, 830275353)), $l11);
F285::run(($l5 + 408) & 0xFFFFFFFF, $l1, $l11, 1230864);
if ((((namespace\__loadI328U($l5 + 408)) === 0))) { goto B313; }
namespace\__storeI64($l5 + 456, (namespace\__loadI64($l14 + 16)));
namespace\__storeI64($l5 + 448, (namespace\__loadI64($l14 + 8)));
namespace\__storeI64($l5 + 440, (namespace\__loadI64($l14)));
namespace\f65(($l5 + 104) & 0xFFFFFFFF, ($l5 + 440) & 0xFFFFFFFF);
$l12 = (namespace\__loadI64($l5 + 120));
namespace\__storeI64($l5 + 352, $l12);
$l8 = (namespace\__loadI64($l5 + 112));
namespace\__storeI64($l5 + 344, $l8);
namespace\__storeI64($l5 + 336, (namespace\__loadI64($l5 + 104)));
$l8 = (($l12 < -6917529027641081856)) ? (((($l12 >> 56) & 255)) & 31) : $l8;
if ((($l12 < 1))) { goto B333; }
namespace\f64(($l5 + 336) & 0xFFFFFFFF);
B333:
if ((($l8 === 0))) { goto B338; }
namespace\f65(($l5 + 80) & 0xFFFFFFFF, ($l5 + 440) & 0xFFFFFFFF);
$l12 = (namespace\__loadI64($l5 + 96));
$l8 = (namespace\__loadI64($l5 + 88));
$l6 = (namespace\__loadI32($l5 + 84));
$l7 = (namespace\__loadI32($l5 + 80));
if ((((namespace\__loadI64($l5 + 456)) < 1))) { goto B311; }
$l11 = ($l5 + 440) & 0xFFFFFFFF;
goto B312;
B338:
if ((((namespace\__loadI64($l5 + 456)) < 1))) { goto B313; }
namespace\f64(($l5 + 440) & 0xFFFFFFFF);
B313:
F908::run(($l5 + 56) & 0xFFFFFFFF, $l1, $l11);
namespace\__storeI32($l5 + 316, 0);
namespace\__storeI64($l5 + 328, (namespace\__loadI64($l5 + 72)));
namespace\__storeI64($l5 + 320, (namespace\__loadI64($l5 + 64)));
namespace\__storeI32($l5 + 312, (namespace\__loadI32($l5 + 56)));
namespace\f65(($l5 + 32) & 0xFFFFFFFF, ($l5 + 312) & 0xFFFFFFFF);
$l12 = (namespace\__loadI64($l5 + 48));
$l8 = (namespace\__loadI64($l5 + 40));
$l6 = (namespace\__loadI32($l5 + 36));
$l7 = (namespace\__loadI32($l5 + 32));
if ((((namespace\__loadI64($l5 + 328)) < 1))) { goto B311; }
$l11 = ($l5 + 312) & 0xFFFFFFFF;
B312:
namespace\f64($l11);
B311:
namespace\__storeI32($l5 + 384, $l7);
namespace\__storeI32($l5 + 388, $l6);
namespace\__storeI64($l5 + 392, $l8);
namespace\__storeI64($l5 + 400, $l12);
if (((((($l12 < -6917529027641081856)) ? (((($l12 >> 56) & 255)) & 31) : $l8) !== 0))) { goto B389; }
if ((($l12 < 1))) { continue 1; }
namespace\f64(($l5 + 384) & 0xFFFFFFFF);
continue 1;
B389:
$l6 = (int)(($l16 !== 0));
$l8 = $l6;
if ((namespace\__ltu64(((\is_int($v64 = $l16 + $l8) ? $v64 : namespace\__add64($l16, $l8))), 8192))) { goto B397; }
if ((($l12 < 1))) { goto B402; }
namespace\f64(($l5 + 384) & 0xFFFFFFFF);
B402:
if ((((namespace\__loadI64($l5 + 504)) === 0))) { goto B407; }
namespace\f80($l13);
B407:
if (((((int)(((namespace\__loadI64($l5 + 528)) === 0))) === 0))) { goto B150; }
goto B148;
B397:
$l15 = (\is_int($v64 = 8192 - $l16) ? $v64 : namespace\__sub64(8192, $l16));
$l8 = (\is_int($v64 = $l15 - $l8) ? $v64 : namespace\__sub64($l15, $l8));
if (((($l15 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B152; }
F1068::run(($l5 + 360) & 0xFFFFFFFF, ($l5 + 384) & 0xFFFFFFFF);
if ((($l12 < 1))) { goto B423; }
namespace\f64(($l5 + 384) & 0xFFFFFFFF);
B423:
$l12 = (namespace\__loadI64($l5 + 368));
if (((($l8 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B428; }
if ((($l6 === 0))) { goto B433; }
namespace\f95(($l5 + 536) & 0xFFFFFFFF, 32);
B433:
$l6 = (namespace\__loadI32($l5 + 360));
namespace\f205(($l5 + 536) & 0xFFFFFFFF, (($l12 === 0)) ? 1299584 : $l6, $l12);
if ((((namespace\__loadI64($l5 + 376)) === 0))) { continue 1; }
namespace\f80($l6);
continue 1;
B428:
break;
}
if ((((namespace\__loadI64($l5 + 504)) === 0))) { goto B449; }
namespace\f80($l13);
B449:
if ((((namespace\__loadI64($l5 + 528)) === 0))) { goto B455; }
namespace\f80((namespace\__loadI6432U($l5 + 512)));
B455:
$l6 = (namespace\__loadI32($l5 + 360));
$l7 = ((($l6 - ((((int)(($l16 !== 0))) + (($l16 & 0xFFFFFFFF))) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 8192) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B466; }
$t129 = namespace\__loadI328S($l7);
if (((($t129 >= 0x80000000 ? $t129 - 0x100000000 : $t129) > namespace\__s32(4294967231)))) { goto B465; }
$l7 = ($l7 + 4294967295) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
continue 1;
}
B466:
if (((((int)(((namespace\__loadI64($l5 + 376)) === 0))) === 0))) { goto B149; }
goto B148;
B465:
if ((($l16 === 0))) { goto B484; }
namespace\f95(($l5 + 536) & 0xFFFFFFFF, 32);
B484:
namespace\f205(($l5 + 536) & 0xFFFFFFFF, $l6, $l8);
if ((((namespace\__loadI64($l5 + 376)) === 0))) { goto B148; }
goto B149;
B152:
namespace\f45(415137676, 257);
namespace\__trap();
B151:
if ((((namespace\__loadI64($l5 + 504)) === 0))) { goto B498; }
namespace\f80($l13);
B498:
if ((((namespace\__loadI64($l5 + 528)) === 0))) { goto B148; }
B150:
$l6 = (namespace\__loadI32($l5 + 512));
B149:
namespace\f80($l6);
B148:
$l11 = (namespace\__loadI32($l5 + 536));
$t142 = namespace\__loadI64($l5 + 544);
F225::run(($l5 + 280) & 0xFFFFFFFF, $l11, $t142);
if (((namespace\__loadI328U($l5 + 280)))) { goto B518; }
$l9 = (namespace\__loadI64($l5 + 304));
$l10 = (namespace\__loadI64($l5 + 296));
$l6 = (namespace\__loadI32($l5 + 292));
$l7 = (namespace\__loadI32($l5 + 288));
if (((((int)(((namespace\__loadI64($l5 + 552)) === 0))) === 0))) { goto B517; }
goto B19;
B518:
$l10 = 0;
$l6 = 0;
$l7 = 1098293;
$l9 = 0;
if ((((namespace\__loadI64($l5 + 552)) === 0))) { goto B19; }
B517:
namespace\f80($l11);
goto B19;
B21:
$l10 = 0;
B20:
$l9 = 0;
B19:
namespace\__storeI32($l5 + 256, $l7);
namespace\__storeI32($l5 + 260, $l6);
namespace\__storeI64($l5 + 264, $l10);
namespace\__storeI64($l5 + 272, $l9);
if (((((int)((((($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $l10) === 0))) === 0))) { goto B554; }
if ((($l9 < 1))) { goto B557; }
namespace\f64(($l5 + 256) & 0xFFFFFFFF);
B557:
F285::run(($l5 + 200) & 0xFFFFFFFF, $l1, $l2, 1230864);
$l6 = 0;
$l7 = 1098293;
if ((((namespace\__loadI328U($l5 + 200)) === 0))) { goto B566; }
namespace\__storeI64($l5 + 248, (namespace\__loadI64($l5 + 224)));
namespace\__storeI64($l5 + 240, (namespace\__loadI64($l5 + 216)));
namespace\__storeI64($l5 + 232, (namespace\__loadI64($l5 + 208)));
namespace\f65(($l5 + 8) & 0xFFFFFFFF, ($l5 + 232) & 0xFFFFFFFF);
$l9 = (namespace\__loadI64($l5 + 24));
namespace\__storeI64($l5 + 192, $l9);
$l10 = (namespace\__loadI64($l5 + 16));
namespace\__storeI64($l5 + 184, $l10);
$l11 = (namespace\__loadI32($l5 + 12));
namespace\__storeI32($l5 + 180, $l11);
$l1 = (namespace\__loadI32($l5 + 8));
namespace\__storeI32($l5 + 176, $l1);
if ((((namespace\__loadI64($l5 + 248)) < 1))) { goto B589; }
namespace\f64(($l5 + 232) & 0xFFFFFFFF);
B589:
if (((((($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $l10) === 0))) { goto B595; }
$l7 = $l1;
$l6 = $l11;
goto B554;
B595:
$l10 = 0;
if ((($l9 < 1))) { goto B565; }
namespace\f64(($l5 + 176) & 0xFFFFFFFF);
B566:
$l10 = 0;
B565:
$l9 = 0;
B554:
namespace\__storeI32($l0, $l7);
namespace\__storeI32($l0 + 4, $l6);
namespace\__storeI64($l0 + 8, $l10);
namespace\__storeI64($l0 + 16, $l9);
$__bloodpdfEngineG0 = ($l5 + 720) & 0xFFFFFFFF;
}
}
