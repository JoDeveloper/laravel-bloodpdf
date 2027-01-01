<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F730 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__bloodpdfEngineG0 - 992) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
__fill($__bloodpdfEngineM, ($l2 + 192) & 0xFFFFFFFF, 0, 800);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = (($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $t1;
F736::run(($l2 + 192) & 0xFFFFFFFF, $l3);
__storeI64($l2 + 800, 0);
__storeI64($l2 + 792, 0);
__storeI64($l2 + 784, 0);
__storeI64($l2 + 872, 0);
__storeI64($l2 + 880, 0);
__storeI64($l2 + 888, 0);
__storeI64($l2 + 816, 0);
__storeI32($l2 + 808, 4294967295);
__storeI64($l2 + 824, 0);
__storeI64($l2 + 832, 0);
$l4 = ($l2 + 896) & 0xFFFFFFFF;
__fill($__bloodpdfEngineM, $l4, 0, 48);
__storeI64($l2 + 944, 0);
__storeI32($l2 + 848, 1097352);
__storeI32($l2 + 840, 4294967295);
__storeI64($l2 + 852, 0);
__storeI64($l2 + 860, 0);
__storeI32($l2 + 868, 0);
__storeI32($l2 + 952, 4294967295);
__storeI64($l2 + 956, 0);
__storeI64($l2 + 964, 0);
__storeI32($l2 + 988, 16777216);
__storeI64($l2 + 972, 4294967295);
__storeI64($l2 + 980, -4294967296);
F737::run(($l2 + 136) & 0xFFFFFFFF, ($l2 + 192) & 0xFFFFFFFF, $l1, 1);
$l1 = ($l2 + 488) & 0xFFFFFFFF;
do {
if (($addr = $l2 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$t4 = __loadI6432U($l2 + 488);
F85::run($t4);
} while (false);
__storeI64($l1 + 16, 0);
__storeI64($l1 + 8, 0);
__storeI64($l1, 0);
$l1 = ($l2 + 512) & 0xFFFFFFFF;
do {
if (($addr = $l2 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t6 = ($t5 === 0);
if ($t6) { break 1; }
$t7 = __loadI6432U($l2 + 512);
F85::run($t7);
} while (false);
__storeI64($l1 + 16, 0);
__storeI64($l1 + 8, 0);
__storeI64($l1, 0);
$l1 = ($l2 + 608) & 0xFFFFFFFF;
do {
if (($addr = $l2 + 624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t9 = ($t8 === 0);
if ($t9) { break 1; }
$t10 = __loadI6432U($l2 + 608);
F85::run($t10);
} while (false);
__storeI64($l1 + 16, 0);
__storeI64($l1 + 8, 0);
__storeI64($l1, 0);
$l1 = ($l2 + 632) & 0xFFFFFFFF;
do {
if (($addr = $l2 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t12 = ($t11 === 0);
if ($t12) { break 1; }
$t13 = __loadI6432U($l2 + 632);
F85::run($t13);
} while (false);
__storeI64($l1 + 16, 0);
__storeI64($l1 + 8, 0);
__storeI64($l1, 0);
$l1 = ($l2 + 656) & 0xFFFFFFFF;
do {
if (($addr = $l2 + 672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t15 = ($t14 === 0);
if ($t15) { break 1; }
$t16 = __loadI6432U($l2 + 656);
F85::run($t16);
} while (false);
__storeI64($l1 + 16, 0);
__storeI64($l1 + 8, 0);
__storeI64($l1, 0);
$l5 = ($l2 + 680) & 0xFFFFFFFF;
do {
if (($addr = $l2 + 696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t18 = ($t17 === 0);
if ($t18) { break 1; }
$t19 = __loadI6432U($l2 + 680);
F85::run($t19);
} while (false);
$l1 = ($l2 + 848) & 0xFFFFFFFF;
__storeI64($l5 + 16, 0);
__storeI64($l5 + 8, 0);
__storeI64($l5, 0);
do {
if (($addr = $l2 + 864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t21 = ($t20 < 1);
if ($t21) { break 1; }
F64::run($l1);
} while (false);
$l5 = ($l2 + 872) & 0xFFFFFFFF;
__storeI64($l1 + 16, 0);
__storeI64($l1 + 8, 0);
__storeI64($l1, 0);
do {
if (($addr = $l2 + 888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t23 = ($t22 === 0);
if ($t23) { break 1; }
$t24 = __loadI6432U($l2 + 872);
F85::run($t24);
} while (false);
__storeI64($l5 + 16, 0);
__storeI64($l5 + 8, 0);
__storeI64($l5, 0);
do {
if (($addr = $l2 + 912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t26 = ($t25 === 0);
if ($t26) { break 1; }
$t27 = __loadI6432U($l2 + 896);
F85::run($t27);
} while (false);
$l1 = ($l2 + 920) & 0xFFFFFFFF;
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
do {
if (($addr = $l2 + 936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t29 = ($t28 === 0);
if ($t29) { break 1; }
$t30 = __loadI6432U($l2 + 920);
F85::run($t30);
} while (false);
__storeI64($l1 + 16, 0);
__storeI64($l1 + 8, 0);
__storeI64($l1, 0);
$l4 = ($l2 + 464) & 0xFFFFFFFF;
do {
do {
do {
if (($addr = $l2 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t31;
$t32 = !__ltu64(((((1024 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN))) ? (__divu64($l3, 12)) : 64), $l6);
if ($t32) { break 1; }
$t33 = ((4096 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t33) { break 2; }
} while (false);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 128, $t34);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 120, $t35);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 112, $t36);
break 2;
} while (false);
$l5 = 0;
F78::run(($l2 + 32) & 0xFFFFFFFF, 0, 0, 0, 28, $l6, 0, 4067153801);
__storeI64($l2 + 120, 0);
__storeI32($l2 + 116, 0);
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 128, $t37);
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l2 + 112, $t38);
if (($addr = $l2 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t39;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t40 = ($l3 === 0);
if ($t40) { break 2; }
if (($addr = $l2 + 464) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t41 + $l5) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 80, $t42);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 88, $t43);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 96, $t44);
if (($addr = $l1 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 104, $t45);
$t46 = F74::run(($l2 + 112) & 0xFFFFFFFF, 28, 4067153801);
$l1 = $t46;
if (($addr = $l2 + 104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l1 + 24, $t47);
if (($addr = $l2 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 16, $t48);
if (($addr = $l2 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 8, $t49);
if (($addr = $l2 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1, $t50);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l5 = ($l5 + 28) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l2 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t52 = ($t51 === 0);
if ($t52) { break 1; }
$t53 = __loadI6432U($l2 + 464);
F85::run($t53);
} while (false);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
if (($addr = $l2 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 168, $t54);
if (($addr = $l2 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 176, $t55);
if (($addr = $l2 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 184, $t56);
__storeI64($l2 + 536, 0);
__storeI64($l2 + 544, 0);
__storeI64($l2 + 552, 0);
if (($addr = $l2 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 56, $t57);
if (($addr = $l2 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 64, $t58);
if (($addr = $l2 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 72, $t59);
__storeI64($l2 + 568, 0);
__storeI64($l2 + 576, 0);
__storeI64($l2 + 560, 0);
F264::run(($l2 + 8) & 0xFFFFFFFF, ($l2 + 56) & 0xFFFFFFFF);
if (($addr = $l2 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t60;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t61;
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 208, $t62);
__storeI64($l0 + 200, $l3);
__storeI32($l0 + 196, 0);
__storeI32($l0 + 192, $l1);
if (($addr = $l2 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 216, $t63);
if (($addr = $l2 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 224, $t64);
if (($addr = $l2 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 232, $t65);
if (($addr = $l2 + 704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 240, $t66);
if (($addr = $l2 + 712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 248, $t67);
if (($addr = $l2 + 720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 256, $t68);
__storeI64($l2 + 584, 0);
__storeI64($l2 + 592, 0);
__storeI64($l2 + 600, 0);
__storeI64($l2 + 720, 0);
__storeI64($l2 + 712, 0);
__storeI64($l2 + 704, 0);
__copy($__bloodpdfEngineM, $l0, ($l2 + 192) & 0xFFFFFFFF, 144);
__fill($__bloodpdfEngineM, ($l2 + 192) & 0xFFFFFFFF, 0, 144);
__storeI64($l0 + 272, -4294967296);
__storeI64($l0 + 264, 4625196817309499392);
if (($addr = $l2 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 160, $t69);
if (($addr = $l2 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 152, $t70);
if (($addr = $l2 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 144, $t71);
F738::run(($l2 + 192) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l2 + 992) & 0xFFFFFFFF;
}
}
