<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1171 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0;
$l12 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
$t0 = __loadF64($l5 + 24);
$l13 = $t0;
$t1 = __loadF64($l5 + 8);
$l14 = $t1;
$t2 = __loadF64($l6 + 24);
$l15 = $t2;
$t3 = __loadF64($l6 + 8);
$l16 = $t3;
$l17 = (($l13 + $l14) + $l15) + $l16;
do {
do {
$t4 = (($l9 & 255) !== 1);
if ($t4) { break 1; }
$t5 = F152::run(0.0, $l10 - $l17);
$l13 = $t5;
$l17 = $l17 + $l13;
break 2;
} while (false);
$t6 = __loadI328U((($l4 + 1632) & 0xFFFFFFFF));
$l18 = $t6;
$t7 = __loadI328U((($l4 + 1680) & 0xFFFFFFFF));
$l19 = $t7;
$t8 = __loadF64($l11 + 8);
$l10 = $t8;
$t9 = __loadF64($l11 + 24);
$l20 = $t9;
F1204::run(($l12 + 16) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, ($l4 + 1448) & 0xFFFFFFFF, $l7, $l14, $l13, $l16, $l15, $l10, $l20);
do {
do {
$t10 = __loadI64($l12 + 16);
$t11 = ($t10 !== 1);
if ($t11) { break 1; }
$t12 = __loadI64($l12 + 24);
$l21 = \unpack('e', \pack('q', $t12))[1];
break 2;
} while (false);
do {
$t13 = __loadF64($l4 + 2928);
$l22 = (int)(($t13 > (0.001)));
$t14 = ($l22 === 0);
if ($t14) { break 1; }
F511::run($l12, ($l4 + 1472) & 0xFFFFFFFF, $l8);
$t15 = __loadI64($l12);
$t16 = ($t15 !== 1);
if ($t16) { break 1; }
$t17 = __loadI64($l12 + 8);
$t18 = F1686::run($l4, \unpack('e', \pack('q', $t17))[1], $l8, $l5, $l6);
$l21 = $t18;
break 2;
} while (false);
$t19 = F152::run(0.0, (($l7 - (($l19 & 255) ? $l20 : (0.0))) - (($l18 & 255) ? $l10 : (0.0))) - $l17);
$l21 = $t19;
$t20 = ($l22 === 0);
if ($t20) { break 1; }
$t21 = __loadI328U((($l4 + 1488) & 0xFFFFFFFF));
$t22 = $t21;
if ($t22) { break 1; }
F956::run(($l12 + 32) & 0xFFFFFFFF, $l4, $l7, $l8, $l5, $l6);
$t23 = __loadF64($l12 + 40);
$l8 = $t23;
$t24 = __loadI328U($l12 + 32);
$l5 = $t24;
do {
$t25 = __loadI328U($l12 + 48);
$t26 = ($t25 !== 1);
if ($t26) { break 1; }
$t27 = __loadF64($l12 + 56);
$t28 = F157::run($l21, $t27);
$l21 = $t28;
} while (false);
$t29 = (($l5 & 255) !== 1);
if ($t29) { break 1; }
$t30 = F152::run($l21, $l8);
$l21 = $t30;
} while (false);
$t31 = F1195::run($l1, $l2, $l3, $l4, $l21, $l7, $l14, $l13, $l16, $l15, $l10, $l20);
$l13 = $t31;
$l17 = $l17 + $l13;
$t32 = $l9 & 255;
if ($t32) { break 1; }
F514::run((int)((($l19 & 255) === 0)), (int)((($l18 & 255) === 0)), $l7, $l17, $l11);
} while (false);
__storeF64($l0 + 8, $l17);
__storeF64($l0, $l13);
$__bloodpdfEngineG0 = ($l12 + 64) & 0xFFFFFFFF;
}
}
