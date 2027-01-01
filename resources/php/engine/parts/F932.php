<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F932 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F928::run($l0, $l1);
F65::run(($l4 + 24) & 0xFFFFFFFF, $l2);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t0;
__storeI64($l4 + 144, $l5);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 136, $t1);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 128, $t2);
F670::run($l4, ($l4 + 128) & 0xFFFFFFFF);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t3;
__storeI64($l4 + 168, $l6);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 160, $t4);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 152, $t5);
do {
$t6 = ($l5 < 1);
if ($t6) { break 1; }
F64::run(($l4 + 128) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t7 = F341::run(($l4 + 152) & 0xFFFFFFFF, 1219064);
$t8 = (($t7 & 1) === 0);
if ($t8) { break 1; }
$t9 = ($l6 < 1);
if ($t9) { break 2; }
F64::run(($l4 + 152) & 0xFFFFFFFF);
break 2;
} while (false);
$l7 = 0;
do {
$t10 = F341::run(($l4 + 152) & 0xFFFFFFFF, 1246584);
$t11 = (($t10 & 1) === 0);
if ($t11) { break 1; }
$l7 = 1;
$t12 = F341::run(($l4 + 152) & 0xFFFFFFFF, 1235472);
$t13 = $t12 & 1;
if ($t13) { break 1; }
$l7 = 1;
$t14 = F341::run(($l4 + 152) & 0xFFFFFFFF, 1235328);
$t15 = $t14 & 1;
if ($t15) { break 1; }
$l7 = 1;
$t16 = F341::run(($l4 + 152) & 0xFFFFFFFF, 1235232);
$t17 = $t16 & 1;
if ($t17) { break 1; }
$l7 = 1;
$t18 = F341::run(($l4 + 152) & 0xFFFFFFFF, 1235808);
$t19 = $t18 & 1;
if ($t19) { break 1; }
$l7 = 1;
$t20 = F341::run(($l4 + 152) & 0xFFFFFFFF, 1235160);
$t21 = $t20 & 1;
if ($t21) { break 1; }
$l7 = 1;
$t22 = F341::run(($l4 + 152) & 0xFFFFFFFF, 1235520);
$t23 = $t22 & 1;
if ($t23) { break 1; }
$t24 = F341::run(($l4 + 152) & 0xFFFFFFFF, 1235712);
$l7 = $t24;
} while (false);
do {
$t25 = ($l6 < 1);
if ($t25) { break 1; }
F64::run(($l4 + 152) & 0xFFFFFFFF);
} while (false);
$t26 = (($l7 & 1) === 0);
if ($t26) { break 2; }
} while (false);
$l7 = ($l4 + 72) & 0xFFFFFFFF;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t27;
__storeI64($l4 + 64, $l5);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 56, $t28);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 48, $t29);
do {
do {
$t30 = ($l5 > 0);
if ($t30) { break 1; }
$t31 = ($l5 !== -5764607523034234880);
if ($t31) { break 2; }
} while (false);
F73::run(($l4 + 48) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 16, $t32);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8, $t33);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7, $t34);
do {
do {
if (($addr = $l4 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t35;
$t36 = ($l5 > 0);
if ($t36) { break 1; }
$t37 = ($l5 !== -5764607523034234880);
if ($t37) { break 2; }
} while (false);
F73::run($l7);
} while (false);
if (($addr = $l3 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l4 + 120, $t38);
if (($addr = $l3 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l4 + 112, $t39);
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l4 + 104, $t40);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l4 + 96, $t41);
$t42 = F74::run($l0, 80, 740776325);
__copy($__bloodpdfEngineM, $t42, ($l4 + 48) & 0xFFFFFFFF, 80);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 176) & 0xFFFFFFFF;
}
}
