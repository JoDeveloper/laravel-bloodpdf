<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2551 {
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
$l2 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = (namespace\__loadI32($l0 + 544));
$l4 = (namespace\__loadI64($l1 + 16));
$t2 = namespace\__loadI64($l1 + 8);
$l5 = (($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $t2;
if ((($l5 !== 4))) { goto B23; }
if (($l3)) { goto B23; }
if (((F299::run($l1, 1248288)) & 1)) { goto B32; }
if (((((F299::run($l1, 1248024)) & 1) === 0))) { goto B23; }
B32:
$l6 = (F2541::run($l0));
if ((($l6 === 0))) { goto B23; }
F2552::run($l0);
$t11 = namespace\__loadI64($l0 + 448);
if ((!(($l6 ^ \PHP_INT_MIN) < ($t11 ^ \PHP_INT_MIN)))) { goto B22; }
namespace\__storeI64($l0 + 448, $l6);
goto B22;
B23:
$l7 = (namespace\__loadI64($l0 + 448));
$l6 = (namespace\__loadI64($l0 + 472));
if ((($l6 !== 0))) { goto B55; }
if (((($l7 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B55; }
$t17 = namespace\__loadI64($l0 + 280);
$l8 = (namespace\__loadI32((((((namespace\__loadI32($l0 + 440)) + (((($l7 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF)));
if ((!(($l8 ^ \PHP_INT_MIN) < ($t17 ^ \PHP_INT_MIN)))) { goto B53; }
$t21 = namespace\__loadI64($l0 + 400);
$l9 = ((namespace\__loadI32($l0 + 272)) + ((($l8 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l8 = (namespace\__loadI3216U($l9 + 24));
if ((!(($l8 ^ \PHP_INT_MIN) < ($t21 ^ \PHP_INT_MIN)))) { goto B54; }
$l10 = ((namespace\__loadI32($l0 + 392)) + ((($l8 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l11 = (namespace\__loadI64($l10 + 16));
$t27 = namespace\__loadI64($l10 + 8);
$l12 = (int)(($l11 < -6917529027641081856));
if ((((($l12) ? (((($l11 >> 56) & 255)) & 31) : $t27) !== $l5))) { goto B55; }
$l9 = (namespace\__loadI328U($l9 + 27));
if ((($l5 === 0))) { goto B85; }
$t31 = namespace\__loadI32($l10);
$t32 = namespace\__loadI32($l1);
if (((namespace\f21(($l12) ? $l10 : $t31, (($l4 < -6917529027641081856)) ? $l1 : $t32, ($l5 & 0xFFFFFFFF))))) { goto B55; }
B85:
F2545::run($l0);
$l4 = (namespace\__loadI64($l0 + 496));
if ((($l4 === 0))) { goto B22; }
if (($l9 & 1)) { goto B22; }
if (((((namespace\f383(1248360, $l1)) & 1) === 0))) { goto B101; }
namespace\__storeI64($l0 + 496, 0);
goto B22;
B101:
$t40 = namespace\__loadI32($l0 + 488);
$l3 = ((((namespace\__mul32((($l4 & 0xFFFFFFFF)), 12)) + $t40) & 0xFFFFFFFF) + 4294967284) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { goto B22; }
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l10 = (namespace\__loadI3216U($l3));
$l3 = ($l3 + 4294967284) & 0xFFFFFFFF;
if ((($l10 !== $l8))) { continue 1; }
break;
}
namespace\__storeI64($l0 + 496, $l4);
goto B22;
B55:
F670::run($l2, $l1);
$l13 = (namespace\__loadI64($l2 + 16));
namespace\__storeI64($l2 + 88, $l13);
$l14 = (namespace\__loadI64($l2 + 8));
namespace\__storeI64($l2 + 80, $l14);
namespace\__storeI32($l2 + 76, (namespace\__loadI32($l2 + 4)));
$l12 = (namespace\__loadI32($l2));
namespace\__storeI32($l2 + 72, $l12);
$l5 = (namespace\__loadI64($l0 + 496));
if ((($l5 === 0))) { goto B138; }
if ((($l3 === 0))) { goto B143; }
if ((((namespace\__loadI32($l0 + 548)) === 0))) { goto B138; }
B143:
$l4 = 0;
if (((namespace\f383(1248360, ($l2 + 72) & 0xFFFFFFFF)) & 1)) { goto B151; }
if (((((namespace\f383(1247904, ($l2 + 72) & 0xFFFFFFFF)) & 1) === 0))) { goto B138; }
$l8 = (int)(($l13 < -6917529027641081856));
$l11 = ($l8) ? (((($l13 >> 56) & 255)) & 31) : $l14;
$l15 = ($l11 & 0xFFFFFFFF);
$l4 = (\is_int($v64 = 1 - $l5) ? $v64 : namespace\__sub64(1, $l5));
$l16 = ($l8) ? (($l2 + 72) & 0xFFFFFFFF) : $l12;
$t57 = namespace\__loadI32($l0 + 488);
$l8 = ((((namespace\__mul32((($l5 & 0xFFFFFFFF)), 12)) + $t57) & 0xFFFFFFFF) + 4294967284) & 0xFFFFFFFF;
$l17 = (namespace\__loadI32($l0 + 392));
$l18 = (namespace\__loadI64($l0 + 400));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 1))) { goto B138; }
$l10 = (namespace\__loadI3216U($l8));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B137; }
$l10 = ($l17 + ((($l10 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l5 = (namespace\__loadI64($l10 + 16));
$t64 = namespace\__loadI64($l10 + 8);
$l9 = (int)(($l5 < -6917529027641081856));
if ((((($l9) ? (((($l5 >> 56) & 255)) & 31) : $t64) !== $l11))) { goto B178; }
if ((($l11 === 0))) { goto B177; }
$t67 = namespace\__loadI32($l10);
if ((((namespace\f21(($l9) ? $l10 : $t67, $l16, $l15)) === 0))) { goto B177; }
B178:
$l8 = ($l8 + 4294967284) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
continue 1;
B177:
break;
}
$l4 = (\is_int($v64 = 0 - $l4) ? $v64 : namespace\__sub64(0, $l4));
B151:
namespace\__storeI64($l0 + 496, $l4);
B138:
if (((((namespace\f383(1248408, ($l2 + 72) & 0xFFFFFFFF)) & 1) === 0))) { goto B203; }
if (($l3)) { goto B203; }
if ((($l13 < 1))) { goto B22; }
namespace\f64(($l2 + 72) & 0xFFFFFFFF);
goto B22;
B203:
$l3 = (int)(($l13 < -6917529027641081856));
$l14 = ($l3) ? (((($l13 >> 56) & 255)) & 31) : $l14;
$l19 = ($l14 & 0xFFFFFFFF);
$l15 = ($l3) ? (($l2 + 72) & 0xFFFFFFFF) : $l12;
$t74 = namespace\__loadI32($l0 + 464);
$l8 = ((((((($l6 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + $t74) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$l12 = (namespace\__loadI32($l0 + 392));
$l11 = (namespace\__loadI64($l0 + 400));
$l18 = (\is_int($v64 = $l14 + -4) ? $v64 : namespace\__add64($l14, -4));
$l4 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 > 0))) { goto B228; }
$t78 = namespace\__loadI32($l0 + 440);
$l8 = ((((((($l7 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + $t78) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$l16 = (namespace\__loadI32($l0 + 272));
$l18 = (namespace\__loadI64($l0 + 280));
$l20 = (\is_int($v64 = $l14 + -4) ? $v64 : namespace\__add64($l14, -4));
$l5 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l4 = $l5;
if ((($l4 < 2))) { goto B248; }
$l5 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B244; }
$l3 = (namespace\__loadI32($l8));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B243; }
$l10 = ($l16 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l3 = (namespace\__loadI3216U($l10 + 24));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B242; }
$l3 = ($l12 + ((($l3 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t87 = namespace\__loadI32($l3);
$l6 = (namespace\__loadI64($l3 + 16));
$l9 = (int)(($l6 < -6917529027641081856));
$l17 = ($l9) ? $l3 : $t87;
$t89 = namespace\__loadI64($l3 + 8);
$l6 = ($l9) ? (((($l6 >> 56) & 255)) & 31) : $t89;
if (((((namespace\__loadI328U($l10 + 27)) & 1) === 0))) { goto B247; }
namespace\__storeI64($l2 + 40, -5764607523034234880);
namespace\__storeI64($l2 + 32, $l6);
namespace\__storeI32($l2 + 28, 0);
namespace\__storeI32($l2 + 24, $l17);
if (((F299::run(($l2 + 24) & 0xFFFFFFFF, $l1)) & 1)) { goto B246; }
goto B241;
B248:
if ((($l13 < 1))) { goto B22; }
namespace\f64(($l2 + 72) & 0xFFFFFFFF);
goto B22;
B247:
if ((($l6 !== $l14))) { goto B245; }
if ((($l14 === 0))) { goto B246; }
if (((namespace\f21($l17, $l15, $l19)))) { goto B245; }
B246:
if ((($l13 < 1))) { goto B297; }
namespace\f64(($l2 + 72) & 0xFFFFFFFF);
B297:
F2552::run($l0);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((((namespace\__loadI64($l0 + 448)) < $l4))) { goto B22; }
F2545::run($l0);
continue 1;
}
B245:
if ((($l6 !== 5))) { goto B241; }
if (((namespace\f21($l17, 1058726, 5)))) { goto B241; }
if ((((1 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B317; }
$t106 = ($l20 & 0xFFFFFFFF);
if ($t106 === 0) { goto B321; } elseif ($t106 === 1) { goto B320; } else { goto B321; }
B321:
if ((((namespace\__loadI32($l15)) === 2036625250))) { goto B241; }
if ((((namespace\__loadI32($l15)) !== 1819112552))) { goto B317; }
goto B241;
B320:
if ((((namespace\f21($l15, 1058726, 5)) === 0))) { goto B241; }
B317:
if ((($l13 < 1))) { goto B22; }
namespace\f64(($l2 + 72) & 0xFFFFFFFF);
goto B22;
B244:
namespace\f48(775049434, 318);
namespace\__trap();
B243:
namespace\f48(775049434, 324);
namespace\__trap();
B242:
namespace\f48(775049434, 330);
namespace\__trap();
B241:
$l8 = ($l8 + 4294967292) & 0xFFFFFFFF;
continue 1;
}
B228:
if ((($l6 === 0))) { goto B357; }
$l3 = (namespace\__loadI3216U($l8));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B356; }
$l3 = ($l12 + ((($l3 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t117 = namespace\__loadI32($l3);
$l5 = (namespace\__loadI64($l3 + 16));
$l10 = (int)(($l5 < -6917529027641081856));
$l9 = ($l10) ? $l3 : $t117;
$t119 = namespace\__loadI64($l3 + 8);
$l5 = ($l10) ? (((($l5 >> 56) & 255)) & 31) : $t119;
if (((((namespace\__loadI328U((($l8 + 2) & 0xFFFFFFFF))) & 1) === 0))) { goto B374; }
namespace\__storeI64($l2 + 64, -5764607523034234880);
namespace\__storeI64($l2 + 56, $l5);
namespace\__storeI32($l2 + 52, 0);
namespace\__storeI32($l2 + 48, $l9);
if (((F299::run(($l2 + 48) & 0xFFFFFFFF, $l1)) & 1)) { goto B373; }
goto B355;
B374:
if ((($l5 !== $l14))) { goto B372; }
if ((($l14 === 0))) { goto B373; }
if (((namespace\f21($l9, $l15, $l19)))) { goto B372; }
B373:
if ((($l13 < 1))) { goto B395; }
namespace\f64(($l2 + 72) & 0xFFFFFFFF);
B395:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 < $l4))) { goto B22; }
F2549::run($l0);
$l6 = (namespace\__loadI64($l0 + 472));
continue 1;
}
B372:
if ((($l5 !== 5))) { goto B355; }
if (((namespace\f21($l9, 1058726, 5)))) { goto B355; }
if ((((1 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B415; }
$t135 = ($l18 & 0xFFFFFFFF);
if ($t135 === 0) { goto B419; } elseif ($t135 === 1) { goto B418; } else { goto B419; }
B419:
if ((((namespace\__loadI32($l15)) === 2036625250))) { goto B355; }
if ((((namespace\__loadI32($l15)) !== 1819112552))) { goto B415; }
goto B355;
B418:
if ((((namespace\f21($l15, 1058726, 5)) === 0))) { goto B355; }
B415:
if ((($l13 < 1))) { goto B22; }
namespace\f64(($l2 + 72) & 0xFFFFFFFF);
goto B22;
B357:
namespace\f48(775049434, 231);
namespace\__trap();
B356:
namespace\f48(775049434, 237);
namespace\__trap();
B355:
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l8 = ($l8 + 4294967292) & 0xFFFFFFFF;
continue 1;
}
B137:
namespace\f48(775049434, 183);
namespace\__trap();
B54:
namespace\f48(775049434, 65);
namespace\__trap();
B53:
namespace\f48(775049434, 59);
namespace\__trap();
B22:
$__bloodpdfEngineG0 = ($l2 + 96) & 0xFFFFFFFF;
}
}
