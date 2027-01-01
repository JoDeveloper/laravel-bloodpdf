<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1544 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
F1545::run(($l7 + 14) & 0xFFFFFFFF, $l1);
if (($addr = $l7 + 15) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t0;
if (($addr = $l7 + 14) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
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
$t6 = ($l10 != $l10);
if ($t6) { break 1; }
$l9 = $l10;
$t7 = ($l10 != (1.0));
if ($t7) { break 1; }
$l9 = 1.0;
} while (false);
$l3 = __fdiv($l3, $l9);
$t8 = (($l8 & 255) === 2);
if ($t8) { break 2; }
if (($addr = $l2 + 40) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t9 = \ord($__bloodpdfEngineM[$addr]);
$t10 = $t9 & 255;
if ($t10) { break 2; }
if (($addr = $l2 + 48) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t11 = \ord($__bloodpdfEngineM[$addr]);
$t12 = (((($t11 + 4294967295) & 0xFFFFFFFF) & 255) < 2);
if ($t12) { break 2; }
$l6 = $l6 * (__fdiv($l3, $l5));
break 2;
} while (false);
$l3 = $l5;
} while (false);
do {
do {
$t13 = (((int)(($l6 > (0.0)))) === 0);
if ($t13) { break 1; }
$t14 = (((int)(($l4 > (0.0)))) === 0);
if ($t14) { break 1; }
$t15 = (($l8 & 255) !== 2);
if ($t15) { break 1; }
$l10 = 1.0;
do {
$l5 = \floor(((__fdiv($l4, $l6)) + (0.5)));
$t16 = ($l5 < (1.0));
if ($t16) { break 1; }
$t17 = ($l5 != $l5);
if ($t17) { break 1; }
$l10 = $l5;
$t18 = ($l5 != (1.0));
if ($t18) { break 1; }
$l10 = 1.0;
} while (false);
$l5 = __fdiv($l4, $l10);
$t19 = (($l1 & 255) === 2);
if ($t19) { break 2; }
if (($addr = $l2 + 16) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t20 = \ord($__bloodpdfEngineM[$addr]);
$t21 = $t20 & 255;
if ($t21) { break 2; }
if (($addr = $l2 + 48) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t22 = \ord($__bloodpdfEngineM[$addr]);
$t23 = (((($t22 + 4294967295) & 0xFFFFFFFF) & 255) < 2);
if ($t23) { break 2; }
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
