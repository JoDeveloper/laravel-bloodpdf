<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1402 {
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
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t13;
$l11 = $t12 - $l10;
$t14 = (((int)(($l11 >= (0.0)))) === 0);
if ($t14) { break 1; }
$l9 = $l11;
$t15 = ($l11 != (0.0));
if ($t15) { break 1; }
$l9 = 0.0;
} while (false);
do {
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t17;
$l11 = $t16 - $l12;
$t18 = (((int)(($l11 >= (0.0)))) === 0);
if ($t18) { break 1; }
$l8 = $l11;
$t19 = ($l11 != (0.0));
if ($t19) { break 1; }
$l8 = 0.0;
} while (false);
$l11 = 0.0;
$l13 = 0.0;
do {
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t20 - $l12;
$t21 = (((int)(($l12 >= (0.0)))) === 0);
if ($t21) { break 1; }
$l13 = $l12;
$t22 = ($l12 != (0.0));
if ($t22) { break 1; }
$l13 = 0.0;
} while (false);
do {
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t23 - $l10;
$t24 = (((int)(($l10 >= (0.0)))) === 0);
if ($t24) { break 1; }
$l11 = $l10;
$t25 = ($l10 != (0.0));
if ($t25) { break 1; }
$l11 = 0.0;
} while (false);
$l10 = 0.0;
$l12 = 0.0;
do {
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t26;
$l4 = $l4 - $l14;
$t27 = (((int)(($l4 >= (0.0)))) === 0);
if ($t27) { break 1; }
$l12 = $l4;
$t28 = ($l4 != (0.0));
if ($t28) { break 1; }
$l12 = 0.0;
} while (false);
do {
$l4 = $l5 - $l14;
$t29 = (((int)(($l4 >= (0.0)))) === 0);
if ($t29) { break 1; }
$l10 = $l4;
$t30 = ($l4 != (0.0));
if ($t30) { break 1; }
$l10 = 0.0;
} while (false);
$l4 = 0.0;
$l5 = 0.0;
do {
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t31;
$l6 = $l6 - $l14;
$t32 = (((int)(($l6 >= (0.0)))) === 0);
if ($t32) { break 1; }
$l5 = $l6;
$t33 = ($l6 != (0.0));
if ($t33) { break 1; }
$l5 = 0.0;
} while (false);
do {
$l6 = $l7 - $l14;
$t34 = (((int)(($l6 >= (0.0)))) === 0);
if ($t34) { break 1; }
$l4 = $l6;
$t35 = ($l6 != (0.0));
if ($t35) { break 1; }
$l4 = 0.0;
} while (false);
__storeI64($l0 + 48, 0);
__storeF64($l0 + 24, $l11);
__storeF64($l0 + 16, $l13);
__storeF64($l0 + 8, $l8);
__storeF64($l0, $l9);
__storeI64($l0 + 56, 0);
__storeF32($l0 + 44, __f32($l4));
__storeF32($l0 + 40, __f32($l5));
__storeF32($l0 + 36, __f32($l10));
__storeF32($l0 + 32, __f32($l12));
}
}
