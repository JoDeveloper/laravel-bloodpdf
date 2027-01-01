<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F679 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l6 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = ($l0 + 8) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t0;
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2 = (((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t1) !== 0);
if ($t2) { break 1; }
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t3;
$l4 = ($l1 + 1) & 0xFFFFFFFF;
$t4 = ($l4 === 0);
if ($t4) { break 2; }
__storeI32($l3, $l4);
do {
do {
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t5;
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t7 = (((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t6) !== 0);
if ($t7) { break 1; }
__storeI64($l6 + 136, 0);
__storeI64($l6 + 128, 7);
__storeI32($l6 + 124, 0);
__storeI32($l6 + 120, 1060259);
$l4 = ($l6 + 120) & 0xFFFFFFFF;
break 2;
} while (false);
__storeI64($l6 + 100, 0);
__storeI32($l6 + 96, 1097352);
__storeI64($l6 + 108, 0);
__storeI32($l6 + 116, 0);
F191::run($l5, ($l6 + 96) & 0xFFFFFFFF);
F186::run(($l6 + 96) & 0xFFFFFFFF, 1060258, 8, 527275745);
$l4 = ($l6 + 96) & 0xFFFFFFFF;
} while (false);
F692::run($l1, $l4);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t8;
__storeI64($l6 + 88, $l8);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t9;
__storeI64($l6 + 80, $l9);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t10;
__storeI64($l6 + 72, $l10);
__storeI64($l6 + 64, $l8);
__storeI64($l6 + 48, $l10);
__storeI64($l6 + 56, $l9);
do {
do {
$t11 = ($l8 > 0);
if ($t11) { break 1; }
$t12 = ($l8 !== -5764607523034234880);
if ($t12) { break 2; }
} while (false);
F73::run(($l6 + 48) & 0xFFFFFFFF);
} while (false);
$t13 = F74::run($l2, 24, 527275745);
$l4 = $t13;
__storeI32($l0, $l1);
if (($addr = $l6 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t14);
if (($addr = $l6 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 8, $t15);
if (($addr = $l6 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4, $t16);
if (($addr = $l6 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7, $t17);
if (($addr = $l6 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8, $t18);
if (($addr = $l6 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 16, $t19);
break 5;
} while (false);
$t20 = F378::run($l1, $l4);
$l8 = $t20;
$t21 = (($l8 & 255) === 1);
if ($t21) { break 3; }
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t22;
$l11 = ($l5 + 1) & 0xFFFFFFFF;
$t23 = ($l11 === 0);
if ($t23) { break 2; }
__storeI32($l3, $l11);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 24, $t24);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 32, $t25);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t26;
__storeI64($l6 + 40, $l8);
do {
do {
$t27 = ($l8 > 0);
if ($t27) { break 1; }
$t28 = ($l8 !== -5764607523034234880);
if ($t28) { break 2; }
} while (false);
F73::run(($l6 + 24) & 0xFFFFFFFF);
if (($addr = $l6 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t29;
} while (false);
if (($addr = $l6 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 28) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F381::run($l1, $t30, $t31, $t32, $l8, $l5);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t33;
__storeI64($l6 + 16, $l8);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 8, $t34);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6, $t35);
do {
do {
$t36 = ($l8 > 0);
if ($t36) { break 1; }
$t37 = ($l8 !== -5764607523034234880);
if ($t37) { break 2; }
} while (false);
F73::run($l6);
} while (false);
$t38 = F74::run($l2, 24, 527275745);
$l3 = $t38;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 16, $t39);
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 16, $t40);
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 8, $t41);
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3, $t42);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7, $t43);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8, $t44);
do {
do {
if (($addr = $l0 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t45;
$t46 = ($l8 > 0);
if ($t46) { break 1; }
$t47 = ($l8 !== -5764607523034234880);
if ($t47) { break 2; }
} while (false);
F73::run($l7);
} while (false);
__storeI32($l0, $l5);
break 4;
} while (false);
F45::run(263637872, 9);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(263637872, 62);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = (((($l8 >> 32) & 4294967295)) & 0xFFFFFFFF);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 16, $t48);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8, $t49);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7, $t50);
do {
do {
if (($addr = $l0 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t51;
$t52 = ($l8 > 0);
if ($t52) { break 1; }
$t53 = ($l8 !== -5764607523034234880);
if ($t53) { break 2; }
} while (false);
F73::run($l7);
} while (false);
__storeI32($l0, $l3);
} while (false);
$__bloodpdfEngineG0 = ($l6 + 144) & 0xFFFFFFFF;
}
}
