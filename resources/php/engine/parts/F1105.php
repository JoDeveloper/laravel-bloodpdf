<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1105 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l2 = ($__bloodpdfEngineG0 - 320) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F65::run(($l2 + 80) & 0xFFFFFFFF, $l1);
if (($addr = $l2 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 312, $t0);
if (($addr = $l2 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 304, $t1);
if (($addr = $l2 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 296, $t2);
F670::run(($l2 + 56) & 0xFFFFFFFF, ($l2 + 296) & 0xFFFFFFFF);
if (($addr = $l2 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t3;
__storeI64($l2 + 288, $l3);
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t4;
__storeI64($l2 + 280, $l4);
if (($addr = $l2 + 60) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 276, $t5);
if (($addr = $l2 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t6;
__storeI32($l2 + 272, $l5);
$l1 = 0;
do {
do {
do {
do {
$l4 = (($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $l4;
$t7 = ((4 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t7) { break 1; }
do {
do {
$t8 = ($l4 & 0xFFFFFFFF);
if ($t8 === 0) { break 1; } elseif ($t8 === 1) { break 3; } elseif ($t8 === 2) { break 3; } elseif ($t8 === 3) { break 3; } elseif ($t8 === 4) { break 2; } else { break 1; }
} while (false);
$t9 = ($l3 < 1);
if ($t9) { break 3; }
F64::run(($l2 + 272) & 0xFFFFFFFF);
break 3;
} while (false);
$t10 = __loadI32(((($l3 < -6917529027641081856)) ? (($l2 + 272) & 0xFFFFFFFF) : $l5));
$l1 = (int)(($t10 === 1869903201));
} while (false);
do {
$t11 = ($l3 < 1);
if ($t11) { break 1; }
F64::run(($l2 + 272) & 0xFFFFFFFF);
} while (false);
$t12 = ($l1 === 0);
if ($t12) { break 2; }
} while (false);
do {
if (($addr = $l2 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t14 = ($t13 < 1);
if ($t14) { break 1; }
F64::run(($l2 + 296) & 0xFFFFFFFF);
} while (false);
__storeI32($l0 + 36, 0);
__storeI32($l0 + 8, 1097352);
__storeI32($l0, 0);
__storeI64($l0 + 12, 0);
__storeI64($l0 + 20, 0);
__storeI64($l0 + 25, 0);
break 2;
} while (false);
F704::run(($l2 + 248) & 0xFFFFFFFF, ($l2 + 296) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t16 = ($t15 < 1);
if ($t16) { break 1; }
F64::run(($l2 + 296) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 248) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t17;
do {
if (($addr = $l2 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t18;
$t19 = ($l6 !== 0);
if ($t19) { break 1; }
if (($addr = $l2 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l5, 0, $t20);
__storeI32($l0 + 36, 0);
__storeI32($l0 + 8, 1097352);
__storeI32($l0, 0);
__storeI64($l0 + 12, 0);
__storeI64($l0 + 20, 0);
__storeI64($l0 + 25, 0);
break 2;
} while (false);
F670::run(($l2 + 32) & 0xFFFFFFFF, $l5);
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t21;
__storeI64($l2 + 240, $l3);
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t22;
__storeI64($l2 + 232, $l4);
if (($addr = $l2 + 36) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 228, $t23);
if (($addr = $l2 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t24;
__storeI32($l2 + 224, $l7);
$l1 = 0;
do {
$l8 = (int)(($l3 < -6917529027641081856));
$t25 = ((($l8) ? (((($l3 >> 56) & 255)) & 31) : $l4) !== 4);
if ($t25) { break 1; }
$t26 = __loadI32((($l8) ? (($l2 + 224) & 0xFFFFFFFF) : $l7));
$l1 = (int)(($t26 === 1851879539));
} while (false);
do {
$t27 = ($l3 < 1);
if ($t27) { break 1; }
F64::run(($l2 + 224) & 0xFFFFFFFF);
} while (false);
$l7 = ($l0 + 8) & 0xFFFFFFFF;
do {
$t28 = ($l1 === 0);
if ($t28) { break 1; }
__storeI64($l2 + 204, 0);
__storeI32($l2 + 200, 1097352);
__storeI64($l2 + 212, 0);
__storeI32($l2 + 220, 0);
$l8 = 1;
$l3 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = ($l5 + (__mul32((($l3 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t29 = ($l6 === $l3);
if ($t29) { break 1; }
$t30 = F1027::run($l1);
$l4 = $t30;
$t31 = (($l4 & 255) !== 1);
if ($t31) { break 2; }
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
$l1 = (((($l4 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l8 = ((($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1) > __s32(0))) ? $l1 : $l8;
continue 4;
} while (false);
if (($addr = $l2 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l5, $l6, $t32);
__storeI32($l0, 0);
__storeI32($l0 + 36, $l8);
__storeI328($l0 + 32, 1);
if (($addr = $l2 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7, $t33);
if (($addr = $l2 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8, $t34);
if (($addr = $l2 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 16, $t35);
break 5;
} while (false);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t36;
__storeI64($l2 + 168, $l4);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 160, $t37);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 152, $t38);
do {
do {
$t39 = ($l4 > 0);
if ($t39) { break 1; }
$t40 = ($l4 !== -5764607523034234880);
if ($t40) { break 2; }
} while (false);
F73::run(($l2 + 152) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l2 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t42 = ($t41 < 1);
if ($t42) { break 1; }
F64::run(($l2 + 200) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 216, $t43);
if (($addr = $l2 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 208, $t44);
if (($addr = $l2 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 200, $t45);
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
do {
do {
$t46 = ($l6 === 1);
if ($t46) { break 1; }
F670::run(($l2 + 8) & 0xFFFFFFFF, ((($l5 + (__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF) + 4294967272) & 0xFFFFFFFF);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t47;
__storeI64($l2 + 144, $l3);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t48;
__storeI64($l2 + 136, $l4);
if (($addr = $l2 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 132, $t49);
if (($addr = $l2 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t50;
__storeI32($l2 + 128, $l8);
$l1 = 0;
do {
$l9 = (int)(($l3 < -6917529027641081856));
$t51 = ((($l9) ? (((($l3 >> 56) & 255)) & 31) : $l4) !== 4);
if ($t51) { break 1; }
$t52 = __loadI32((($l9) ? (($l2 + 128) & 0xFFFFFFFF) : $l8));
$l1 = (int)(($t52 === 1851879539));
} while (false);
do {
$t53 = ($l3 < 1);
if ($t53) { break 1; }
F64::run(($l2 + 128) & 0xFFFFFFFF);
} while (false);
$t54 = ($l1 === 0);
if ($t54) { break 2; }
$t55 = F1027::run($l5);
$l3 = $t55;
if (($addr = $l2 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l5, $l6, $t56);
__storeI64($l0 + 12, 0);
__storeI32($l0 + 8, 1097352);
__storeI32($l0, 0);
__storeI64($l0 + 20, 0);
__storeI32($l0 + 28, 0);
__storeI328($l0 + 32, 1);
$l1 = (((($l3 >> 32) & 4294967295)) & 0xFFFFFFFF);
__storeI32($l0 + 36, ((($l3 & 255) === 1)) ? (((($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1) > __s32(0))) ? $l1 : 1) : 1);
break 3;
} while (false);
do {
$t57 = F1027::run($l5);
$l3 = $t57;
$t58 = (($l3 & 255) !== 1);
if ($t58) { break 1; }
if (($addr = $l2 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l5, 1, $t59);
__storeI32($l0 + 36, 0);
__storeI32($l0 + 8, 1097352);
__storeI6432($l0, (($l3 >> 32) & 4294967295));
__storeI64($l0 + 12, 0);
__storeI64($l0 + 20, 0);
__storeI64($l0 + 25, 0);
break 3;
} while (false);
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 16, $t60);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8, $t61);
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7, $t62);
do {
do {
if (($addr = $l0 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t63;
$t64 = ($l3 > 0);
if ($t64) { break 1; }
$t65 = ($l3 !== -5764607523034234880);
if ($t65) { break 2; }
} while (false);
F73::run($l7);
} while (false);
if (($addr = $l2 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l5, 1, $t66);
__storeI32($l0 + 36, 0);
__storeI328($l0 + 32, 0);
__storeI32($l0, 0);
break 2;
} while (false);
__storeI64($l2 + 180, 0);
__storeI32($l2 + 176, 1097352);
__storeI64($l2 + 188, 0);
$l8 = 0;
__storeI32($l2 + 196, 0);
if (($addr = $l2 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t67;
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = ($l5 + (__mul32((($l3 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t68 = ($l6 === $l3);
if ($t68) { break 1; }
$t69 = F1027::run($l1);
$l4 = $t69;
$t70 = (($l4 & 255) !== 1);
if ($t70) { break 2; }
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
$l8 = (((($l4 >> 32) & 4294967295)) & 0xFFFFFFFF);
continue 4;
} while (false);
F344::run($l5, $l6, $l10);
__storeI32($l0, $l8);
__storeI32($l0 + 36, 0);
__storeI328($l0 + 32, 0);
if (($addr = $l2 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7, $t71);
if (($addr = $l2 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8, $t72);
if (($addr = $l2 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 16, $t73);
break 4;
} while (false);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t74;
__storeI64($l2 + 120, $l4);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 112, $t75);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 104, $t76);
do {
do {
$t77 = ($l4 > 0);
if ($t77) { break 1; }
$t78 = ($l4 !== -5764607523034234880);
if ($t78) { break 2; }
} while (false);
F73::run(($l2 + 104) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l2 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t80 = ($t79 < 1);
if ($t80) { break 1; }
F64::run(($l2 + 176) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 192, $t81);
if (($addr = $l2 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 184, $t82);
if (($addr = $l2 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 176, $t83);
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
$__bloodpdfEngineG0 = ($l2 + 320) & 0xFFFFFFFF;
}
}
