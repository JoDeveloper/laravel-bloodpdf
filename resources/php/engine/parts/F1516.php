<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1516 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l7 = 0.0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l4 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = ($l0 + 2000) & 0xFFFFFFFF;
$t0 = namespace\__loadI32($l0 + 3080);
$l6 = (namespace\__loadI64($l0 + 3088));
F478::run(($l4 + 32) & 0xFFFFFFFF, $l2, $l5, (($l6 === 0)) ? 1299072 : $t0, $l6);
$l7 = (namespace\__loadF64($l2 + 24));
namespace\__storeF64($l2 + 24, $l3);
$l8 = ($l0 + 3080) & 0xFFFFFFFF;
$l9 = 0.0;
$l10 = $l3 - $l7;
$t3 = namespace\__loadF64($l4 + 56);
$l3 = $l10 + $t3;
if (((((int)(($l3 >= (0.0)))) === 0))) { goto B37; }
$l9 = $l3;
if ((($l3 != (0.0)))) { goto B37; }
$l9 = 0.0;
B37:
namespace\__storeF64($l4 + 24, $l9);
namespace\__storeF64($l4 + 16, (namespace\__loadF64($l4 + 48)));
namespace\__storeF64($l4 + 8, (namespace\__loadF64($l4 + 40)));
namespace\__storeF64($l4, (namespace\__loadF64($l4 + 32)));
F147::run($l2, $l4, $l5, $l8);
if ((($l10 == (0.0)))) { goto B63; }
$t10 = namespace\__loadI64($l0 + 264);
$l8 = (namespace\__loadI32($l2 + 84));
if ((!(($l8 ^ \PHP_INT_MIN) < ($t10 ^ \PHP_INT_MIN)))) { goto B62; }
$l8 = ((namespace\__loadI32($l0 + 256)) + ((($l8 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l6 = (namespace\__loadI64((($l8 + 2520) & 0xFFFFFFFF)));
$t15 = namespace\__loadI64((($l8 + 2512) & 0xFFFFFFFF));
if (((((($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $t15) === 0))) { goto B63; }
F959::run($l0, $l1, $l2);
B63:
if ((($l10 <= (0.01)))) { goto B56; }
if (((((namespace\__loadI328U($l2 + 102)) & 255) !== 4))) { goto B56; }
$t20 = namespace\__loadI64($l0 + 264);
$l8 = (namespace\__loadI32($l2 + 84));
if ((!(($l8 ^ \PHP_INT_MIN) < ($t20 ^ \PHP_INT_MIN)))) { goto B56; }
$l11 = (namespace\__loadI64($l2 + 40));
if ((($l11 === 0))) { goto B56; }
$l12 = ((namespace\__loadI32($l0 + 256)) + ((($l8 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l12 + 3070)) <= 1))) { goto B94; }
$t28 = namespace\__loadI32($l0 + 3080);
$l6 = (namespace\__loadI64($l0 + 3088));
F478::run(($l4 + 32) & 0xFFFFFFFF, $l2, $l5, (($l6 === 0)) ? 1299072 : $t28, $l6);
namespace\__storeI64($l4 + 88, 0);
namespace\__storeI64($l4 + 96, 0);
namespace\__storeI64($l4 + 104, 0);
namespace\__storeI64($l4 + 64, 0);
namespace\__storeI64($l4 + 72, 0);
namespace\__storeI64($l4 + 80, 0);
$l7 = (namespace\__loadF64($l4 + 56));
$l13 = (namespace\__loadI32($l2 + 32));
$l14 = ($l13 + 84) & 0xFFFFFFFF;
$l6 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l8 = ($l14 + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = $l8;
if ((($l11 === $l6))) { goto B57; }
$t33 = namespace\__loadI64($l0 + 264);
$l18 = (namespace\__loadI32($l5));
if ((!(($l18 ^ \PHP_INT_MIN) < ($t33 ^ \PHP_INT_MIN)))) { goto B61; }
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l8 = ($l5 + 104) & 0xFFFFFFFF;
$l18 = ((namespace\__loadI32($l0 + 256)) + ((($l18 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((((namespace\__loadI328U($l18 + 3036)) & 6) === 2))) { continue 1; }
break;
}
if (((namespace\__loadI328U((($l18 + 1608) & 0xFFFFFFFF))))) { goto B141; }
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
if ((($l15 === 0))) { goto B60; }
B141:
if (((namespace\__loadI328U((($l18 + 1656) & 0xFFFFFFFF))))) { goto B149; }
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
if ((($l15 === 0))) { goto B59; }
B149:
$l3 = 0.0;
$l5 = ($l5 + 4294967212) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l5 + 102)) === 14))) { goto B158; }
$l3 = (namespace\__loadF64($l18 + 2856));
B158:
$t48 = namespace\__loadI64($l0 + 2136);
$l8 = (namespace\__loadI32($l5 + 88));
if ((!(($l8 ^ \PHP_INT_MIN) < ($t48 ^ \PHP_INT_MIN)))) { goto B58; }
$t51 = namespace\__loadF64($l5 + 24);
$l8 = ((namespace\__loadI32($l0 + 2128)) + ((($l8 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l9 = (namespace\__loadF64($l8 + 32));
$l19 = (namespace\__loadF64($l8 + 48));
$l20 = (namespace\__loadF64($l8 + 64));
$l21 = (namespace\__loadF64($l8 + 80));
$l22 = (($l9 + $l19) + $l20) + $l21;
$l9 = (F1120::run($l18, ($l10 + $t51) - $l22, $l7, $l9, $l19, $l20, $l21));
F946::run(($l4 + 88) & 0xFFFFFFFF, $l3);
$t58 = namespace\__loadF64($l5 + 24);
$l9 = ($l22 + $l9) - $t58;
if (((((int)(($l9 >= (0.0)))) === 0))) { goto B187; }
if ((($l9 != (0.0)))) { goto B186; }
B187:
$l9 = 0.0;
B186:
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
F946::run(($l4 + 64) & 0xFFFFFFFF, $l9);
$l17 = $l17 + $l3;
continue 1;
}
B94:
$l5 = (namespace\__loadI32($l2 + 32));
if (((((int)(((namespace\__loadI64($l2 + 48)) === 0))) === 0))) { goto B205; }
namespace\__store24($l4 + 32, 0, $l11, $l5);
namespace\f539(($l4 + 32) & 0xFFFFFFFF, $l11, $l11, 229264745);
$l5 = (namespace\__loadI32($l4 + 32));
$l6 = (namespace\__loadI64($l4 + 40));
namespace\__store24($l2 + 32, (namespace\__loadI64($l4 + 48)), $l6, $l5);
B205:
$l3 = $l10 * (0.5);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === 0))) { goto B56; }
$t68 = namespace\__loadI64($l0 + 264);
$l8 = (namespace\__loadI32((($l5 + 84) & 0xFFFFFFFF)));
if ((!(($l8 ^ \PHP_INT_MIN) < ($t68 ^ \PHP_INT_MIN)))) { goto B229; }
$l8 = ((namespace\__loadI32($l0 + 256)) + ((($l8 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((((namespace\__loadI328U($l8 + 3036)) & 6) === 2))) { goto B229; }
if ((((namespace\__loadI328U((($l8 + 1608) & 0xFFFFFFFF))) === 0))) { goto B229; }
if ((((namespace\__loadI328U((($l8 + 1656) & 0xFFFFFFFF))) === 0))) { goto B229; }
$t78 = namespace\__loadI328U($l12 + 3073);
$t79 = namespace\__loadI328U($l8 + 3074);
$t81 = (F661::run($t78, $t79)) & 255;
if ($t81 === 0) { goto B248; } elseif ($t81 === 1) { goto B248; } elseif ($t81 === 2) { goto B229; } elseif ($t81 === 3) { goto B246; } elseif ($t81 === 4) { goto B229; } elseif ($t81 === 5) { goto B246; } elseif ($t81 === 6) { goto B247; } else { goto B229; }
B248:
if (((namespace\__loadI328U((($l8 + 1488) & 0xFFFFFFFF))))) { goto B229; }
$t84 = namespace\__loadF64((($l5 + 24) & 0xFFFFFFFF));
F1516::run($l0, $l1, $l5, $l10 + $t84);
goto B229;
B247:
F113::run($l0, $l5, 0.0, $l3);
goto B229;
B246:
F113::run($l0, $l5, 0.0, $l10);
B229:
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$l5 = ($l5 + 104) & 0xFFFFFFFF;
continue 1;
}
B62:
namespace\f48(1642415027, 45);
namespace\__trap();
B61:
namespace\f48(114632372, 80);
namespace\__trap();
B60:
namespace\f45(114632372, 112);
namespace\__trap();
B59:
namespace\f45(114632372, 122);
namespace\__trap();
B58:
namespace\f48(114632372, 136);
namespace\__trap();
B57:
$l3 = 1.0;
if ((($l17 > (1.0)))) { goto B288; }
if ((($l17 != $l17))) { goto B288; }
$l3 = $l17;
if ((($l17 != (1.0)))) { goto B288; }
$l3 = 1.0;
B288:
$l19 = $l10 * $l3;
$l14 = (namespace\__loadI32($l4 + 64));
$l23 = (namespace\__loadI64($l4 + 72));
$l18 = (namespace\__loadI32($l4 + 88));
$l24 = (namespace\__loadI64($l4 + 96));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l17 > (0.0)))) === 0))) { goto B313; }
$l9 = namespace\__fdiv($l19, $l17);
$l25 = 0;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = ((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === $l6))) { goto B324; }
if ((($l24 === $l6))) { goto B312; }
$l8 = ($l18 + $l5) & 0xFFFFFFFF;
$l3 = (namespace\__loadF64($l8));
if (((((int)(($l3 > (0.0)))) === 0))) { goto B332; }
if ((!(($l6 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B311; }
$l7 = (namespace\__loadF64((($l14 + $l5) & 0xFFFFFFFF)));
if (((($l9 * $l3) > $l7))) { goto B331; }
B332:
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l5 = ($l5 + 8) & 0xFFFFFFFF;
continue 1;
B331:
break;
}
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
namespace\__storeI64($l8, 0);
$l17 = $l17 - $l3;
$l19 = $l19 - $l7;
$l25 = 1;
continue 1;
B324:
break;
}
if (($l25 & 1)) { continue 1; }
break;
}
B313:
$l6 = 0;
if ((((namespace\__loadI64($l2 + 48)) === 0))) { goto B367; }
$l26 = $l11;
goto B366;
B367:
namespace\__store24($l4 + 32, 0, $l11, $l13);
namespace\f539(($l4 + 32) & 0xFFFFFFFF, $l11, $l11, 229264745);
$l13 = (namespace\__loadI32($l4 + 32));
$l26 = (namespace\__loadI64($l4 + 40));
namespace\__store24($l2 + 32, (namespace\__loadI64($l4 + 48)), $l26, $l13);
B366:
$l27 = ($l13 + 84) & 0xFFFFFFFF;
$l28 = 0;
$l3 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l8 = ($l27 + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = $l8;
if ((($l11 === $l6))) { goto B400; }
$t107 = namespace\__loadI64($l0 + 264);
$l25 = (namespace\__loadI32($l5));
if (((($l25 ^ \PHP_INT_MIN) < ($t107 ^ \PHP_INT_MIN)))) { goto B399; }
namespace\f48(114632372, 274);
namespace\__trap();
B400:
if ((((namespace\__loadI64($l4 + 80)) === 0))) { goto B411; }
namespace\f85($l14);
B411:
if ((((namespace\__loadI64($l4 + 104)) === 0))) { goto B417; }
namespace\f85($l18);
B417:
$l3 = $l10 - $l3;
if (((((int)(($l3 <= (0.01)))) === 0))) { goto B395; }
goto B56;
B399:
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l8 = ($l5 + 104) & 0xFFFFFFFF;
$l25 = ((namespace\__loadI32($l0 + 256)) + ((($l25 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((((namespace\__loadI328U($l25 + 3036)) & 6) === 2))) { continue 1; }
break;
}
if ((($l28 === $l24))) { goto B310; }
$l5 = ($l5 + 4294967212) & 0xFFFFFFFF;
$l8 = ((($l28 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$l9 = (namespace\__loadF64((($l18 + $l8) & 0xFFFFFFFF)));
if (((((int)(($l9 > (0.0)))) === 0))) { goto B441; }
$l9 = namespace\__fdiv(($l19 * $l9), $l17);
goto B440;
B441:
$l9 = 0.0;
if (((((int)(((namespace\__loadF64($l25 + 2856)) > (0.0)))) === 0))) { goto B440; }
if ((((namespace\__loadI328U($l5 + 102)) === 14))) { goto B440; }
if ((!(($l28 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B309; }
$l9 = (namespace\__loadF64((($l14 + $l8) & 0xFFFFFFFF)));
B440:
$l7 = (namespace\__loadF64($l5 + 24));
if (((((int)(($l3 > (0.0)))) === 0))) { goto B464; }
F113::run($l0, $l5, 0.0, $l3);
B464:
if (((((int)(($l9 > (0.0)))) === 0))) { goto B469; }
F1516::run($l0, $l1, $l5, $l9 + $l7);
B469:
$l28 = (\is_int($v64 = $l28 + 1) ? $v64 : namespace\__add64($l28, 1));
$l3 = $l3 + $l9;
continue 1;
B395:
break;
}
if ((($l15 === 0))) { goto B480; }
$l9 = namespace\__u64tof($l15);
if (((((int)(($l26 === 0))) === 0))) { goto B485; }
$l13 = 1299072;
goto B484;
B485:
if ((((namespace\__loadI64($l2 + 48)) !== 0))) { goto B484; }
namespace\__store24($l4 + 32, 0, $l26, $l13);
namespace\f539(($l4 + 32) & 0xFFFFFFFF, $l26, $l26, 229264745);
$l13 = (namespace\__loadI32($l4 + 32));
$l6 = (namespace\__loadI64($l4 + 40));
namespace\__store24($l2 + 32, (namespace\__loadI64($l4 + 48)), $l6, $l13);
B484:
$l9 = namespace\__fdiv($l3, $l9);
$l14 = ($l13 + 84) & 0xFFFFFFFF;
$l6 = 0;
$l3 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l8 = ($l14 + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = $l8;
if ((($l26 === $l6))) { goto B56; }
$t138 = namespace\__loadI64($l0 + 264);
$l18 = (namespace\__loadI32($l5));
if ((!(($l18 ^ \PHP_INT_MIN) < ($t138 ^ \PHP_INT_MIN)))) { goto B308; }
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l8 = ($l5 + 104) & 0xFFFFFFFF;
$l18 = ((namespace\__loadI32($l0 + 256)) + ((($l18 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((((namespace\__loadI328U($l18 + 3036)) & 6) === 2))) { continue 1; }
break;
}
$l3 = ((namespace\__loadI328U((($l18 + 1608) & 0xFFFFFFFF)))) ? $l3 : ($l9 + $l3);
if (((((int)(($l3 > (0.0)))) === 0))) { goto B535; }
F113::run($l0, ($l5 + 4294967212) & 0xFFFFFFFF, 0.0, $l3);
B535:
$l3 = ((namespace\__loadI328U((($l18 + 1656) & 0xFFFFFFFF)))) ? $l3 : ($l9 + $l3);
continue 1;
}
B480:
$l9 = namespace\__u64tof($l16);
$l5 = (namespace\__loadI328U($l12 + 3070));
if (((((int)(($l26 === 0))) === 0))) { goto B551; }
$l13 = 1299072;
goto B550;
B551:
if ((((namespace\__loadI64($l2 + 48)) !== 0))) { goto B550; }
namespace\__store24($l4 + 32, 0, $l26, $l13);
namespace\f539(($l4 + 32) & 0xFFFFFFFF, $l26, $l26, 229264745);
$l13 = (namespace\__loadI32($l4 + 32));
$l6 = (namespace\__loadI64($l4 + 40));
namespace\__store24($l2 + 32, (namespace\__loadI64($l4 + 48)), $l6, $l13);
B550:
$l14 = ($l13 + 84) & 0xFFFFFFFF;
$l17 = $l3 * (0.5);
$l20 = $l9 + (-1.0);
$l10 = namespace\__fdiv($l3, $l9);
$l19 = namespace\__fdiv($l3, ($l9 + (1.0)));
$l6 = 0;
$l2 = (int)((($l5 & 255) === 3));
$l24 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l8 = ($l14 + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = $l8;
if ((($l26 === $l6))) { goto B56; }
$t155 = namespace\__loadI64($l0 + 264);
$l18 = (namespace\__loadI32($l5));
if ((!(($l18 ^ \PHP_INT_MIN) < ($t155 ^ \PHP_INT_MIN)))) { goto B307; }
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l8 = ($l5 + 104) & 0xFFFFFFFF;
if (((((namespace\__loadI328U((((((namespace\__loadI32($l0 + 256)) + ((($l18 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF))) & 6) === 2))) { continue 1; }
break;
}
$l7 = namespace\__u64tof($l24);
$l9 = $l3;
$t162 = (namespace\__loadI328U($l12 + 3072));
if ($t162 === 0) { goto B613; } elseif ($t162 === 1) { goto B613; } elseif ($t162 === 2) { goto B613; } elseif ($t162 === 3) { goto B612; } elseif ($t162 === 4) { goto B606; } elseif ($t162 === 5) { goto B607; } elseif ($t162 === 6) { goto B606; } elseif ($t162 === 7) { goto B606; } elseif ($t162 === 8) { goto B611; } elseif ($t162 === 9) { goto B610; } elseif ($t162 === 10) { goto B609; } elseif ($t162 === 11) { goto B608; } else { goto B613; }
B613:
$l9 = $l3;
if (($l2)) { goto B607; }
goto B606;
B612:
$l9 = $l3;
if ((($l2 === 0))) { goto B607; }
goto B606;
B611:
$l9 = $l17;
goto B607;
B610:
if ((!((1 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B606; }
$l9 = namespace\__fdiv(($l3 * $l7), $l20);
goto B607;
B609:
$l9 = $l10 * ($l7 + (0.5));
goto B607;
B608:
$l9 = $l19 * ($l7 + (1.0));
B607:
if (((((int)(($l9 > (0.0)))) === 0))) { goto B606; }
F113::run($l0, ($l5 + 4294967212) & 0xFFFFFFFF, 0.0, $l9);
B606:
$l24 = (\is_int($v64 = $l24 + 1) ? $v64 : namespace\__add64($l24, 1));
continue 1;
}
B312:
namespace\f48(114632372, 219);
namespace\__trap();
B311:
namespace\f48(114632372, 229);
namespace\__trap();
B310:
namespace\f48(114632372, 298);
namespace\__trap();
B309:
namespace\f48(114632372, 319);
namespace\__trap();
B308:
namespace\f48(114632372, 388);
namespace\__trap();
B307:
namespace\f48(114632372, 456);
namespace\__trap();
B56:
$__bloodpdfEngineG0 = ($l4 + 112) & 0xFFFFFFFF;
}
}
