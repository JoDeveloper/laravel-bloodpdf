<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2432 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 416) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F65::run(($l2 + 224) & 0xFFFFFFFF, $l1);
if (($addr = $l2 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
__storeI64($l2 + 408, $l3);
if (($addr = $l2 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1;
__storeI64($l2 + 400, $l4);
if (($addr = $l2 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 392, $t2);
F670::run(($l2 + 200) & 0xFFFFFFFF, ($l2 + 392) & 0xFFFFFFFF);
if (($addr = $l2 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t3;
__storeI64($l2 + 384, $l5);
if (($addr = $l2 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 376, $t4);
if (($addr = $l2 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 368, $t5);
do {
do {
do {
do {
do {
do {
$t6 = F66::run(($l2 + 368) & 0xFFFFFFFF, 1238664);
$t7 = (($t6 & 1) === 0);
if ($t7) { break 1; }
$t8 = F887::run(($l2 + 368) & 0xFFFFFFFF, 1244328);
$t9 = (($t8 & 1) === 0);
if ($t9) { break 1; }
do {
$t10 = ($l5 < 1);
if ($t10) { break 1; }
F64::run(($l2 + 368) & 0xFFFFFFFF);
if (($addr = $l2 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t11;
if (($addr = $l2 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t12;
} while (false);
$l5 = (($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $l4;
$l3 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$t13 = (($l5 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t13) { break 2; }
F67::run(($l2 + 80) & 0xFFFFFFFF, ($l2 + 392) & 0xFFFFFFFF, 5, $l3);
if (($addr = $l2 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t14;
__storeI64($l2 + 288, $l5);
if (($addr = $l2 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 280, $t15);
if (($addr = $l2 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 272, $t16);
do {
if (($addr = $l2 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t18 = ($t17 < 1);
if ($t18) { break 1; }
F64::run(($l2 + 392) & 0xFFFFFFFF);
} while (false);
F65::run(($l2 + 56) & 0xFFFFFFFF, ($l2 + 272) & 0xFFFFFFFF);
if (($addr = $l2 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t19;
__storeI64($l2 + 360, $l3);
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 352, $t20);
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 344, $t21);
do {
$t22 = ($l5 < 1);
if ($t22) { break 1; }
F64::run(($l2 + 272) & 0xFFFFFFFF);
} while (false);
F704::run(($l2 + 320) & 0xFFFFFFFF, ($l2 + 344) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t23;
$t24 = ($l4 === 0);
if ($t24) { break 1; }
do {
$t25 = ($l3 < 1);
if ($t25) { break 1; }
F64::run(($l2 + 344) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 320) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t26;
F703::run(($l2 + 32) & 0xFFFFFFFF, $l6);
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t27;
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t28;
if (($addr = $l2 + 36) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t29;
if (($addr = $l2 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t30;
if (($addr = $l2 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l6, $l4, $t31);
break 6;
} while (false);
if (($addr = $l2 + 320) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t32, 0, $t33);
F703::run(($l2 + 8) & 0xFFFFFFFF, ($l2 + 344) & 0xFFFFFFFF);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t34;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t35;
if (($addr = $l2 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t36;
if (($addr = $l2 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t37;
if (($addr = $l2 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t39 = ($t38 > 0);
if ($t39) { break 3; }
break 5;
} while (false);
do {
do {
$t40 = F66::run(($l2 + 368) & 0xFFFFFFFF, 1239856);
$t41 = (($t40 & 1) === 0);
if ($t41) { break 1; }
$t42 = F887::run(($l2 + 368) & 0xFFFFFFFF, 1244328);
$l1 = $t42;
do {
$t43 = ($l5 < 1);
if ($t43) { break 1; }
F64::run(($l2 + 368) & 0xFFFFFFFF);
} while (false);
$t44 = (($l1 & 1) === 0);
if ($t44) { break 2; }
if (($addr = $l2 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t45;
if (($addr = $l2 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t46;
$l3 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$t47 = (($l5 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t47) { break 5; }
F67::run(($l2 + 152) & 0xFFFFFFFF, ($l2 + 392) & 0xFFFFFFFF, 4, $l3);
if (($addr = $l2 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t48;
__storeI64($l2 + 264, $l5);
if (($addr = $l2 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 256, $t49);
if (($addr = $l2 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 248, $t50);
do {
if (($addr = $l2 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t52 = ($t51 < 1);
if ($t52) { break 1; }
F64::run(($l2 + 392) & 0xFFFFFFFF);
} while (false);
F65::run(($l2 + 128) & 0xFFFFFFFF, ($l2 + 248) & 0xFFFFFFFF);
if (($addr = $l2 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t53;
__storeI64($l2 + 312, $l3);
if (($addr = $l2 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 304, $t54);
if (($addr = $l2 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 296, $t55);
do {
$t56 = ($l5 < 1);
if ($t56) { break 1; }
F64::run(($l2 + 248) & 0xFFFFFFFF);
} while (false);
F703::run(($l2 + 104) & 0xFFFFFFFF, ($l2 + 296) & 0xFFFFFFFF);
if (($addr = $l2 + 104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t57;
if (($addr = $l2 + 108) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t58;
if (($addr = $l2 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t59;
if (($addr = $l2 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 40, $t60);
__storeI64($l0 + 32, $l5);
__storeI32($l0 + 28, $l7);
__storeI32($l0 + 24, $l1);
do {
$t61 = ($l3 < 1);
if ($t61) { break 1; }
F64::run(($l2 + 296) & 0xFFFFFFFF);
} while (false);
__storeI32($l0, 1097352);
$l1 = 4;
break 7;
} while (false);
$t62 = ($l5 < 1);
if ($t62) { break 1; }
F64::run(($l2 + 368) & 0xFFFFFFFF);
} while (false);
F703::run(($l2 + 176) & 0xFFFFFFFF, ($l2 + 392) & 0xFFFFFFFF);
if (($addr = $l2 + 176) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t63;
if (($addr = $l2 + 180) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t64;
if (($addr = $l2 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t65;
if (($addr = $l2 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 40, $t66);
__storeI64($l0 + 32, $l5);
__storeI32($l0 + 28, $l7);
__storeI32($l0 + 24, $l1);
do {
if (($addr = $l2 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t68 = ($t67 < 1);
if ($t68) { break 1; }
F64::run(($l2 + 392) & 0xFFFFFFFF);
} while (false);
__storeI32($l0, 1097352);
$l1 = 4;
break 5;
} while (false);
F45::run(1563125576, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F64::run(($l2 + 344) & 0xFFFFFFFF);
break 2;
} while (false);
F45::run(1563125576, 56);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32($l0 + 24, 1097352);
__storeI32($l0, $l7);
__storeI32($l0 + 4, $l1);
__storeI64($l0 + 8, $l3);
__storeI64($l0 + 16, $l5);
$l1 = 28;
} while (false);
$l0 = ($l0 + $l1) & 0xFFFFFFFF;
__storeI32($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
$__bloodpdfEngineG0 = ($l2 + 416) & 0xFFFFFFFF;
}
}
