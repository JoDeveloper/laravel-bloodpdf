<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1531 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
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
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0.0;
$l11 = ($__bloodpdfEngineG0 - 320) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
$l12 = (namespace\__loadF64($l4 + 24));
if (((namespace\__loadI328U($l3 + 48)))) { goto B33; }
if (((((namespace\__loadI328U($l3 + 49)) & 1) === 0))) { goto B32; }
B33:
$l13 = \unpack('q', \pack('e', $l12))[1];
goto B31;
B32:
$l14 = (namespace\__loadI32($l3 + 40));
F873::run(($l11 + 8) & 0xFFFFFFFF, ($l1 + 1472) & 0xFFFFFFFF, $l14);
$l13 = (namespace\__loadI64($l11 + 24));
namespace\__storeI64($l11 + 48, $l13);
namespace\__storeI64($l11 + 40, (namespace\__loadI64($l11 + 16)));
namespace\__storeI64($l11 + 32, (namespace\__loadI64($l11 + 8)));
$l15 = (namespace\__loadI64($l1 + 1624));
if ((!(($l14 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B62; }
$l16 = (namespace\__loadI32($l1 + 1616));
$l17 = ($l16 + ((($l14 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t12 = namespace\__loadI328U((($l17 + 27) & 0xFFFFFFFF));
$l18 = (F1166::run(($l11 + 32) & 0xFFFFFFFF, $t12));
if ((($l13 < 1))) { goto B73; }
namespace\f64(($l11 + 32) & 0xFFFFFFFF);
B73:
$l19 = 0;
$l13 = 0;
if (($l18 & 1)) { goto B30; }
$l20 = (namespace\__loadI64($l1 + 264));
$l18 = (namespace\__loadI32($l3 + 44));
$l21 = $l18;
if ((!(($l21 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B61; }
$l19 = 0;
$l13 = 0;
$l22 = (namespace\__loadI32($l1 + 256));
$l23 = ($l22 + ((($l18 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((namespace\__loadI328U((($l23 + 1488) & 0xFFFFFFFF))))) { goto B30; }
$t22 = namespace\__loadI64($l1 + 2136);
$l3 = (namespace\__loadI32($l4 + 88));
if ((!(($l3 ^ \PHP_INT_MIN) < ($t22 ^ \PHP_INT_MIN)))) { goto B60; }
$l3 = ((namespace\__loadI32($l1 + 2128)) + ((($l3 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l24 = (namespace\__loadF64($l3 + 32));
$l25 = (namespace\__loadF64($l3 + 48));
$l26 = (namespace\__loadF64($l3 + 64));
$l27 = (namespace\__loadF64($l3 + 80));
$l28 = (($l24 + $l25) + $l26) + $l27;
if (((((int)(($l12 > ($l6 + (0.01))))) === 0))) { goto B54; }
if (((namespace\__loadI328U($l23 + 336)))) { goto B54; }
$l29 = (namespace\__loadF64($l3 + 16));
$l30 = (namespace\__loadF64($l3));
$l31 = (namespace\__loadI328U($l4 + 102));
if ((($l31 === 5))) { goto B57; }
$l3 = ($l17 + 4) & 0xFFFFFFFF;
$l32 = ($l20 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l3 = (namespace\__loadI32($l3));
if ((($l3 === 4294967295))) { goto B57; }
$l13 = $l3;
if ((!(($l13 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B59; }
$l17 = ($l16 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l17 + 26) & 0xFFFFFFFF))) !== 1))) { goto B137; }
$l33 = 0;
$t42 = namespace\__loadI64($l1 + 1424);
if ((!(($l13 ^ \PHP_INT_MIN) < ($t42 ^ \PHP_INT_MIN)))) { goto B143; }
$l33 = (namespace\__loadI32((((namespace\__loadI32($l1 + 1416)) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B143:
if ((($l33 >= $l32))) { goto B58; }
$l3 = ($l22 + ((($l33 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l3 + 3035)) === 20))) { goto B137; }
if (((((namespace\__loadI328U($l3 + 3036)) & 6) === 2))) { goto B137; }
if (((F1514::run($l3)) & 1)) { goto B56; }
B137:
$l3 = ($l17 + 8) & 0xFFFFFFFF;
continue 1;
}
B62:
namespace\f48(286511853, 22);
namespace\__trap();
B61:
namespace\f48(286511853, 34);
namespace\__trap();
B60:
namespace\f48(286511853, 52);
namespace\__trap();
B59:
namespace\f48(1079181287, 14);
namespace\__trap();
B58:
namespace\f48(1079181287, 23);
namespace\__trap();
B57:
$l13 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
if ((($l13 === 0))) { goto B55; }
$l19 = (namespace\__loadI64($l8));
$l8 = ($l8 + 8) & 0xFFFFFFFF;
if ((($l19 === $l7))) { continue 1; }
break;
}
B56:
$l19 = 0;
$l13 = 0;
goto B30;
B55:
$l34 = $l28;
$l29 = ($l6 - $l30) - $l29;
if ((($l28 > $l29))) { goto B202; }
$l34 = $l28;
if ((($l29 != $l29))) { goto B202; }
if ((($l28 == $l29))) { goto B209; }
$l34 = $l29;
goto B202;
B209:
$l34 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l29))[1]) & (\unpack('q', \pack('e', $l28))[1]))))[1];
B202:
if ((($l31 !== 4))) { goto B222; }
$l3 = (namespace\__loadI32($l4 + 84));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B221; }
$l17 = ($l22 + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l16 = (namespace\__loadI328U($l17 + 3070));
if ((($l16 > 1))) { goto B229; }
if (((namespace\__loadI328U($l17 + 3071)))) { goto B54; }
B229:
$l30 = $l34 - $l28;
$l33 = ($l1 + 2000) & 0xFFFFFFFF;
$l10 = ($l20 & 0xFFFFFFFF);
$l19 = (namespace\__loadI64($l4 + 40));
$l13 = 0;
$l2 = (int)(($l16 < 2));
$l5 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l8 = namespace\__mul32((($l13 & 0xFFFFFFFF)), 104);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l19 === $l13))) { goto B250; }
$l14 = ((namespace\__loadI32($l4 + 32)) + $l8) & 0xFFFFFFFF;
$l3 = (namespace\__loadI32((($l14 + 84) & 0xFFFFFFFF)));
if ((($l3 >= $l10))) { goto B220; }
$l3 = ($l22 + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($l2)) { goto B262; }
$l14 = (namespace\__loadI328U((($l3 + 2040) & 0xFFFFFFFF)));
if ((($l14 === 2))) { goto B217; }
if ((($l14 !== 3))) { goto B269; }
if ((((namespace\__loadF64((($l3 + 2032) & 0xFFFFFFFF))) != (0.0)))) { goto B217; }
B269:
if ((($l14 !== 1))) { goto B276; }
if ((((namespace\__loadF64($l3 + 2024)) == (0.0)))) { goto B217; }
B276:
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
$l8 = ($l8 + 104) & 0xFFFFFFFF;
continue 1;
B262:
break;
}
$t80 = namespace\__loadI32((($l14 + 88) & 0xFFFFFFFF));
F110::run(($l11 + 72) & 0xFFFFFFFF, $t80, $l33);
$t81 = namespace\__loadF64($l14 + 24);
$t82 = namespace\__loadF64($l11 + 72);
$t83 = namespace\__loadF64($l11 + 88);
$l29 = ($t81 + $t82) + $t83;
$t84 = namespace\__loadI328U($l17 + 3073);
$t85 = namespace\__loadI328U($l3 + 3074);
$t87 = (((F602::run($t84, $t85)) & 255) + 4294967293) & 0xFFFFFFFF;
if ($t87 === 0) { goto B297; } elseif ($t87 === 1) { goto B295; } elseif ($t87 === 2) { goto B297; } elseif ($t87 === 3) { goto B296; } else { goto B295; }
B297:
$l29 = $l30;
goto B295;
B296:
$l29 = ($l30 + $l29) * (0.5);
B295:
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
if ((($l5 > $l29))) { continue 1; }
if ((($l29 != $l29))) { continue 1; }
$l5 = (($l5 == $l29)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l29))[1]) & (\unpack('q', \pack('e', $l5))[1]))))[1]) : $l29;
continue 1;
B250:
break;
}
if ((($l16 > 1))) { goto B54; }
$l5 = $l28 + $l5;
if ((($l12 < $l5))) { goto B54; }
if ((($l5 != $l5))) { goto B54; }
if ((($l12 == $l5))) { goto B326; }
$l12 = $l5;
goto B54;
B326:
$l12 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l5))[1]) | (\unpack('q', \pack('e', $l12))[1]))))[1];
goto B54;
B222:
if ((($l31 !== 5))) { goto B54; }
if (((namespace\__loadI328U($l23 + 3077)))) { goto B54; }
if (((namespace\__loadI328U($l23 + 3078)))) { goto B54; }
$l3 = (namespace\__loadI32($l1 + 3572));
if ((($l3 > 2))) { goto B54; }
$l12 = (namespace\__loadF64($l4 + 16));
F1537::run(($l11 + 232) & 0xFFFFFFFF, $l1);
namespace\__storeI32($l1 + 3572, ($l3 + 1) & 0xFFFFFFFF);
namespace\__storeI64($l1 + 3512, 0);
$l4 = (namespace\__loadI32($l1 + 3580));
namespace\__storeI32($l1 + 3580, $l14);
namespace\__storeI64($l11 + 224, (namespace\__loadI64($l1 + 1904)));
namespace\__storeI64($l11 + 216, (namespace\__loadI64($l1 + 1880)));
namespace\__storeI64($l11 + 208, (namespace\__loadI64($l1 + 1856)));
namespace\__storeI64($l11 + 200, (namespace\__loadI64($l1 + 1832)));
namespace\__storeI64($l11 + 192, (namespace\__loadI64($l1 + 1984)));
namespace\__storeI64($l11 + 184, (namespace\__loadI64($l1 + 1976)));
namespace\__storeI64($l11 + 176, (namespace\__loadI64($l1 + 1968)));
$l13 = (namespace\__loadI64($l1 + 3088));
namespace\__storeF64($l11 + 64, $l34);
namespace\__storeI64($l11 + 56, 1);
F512::run(($l11 + 72) & 0xFFFFFFFF, $l1, $l2, $l14, $l5, $l6, $l10, 1, $l12, ($l11 + 56) & 0xFFFFFFFF);
$l3 = (namespace\__loadI32($l1 + 3572));
$l8 = ($l3 + 4294967295) & 0xFFFFFFFF;
if ((($l8 > $l3))) { goto B219; }
namespace\__storeI32($l1 + 3580, $l4);
namespace\__storeI32($l1 + 3572, $l8);
$l3 = (namespace\__loadI32($l11 + 160));
$t114 = namespace\__loadI32($l11 + 104);
$t115 = namespace\__loadI64($l11 + 112);
$t116 = namespace\__loadI64($l11 + 120);
namespace\f473($t114, $t115, $t116);
$t117 = namespace\__loadI64($l1 + 2136);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t117 ^ \PHP_INT_MIN)))) { goto B218; }
$l3 = ((namespace\__loadI32($l1 + 2128)) + ((($l3 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l12 = (namespace\__loadF64($l3 + 80));
$l5 = (namespace\__loadF64($l3 + 48));
F1010::run($l1, ($l11 + 232) & 0xFFFFFFFF);
$t122 = namespace\__loadI64($l11 + 256);
F170::run(($l1 + 3176) & 0xFFFFFFFF, $t122);
$t123 = namespace\__loadI64($l11 + 264);
F170::run(($l1 + 3200) & 0xFFFFFFFF, $t123);
$t124 = namespace\__loadI64($l11 + 272);
F472::run(($l1 + 3152) & 0xFFFFFFFF, $t124);
$t125 = namespace\__loadI64($l11 + 280);
F467::run(($l1 + 3440) & 0xFFFFFFFF, $t125);
$l19 = (namespace\__loadI64($l11 + 288));
$t127 = namespace\__loadI32($l11 + 232);
$t128 = namespace\__loadI64($l11 + 240);
$t129 = namespace\__loadI64($l11 + 248);
F1538::run($t127, $t128, $t129);
F1137::run(($l1 + 3464) & 0xFFFFFFFF, $l19);
F458::run(($l1 + 3080) & 0xFFFFFFFF, $l13);
F457::run(($l1 + 1752) & 0xFFFFFFFF, ($l11 + 176) & 0xFFFFFFFF);
$t130 = namespace\__loadF64($l1 + 3512);
$l12 = $l12 + ($l5 + $t130);
$l20 = (namespace\__loadI64($l1 + 264));
goto B54;
B221:
namespace\f48(323352079, 1);
namespace\__trap();
B220:
namespace\f48(323352079, 64);
namespace\__trap();
B219:
namespace\f45(280633038, 45);
namespace\__trap();
B218:
namespace\f48(280633038, 54);
namespace\__trap();
B217:
$l12 = 0.0;
B54:
if ((!(($l21 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B29; }
$t134 = F1113::run(((namespace\__loadI32($l1 + 256)) + ((($l18 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l12 - $l28, $l6, $l24, $l25, $l26, $l27);
$l13 = \unpack('q', \pack('e', ($l28 + $t134)))[1];
B31:
$l19 = 1;
B30:
namespace\__storeI64($l0, $l19);
namespace\__storeI64($l0 + 8, $l13);
$__bloodpdfEngineG0 = ($l11 + 320) & 0xFFFFFFFF;
return;
B29:
namespace\f48(286511853, 167);
namespace\__trap();
}
}
