<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1868 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0;
$l9 = $l1;
do {
$t0 = ($l1 < $l3);
if ($t0) { break 1; }
$l9 = $l1;
$t1 = ($l3 != $l3);
if ($t1) { break 1; }
$l9 = $l3;
$t2 = ($l1 != $l3);
if ($t2) { break 1; }
$l9 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) | (\unpack('q', \pack('e', $l1))[1]))))[1];
} while (false);
$l10 = $l1;
do {
$t3 = ($l1 > $l3);
if ($t3) { break 1; }
$l10 = $l1;
$t4 = ($l3 != $l3);
if ($t4) { break 1; }
$l10 = $l3;
$t5 = ($l1 != $l3);
if ($t5) { break 1; }
$l10 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) & (\unpack('q', \pack('e', $l1))[1]))))[1];
} while (false);
do {
$t6 = ($l9 > $l5);
if ($t6) { break 1; }
$t7 = ($l10 < $l4);
if ($t7) { break 1; }
do {
$t8 = (((int)(($l1 >= $l4))) === 0);
if ($t8) { break 1; }
$t9 = (((int)(($l1 <= $l5))) === 0);
if ($t9) { break 1; }
do {
do {
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
$l11 = $t10;
$t11 = ($l11 !== 1);
if ($t11) { break 1; }
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t13 = (((int)(($l0 < $t12))) === 0);
if ($t13) { break 2; }
} while (false);
__storeF64($l7, $l0);
} while (false);
do {
do {
$t14 = ($l11 === 0);
if ($t14) { break 1; }
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t16 = (((int)(($l0 > $t15))) === 0);
if ($t16) { break 2; }
} while (false);
__storeF64($l8, $l0);
} while (false);
__storeI328($l6, 1);
} while (false);
do {
$t17 = (((int)(($l3 >= $l4))) === 0);
if ($t17) { break 1; }
$t18 = (((int)(($l3 <= $l5))) === 0);
if ($t18) { break 1; }
do {
do {
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t19 = \ord($__bloodpdfEngineM[$addr]);
$l11 = $t19;
$t20 = ($l11 !== 1);
if ($t20) { break 1; }
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t22 = (((int)(($l2 < $t21))) === 0);
if ($t22) { break 2; }
} while (false);
__storeF64($l7, $l2);
} while (false);
do {
do {
$t23 = ($l11 === 0);
if ($t23) { break 1; }
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t25 = (((int)(($l2 > $t24))) === 0);
if ($t25) { break 2; }
} while (false);
__storeF64($l8, $l2);
} while (false);
__storeI328($l6, 1);
} while (false);
$l3 = $l3 - $l1;
$t26 = (((int)(((\abs($l3)) > (1.0E-9)))) === 0);
if ($t26) { break 1; }
do {
$l9 = __fdiv(($l4 - $l1), $l3);
$t27 = (((int)(($l9 >= (0.0)))) === 0);
if ($t27) { break 1; }
$t28 = (((int)(($l9 <= (1.0)))) === 0);
if ($t28) { break 1; }
$l9 = $l0 + (($l2 - $l0) * $l9);
do {
do {
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t29 = \ord($__bloodpdfEngineM[$addr]);
$l11 = $t29;
$t30 = ($l11 !== 1);
if ($t30) { break 1; }
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t32 = (((int)(($l9 < $t31))) === 0);
if ($t32) { break 2; }
} while (false);
__storeF64($l7, $l9);
} while (false);
do {
do {
$t33 = ($l11 === 0);
if ($t33) { break 1; }
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t35 = (((int)(($l9 > $t34))) === 0);
if ($t35) { break 2; }
} while (false);
__storeF64($l8, $l9);
} while (false);
__storeI328($l6, 1);
} while (false);
$l3 = __fdiv(($l5 - $l1), $l3);
$t36 = (((int)(($l3 >= (0.0)))) === 0);
if ($t36) { break 1; }
$t37 = (((int)(($l3 <= (1.0)))) === 0);
if ($t37) { break 1; }
$l3 = $l0 + (($l2 - $l0) * $l3);
do {
do {
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t38 = \ord($__bloodpdfEngineM[$addr]);
$l11 = $t38;
$t39 = ($l11 !== 1);
if ($t39) { break 1; }
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t41 = (((int)(($l3 < $t40))) === 0);
if ($t41) { break 2; }
} while (false);
__storeF64($l7, $l3);
} while (false);
do {
do {
$t42 = ($l11 === 0);
if ($t42) { break 1; }
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t44 = (((int)(($l3 > $t43))) === 0);
if ($t44) { break 2; }
} while (false);
__storeF64($l8, $l3);
} while (false);
__storeI328($l6, 1);
} while (false);
}
}
