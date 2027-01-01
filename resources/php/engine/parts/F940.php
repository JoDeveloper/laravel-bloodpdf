<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F940 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l5 = ($__bloodpdfEngineG0 - 656) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = 0;
namespace\__zero24($l5 + 632);
namespace\__storeI64($l5 + 608, 0);
namespace\__storeI64($l5 + 616, 0);
namespace\__storeI64($l5 + 624, 0);
namespace\__storeI64($l5 + 584, 0);
namespace\__storeI64($l5 + 592, 0);
namespace\__storeI64($l5 + 600, 0);
namespace\__storeI64($l5 + 560, 0);
namespace\__storeI64($l5 + 568, 0);
namespace\__storeI64($l5 + 576, 0);
namespace\__storeI64($l5 + 536, 0);
namespace\__storeI64($l5 + 544, 0);
namespace\__storeI64($l5 + 552, 0);
namespace\__zero24($l5 + 512);
namespace\__zero24($l5 + 488);
namespace\__storeI64($l5 + 480, 0);
namespace\__storeI328($l5 + 479, 0);
namespace\__storeI64($l5 + 448, 0);
namespace\__storeI64($l5 + 456, 0);
namespace\__storeI64($l5 + 464, 0);
namespace\__storeI64($l5 + 424, 0);
namespace\__storeI64($l5 + 432, 0);
namespace\__storeI64($l5 + 440, 0);
namespace\__storeI64($l5 + 400, 0);
namespace\__storeI64($l5 + 408, 0);
namespace\__storeI64($l5 + 416, 0);
namespace\__storeI64($l5 + 376, 0);
namespace\__storeI64($l5 + 384, 0);
namespace\__storeI64($l5 + 392, 0);
namespace\__zero24($l5 + 352);
namespace\__storeI64($l5 + 336, 0);
namespace\__storeI64($l5 + 344, 0);
namespace\__storeI64($l5 + 328, 0);
namespace\__storeI64($l5 + 320, 0);
F938::run(($l5 + 48) & 0xFFFFFFFF, $l1, $l2, 1);
if ((((namespace\__loadI648U($l5 + 48)) === 0))) { goto B68; }
$l7 = $l2 | 2147483648;
$l6 = 0;
$l8 = 0;
goto B67;
B68:
$l8 = 1;
B67:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$t2 = $l8;
if ($t2 === 0) { goto B82; } elseif ($t2 === 1) { goto B81; } else { goto B81; }
B82:
namespace\f133(($l5 + 320) & 0xFFFFFFFF, $l7);
$l8 = 1;
continue 1;
B81:
if ((($l6 === $l4))) { goto B91; }
$l7 = (namespace\__loadI32((($l3 + (((($l6 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
goto B90;
B91:
F938::run(($l5 + 32) & 0xFFFFFFFF, $l1, $l2, 0);
if ((((namespace\__loadI648U($l5 + 32)) === 0))) { goto B100; }
namespace\f133(($l5 + 320) & 0xFFFFFFFF, $l2 | 3221225472);
B100:
$l9 = ($l1 + 1472) & 0xFFFFFFFF;
$l6 = 0;
$l10 = (namespace\__loadI64($l5 + 328));
$l11 = ($l5 + 91) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === $l10))) { goto B128; }
$l4 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l8 = (namespace\__loadI32((((namespace\__loadI32($l5 + 320)) + (((($l6 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if (((($l8 >= 0x80000000 ? $l8 - 0x100000000 : $l8) >= namespace\__s32(4294967295)))) { goto B127; }
namespace\f133(($l5 + 376) & 0xFFFFFFFF, $l8);
$l6 = $l4;
continue 1;
B128:
if ((((namespace\__loadI64($l5 + 336)) === 0))) { goto B141; }
namespace\f85((namespace\__loadI6432U($l5 + 320)));
B141:
F2440::run($l1, ($l5 + 376) & 0xFFFFFFFF, ($l5 + 344) & 0xFFFFFFFF, ($l5 + 352) & 0xFFFFFFFF, ($l5 + 424) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l5 + 392)) === 0))) { goto B149; }
namespace\f85((namespace\__loadI6432U($l5 + 376)));
B149:
namespace\__zero24($l5 + 224);
$l4 = (namespace\__loadI64($l5 + 464));
$l10 = (namespace\__loadI64($l5 + 456));
$l6 = $l10;
$l7 = (namespace\__loadI32($l5 + 448));
$l8 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B126; }
namespace\__copy($__bloodpdfEngineM, ($l5 + 184) & 0xFFFFFFFF, $l8, 40);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l8 = ($l8 + 40) & 0xFFFFFFFF;
F2441::run(($l5 + 224) & 0xFFFFFFFF, ($l5 + 184) & 0xFFFFFFFF);
continue 1;
}
B127:
$l12 = (namespace\__loadI64($l1 + 1624));
$l13 = $l8;
if ((!(($l13 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B125; }
$l6 = $l4;
$l2 = (namespace\__loadI32($l1 + 1616));
$l7 = ($l2 + ((($l8 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t26 = ((namespace\__loadI328U((($l7 + 26) & 0xFFFFFFFF))) + 4294967295) & 0xFFFFFFFF;
if ($t26 === 0) { goto B184; } elseif ($t26 === 1) { goto B185; } else { continue 1; }
B185:
namespace\f133(($l5 + 376) & 0xFFFFFFFF, $l8);
$l6 = $l4;
continue 1;
B184:
F873::run(($l5 + 8) & 0xFFFFFFFF, $l9, $l8);
$l14 = (namespace\__loadI64($l5 + 24));
namespace\__storeI64($l5 + 312, $l14);
$l6 = (namespace\__loadI64($l5 + 16));
namespace\__storeI64($l5 + 304, $l6);
namespace\__storeI32($l5 + 300, (namespace\__loadI32($l5 + 12)));
$l3 = (namespace\__loadI32($l5 + 8));
namespace\__storeI32($l5 + 296, $l3);
if (((((F1353::run(($l5 + 296) & 0xFFFFFFFF)) & 1) === 0))) { goto B209; }
$l6 = $l4;
if ((($l14 < 1))) { continue 1; }
namespace\f64(($l5 + 296) & 0xFFFFFFFF);
$l6 = $l4;
continue 1;
B209:
$l15 = 0;
$l16 = (namespace\__loadI64($l1 + 1424));
if ((!(($l13 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B221; }
$l15 = (namespace\__loadI32((((namespace\__loadI32($l1 + 1416)) + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B221:
$l13 = (namespace\__loadI64($l1 + 264));
if ((!(($l15 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B124; }
$l17 = (namespace\__loadI32($l1 + 256));
$l18 = ($l17 + ((($l15 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l19 = (namespace\__loadI328U($l18 + 3035));
if ((($l19 !== 20))) { goto B234; }
$l6 = $l4;
if ((($l14 < 1))) { continue 1; }
namespace\f64(($l5 + 296) & 0xFFFFFFFF);
$l6 = $l4;
continue 1;
B234:
$l20 = (int)(($l14 < -6917529027641081856));
$l6 = ($l20) ? (((($l14 >> 56) & 255)) & 31) : $l6;
if ((($l6 !== 7))) { goto B251; }
if ((((namespace\f21(($l20) ? (($l5 + 296) & 0xFFFFFFFF) : $l3, 1054473, 7)) === 0))) { goto B250; }
if ((($l19 === 17))) { goto B250; }
$t48 = ($l19 + 4294967281) & 0xFFFFFFFF;
if ($t48 === 0) { goto B119; } elseif ($t48 === 1) { goto B121; } else { goto B115; }
B251:
if ((($l19 !== 17))) { goto B249; }
B250:
if ((($l14 < 1))) { goto B267; }
namespace\f64(($l5 + 296) & 0xFFFFFFFF);
B267:
namespace\__storeI32((namespace\f74(($l5 + 632) & 0xFFFFFFFF, 4, 2714198241)), $l8);
$l6 = $l4;
continue 1;
B249:
if ((($l6 === 8))) { goto B122; }
if ((($l19 === 16))) { goto B121; }
if ((($l6 === 3))) { goto B123; }
goto B120;
B126:
$l6 = (namespace\__loadI64(0 + 1298456));
$l12 = $l6 & 4294967295;
namespace\__storeI64(0 + 1298456, ((($l12 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1)))) | ($l6 & -4294967296));
F954::run($l7, ($l7) ? ((($l4 === 0)) ? $l10 : 0) : $l10, $l4);
namespace\__storeI6432(0 + 1298456, $l6);
$l4 = (namespace\__loadI64($l5 + 440));
$l10 = (namespace\__loadI64($l5 + 432));
$l6 = $l10;
$l7 = (namespace\__loadI32($l5 + 424));
$l8 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B299; }
namespace\__copy($__bloodpdfEngineM, ($l5 + 144) & 0xFFFFFFFF, $l8, 40);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l8 = ($l8 + 40) & 0xFFFFFFFF;
F2441::run(($l5 + 224) & 0xFFFFFFFF, ($l5 + 144) & 0xFFFFFFFF);
continue 1;
}
B299:
$l6 = (namespace\__loadI64(0 + 1298456));
$l12 = $l6 & 4294967295;
namespace\__storeI64(0 + 1298456, ((($l12 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1)))) | ($l6 & -4294967296));
F954::run($l7, ($l7) ? ((($l4 === 0)) ? $l10 : 0) : $l10, $l4);
namespace\__storeI6432(0 + 1298456, $l6);
$l4 = (namespace\__loadI64($l5 + 416));
$l10 = (namespace\__loadI64($l5 + 408));
$l6 = $l10;
$l7 = (namespace\__loadI32($l5 + 400));
$l8 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B325; }
namespace\__copy($__bloodpdfEngineM, ($l5 + 104) & 0xFFFFFFFF, $l8, 40);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l8 = ($l8 + 40) & 0xFFFFFFFF;
F2441::run(($l5 + 224) & 0xFFFFFFFF, ($l5 + 104) & 0xFFFFFFFF);
continue 1;
}
B325:
$l6 = (namespace\__loadI64(0 + 1298456));
$l12 = $l6 & 4294967295;
namespace\__storeI64(0 + 1298456, ((($l12 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1)))) | ($l6 & -4294967296));
F954::run($l7, ($l7) ? ((($l4 === 0)) ? $l10 : 0) : $l10, $l4);
namespace\__storeI6432(0 + 1298456, $l6);
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l5 + 608)));
namespace\__storeI64($l0 + 32, (namespace\__loadI64($l5 + 616)));
namespace\__storeI64($l0 + 40, (namespace\__loadI64($l5 + 624)));
namespace\__storeI64($l0 + 48, (namespace\__loadI64($l5 + 584)));
namespace\__storeI64($l0 + 56, (namespace\__loadI64($l5 + 592)));
namespace\__storeI64($l0 + 64, (namespace\__loadI64($l5 + 600)));
namespace\__storeI64($l0 + 72, (namespace\__loadI64($l5 + 560)));
namespace\__storeI64($l0 + 80, (namespace\__loadI64($l5 + 568)));
namespace\__storeI64($l0 + 88, (namespace\__loadI64($l5 + 576)));
namespace\__storeI64($l0 + 112, (namespace\__loadI64($l5 + 552)));
namespace\__storeI64($l0 + 104, (namespace\__loadI64($l5 + 544)));
namespace\__storeI64($l0 + 96, (namespace\__loadI64($l5 + 536)));
namespace\__storeI64($l0 + 120, (namespace\__loadI64($l5 + 512)));
namespace\__storeI64($l0 + 128, (namespace\__loadI64($l5 + 520)));
namespace\__storeI64($l0 + 136, (namespace\__loadI64($l5 + 528)));
namespace\__storeI64($l0 + 168, (namespace\__loadI64($l5 + 224)));
namespace\__storeI64($l0 + 176, (namespace\__loadI64($l5 + 232)));
namespace\__storeI64($l0 + 184, (namespace\__loadI64($l5 + 240)));
$l8 = (namespace\__loadI328U($l5 + 479));
namespace\__storeI64($l0 + 208, (namespace\__loadI64($l5 + 368)));
namespace\__storeI64($l0 + 200, (namespace\__loadI64($l5 + 360)));
namespace\__storeI64($l0 + 192, (namespace\__loadI64($l5 + 352)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l5 + 648)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l5 + 640)));
namespace\__storeI64($l0, (namespace\__loadI64($l5 + 632)));
namespace\__storeI64($l0 + 160, (namespace\__loadI64($l5 + 504)));
namespace\__storeI64($l0 + 152, (namespace\__loadI64($l5 + 496)));
namespace\__storeI64($l0 + 144, (namespace\__loadI64($l5 + 488)));
namespace\__storeI64($l0 + 216, (namespace\__loadI64($l5 + 344)));
namespace\__storeI328($l0 + 224, $l8);
$__bloodpdfEngineG0 = ($l5 + 656) & 0xFFFFFFFF;
return;
B125:
namespace\f48(1357099120, 87);
namespace\__trap();
B124:
namespace\f48(1357099120, 136);
namespace\__trap();
B123:
if ((((namespace\f21(($l20) ? (($l5 + 296) & 0xFFFFFFFF) : $l3, 1055423, 3)) === 0))) { goto B119; }
if ((($l19 === 15))) { goto B119; }
goto B114;
B122:
if ((((namespace\__loadI64((($l20) ? (($l5 + 296) & 0xFFFFFFFF) : $l3))) === 8103505641675190115))) { goto B121; }
if ((($l19 !== 16))) { goto B120; }
B121:
if ((($l14 < 1))) { goto B424; }
namespace\f64(($l5 + 296) & 0xFFFFFFFF);
B424:
$l7 = ($l7 + 4) & 0xFFFFFFFF;
$l21 = ($l13 & 0xFFFFFFFF);
$l22 = (namespace\__loadI328U($l18 + 3041));
$l23 = 0;
$l13 = (namespace\__loadI64($l5 + 480));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l7 = (namespace\__loadI32($l7));
if ((($l7 === 4294967295))) { goto B436; }
$l6 = $l7;
if ((!(($l6 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B118; }
$l3 = 0;
if ((!(($l6 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B447; }
$l3 = (namespace\__loadI32((((namespace\__loadI32($l1 + 1416)) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B447:
if ((($l3 >= $l21))) { goto B117; }
$l19 = ($l2 + ((($l7 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l19 + 26) & 0xFFFFFFFF))) !== 1))) { goto B456; }
$l20 = ($l17 + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((F483::run($l9, $l7, 1239032)) & 1)) { goto B462; }
if ((((namespace\__loadI328U($l20 + 3035)) !== 15))) { goto B456; }
B462:
$l23 = 1;
$l24 = 1;
if (((($l22 & 255) === 2))) { goto B472; }
$l24 = (int)(((namespace\__loadI328U($l20 + 3041)) === 2));
B472:
F2442::run($l9, $l7, $l20, $l3, $l24, 1, ($l5 + 480) & 0xFFFFFFFF, ($l5 + 512) & 0xFFFFFFFF, ($l5 + 608) & 0xFFFFFFFF, ($l5 + 584) & 0xFFFFFFFF, ($l5 + 560) & 0xFFFFFFFF, ($l5 + 536) & 0xFFFFFFFF, ($l5 + 479) & 0xFFFFFFFF);
B456:
$l7 = ($l19 + 8) & 0xFFFFFFFF;
continue 1;
}
B436:
if (($l23 & 1)) { goto B484; }
F2442::run($l9, $l8, $l18, $l15, (int)((($l22 & 255) === 2)), 0, ($l5 + 480) & 0xFFFFFFFF, ($l5 + 512) & 0xFFFFFFFF, ($l5 + 608) & 0xFFFFFFFF, ($l5 + 584) & 0xFFFFFFFF, ($l5 + 560) & 0xFFFFFFFF, ($l5 + 536) & 0xFFFFFFFF, ($l5 + 479) & 0xFFFFFFFF);
B484:
$l6 = (namespace\__loadI64($l5 + 480));
$l12 = (\is_int($v64 = $l6 - $l13) ? $v64 : namespace\__sub64($l6, $l13));
if (((($l6 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B116; }
$l6 = $l4;
if ((($l12 === 0))) { continue 1; }
$l8 = (namespace\f74(($l5 + 488) & 0xFFFFFFFF, 24, 2714198241));
namespace\__storeI32($l8 + 16, $l15);
namespace\__storeI64($l8 + 8, $l12);
namespace\__storeI64($l8, $l13);
if (((F949::run($l18)) & 1)) { goto B502; }
$l8 = (F943::run($l18));
if (((($l22 & 255) === 2))) { goto B502; }
$l6 = $l4;
if (((($l8 & 1) === 0))) { continue 1; }
B502:
namespace\__storeI328($l5 + 479, 1);
$l6 = $l4;
continue 1;
B120:
if ((($l19 !== 15))) { goto B115; }
B119:
if ((($l14 < 1))) { goto B521; }
namespace\f64(($l5 + 296) & 0xFFFFFFFF);
B521:
$t131 = namespace\__loadI328U($l18 + 3041);
F2442::run($l9, $l8, $l18, $l15, (int)(($t131 === 2)), 1, ($l5 + 480) & 0xFFFFFFFF, ($l5 + 512) & 0xFFFFFFFF, ($l5 + 608) & 0xFFFFFFFF, ($l5 + 584) & 0xFFFFFFFF, ($l5 + 560) & 0xFFFFFFFF, ($l5 + 536) & 0xFFFFFFFF, ($l5 + 479) & 0xFFFFFFFF);
$l6 = $l4;
continue 1;
B118:
namespace\f48(1357099120, 193);
namespace\__trap();
B117:
namespace\f48(1357099120, 205);
namespace\__trap();
B116:
namespace\f45(1357099120, 283);
namespace\__trap();
B115:
if ((($l6 !== 5))) { goto B114; }
$l7 = (int)(((namespace\f21(($l20) ? (($l5 + 296) & 0xFFFFFFFF) : $l3, 1059871, 5)) === 0));
$l2 = 1;
goto B113;
B114:
$l2 = 0;
$l7 = 0;
B113:
if (((((F2443::run($l7, $l19, 11)) & 1) === 0))) { goto B553; }
if ((($l14 < 1))) { goto B557; }
namespace\f64(($l5 + 296) & 0xFFFFFFFF);
B557:
$l7 = (int)(((namespace\__loadI328U($l18 + 3041)) === 2));
F2444::run(($l5 + 272) & 0xFFFFFFFF, $l1, $l8, $l7, ($l5 + 344) & 0xFFFFFFFF, ($l5 + 352) & 0xFFFFFFFF);
if (((((int)(((namespace\__loadI64($l5 + 456)) === 0))) === 0))) { goto B552; }
namespace\__storeI328($l11, 0);
namespace\__storeI3216($l5 + 89, 0);
namespace\__storeI32($l5 + 96, $l15);
namespace\__storeI32($l5 + 92, $l8);
namespace\__storeI328($l5 + 88, 1);
namespace\__storeI328($l5 + 100, 7);
namespace\__storeI64($l5 + 64, (namespace\__loadI64($l5 + 272)));
namespace\__storeI64($l5 + 72, (namespace\__loadI64($l5 + 280)));
namespace\__storeI64($l5 + 80, (namespace\__loadI64($l5 + 288)));
namespace\__storeI328($l5 + 101, $l7);
F2441::run(($l5 + 448) & 0xFFFFFFFF, ($l5 + 64) & 0xFFFFFFFF);
$l6 = $l4;
continue 1;
B553:
$l7 = 0;
if ((($l2 === 0))) { goto B586; }
$l7 = (int)(((namespace\f21(($l20) ? (($l5 + 296) & 0xFFFFFFFF) : $l3, 1050892, 5)) === 0));
B586:
if (((((F2443::run($l7, $l19, 12)) & 1) === 0))) { goto B551; }
if ((($l14 < 1))) { goto B595; }
namespace\f64(($l5 + 296) & 0xFFFFFFFF);
B595:
$l7 = (int)(((namespace\__loadI328U($l18 + 3041)) === 2));
F2444::run(($l5 + 248) & 0xFFFFFFFF, $l1, $l8, $l7, ($l5 + 344) & 0xFFFFFFFF, ($l5 + 352) & 0xFFFFFFFF);
if (((((int)(((namespace\__loadI64($l5 + 408)) === 0))) === 0))) { goto B550; }
namespace\__storeI328($l11, 0);
namespace\__storeI3216($l5 + 89, 0);
namespace\__storeI32($l5 + 96, $l15);
namespace\__storeI32($l5 + 92, $l8);
namespace\__storeI328($l5 + 88, 1);
namespace\__storeI328($l5 + 100, 9);
namespace\__storeI64($l5 + 64, (namespace\__loadI64($l5 + 248)));
namespace\__storeI64($l5 + 72, (namespace\__loadI64($l5 + 256)));
namespace\__storeI64($l5 + 80, (namespace\__loadI64($l5 + 264)));
namespace\__storeI328($l5 + 101, $l7);
F2441::run(($l5 + 400) & 0xFFFFFFFF, ($l5 + 64) & 0xFFFFFFFF);
$l6 = $l4;
continue 1;
B552:
F2440::run($l1, ($l5 + 376) & 0xFFFFFFFF, ($l5 + 344) & 0xFFFFFFFF, ($l5 + 352) & 0xFFFFFFFF, ($l5 + 424) & 0xFFFFFFFF);
namespace\__storeI328($l11, 0);
namespace\__storeI3216($l5 + 89, 0);
namespace\__storeI32($l5 + 96, $l15);
namespace\__storeI32($l5 + 92, $l8);
namespace\__storeI328($l5 + 88, 1);
namespace\__storeI328($l5 + 100, 8);
namespace\__storeI64($l5 + 64, (namespace\__loadI64($l5 + 272)));
namespace\__storeI64($l5 + 72, (namespace\__loadI64($l5 + 280)));
namespace\__storeI64($l5 + 80, (namespace\__loadI64($l5 + 288)));
namespace\__storeI328($l5 + 101, $l7);
F2441::run(($l5 + 424) & 0xFFFFFFFF, ($l5 + 64) & 0xFFFFFFFF);
$l6 = $l4;
continue 1;
B551:
$l7 = 0;
if ((($l2 === 0))) { goto B642; }
$l7 = (int)(((namespace\f21(($l20) ? (($l5 + 296) & 0xFFFFFFFF) : $l3, 1050011, 5)) === 0));
B642:
if ((($l14 < 1))) { goto B648; }
namespace\f64(($l5 + 296) & 0xFFFFFFFF);
B648:
if (($l7)) { goto B654; }
if ((((namespace\__loadI328U($l18 + 3035)) !== 10))) { goto B653; }
B654:
F2440::run($l1, ($l5 + 376) & 0xFFFFFFFF, ($l5 + 344) & 0xFFFFFFFF, ($l5 + 352) & 0xFFFFFFFF, ($l5 + 424) & 0xFFFFFFFF);
$l7 = (int)(((namespace\__loadI328U($l18 + 3041)) === 2));
F2444::run(($l5 + 64) & 0xFFFFFFFF, $l1, $l8, $l7, ($l5 + 344) & 0xFFFFFFFF, ($l5 + 352) & 0xFFFFFFFF);
namespace\__storeI328($l11, 0);
namespace\__storeI3216($l5 + 89, 0);
namespace\__storeI328($l5 + 101, $l7);
namespace\__storeI32($l5 + 96, $l15);
namespace\__storeI32($l5 + 92, $l8);
namespace\__storeI328($l5 + 88, 1);
namespace\__storeI328($l5 + 100, 8);
F2441::run(($l5 + 424) & 0xFFFFFFFF, ($l5 + 64) & 0xFFFFFFFF);
$l6 = $l4;
continue 1;
B653:
$l6 = $l4;
if (((((namespace\__loadI328U($l18 + 3036)) & 6) === 2))) { continue 1; }
namespace\f133(($l5 + 376) & 0xFFFFFFFF, $l8);
$l6 = $l4;
continue 1;
B550:
F2440::run($l1, ($l5 + 376) & 0xFFFFFFFF, ($l5 + 344) & 0xFFFFFFFF, ($l5 + 352) & 0xFFFFFFFF, ($l5 + 424) & 0xFFFFFFFF);
namespace\__storeI328($l11, 0);
namespace\__storeI3216($l5 + 89, 0);
namespace\__storeI32($l5 + 96, $l15);
namespace\__storeI32($l5 + 92, $l8);
namespace\__storeI328($l5 + 88, 1);
namespace\__storeI328($l5 + 100, 8);
namespace\__storeI64($l5 + 64, (namespace\__loadI64($l5 + 248)));
namespace\__storeI64($l5 + 72, (namespace\__loadI64($l5 + 256)));
namespace\__storeI64($l5 + 80, (namespace\__loadI64($l5 + 264)));
namespace\__storeI328($l5 + 101, $l7);
F2441::run(($l5 + 424) & 0xFFFFFFFF, ($l5 + 64) & 0xFFFFFFFF);
$l6 = $l4;
continue 1;
}
B90:
$l8 = 0;
continue 1;
}
}
}
