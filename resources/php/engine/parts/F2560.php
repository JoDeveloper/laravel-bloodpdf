<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2560 {
public static function run($l0, $l1) {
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
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l2 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = (namespace\__loadI32($l0 + 600));
$l4 = (namespace\__loadI64($l1 + 16));
$t2 = namespace\__loadI64($l1 + 8);
$l5 = (($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $t2;
if ((($l5 !== 4))) { goto B23; }
if (($l3)) { goto B23; }
if (((F440::run($l1, 1248992)) & 1)) { goto B32; }
if (((((F440::run($l1, 1248728)) & 1) === 0))) { goto B23; }
B32:
$l6 = (F2551::run($l0));
if ((($l6 === 0))) { goto B23; }
F2561::run($l0);
$t11 = namespace\__loadI64($l0 + 448);
if ((!(($l6 ^ \PHP_INT_MIN) < ($t11 ^ \PHP_INT_MIN)))) { goto B22; }
namespace\__storeI64($l0 + 448, $l6);
goto B22;
B23:
$l7 = (namespace\__loadI64($l0 + 448));
$l6 = (namespace\__loadI64($l0 + 472));
if ((($l6 !== 0))) { goto B57; }
if (((($l7 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B57; }
$t17 = namespace\__loadI64($l0 + 280);
$l8 = (namespace\__loadI32((((((namespace\__loadI32($l0 + 440)) + (((($l7 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF)));
if ((!(($l8 ^ \PHP_INT_MIN) < ($t17 ^ \PHP_INT_MIN)))) { goto B56; }
$t21 = namespace\__loadI64($l0 + 400);
$l9 = ((namespace\__loadI32($l0 + 272)) + ((($l8 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l8 = (namespace\__loadI3216U($l9 + 24));
if ((!(($l8 ^ \PHP_INT_MIN) < ($t21 ^ \PHP_INT_MIN)))) { goto B55; }
$l10 = ((namespace\__loadI32($l0 + 392)) + ((($l8 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l11 = (namespace\__loadI64($l10 + 16));
$t27 = namespace\__loadI64($l10 + 8);
$l12 = (int)(($l11 < -6917529027641081856));
if ((((($l12) ? (((($l11 >> 56) & 255)) & 31) : $t27) !== $l5))) { goto B57; }
$l9 = (namespace\__loadI328U($l9 + 27));
if ((($l5 === 0))) { goto B87; }
$t31 = namespace\__loadI32($l10);
$t32 = namespace\__loadI32($l1);
if (((namespace\f21(($l12) ? $l10 : $t31, (($l4 < -6917529027641081856)) ? $l1 : $t32, ($l5 & 0xFFFFFFFF))))) { goto B57; }
B87:
F2554::run($l0);
$l6 = (namespace\__loadI64($l0 + 544));
if ((($l6 === 0))) { goto B22; }
if (($l9 & 1)) { goto B22; }
if (((((namespace\f365(1249064, $l1)) & 1) === 0))) { goto B103; }
namespace\__storeI64($l0 + 544, 0);
goto B22;
B103:
$t40 = namespace\__loadI32($l0 + 536);
$l3 = ((((namespace\__mul32((($l6 & 0xFFFFFFFF)), 12)) + $t40) & 0xFFFFFFFF) + 4294967284) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B22; }
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l1 = (namespace\__loadI3216U($l3));
$l3 = ($l3 + 4294967284) & 0xFFFFFFFF;
if ((($l1 !== $l8))) { continue 1; }
break;
}
namespace\__storeI64($l0 + 544, $l6);
goto B22;
B57:
F887::run(($l2 + 8) & 0xFFFFFFFF, $l1);
$l13 = (namespace\__loadI64($l2 + 24));
namespace\__storeI64($l2 + 72, $l13);
$l14 = (namespace\__loadI64($l2 + 16));
namespace\__storeI64($l2 + 64, $l14);
namespace\__storeI32($l2 + 60, (namespace\__loadI32($l2 + 12)));
$l12 = (namespace\__loadI32($l2 + 8));
namespace\__storeI32($l2 + 56, $l12);
$l5 = (namespace\__loadI64($l0 + 544));
if ((($l5 === 0))) { goto B139; }
if ((($l3 === 0))) { goto B144; }
if ((((namespace\__loadI32($l0 + 604)) === 0))) { goto B139; }
B144:
$l4 = 0;
if (((namespace\f365(1249064, ($l2 + 56) & 0xFFFFFFFF)) & 1)) { goto B152; }
if (((((namespace\f365(1248608, ($l2 + 56) & 0xFFFFFFFF)) & 1) === 0))) { goto B139; }
$l8 = (int)(($l13 < -6917529027641081856));
$l11 = ($l8) ? (((($l13 >> 56) & 255)) & 31) : $l14;
$l15 = ($l11 & 0xFFFFFFFF);
$l4 = (\is_int($v64 = 1 - $l5) ? $v64 : namespace\__sub64(1, $l5));
$l16 = ($l8) ? (($l2 + 56) & 0xFFFFFFFF) : $l12;
$t57 = namespace\__loadI32($l0 + 536);
$l8 = ((((namespace\__mul32((($l5 & 0xFFFFFFFF)), 12)) + $t57) & 0xFFFFFFFF) + 4294967284) & 0xFFFFFFFF;
$l17 = (namespace\__loadI32($l0 + 392));
$l18 = (namespace\__loadI64($l0 + 400));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 1))) { goto B139; }
$l10 = (namespace\__loadI3216U($l8));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B54; }
$l10 = ($l17 + ((($l10 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l5 = (namespace\__loadI64($l10 + 16));
$t64 = namespace\__loadI64($l10 + 8);
$l9 = (int)(($l5 < -6917529027641081856));
if ((((($l9) ? (((($l5 >> 56) & 255)) & 31) : $t64) !== $l11))) { goto B179; }
if ((($l11 === 0))) { goto B178; }
$t67 = namespace\__loadI32($l10);
if ((((namespace\f21(($l9) ? $l10 : $t67, $l16, $l15)) === 0))) { goto B178; }
B179:
$l8 = ($l8 + 4294967284) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
continue 1;
B178:
break;
}
$l4 = (\is_int($v64 = 0 - $l4) ? $v64 : namespace\__sub64(0, $l4));
B152:
namespace\__storeI64($l0 + 544, $l4);
B139:
if (((((namespace\f365(1249112, ($l2 + 56) & 0xFFFFFFFF)) & 1) === 0))) { goto B204; }
if (($l3)) { goto B204; }
if ((($l13 < 1))) { goto B22; }
namespace\f64(($l2 + 56) & 0xFFFFFFFF);
goto B22;
B204:
if ((($l6 !== 0))) { goto B215; }
$l4 = ((($l13 >> 56) & 255)) & 31;
goto B53;
B215:
$l3 = 4294967295;
$l4 = (F359::run(($l0 + 144) & 0xFFFFFFFF, ($l2 + 56) & 0xFFFFFFFF));
if (((($l4 & 255) !== 1))) { goto B222; }
$l4 = (($l4 >> 32) & 4294967295);
$t77 = namespace\__loadI64($l0 + 496);
if ((!(($l4 ^ \PHP_INT_MIN) < ($t77 ^ \PHP_INT_MIN)))) { goto B222; }
$l3 = (namespace\__loadI32((((namespace\__loadI32($l0 + 488)) + (((($l4 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B222:
$l4 = ((($l13 >> 56) & 255)) & 31;
$l8 = (int)(($l13 < -6917529027641081856));
$l5 = namespace\__add64((($l8) ? $l4 : $l14), -4);
if ((((1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B236; }
$l10 = ($l8) ? (($l2 + 56) & 0xFFFFFFFF) : $l12;
$t82 = ($l5 & 0xFFFFFFFF);
if ($t82 === 0) { goto B243; } elseif ($t82 === 1) { goto B244; } else { goto B243; }
B244:
if (((namespace\f21($l10, 1059049, 5)))) { goto B236; }
$l8 = 4294967295;
goto B235;
B243:
$l8 = 4294967295;
if ((((namespace\__loadI32($l10)) === 2036625250))) { goto B235; }
if ((((namespace\__loadI32($l10)) === 1819112552))) { goto B235; }
B236:
$l8 = (namespace\__loadI32($l0 + 592));
B235:
if ((($l3 === 4294967295))) { goto B265; }
if ((($l13 < 1))) { goto B268; }
namespace\f64(($l2 + 56) & 0xFFFFFFFF);
B268:
if ((($l8 === 4294967295))) { goto B273; }
if ((($l8 > $l3))) { goto B22; }
B273:
$l4 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B22; }
F2558::run($l0);
$l6 = (namespace\__loadI64($l0 + 472));
continue 1;
}
B265:
if ((($l8 === 4294967295))) { goto B53; }
if ((($l13 < 1))) { goto B22; }
namespace\f64(($l2 + 56) & 0xFFFFFFFF);
goto B22;
B56:
namespace\f48(775049434, 59);
namespace\__trap();
B55:
namespace\f48(775049434, 65);
namespace\__trap();
B54:
namespace\f48(775049434, 183);
namespace\__trap();
B53:
$l3 = (int)(($l13 < -6917529027641081856));
$l16 = ($l3) ? (($l2 + 56) & 0xFFFFFFFF) : $l12;
$t98 = namespace\__loadI32($l0 + 440);
$l8 = ((((((($l7 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + $t98) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$l18 = ($l3) ? $l4 : $l14;
$l19 = ($l18 & 0xFFFFFFFF);
$l15 = (namespace\__loadI32($l0 + 392));
$l14 = (namespace\__loadI64($l0 + 400));
$l17 = (namespace\__loadI32($l0 + 272));
$l11 = (namespace\__loadI64($l0 + 280));
$l20 = (\is_int($v64 = $l18 + -4) ? $v64 : namespace\__add64($l18, -4));
$l5 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = $l5;
if ((($l6 < 2))) { goto B331; }
$l5 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B327; }
$l3 = (namespace\__loadI32($l8));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B326; }
$l10 = ($l17 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l3 = (namespace\__loadI3216U($l10 + 24));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B325; }
$l3 = ($l15 + ((($l3 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t109 = namespace\__loadI32($l3);
$l4 = (namespace\__loadI64($l3 + 16));
$l9 = (int)(($l4 < -6917529027641081856));
$l12 = ($l9) ? $l3 : $t109;
$t111 = namespace\__loadI64($l3 + 8);
$l4 = ($l9) ? (((($l4 >> 56) & 255)) & 31) : $t111;
if (((((namespace\__loadI328U($l10 + 27)) & 1) === 0))) { goto B330; }
namespace\__storeI64($l2 + 48, -5764607523034234880);
namespace\__storeI64($l2 + 40, $l4);
namespace\__storeI32($l2 + 36, 0);
namespace\__storeI32($l2 + 32, $l12);
if (((F440::run(($l2 + 32) & 0xFFFFFFFF, $l1)) & 1)) { goto B329; }
goto B324;
B331:
if ((($l13 < 1))) { goto B22; }
namespace\f64(($l2 + 56) & 0xFFFFFFFF);
goto B22;
B330:
if ((($l4 !== $l18))) { goto B328; }
if ((($l18 === 0))) { goto B329; }
if (((namespace\f21($l12, $l16, $l19)))) { goto B328; }
B329:
if ((($l13 < 1))) { goto B380; }
namespace\f64(($l2 + 56) & 0xFFFFFFFF);
B380:
F2561::run($l0);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((((namespace\__loadI64($l0 + 448)) < $l6))) { goto B22; }
F2554::run($l0);
continue 1;
}
B328:
if ((($l4 !== 5))) { goto B324; }
if (((namespace\f21($l12, 1059049, 5)))) { goto B324; }
if ((((1 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B400; }
$t128 = ($l20 & 0xFFFFFFFF);
if ($t128 === 0) { goto B404; } elseif ($t128 === 1) { goto B403; } else { goto B404; }
B404:
if ((((namespace\__loadI32($l16)) === 2036625250))) { goto B324; }
if ((((namespace\__loadI32($l16)) !== 1819112552))) { goto B400; }
goto B324;
B403:
if ((((namespace\f21($l16, 1059049, 5)) === 0))) { goto B324; }
B400:
if ((($l13 < 1))) { goto B22; }
namespace\f64(($l2 + 56) & 0xFFFFFFFF);
goto B22;
B327:
namespace\f48(775049434, 317);
namespace\__trap();
B326:
namespace\f48(775049434, 323);
namespace\__trap();
B325:
namespace\f48(775049434, 329);
namespace\__trap();
B324:
$l8 = ($l8 + 4294967292) & 0xFFFFFFFF;
continue 1;
}
B22:
$__bloodpdfEngineG0 = ($l2 + 80) & 0xFFFFFFFF;
}
}
