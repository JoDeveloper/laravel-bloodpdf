<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1970 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0;
$l7 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
F1968::run(($l7 + 14) & 0xFFFFFFFF, $l1);
$t0 = __loadI328U($l7 + 15);
$l8 = $t0;
$t1 = __loadI328U($l7 + 14);
$l1 = $t1;
do {
do {
$t2 = (((int)(($l3 > (0.0)))) === 0);
if ($t2) { break 1; }
$t3 = (((int)(($l5 > (0.0)))) === 0);
if ($t3) { break 1; }
$t4 = (($l1 & 255) !== 2);
if ($t4) { break 1; }
$l9 = 1.0;
do {
$l10 = \floor(((__fdiv($l3, $l5)) + (0.5)));
$t5 = ($l10 < (1.0));
if ($t5) { break 1; }
$l11 = \unpack('q', \pack('e', $l10))[1];
$t6 = __ltu64(9218868437227405312, ($l11 & 9223372036854775807));
if ($t6) { break 1; }
$l9 = (($l10 > (1.0))) ? $l10 : (\unpack('e', \pack('q', ($l11 & 4607182418800017408)))[1]);
} while (false);
$l3 = __fdiv($l3, $l9);
$t7 = (($l8 & 255) === 2);
if ($t7) { break 2; }
$t8 = __loadI328U($l2 + 40);
$t9 = $t8 & 255;
if ($t9) { break 2; }
$t10 = __loadI328U($l2 + 48);
$t11 = (((($t10 + 4294967295) & 0xFFFFFFFF) & 255) < 2);
if ($t11) { break 2; }
$l6 = $l6 * (__fdiv($l3, $l5));
break 2;
} while (false);
$l3 = $l5;
} while (false);
do {
do {
$t12 = (((int)(($l6 > (0.0)))) === 0);
if ($t12) { break 1; }
$t13 = (((int)(($l4 > (0.0)))) === 0);
if ($t13) { break 1; }
$t14 = (($l8 & 255) !== 2);
if ($t14) { break 1; }
$l10 = 1.0;
do {
$l5 = \floor(((__fdiv($l4, $l6)) + (0.5)));
$t15 = ($l5 < (1.0));
if ($t15) { break 1; }
$l11 = \unpack('q', \pack('e', $l5))[1];
$t16 = __ltu64(9218868437227405312, ($l11 & 9223372036854775807));
if ($t16) { break 1; }
$l10 = (($l5 > (1.0))) ? $l5 : (\unpack('e', \pack('q', ($l11 & 4607182418800017408)))[1]);
} while (false);
$l5 = __fdiv($l4, $l10);
$t17 = (($l1 & 255) === 2);
if ($t17) { break 2; }
$t18 = __loadI328U($l2 + 16);
$t19 = $t18 & 255;
if ($t19) { break 2; }
$t20 = __loadI328U($l2 + 48);
$t21 = (((($t20 + 4294967295) & 0xFFFFFFFF) & 255) < 2);
if ($t21) { break 2; }
$l3 = $l3 * (__fdiv($l5, $l6));
break 2;
} while (false);
$l5 = $l6;
} while (false);
__storeF64($l0 + 8, $l5);
__storeF64($l0, $l3);
$__bloodpdfEngineG0 = ($l7 + 16) & 0xFFFFFFFF;
}
}
