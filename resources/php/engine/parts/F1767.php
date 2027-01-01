<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1767 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0.0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
do {
do {
$t0 = __loadF32($l1 + 32);
$l3 = $t0;
$t1 = (((int)(($l3 < (0.0)))) === 0);
if ($t1) { break 1; }
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t2;
break 2;
} while (false);
$l4 = $l3;
} while (false);
do {
do {
$t3 = __loadF32($l1 + 36);
$l3 = $t3;
$t4 = (((int)(($l3 < (0.0)))) === 0);
if ($t4) { break 1; }
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t5;
break 2;
} while (false);
$l5 = $l3;
} while (false);
do {
do {
$t6 = __loadF32($l1 + 40);
$l3 = $t6;
$t7 = (((int)(($l3 < (0.0)))) === 0);
if ($t7) { break 1; }
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t8;
break 2;
} while (false);
$l6 = $l3;
} while (false);
do {
do {
$t9 = __loadF32($l1 + 44);
$l3 = $t9;
$t10 = (((int)(($l3 < (0.0)))) === 0);
if ($t10) { break 1; }
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t11;
break 2;
} while (false);
$l7 = $l3;
} while (false);
$l8 = 0.0;
$l9 = 0.0;
do {
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t12;
$t13 = (((int)(($l10 > (0.0)))) === 0);
if ($t13) { break 1; }
$l9 = 0.0;
$l10 = $l2 + $l10;
$t14 = (((int)(($l10 >= (0.0)))) === 0);
if ($t14) { break 1; }
$l9 = $l10;
$t15 = ($l10 != (0.0));
if ($t15) { break 1; }
$l9 = 0.0;
} while (false);
do {
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t16;
$t17 = (((int)(($l10 > (0.0)))) === 0);
if ($t17) { break 1; }
$l8 = 0.0;
$l10 = $l2 + $l10;
$t18 = (((int)(($l10 >= (0.0)))) === 0);
if ($t18) { break 1; }
$l8 = $l10;
$t19 = ($l10 != (0.0));
if ($t19) { break 1; }
$l8 = 0.0;
} while (false);
$l10 = 0.0;
$l11 = 0.0;
do {
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t20;
$t21 = (((int)(($l12 > (0.0)))) === 0);
if ($t21) { break 1; }
$l11 = 0.0;
$l12 = $l2 + $l12;
$t22 = (((int)(($l12 >= (0.0)))) === 0);
if ($t22) { break 1; }
$l11 = $l12;
$t23 = ($l12 != (0.0));
if ($t23) { break 1; }
$l11 = 0.0;
} while (false);
do {
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t24;
$t25 = (((int)(($l12 > (0.0)))) === 0);
if ($t25) { break 1; }
$l10 = 0.0;
$l12 = $l2 + $l12;
$t26 = (((int)(($l12 >= (0.0)))) === 0);
if ($t26) { break 1; }
$l10 = $l12;
$t27 = ($l12 != (0.0));
if ($t27) { break 1; }
$l10 = 0.0;
} while (false);
$l3 = 0.0;
$l13 = 0.0;
do {
$t28 = (((int)(($l4 > (0.0)))) === 0);
if ($t28) { break 1; }
$l12 = 0.0;
do {
$l4 = $l2 + $l4;
$t29 = (((int)(($l4 >= (0.0)))) === 0);
if ($t29) { break 1; }
$l12 = $l4;
$t30 = ($l4 != (0.0));
if ($t30) { break 1; }
$l12 = 0.0;
} while (false);
$l13 = __f32($l12);
} while (false);
do {
$t31 = (((int)(($l5 > (0.0)))) === 0);
if ($t31) { break 1; }
$l4 = 0.0;
do {
$l5 = $l2 + $l5;
$t32 = (((int)(($l5 >= (0.0)))) === 0);
if ($t32) { break 1; }
$l4 = $l5;
$t33 = ($l5 != (0.0));
if ($t33) { break 1; }
$l4 = 0.0;
} while (false);
$l3 = __f32($l4);
} while (false);
$l14 = 0.0;
$l15 = 0.0;
do {
$t34 = (((int)(($l6 > (0.0)))) === 0);
if ($t34) { break 1; }
$l4 = 0.0;
do {
$l5 = $l2 + $l6;
$t35 = (((int)(($l5 >= (0.0)))) === 0);
if ($t35) { break 1; }
$l4 = $l5;
$t36 = ($l5 != (0.0));
if ($t36) { break 1; }
$l4 = 0.0;
} while (false);
$l15 = __f32($l4);
} while (false);
do {
$t37 = (((int)(($l7 > (0.0)))) === 0);
if ($t37) { break 1; }
$l4 = 0.0;
do {
$l2 = $l2 + $l7;
$t38 = (((int)(($l2 >= (0.0)))) === 0);
if ($t38) { break 1; }
$l4 = $l2;
$t39 = ($l2 != (0.0));
if ($t39) { break 1; }
$l4 = 0.0;
} while (false);
$l14 = __f32($l4);
} while (false);
__storeI64($l0 + 48, 0);
__storeF32($l0 + 44, $l14);
__storeF32($l0 + 40, $l15);
__storeF32($l0 + 36, $l3);
__storeF32($l0 + 32, $l13);
__storeF64($l0 + 24, $l10);
__storeF64($l0 + 16, $l11);
__storeF64($l0 + 8, $l8);
__storeF64($l0, $l9);
__storeI64($l0 + 56, 0);
}
}
