<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F975 {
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
$l5 = ($__bloodpdfEngineG0 - 736) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = 0;
namespace\__zero24($l5 + 712);
namespace\__storeI64($l5 + 688, 0);
namespace\__storeI64($l5 + 696, 0);
namespace\__storeI64($l5 + 704, 0);
namespace\__storeI64($l5 + 664, 0);
namespace\__storeI64($l5 + 672, 0);
namespace\__storeI64($l5 + 680, 0);
namespace\__storeI64($l5 + 640, 0);
namespace\__storeI64($l5 + 648, 0);
namespace\__storeI64($l5 + 656, 0);
namespace\__storeI64($l5 + 616, 0);
namespace\__storeI64($l5 + 624, 0);
namespace\__storeI64($l5 + 632, 0);
namespace\__zero24($l5 + 592);
namespace\__zero24($l5 + 568);
namespace\__storeI64($l5 + 544, 0);
namespace\__storeI64($l5 + 552, 0);
namespace\__storeI64($l5 + 560, 0);
namespace\__storeI64($l5 + 536, 0);
namespace\__storeI328($l5 + 535, 0);
namespace\__storeI64($l5 + 504, 0);
namespace\__storeI64($l5 + 512, 0);
namespace\__storeI64($l5 + 520, 0);
namespace\__storeI64($l5 + 480, 0);
namespace\__storeI64($l5 + 488, 0);
namespace\__storeI64($l5 + 496, 0);
namespace\__storeI64($l5 + 456, 0);
namespace\__storeI64($l5 + 464, 0);
namespace\__storeI64($l5 + 472, 0);
namespace\__zero24($l5 + 432);
namespace\__zero24($l5 + 408);
namespace\__zero24($l5 + 384);
namespace\__storeI64($l5 + 376, 0);
F973::run(($l5 + 40) & 0xFFFFFFFF, $l1, $l2, 1);
if ((((namespace\__loadI648U($l5 + 40)) === 0))) { goto B71; }
$l7 = $l2 | 2147483648;
$l6 = 0;
$l8 = 0;
goto B70;
B71:
$l8 = 1;
B70:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$t2 = $l8;
if ($t2 === 0) { goto B85; } elseif ($t2 === 1) { goto B84; } else { goto B84; }
B85:
namespace\f128(($l5 + 376) & 0xFFFFFFFF, $l7);
$l8 = 1;
continue 1;
B84:
if ((($l6 === $l4))) { goto B94; }
$l7 = (namespace\__loadI32((($l3 + (((($l6 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
goto B93;
B94:
F973::run(($l5 + 24) & 0xFFFFFFFF, $l1, $l2, 0);
if ((((namespace\__loadI648U($l5 + 24)) === 0))) { goto B103; }
namespace\f128(($l5 + 376) & 0xFFFFFFFF, $l2 | 3221225472);
B103:
$l9 = ($l1 + 2496) & 0xFFFFFFFF;
$l6 = 0;
$l10 = (namespace\__loadI64($l5 + 384));
$l11 = ($l5 + 83) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 !== $l10))) { goto B130; }
if ((((namespace\__loadI64($l5 + 392)) === 0))) { goto B133; }
namespace\f80((namespace\__loadI6432U($l5 + 376)));
B133:
F2552::run($l1, ($l5 + 432) & 0xFFFFFFFF, ($l5 + 400) & 0xFFFFFFFF, ($l5 + 408) & 0xFFFFFFFF, ($l5 + 480) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l5 + 448)) === 0))) { goto B141; }
namespace\f80((namespace\__loadI6432U($l5 + 432)));
B141:
$l7 = ($l5 + 264) & 0xFFFFFFFF;
$l6 = 0;
$l1 = (namespace\__loadI32($l5 + 592));
$l12 = (namespace\__loadI64($l5 + 600));
$l13 = (namespace\__loadI64($l5 + 400));
$l4 = $l13;
goto B129;
B130:
$l4 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l8 = (namespace\__loadI32((((namespace\__loadI32($l5 + 376)) + (((($l6 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if (((($l8 >= 0x80000000 ? $l8 - 0x100000000 : $l8) > namespace\__s32(4294967294)))) { goto B160; }
namespace\f128(($l5 + 432) & 0xFFFFFFFF, $l8);
$l6 = $l4;
continue 1;
B160:
$l14 = (namespace\__loadI64($l1 + 2648));
$l12 = $l8;
if ((!(($l12 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B127; }
$l6 = $l4;
$l2 = (namespace\__loadI32($l1 + 2640));
$l7 = ($l2 + ((($l8 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t25 = ((namespace\__loadI328U($l7 + 26)) + 4294967295) & 0xFFFFFFFF;
if ($t25 === 0) { goto B176; } elseif ($t25 === 1) { goto B177; } else { continue 1; }
B177:
namespace\f128(($l5 + 432) & 0xFFFFFFFF, $l8);
$l6 = $l4;
continue 1;
B176:
F906::run($l5, $l9, $l8);
$l13 = (namespace\__loadI64($l5 + 16));
namespace\__storeI64($l5 + 368, $l13);
$l6 = (namespace\__loadI64($l5 + 8));
namespace\__storeI64($l5 + 360, $l6);
namespace\__storeI32($l5 + 356, (namespace\__loadI32($l5 + 4)));
$l3 = (namespace\__loadI32($l5));
namespace\__storeI32($l5 + 352, $l3);
if (((((F1351::run(($l5 + 352) & 0xFFFFFFFF)) & 1) === 0))) { goto B201; }
$l6 = $l4;
if ((($l13 < 1))) { continue 1; }
namespace\f64(($l5 + 352) & 0xFFFFFFFF);
$l6 = $l4;
continue 1;
B201:
$l15 = 0;
$l16 = (namespace\__loadI64($l1 + 2432));
if ((!(($l12 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B213; }
$l15 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B213:
$l12 = (namespace\__loadI64($l1 + 736));
if ((!(($l15 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B128; }
$l17 = (namespace\__loadI32($l1 + 728));
$l18 = ($l17 + ((($l15 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l19 = (namespace\__loadI328U($l18 + 3059));
if ((($l19 !== 20))) { goto B226; }
$l6 = $l4;
if ((($l13 < 1))) { continue 1; }
namespace\f64(($l5 + 352) & 0xFFFFFFFF);
$l6 = $l4;
continue 1;
B226:
$l20 = (int)(($l13 < -6917529027641081856));
$l6 = ($l20) ? (((($l13 >> 56) & 255)) & 31) : $l6;
if ((($l6 !== 7))) { goto B243; }
if ((((namespace\f21(($l20) ? (($l5 + 352) & 0xFFFFFFFF) : $l3, 1054807, 7)) === 0))) { goto B242; }
if ((($l19 === 17))) { goto B242; }
$t47 = ($l19 + 4294967281) & 0xFFFFFFFF;
if ($t47 === 0) { goto B122; } elseif ($t47 === 1) { goto B124; } else { goto B118; }
B243:
if ((($l19 !== 17))) { goto B241; }
B242:
if ((($l13 < 1))) { goto B259; }
namespace\f64(($l5 + 352) & 0xFFFFFFFF);
B259:
namespace\__storeI32((namespace\f69(($l5 + 712) & 0xFFFFFFFF, 4, 2714198241)), $l8);
$l6 = $l4;
continue 1;
B241:
if ((($l6 === 8))) { goto B125; }
if ((($l19 === 16))) { goto B124; }
if ((($l6 === 3))) { goto B126; }
goto B123;
B129:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === $l12))) { goto B282; }
if (((((int)(($l4 === 0))) === 0))) { goto B285; }
if (((((int)(((namespace\__loadI64($l5 + 608)) === 0))) === 0))) { goto B281; }
goto B280;
B285:
$l10 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
namespace\__copy($__bloodpdfEngineM, ($l5 + 240) & 0xFFFFFFFF, ($l1 + (((($l6 & 0xFFFFFFFF)) << (6 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, 64);
$l8 = (namespace\__loadI328U($l5 + 296));
$l6 = (namespace\__loadI64($l5 + 288));
$l14 = ((($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l4 : $l6;
$l6 = $l14;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B279; }
F2553::run(($l5 + 688) & 0xFFFFFFFF, ($l5 + 240) & 0xFFFFFFFF);
F2553::run(($l5 + 664) & 0xFFFFFFFF, $l7);
F1000::run(($l5 + 640) & 0xFFFFFFFF, $l8);
F2554::run(($l5 + 616) & 0xFFFFFFFF, 0);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
continue 1;
}
B282:
if ((((namespace\__loadI64($l5 + 608)) === 0))) { goto B280; }
B281:
namespace\f80($l1);
B280:
namespace\__zero24($l5 + 216);
$l4 = (namespace\__loadI64($l5 + 520));
$l10 = (namespace\__loadI64($l5 + 512));
$l6 = $l10;
$l7 = (namespace\__loadI32($l5 + 504));
$l8 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B330; }
namespace\__copy($__bloodpdfEngineM, ($l5 + 176) & 0xFFFFFFFF, $l8, 40);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l8 = ($l8 + 40) & 0xFFFFFFFF;
F2555::run(($l5 + 216) & 0xFFFFFFFF, ($l5 + 176) & 0xFFFFFFFF);
continue 1;
}
B330:
$l6 = (namespace\__loadI64(0 + 1299352));
$l14 = $l6 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l14 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1)))) | ($l6 & -4294967296));
F990::run($l7, ($l7) ? ((($l4 === 0)) ? $l10 : 0) : $l10, $l4);
namespace\__storeI6432(0 + 1299352, $l6);
$l4 = (namespace\__loadI64($l5 + 496));
$l10 = (namespace\__loadI64($l5 + 488));
$l6 = $l10;
$l7 = (namespace\__loadI32($l5 + 480));
$l8 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B356; }
namespace\__copy($__bloodpdfEngineM, ($l5 + 136) & 0xFFFFFFFF, $l8, 40);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l8 = ($l8 + 40) & 0xFFFFFFFF;
F2555::run(($l5 + 216) & 0xFFFFFFFF, ($l5 + 136) & 0xFFFFFFFF);
continue 1;
}
B356:
$l6 = (namespace\__loadI64(0 + 1299352));
$l14 = $l6 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l14 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1)))) | ($l6 & -4294967296));
F990::run($l7, ($l7) ? ((($l4 === 0)) ? $l10 : 0) : $l10, $l4);
namespace\__storeI6432(0 + 1299352, $l6);
$l4 = (namespace\__loadI64($l5 + 472));
$l10 = (namespace\__loadI64($l5 + 464));
$l6 = $l10;
$l7 = (namespace\__loadI32($l5 + 456));
$l8 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B382; }
namespace\__copy($__bloodpdfEngineM, ($l5 + 96) & 0xFFFFFFFF, $l8, 40);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l8 = ($l8 + 40) & 0xFFFFFFFF;
F2555::run(($l5 + 216) & 0xFFFFFFFF, ($l5 + 96) & 0xFFFFFFFF);
continue 1;
}
B382:
$l6 = (namespace\__loadI64(0 + 1299352));
$l14 = $l6 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l14 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1)))) | ($l6 & -4294967296));
F990::run($l7, ($l7) ? ((($l4 === 0)) ? $l10 : 0) : $l10, $l4);
namespace\__storeI6432(0 + 1299352, $l6);
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l5 + 688)));
namespace\__storeI64($l0 + 32, (namespace\__loadI64($l5 + 696)));
namespace\__storeI64($l0 + 40, (namespace\__loadI64($l5 + 704)));
namespace\__storeI64($l0 + 48, (namespace\__loadI64($l5 + 664)));
namespace\__storeI64($l0 + 56, (namespace\__loadI64($l5 + 672)));
namespace\__storeI64($l0 + 64, (namespace\__loadI64($l5 + 680)));
namespace\__storeI64($l0 + 96, (namespace\__loadI64($l5 + 616)));
namespace\__storeI64($l0 + 104, (namespace\__loadI64($l5 + 624)));
namespace\__storeI64($l0 + 112, (namespace\__loadI64($l5 + 632)));
namespace\__storeI64($l0 + 136, (namespace\__loadI64($l5 + 584)));
namespace\__storeI64($l0 + 128, (namespace\__loadI64($l5 + 576)));
namespace\__storeI64($l0 + 120, (namespace\__loadI64($l5 + 568)));
namespace\__storeI64($l0 + 168, (namespace\__loadI64($l5 + 216)));
namespace\__storeI64($l0 + 176, (namespace\__loadI64($l5 + 224)));
namespace\__storeI64($l0 + 184, (namespace\__loadI64($l5 + 232)));
namespace\__storeI64($l0 + 192, (namespace\__loadI64($l5 + 408)));
namespace\__storeI64($l0 + 200, (namespace\__loadI64($l5 + 416)));
namespace\__storeI64($l0 + 208, (namespace\__loadI64($l5 + 424)));
$l8 = (namespace\__loadI328U($l5 + 535));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l5 + 728)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l5 + 720)));
namespace\__storeI64($l0, (namespace\__loadI64($l5 + 712)));
namespace\__storeI64($l0 + 88, (namespace\__loadI64($l5 + 656)));
namespace\__storeI64($l0 + 80, (namespace\__loadI64($l5 + 648)));
namespace\__storeI64($l0 + 72, (namespace\__loadI64($l5 + 640)));
namespace\__storeI64($l0 + 160, (namespace\__loadI64($l5 + 560)));
namespace\__storeI64($l0 + 152, (namespace\__loadI64($l5 + 552)));
namespace\__storeI64($l0 + 144, (namespace\__loadI64($l5 + 544)));
namespace\__storeI328($l0 + 224, $l8);
namespace\__storeI64($l0 + 216, $l13);
$__bloodpdfEngineG0 = ($l5 + 736) & 0xFFFFFFFF;
return;
B279:
$l4 = (\is_int($v64 = $l4 - $l14) ? $v64 : namespace\__sub64($l4, $l14));
$l6 = $l10;
continue 1;
}
B128:
namespace\f48(1357099120, 138);
namespace\__trap();
B127:
namespace\f48(1357099120, 89);
namespace\__trap();
B126:
if ((((namespace\f21(($l20) ? (($l5 + 352) & 0xFFFFFFFF) : $l3, 1055778, 3)) === 0))) { goto B122; }
if ((($l19 === 15))) { goto B122; }
goto B117;
B125:
if ((((namespace\f21(($l20) ? (($l5 + 352) & 0xFFFFFFFF) : $l3, 1054364, 8)) === 0))) { goto B124; }
if ((($l19 !== 16))) { goto B123; }
B124:
if ((($l13 < 1))) { goto B485; }
namespace\f64(($l5 + 352) & 0xFFFFFFFF);
B485:
$l7 = ($l7 + 4) & 0xFFFFFFFF;
$l21 = ($l12 & 0xFFFFFFFF);
$l22 = (namespace\__loadI328U($l18 + 3065));
$l23 = 0;
$l12 = (namespace\__loadI64($l5 + 536));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l7 = (namespace\__loadI32($l7));
if ((($l7 === 4294967295))) { goto B497; }
$l6 = $l7;
if ((!(($l6 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B121; }
$l3 = 0;
if ((!(($l6 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B508; }
$l3 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B508:
if ((($l3 >= $l21))) { goto B120; }
$l19 = ($l2 + ((($l7 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l19 + 26)) !== 1))) { goto B517; }
$l20 = ($l17 + ((($l3 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((F536::run($l9, $l7, 1239952)) & 1)) { goto B523; }
if ((((namespace\__loadI328U($l20 + 3059)) !== 15))) { goto B517; }
B523:
$l23 = 1;
$l24 = 1;
if (((($l22 & 255) === 2))) { goto B533; }
$l24 = (int)(((namespace\__loadI328U($l20 + 3065)) === 2));
B533:
F2556::run($l9, $l7, $l20, $l3, $l24, 1, ($l5 + 536) & 0xFFFFFFFF, ($l5 + 568) & 0xFFFFFFFF, ($l5 + 592) & 0xFFFFFFFF, ($l5 + 535) & 0xFFFFFFFF);
B517:
$l7 = ($l19 + 8) & 0xFFFFFFFF;
continue 1;
}
B497:
if (($l23 & 1)) { goto B545; }
F2556::run($l9, $l8, $l18, $l15, (int)((($l22 & 255) === 2)), 0, ($l5 + 536) & 0xFFFFFFFF, ($l5 + 568) & 0xFFFFFFFF, ($l5 + 592) & 0xFFFFFFFF, ($l5 + 535) & 0xFFFFFFFF);
B545:
$l6 = (namespace\__loadI64($l5 + 536));
$l14 = (\is_int($v64 = $l6 - $l12) ? $v64 : namespace\__sub64($l6, $l12));
if (((($l6 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B119; }
$l6 = $l4;
if ((($l14 === 0))) { continue 1; }
$l8 = (namespace\f69(($l5 + 544) & 0xFFFFFFFF, 24, 2714198241));
namespace\__storeI32($l8 + 16, $l15);
namespace\__storeI64($l8 + 8, $l14);
namespace\__storeI64($l8, $l12);
if (((F985::run($l18)) & 1)) { goto B563; }
$l8 = (F978::run($l18));
if (((($l22 & 255) === 2))) { goto B563; }
$l6 = $l4;
if (((($l8 & 1) === 0))) { continue 1; }
B563:
namespace\__storeI328($l5 + 535, 1);
$l6 = $l4;
continue 1;
B123:
if ((($l19 !== 15))) { goto B118; }
B122:
if ((($l13 < 1))) { goto B582; }
namespace\f64(($l5 + 352) & 0xFFFFFFFF);
B582:
$t142 = namespace\__loadI328U($l18 + 3065);
F2556::run($l9, $l8, $l18, $l15, (int)(($t142 === 2)), 1, ($l5 + 536) & 0xFFFFFFFF, ($l5 + 568) & 0xFFFFFFFF, ($l5 + 592) & 0xFFFFFFFF, ($l5 + 535) & 0xFFFFFFFF);
$l6 = $l4;
continue 1;
B121:
namespace\f48(1357099120, 195);
namespace\__trap();
B120:
namespace\f48(1357099120, 207);
namespace\__trap();
B119:
namespace\f45(1357099120, 279);
namespace\__trap();
B118:
if ((($l6 !== 5))) { goto B117; }
$l7 = (int)(((namespace\f21(($l20) ? (($l5 + 352) & 0xFFFFFFFF) : $l3, 1060614, 5)) === 0));
$l2 = 1;
goto B116;
B117:
$l2 = 0;
$l7 = 0;
B116:
if (((((F2557::run($l7, $l19, 11)) & 1) === 0))) { goto B614; }
if ((($l13 < 1))) { goto B618; }
namespace\f64(($l5 + 352) & 0xFFFFFFFF);
B618:
$l7 = (int)(((namespace\__loadI328U($l18 + 3065)) === 2));
F2558::run(($l5 + 328) & 0xFFFFFFFF, $l1, $l8, $l7, ($l5 + 400) & 0xFFFFFFFF, ($l5 + 408) & 0xFFFFFFFF);
if (((((int)(((namespace\__loadI64($l5 + 512)) === 0))) === 0))) { goto B613; }
namespace\__storeI328($l11, 0);
namespace\__storeI3216($l5 + 81, 0);
namespace\__storeI32($l5 + 88, $l15);
namespace\__storeI32($l5 + 84, $l8);
namespace\__storeI328($l5 + 80, 1);
namespace\__storeI328($l5 + 92, 7);
namespace\__storeI64($l5 + 56, (namespace\__loadI64($l5 + 328)));
namespace\__storeI64($l5 + 64, (namespace\__loadI64($l5 + 336)));
namespace\__storeI64($l5 + 72, (namespace\__loadI64($l5 + 344)));
namespace\__storeI328($l5 + 93, $l7);
F2555::run(($l5 + 504) & 0xFFFFFFFF, ($l5 + 56) & 0xFFFFFFFF);
$l6 = $l4;
continue 1;
B614:
$l7 = 0;
if ((($l2 === 0))) { goto B647; }
$l7 = (int)(((namespace\f21(($l20) ? (($l5 + 352) & 0xFFFFFFFF) : $l3, 1050906, 5)) === 0));
B647:
if (((((F2557::run($l7, $l19, 12)) & 1) === 0))) { goto B612; }
if ((($l13 < 1))) { goto B656; }
namespace\f64(($l5 + 352) & 0xFFFFFFFF);
B656:
$l7 = (int)(((namespace\__loadI328U($l18 + 3065)) === 2));
F2558::run(($l5 + 304) & 0xFFFFFFFF, $l1, $l8, $l7, ($l5 + 400) & 0xFFFFFFFF, ($l5 + 408) & 0xFFFFFFFF);
if (((((int)(((namespace\__loadI64($l5 + 464)) === 0))) === 0))) { goto B611; }
namespace\__storeI328($l11, 0);
namespace\__storeI3216($l5 + 81, 0);
namespace\__storeI32($l5 + 88, $l15);
namespace\__storeI32($l5 + 84, $l8);
namespace\__storeI328($l5 + 80, 1);
namespace\__storeI328($l5 + 92, 9);
namespace\__storeI64($l5 + 56, (namespace\__loadI64($l5 + 304)));
namespace\__storeI64($l5 + 64, (namespace\__loadI64($l5 + 312)));
namespace\__storeI64($l5 + 72, (namespace\__loadI64($l5 + 320)));
namespace\__storeI328($l5 + 93, $l7);
F2555::run(($l5 + 456) & 0xFFFFFFFF, ($l5 + 56) & 0xFFFFFFFF);
$l6 = $l4;
continue 1;
B613:
F2552::run($l1, ($l5 + 432) & 0xFFFFFFFF, ($l5 + 400) & 0xFFFFFFFF, ($l5 + 408) & 0xFFFFFFFF, ($l5 + 480) & 0xFFFFFFFF);
namespace\__storeI328($l11, 0);
namespace\__storeI3216($l5 + 81, 0);
namespace\__storeI32($l5 + 88, $l15);
namespace\__storeI32($l5 + 84, $l8);
namespace\__storeI328($l5 + 80, 1);
namespace\__storeI328($l5 + 92, 8);
namespace\__storeI64($l5 + 56, (namespace\__loadI64($l5 + 328)));
namespace\__storeI64($l5 + 64, (namespace\__loadI64($l5 + 336)));
namespace\__storeI64($l5 + 72, (namespace\__loadI64($l5 + 344)));
namespace\__storeI328($l5 + 93, $l7);
F2555::run(($l5 + 480) & 0xFFFFFFFF, ($l5 + 56) & 0xFFFFFFFF);
$l6 = $l4;
continue 1;
B612:
$l7 = 0;
if ((($l2 === 0))) { goto B703; }
$l7 = (int)(((namespace\f21(($l20) ? (($l5 + 352) & 0xFFFFFFFF) : $l3, 1050020, 5)) === 0));
B703:
if ((($l13 < 1))) { goto B709; }
namespace\f64(($l5 + 352) & 0xFFFFFFFF);
B709:
if (($l7)) { goto B715; }
if ((((namespace\__loadI328U($l18 + 3059)) !== 10))) { goto B714; }
B715:
F2552::run($l1, ($l5 + 432) & 0xFFFFFFFF, ($l5 + 400) & 0xFFFFFFFF, ($l5 + 408) & 0xFFFFFFFF, ($l5 + 480) & 0xFFFFFFFF);
$l7 = (int)(((namespace\__loadI328U($l18 + 3065)) === 2));
F2558::run(($l5 + 56) & 0xFFFFFFFF, $l1, $l8, $l7, ($l5 + 400) & 0xFFFFFFFF, ($l5 + 408) & 0xFFFFFFFF);
namespace\__storeI328($l11, 0);
namespace\__storeI3216($l5 + 81, 0);
namespace\__storeI328($l5 + 93, $l7);
namespace\__storeI32($l5 + 88, $l15);
namespace\__storeI32($l5 + 84, $l8);
namespace\__storeI328($l5 + 80, 1);
namespace\__storeI328($l5 + 92, 8);
F2555::run(($l5 + 480) & 0xFFFFFFFF, ($l5 + 56) & 0xFFFFFFFF);
$l6 = $l4;
continue 1;
B714:
$l6 = $l4;
if (((((namespace\__loadI328U($l18 + 3060)) & 6) === 2))) { continue 1; }
namespace\f128(($l5 + 432) & 0xFFFFFFFF, $l8);
$l6 = $l4;
continue 1;
B611:
F2552::run($l1, ($l5 + 432) & 0xFFFFFFFF, ($l5 + 400) & 0xFFFFFFFF, ($l5 + 408) & 0xFFFFFFFF, ($l5 + 480) & 0xFFFFFFFF);
namespace\__storeI328($l11, 0);
namespace\__storeI3216($l5 + 81, 0);
namespace\__storeI32($l5 + 88, $l15);
namespace\__storeI32($l5 + 84, $l8);
namespace\__storeI328($l5 + 80, 1);
namespace\__storeI328($l5 + 92, 8);
namespace\__storeI64($l5 + 56, (namespace\__loadI64($l5 + 304)));
namespace\__storeI64($l5 + 64, (namespace\__loadI64($l5 + 312)));
namespace\__storeI64($l5 + 72, (namespace\__loadI64($l5 + 320)));
namespace\__storeI328($l5 + 93, $l7);
F2555::run(($l5 + 480) & 0xFFFFFFFF, ($l5 + 56) & 0xFFFFFFFF);
$l6 = $l4;
continue 1;
}
B93:
$l8 = 0;
continue 1;
}
}
}
