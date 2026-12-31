<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1696 {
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
$l7 = $l10 - $l17;
$l13 = (($l7 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l7))[1]) & 9223372036854775807))) ? (0.0) : $l7) : (0.0);
$l17 = $l17 + $l13;
break 2;
} while (false);
$t5 = __loadI328U((($l4 + 1504) & 0xFFFFFFFF));
$l18 = $t5;
$t6 = __loadI328U((($l4 + 1552) & 0xFFFFFFFF));
$l19 = $t6;
$t7 = __loadF64($l11 + 8);
$l10 = $t7;
$t8 = __loadF64($l11 + 24);
$l20 = $t8;
F196::run(($l12 + 16) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, ($l4 + 1320) & 0xFFFFFFFF, $l7, $l14, $l13, $l16, $l15, $l10, $l20);
do {
do {
$t9 = __loadI64($l12 + 16);
$t10 = ($t9 !== 1);
if ($t10) { break 1; }
$t11 = __loadI64($l12 + 24);
$l21 = \unpack('e', \pack('q', $t11))[1];
break 2;
} while (false);
do {
$t12 = __loadF64($l4 + 2752);
$l22 = (int)(($t12 > (0.001)));
$t13 = ($l22 === 0);
if ($t13) { break 1; }
F197::run($l12, ($l4 + 1344) & 0xFFFFFFFF, $l8);
$t14 = __loadI64($l12);
$t15 = ($t14 !== 1);
if ($t15) { break 1; }
$t16 = __loadI64($l12 + 8);
$t17 = F198::run($l4, \unpack('e', \pack('q', $t16))[1], $l5, $l6);
$l21 = $t17;
break 2;
} while (false);
$l21 = (($l7 - (($l19 & 255) ? $l20 : (0.0))) - (($l18 & 255) ? $l10 : (0.0))) - $l17;
$l21 = (($l21 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l21))[1]) & 9223372036854775807))) ? (0.0) : $l21) : (0.0);
$t18 = ($l22 === 0);
if ($t18) { break 1; }
$t19 = __loadI328U((($l4 + 1360) & 0xFFFFFFFF));
$t20 = $t19;
if ($t20) { break 1; }
F1706::run(($l12 + 32) & 0xFFFFFFFF, $l4, $l7, $l8, $l5, $l6);
$t21 = __loadF64($l12 + 40);
$l8 = $t21;
$t22 = __loadI328U($l12 + 32);
$l5 = $t22;
do {
$t23 = __loadI328U($l12 + 48);
$t24 = ($t23 !== 1);
if ($t24) { break 1; }
$t25 = __loadF64($l12 + 56);
$t26 = F54::run($l21, $t25);
$l21 = $t26;
} while (false);
$t27 = (($l5 & 255) !== 1);
if ($t27) { break 1; }
$t28 = F55::run($l21, $l8);
$l21 = $t28;
} while (false);
$t29 = F199::run($l1, $l2, $l3, $l4, $l21, $l7, $l14, $l13, $l16, $l15, $l10, $l20);
$l13 = $t29;
$l17 = $l17 + $l13;
$t30 = $l9 & 255;
if ($t30) { break 1; }
F948::run((int)((($l19 & 255) === 0)), (int)((($l18 & 255) === 0)), $l7, $l17, $l11);
} while (false);
__storeF64($l0 + 8, $l17);
__storeF64($l0, $l13);
$__bloodpdfEngineG0 = ($l12 + 64) & 0xFFFFFFFF;
}
}
