<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2174 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0.0;
$l6 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
F888::run(($l6 + 120) & 0xFFFFFFFF, $l2);
$l2 = 0;
do {
if (($addr = $l6 + 120) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
if (($addr = $l6 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t2;
if (($addr = $l6 + 136) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t3;
F888::run(($l6 + 96) & 0xFFFFFFFF, $l3);
if (($addr = $l6 + 96) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$t5 = ($t4 !== 1);
if ($t5) { break 1; }
if (($addr = $l6 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t6;
$l3 = $l1 & 1;
if (($addr = $l6 + 112) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t7 = \ord($__bloodpdfEngineM[$addr]);
$l10 = $t7;
do {
do {
$t8 = (($l1 & 255) >= 2);
if ($t8) { break 1; }
$t9 = F372::run(($l8 & 1) ? (__fdiv($l7, (100.0))) : $l7, 0.0, 1.0);
$l7 = $t9;
break 2;
} while (false);
$t10 = F372::run($l7, 0.0, 100.0);
$l7 = $t10;
} while (false);
do {
do {
do {
do {
do {
$t11 = ($l3 === 0);
if ($t11) { break 1; }
F886::run(($l6 + 56) & 0xFFFFFFFF, $l4);
if (($addr = $l6 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t13 = ($t12 !== 1);
if ($t13) { break 6; }
do {
$t14 = (($l10 & 1) === 0);
if ($t14) { break 1; }
do {
$t15 = (($l1 & 255) > 1);
if ($t15) { break 1; }
$l9 = __fdiv(($l9 * (0.4)), (100.0));
break 2;
} while (false);
$l9 = $l9 * (1.5);
} while (false);
if (($addr = $l6 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t16;
$l12 = 0.0;
do {
$t17 = (((int)(($l9 >= (0.0)))) === 0);
if ($t17) { break 1; }
$l12 = $l9;
$t18 = ($l9 != (0.0));
if ($t18) { break 1; }
$l12 = 0.0;
} while (false);
$l11 = __fdiv(($l11 * (3.141592653589793)), (180.0));
$t19 = F218::run($l11);
$l9 = $l12 * $t19;
$t20 = F219::run($l11);
$l12 = $l12 * $t20;
break 2;
} while (false);
F888::run(($l6 + 72) & 0xFFFFFFFF, $l4);
if (($addr = $l6 + 72) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t21 = \ord($__bloodpdfEngineM[$addr]);
$t22 = ($t21 !== 1);
if ($t22) { break 5; }
if (($addr = $l6 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t23;
if (($addr = $l6 + 88) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t24 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t24;
do {
do {
do {
$t25 = (($l10 & 1) === 0);
if ($t25) { break 1; }
do {
$t26 = (($l1 & 255) >= 2);
if ($t26) { break 1; }
$l9 = __fdiv(($l9 * (0.4)), (100.0));
$t27 = $l2 & 1;
if ($t27) { break 3; }
break 7;
} while (false);
$l9 = $l9 * (1.25);
$t28 = (($l2 & 1) === 0);
if ($t28) { break 5; }
break 3;
} while (false);
$t29 = (($l2 & 1) === 0);
if ($t29) { break 3; }
$t30 = (($l1 & 255) > 1);
if ($t30) { break 2; }
} while (false);
$l12 = __fdiv(($l12 * (0.4)), (100.0));
break 4;
} while (false);
$l12 = $l12 * (1.25);
break 2;
} while (false);
$t31 = (($l1 & 255) <= 1);
if ($t31) { break 2; }
} while (false);
F2000::run(($l6 + 32) & 0xFFFFFFFF, $l7, $l9, $l12);
if (($addr = $l6 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t32;
if (($addr = $l6 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t33;
if (($addr = $l6 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t34;
break 2;
} while (false);
F1662::run(($l6 + 8) & 0xFFFFFFFF, $l7, $l9, $l12);
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t35;
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t36;
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t37;
} while (false);
__storeI328($l0 + 40, 0);
__storeF64($l0 + 32, $l5);
__storeF64($l0 + 8, $l12);
__storeF64($l0 + 16, $l9);
__storeF64($l0 + 24, $l7);
$l2 = 1;
} while (false);
__storeI328($l0, $l2);
$__bloodpdfEngineG0 = ($l6 + 144) & 0xFFFFFFFF;
}
}
