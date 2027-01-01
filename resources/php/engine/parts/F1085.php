<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1085 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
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
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l2 = ($__bloodpdfEngineG0 - 272) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
if (((((int)(($l1 === 0))) === 0))) { goto B35; }
$l3 = 1;
goto B34;
B35:
$l3 = 0;
$l4 = (namespace\__loadI64($l0 + 8));
if ((($l4 === 0))) { goto B34; }
$l5 = ($l0 + 8) & 0xFFFFFFFF;
$l6 = -1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
if ((($l1 === $l6))) { goto B48; }
$l7 = (namespace\__loadI64($l5));
$l5 = ($l5 + 24) & 0xFFFFFFFF;
if ((($l7 !== $l4))) { goto B34; }
continue 1;
}
B48:
namespace\__zero24($l2 + 248);
namespace\__storeI64($l2 + 224, 0);
namespace\__storeI64($l2 + 232, 0);
namespace\__storeI64($l2 + 240, 0);
namespace\__storeI64($l2 + 200, 0);
namespace\__storeI64($l2 + 208, 0);
namespace\__storeI64($l2 + 216, 0);
namespace\__storeI64($l2 + 176, 0);
namespace\__storeI64($l2 + 184, 0);
namespace\__storeI64($l2 + 192, 0);
namespace\__storeI64($l2 + 152, 0);
namespace\__storeI64($l2 + 160, 0);
namespace\__storeI64($l2 + 168, 0);
namespace\__zero24($l2 + 128);
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === $l1))) { goto B81; }
$l9 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l10 = ($l0 + (namespace\__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l11 = (namespace\__loadI64($l10 + 8));
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 !== $l4))) { goto B97; }
$l8 = $l9;
continue 2;
B97:
if ((($l12 === $l11))) { goto B106; }
$l13 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
$t10 = namespace\__loadI32($l10);
namespace\f65(($l2 + 56) & 0xFFFFFFFF, ($t10 + (namespace\__mul32((($l12 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$l14 = (namespace\__loadI64($l2 + 72));
namespace\__storeI64($l2 + 120, $l14);
$l6 = (namespace\__loadI64($l2 + 64));
namespace\__storeI64($l2 + 112, $l6);
namespace\__storeI32($l2 + 108, (namespace\__loadI32($l2 + 60)));
$l5 = (namespace\__loadI32($l2 + 56));
namespace\__storeI32($l2 + 104, $l5);
$l15 = (int)(($l14 < -6917529027641081856));
$l16 = ($l15) ? (((($l14 >> 56) & 255)) & 31) : $l6;
if ((($l16 === 0))) { goto B124; }
$l6 = $l16;
$l17 = ($l15) ? (($l2 + 104) & 0xFFFFFFFF) : $l5;
$l5 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B124; }
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l15 = (namespace\__loadI328U($l5));
$l5 = ($l5 + 1) & 0xFFFFFFFF;
if ((($l15 === 46))) { continue 1; }
break;
}
$l18 = ($l16 & 0xFFFFFFFF);
$l6 = 0;
$l15 = 0;
$l5 = (namespace\__loadI32($l2 + 248));
$l19 = (namespace\__loadI64($l2 + 256));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l19 === $l6))) { goto B104; }
$l7 = (namespace\__loadI64((($l5 + 16) & 0xFFFFFFFF)));
$t23 = namespace\__loadI64((($l5 + 8) & 0xFFFFFFFF));
$l20 = (int)(($l7 < -6917529027641081856));
if ((((($l20) ? (((($l7 >> 56) & 255)) & 31) : $t23) !== $l16))) { goto B155; }
$t25 = namespace\__loadI32($l5);
if ((((namespace\f21(($l20) ? $l5 : $t25, $l17, $l18)) === 0))) { goto B123; }
B155:
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l5 = ($l5 + 24) & 0xFFFFFFFF;
$l15 = ($l15 + 1) & 0xFFFFFFFF;
continue 1;
}
B124:
$l12 = $l13;
if ((($l14 < 1))) { continue 1; }
namespace\f64(($l2 + 104) & 0xFFFFFFFF);
$l12 = $l13;
continue 1;
B123:
if ((($l14 < 1))) { goto B180; }
namespace\f64(($l2 + 104) & 0xFFFFFFFF);
B180:
$t30 = namespace\__loadI64($l2 + 232);
if ((!(($l6 ^ \PHP_INT_MIN) < ($t30 ^ \PHP_INT_MIN)))) { goto B105; }
$t32 = namespace\__loadI32($l2 + 224);
$l5 = ($l15 << (3 & 31)) & 0xFFFFFFFF;
$l15 = ($t32 + $l5) & 0xFFFFFFFF;
$t33 = namespace\__loadI64($l15);
if ((!(($l8 ^ \PHP_INT_MIN) < ($t33 ^ \PHP_INT_MIN)))) { goto B188; }
namespace\__storeI64($l15, $l8);
B188:
$t35 = namespace\__loadI64($l2 + 208);
if ((!(($l6 ^ \PHP_INT_MIN) < ($t35 ^ \PHP_INT_MIN)))) { goto B103; }
$l15 = ((namespace\__loadI32($l2 + 200)) + $l5) & 0xFFFFFFFF;
if ((!(((namespace\__loadI64($l15)) ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B200; }
namespace\__storeI64($l15, $l8);
B200:
$t40 = namespace\__loadI64($l2 + 184);
if ((!(($l6 ^ \PHP_INT_MIN) < ($t40 ^ \PHP_INT_MIN)))) { goto B85; }
$l15 = ((namespace\__loadI32($l2 + 176)) + $l5) & 0xFFFFFFFF;
$t43 = namespace\__loadI64($l15);
if ((!(($l12 ^ \PHP_INT_MIN) < ($t43 ^ \PHP_INT_MIN)))) { goto B211; }
namespace\__storeI64($l15, $l12);
B211:
$t45 = namespace\__loadI64($l2 + 160);
if ((!(($l6 ^ \PHP_INT_MIN) < ($t45 ^ \PHP_INT_MIN)))) { goto B84; }
$l15 = ((namespace\__loadI32($l2 + 152)) + $l5) & 0xFFFFFFFF;
if ((!(((namespace\__loadI64($l15)) ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B222; }
namespace\__storeI64($l15, $l12);
B222:
$t50 = namespace\__loadI64($l2 + 136);
if ((!(($l6 ^ \PHP_INT_MIN) < ($t50 ^ \PHP_INT_MIN)))) { goto B83; }
$l5 = ((namespace\__loadI32($l2 + 128)) + $l5) & 0xFFFFFFFF;
$t53 = namespace\__loadI64($l5);
$l6 = (\is_int($v64 = $t53 + 1) ? $v64 : namespace\__add64($t53, 1));
if ((($l6 === 0))) { goto B82; }
namespace\__storeI64($l5, $l6);
$l12 = $l13;
continue 1;
B106:
namespace\f48(1261888888, 55);
namespace\__trap();
B105:
namespace\f48(1261888888, 99);
namespace\__trap();
B104:
$l5 = (namespace\f74(($l2 + 248) & 0xFFFFFFFF, 24, 2523777777));
namespace\__storeI64($l5 + 16, (namespace\__loadI64($l2 + 120)));
namespace\__storeI64($l5 + 8, (namespace\__loadI64($l2 + 112)));
namespace\__storeI64($l5, (namespace\__loadI64($l2 + 104)));
namespace\__storeI64((namespace\f74(($l2 + 224) & 0xFFFFFFFF, 8, 2523777777)), $l8);
namespace\__storeI64((namespace\f74(($l2 + 200) & 0xFFFFFFFF, 8, 2523777777)), $l8);
namespace\__storeI64((namespace\f74(($l2 + 176) & 0xFFFFFFFF, 8, 2523777777)), $l12);
namespace\__storeI64((namespace\f74(($l2 + 152) & 0xFFFFFFFF, 8, 2523777777)), $l12);
namespace\__storeI64((namespace\f74(($l2 + 128) & 0xFFFFFFFF, 8, 2523777777)), 1);
$l12 = $l13;
continue 1;
B103:
break;
}
break;
}
namespace\f48(1261888888, 111);
namespace\__trap();
B85:
namespace\f48(1261888888, 123);
namespace\__trap();
B84:
namespace\f48(1261888888, 135);
namespace\__trap();
B83:
namespace\f48(1261888888, 149);
namespace\__trap();
B82:
namespace\f45(1261888888, 148);
namespace\__trap();
B81:
$l21 = (namespace\__loadI32($l2 + 248));
$l22 = (namespace\__loadI32($l2 + 128));
$l23 = (namespace\__loadI64($l2 + 136));
$l24 = (namespace\__loadI32($l2 + 176));
$l25 = (namespace\__loadI32($l2 + 152));
$l26 = (namespace\__loadI64($l2 + 184));
$l27 = (namespace\__loadI64($l2 + 160));
$l28 = (namespace\__loadI32($l2 + 224));
$l9 = (namespace\__loadI64($l2 + 232));
$l29 = (namespace\__loadI32($l2 + 200));
$l1 = (namespace\__loadI64($l2 + 208));
$l8 = (namespace\__loadI64($l2 + 256));
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l3 = (int)(($l4 === $l8));
if (($l3)) { goto B328; }
if ((($l4 !== $l1))) { goto B327; }
namespace\f48(1261888888, 180);
namespace\__trap();
B328:
if ((((namespace\__loadI64($l2 + 144)) === 0))) { goto B337; }
namespace\f85($l22);
B337:
if ((((namespace\__loadI64($l2 + 168)) === 0))) { goto B343; }
namespace\f85($l25);
B343:
if ((((namespace\__loadI64($l2 + 192)) === 0))) { goto B349; }
namespace\f85($l24);
B349:
if ((((namespace\__loadI64($l2 + 216)) === 0))) { goto B355; }
namespace\f85($l29);
B355:
if (((((int)(((namespace\__loadI64($l2 + 240)) === 0))) === 0))) { goto B315; }
$l3 = 1;
goto B314;
B327:
if ((($l4 === $l9))) { goto B367; }
$l15 = ($l4 & 0xFFFFFFFF);
$l5 = ($l15 << (3 & 31)) & 0xFFFFFFFF;
$l11 = (namespace\__loadI64((($l29 + $l5) & 0xFFFFFFFF)));
$l13 = (namespace\__loadI64((($l28 + $l5) & 0xFFFFFFFF)));
$l6 = (\is_int($v64 = $l11 - $l13) ? $v64 : namespace\__sub64($l11, $l13));
if (((($l11 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B324; }
if ((($l4 === $l27))) { goto B323; }
if ((($l4 === $l26))) { goto B322; }
$l30 = ($l25 + $l5) & 0xFFFFFFFF;
$l7 = (namespace\__loadI64($l30));
$l31 = ($l24 + $l5) & 0xFFFFFFFF;
$t95 = namespace\__loadI64($l31);
$l16 = (\is_int($v64 = $l7 - $t95) ? $v64 : namespace\__sub64($l7, $t95));
if (((($l7 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B321; }
namespace\f20(($l2 + 32) & 0xFFFFFFFF, (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1)), 0, (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1)), 0);
if (((((int)(((namespace\__loadI64($l2 + 40)) === 0))) === 0))) { goto B320; }
if ((($l4 === $l23))) { goto B319; }
$t100 = namespace\__loadI64((($l22 + $l5) & 0xFFFFFFFF));
$t101 = namespace\__loadI64($l2 + 32);
if ((($t100 !== $t101))) { goto B317; }
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l15 = ($l21 + ((($l15 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l11 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { continue 2; }
$l12 = (namespace\__loadI64($l30));
$l14 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
$l6 = (namespace\__loadI64($l31));
$l5 = namespace\__mul32((($l6 & 0xFFFFFFFF)), 24);
$l20 = ($l0 + (namespace\__mul32((($l13 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l12 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B414; }
$t107 = namespace\__loadI64($l20 + 8);
if ((!(($l6 ^ \PHP_INT_MIN) < ($t107 ^ \PHP_INT_MIN)))) { goto B318; }
$t109 = namespace\__loadI32($l20);
namespace\f65(($l2 + 8) & 0xFFFFFFFF, ($t109 + $l5) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l2 + 24));
namespace\__storeI64($l2 + 96, $l7);
$l16 = (namespace\__loadI64($l2 + 16));
namespace\__storeI64($l2 + 88, $l16);
namespace\__storeI32($l2 + 84, (namespace\__loadI32($l2 + 12)));
$l17 = (namespace\__loadI32($l2 + 8));
namespace\__storeI32($l2 + 80, $l17);
$l18 = (int)(($l7 < -6917529027641081856));
$l19 = ($l18) ? (((($l7 >> 56) & 255)) & 31) : $l16;
$l16 = (namespace\__loadI64($l15 + 16));
$t115 = namespace\__loadI64($l15 + 8);
$l10 = (int)(($l16 < -6917529027641081856));
if ((($l19 === (($l10) ? (((($l16 >> 56) & 255)) & 31) : $t115)))) { goto B436; }
$l17 = 1;
goto B435;
B436:
if (((((int)(($l19 === 0))) === 0))) { goto B448; }
$l17 = 0;
goto B435;
B448:
$t118 = namespace\__loadI32($l15);
$l17 = (int)(((namespace\f21(($l18) ? (($l2 + 80) & 0xFFFFFFFF) : $l17, ($l10) ? $l15 : $t118, ($l19 & 0xFFFFFFFF))) !== 0));
B435:
if ((($l7 < 1))) { goto B458; }
namespace\f64(($l2 + 80) & 0xFFFFFFFF);
B458:
if ((($l17 === 0))) { goto B463; }
if ((((namespace\__loadI64($l2 + 144)) === 0))) { goto B466; }
namespace\f85($l22);
B466:
if ((((namespace\__loadI64($l2 + 168)) === 0))) { goto B472; }
namespace\f85($l25);
B472:
if ((((namespace\__loadI64($l2 + 192)) === 0))) { goto B478; }
namespace\f85($l24);
B478:
if ((((namespace\__loadI64($l2 + 216)) === 0))) { goto B484; }
namespace\f85($l29);
B484:
if (((((int)(((namespace\__loadI64($l2 + 240)) === 0))) === 0))) { goto B315; }
goto B316;
B463:
$l5 = ($l5 + 24) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
if ((($l14 !== $l6))) { continue 1; }
break;
}
B414:
$l5 = (int)(($l13 === $l11));
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
if (($l5)) { continue 2; }
continue 1;
}
B367:
break;
}
namespace\f48(1261888888, 183);
namespace\__trap();
B324:
namespace\f45(1261888888, 179);
namespace\__trap();
B323:
namespace\f48(1261888888, 189);
namespace\__trap();
B322:
namespace\f48(1261888888, 192);
namespace\__trap();
B321:
namespace\f45(1261888888, 188);
namespace\__trap();
B320:
namespace\f45(1261888888, 177);
namespace\__trap();
B319:
namespace\f48(1261888888, 199);
namespace\__trap();
B318:
namespace\f48(1261888888, 224);
namespace\__trap();
B317:
if ((((namespace\__loadI64($l2 + 144)) === 0))) { goto B535; }
namespace\f85($l22);
B535:
if ((((namespace\__loadI64($l2 + 168)) === 0))) { goto B541; }
namespace\f85($l25);
B541:
if ((((namespace\__loadI64($l2 + 192)) === 0))) { goto B547; }
namespace\f85($l24);
B547:
if ((((namespace\__loadI64($l2 + 216)) === 0))) { goto B553; }
namespace\f85($l29);
B553:
if (((((int)(((namespace\__loadI64($l2 + 240)) === 0))) === 0))) { goto B315; }
B316:
$l3 = 0;
goto B314;
B315:
namespace\f85($l28);
B314:
$t144 = namespace\__loadI64($l2 + 264);
namespace\f344($l21, $l8, $t144);
B34:
$__bloodpdfEngineG0 = ($l2 + 272) & 0xFFFFFFFF;
return $l3;
}
}
