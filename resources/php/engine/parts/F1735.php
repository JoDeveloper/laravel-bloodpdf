<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1735 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 2848) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
__fill($__bloodpdfEngineM, ($l3 + 1816) & 0xFFFFFFFF, 0, 288);
do {
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t0;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2 = (((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t1) === 0);
if ($t2) { break 1; }
do {
$t3 = F378::run(($l1 + 2176) & 0xFFFFFFFF, $l2);
$l5 = $t3;
$t4 = (($l5 & 255) !== 1);
if ($t4) { break 1; }
if (($addr = $l1 + 3128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t5;
if (($addr = $l1 + 3136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t6;
$t7 = F1724::run((($l6 === 0)) ? 1298688 : $l4, $l6, (((($l5 >> 32) & 4294967295)) & 0xFFFFFFFF));
$l5 = $t7;
$t8 = !(($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t8) { break 1; }
__storeI64($l0 + 24, 0);
__storeI64($l0 + 32, 0);
$l2 = ($l4 + (__mul32((($l5 & 0xFFFFFFFF)), 96))) & 0xFFFFFFFF;
if (($addr = $l2 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 16, ((float)$t9) * (0.75));
if (($addr = $l2 + 76) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 8, ((float)$t10) * (0.75));
$l4 = 1;
break 2;
} while (false);
$l1 = ($l1 + 2688) & 0xFFFFFFFF;
F297::run(($l3 + 2744) & 0xFFFFFFFF, $l1, $l2, 0);
do {
do {
do {
if (($addr = $l3 + 2744) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t11 = \ord($__bloodpdfEngineM[$addr]);
$t12 = ($t11 === 0);
if ($t12) { break 1; }
$l2 = ($l3 + 2752) & 0xFFFFFFFF;
break 2;
} while (false);
F298::run(($l3 + 2712) & 0xFFFFFFFF, $l1, $l2);
do {
do {
do {
if (($addr = $l3 + 2712) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t13 = \ord($__bloodpdfEngineM[$addr]);
$t14 = ($t13 === 0);
if ($t14) { break 1; }
if (($addr = $l3 + 2736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 2384, $t15);
if (($addr = $l3 + 2728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 2376, $t16);
if (($addr = $l3 + 2720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 2368, $t17);
__copy($__bloodpdfEngineM, (($l3 + 2248) & 0xFFFFFFFF) | 1, ($l3 + 2361) & 0xFFFFFFFF, 103);
break 2;
} while (false);
F65::run($l3, $l2);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t18;
__storeI64($l3 + 2704, $l5);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t19;
__storeI64($l3 + 2696, $l6);
if (($addr = $l3 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l3 + 2692, $t20);
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t21;
__storeI32($l3 + 2688, $l2);
do {
do {
do {
do {
$l4 = (int)(($l5 < -6917529027641081856));
$l6 = ($l4) ? (((($l5 >> 56) & 255)) & 31) : $l6;
$t22 = ((4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t22) { break 1; }
$t23 = ($l5 < 1);
if ($t23) { break 6; }
$l2 = ($l3 + 2688) & 0xFFFFFFFF;
break 2;
} while (false);
do {
$t24 = ($l6 === 5);
if ($t24) { break 1; }
$t25 = __loadI328S(((((($l5 < -6917529027641081856)) ? (($l3 + 2688) & 0xFFFFFFFF) : $l2) + 5) & 0xFFFFFFFF));
$t26 = (($t25 >= 0x80000000 ? $t25 - 0x100000000 : $t25) <= __s32(4294967231));
if ($t26) { break 4; }
} while (false);
__storeI64($l3 + 2240, -5764607523034234880);
__storeI64($l3 + 2232, 5);
__storeI32($l3 + 2228, 0);
__storeI32($l3 + 2224, ($l4) ? (($l3 + 2688) & 0xFFFFFFFF) : $l2);
do {
$t27 = F299::run(($l3 + 2224) & 0xFFFFFFFF, 1225784);
$t28 = $t27 & 1;
if ($t28) { break 1; }
if (($addr = $l3 + 2704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t30 = ($t29 < 1);
if ($t30) { break 6; }
$l2 = ($l3 + 2688) & 0xFFFFFFFF;
break 2;
} while (false);
$t31 = F300::run(($l3 + 2688) & 0xFFFFFFFF);
F301::run(($l3 + 2488) & 0xFFFFFFFF, $l1, $t31, ($l3 + 2688) & 0xFFFFFFFF, 0);
do {
if (($addr = $l3 + 2488) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t32 = \ord($__bloodpdfEngineM[$addr]);
$t33 = ($t32 === 0);
if ($t33) { break 1; }
do {
if (($addr = $l3 + 2704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t35 = ($t34 < 1);
if ($t35) { break 1; }
F64::run(($l3 + 2688) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l3 + 2592) & 0xFFFFFFFF, ($l3 + 2496) & 0xFFFFFFFF, 96);
$l2 = ($l3 + 2592) & 0xFFFFFFFF;
break 7;
} while (false);
F302::run(($l3 + 2248) & 0xFFFFFFFF, 0, ($l3 + 2688) & 0xFFFFFFFF);
do {
if (($addr = $l3 + 2248) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t36 = \ord($__bloodpdfEngineM[$addr]);
$t37 = $t36;
if ($t37) { break 1; }
if (($addr = $l3 + 2256) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t38 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t38;
__copy($__bloodpdfEngineM, ($l3 + 2361) & 0xFFFFFFFF, ($l3 + 2257) & 0xFFFFFFFF, 103);
do {
if (($addr = $l3 + 2704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t40 = ($t39 < 1);
if ($t40) { break 1; }
F64::run(($l3 + 2688) & 0xFFFFFFFF);
} while (false);
__storeI328($l3 + 2248, $l2);
__copy($__bloodpdfEngineM, (($l3 + 2248) & 0xFFFFFFFF) | 1, ($l3 + 2361) & 0xFFFFFFFF, 103);
$t41 = $l2;
if ($t41 === 0) { break 8; } elseif ($t41 === 1) { break 5; } else { break 3; }
} while (false);
$l2 = ($l3 + 2256) & 0xFFFFFFFF;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 2480, $t42);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 2472, $t43);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 2464, $t44);
$l2 = ($l3 + 2464) & 0xFFFFFFFF;
if (($addr = $l3 + 2704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t46 = ($t45 < 1);
if ($t46) { break 1; }
F64::run(($l3 + 2688) & 0xFFFFFFFF);
} while (false);
F64::run($l2);
break 4;
} while (false);
F286::run(($l3 + 2248) & 0xFFFFFFFF);
break 3;
} while (false);
F52::run(1245349413, 38);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l3 + 2272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 2120, $t47);
if (($addr = $l3 + 2264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 2112, $t48);
if (($addr = $l3 + 2256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 2104, $t49);
F1384::run(($l3 + 1816) & 0xFFFFFFFF, ($l3 + 2104) & 0xFFFFFFFF);
do {
if (($addr = $l3 + 2120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t51 = ($t50 < 1);
if ($t51) { break 1; }
F64::run(($l3 + 2104) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l3 + 1536) & 0xFFFFFFFF, ($l3 + 1816) & 0xFFFFFFFF, 280);
do {
if (($addr = $l3 + 2096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t52;
$t53 = (($l5 & 255) !== 1);
if ($t53) { break 1; }
$l4 = 1;
F1385::run(($l3 + 24) & 0xFFFFFFFF, ($l3 + 1536) & 0xFFFFFFFF, (((($l5 >> 32) & 4294967295)) & 0xFFFFFFFF), 1);
F337::run(($l3 + 1536) & 0xFFFFFFFF);
if (($addr = $l3 + 1504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t54;
if (($addr = $l3 + 1512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t55;
if (($addr = $l3 + 1520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t56;
F1386::run(($l3 + 24) & 0xFFFFFFFF);
__storeI64($l0 + 32, $l5);
__storeI64($l0 + 24, 1);
__storeF64($l0 + 16, (($l8 > (0.0))) ? $l8 : (100.0));
__storeF64($l0 + 8, (($l7 > (0.0))) ? $l7 : (100.0));
break 5;
} while (false);
F337::run(($l3 + 1816) & 0xFFFFFFFF);
} while (false);
$l4 = 0;
break 3;
} while (false);
__copy($__bloodpdfEngineM, ($l3 + 2368) & 0xFFFFFFFF, $l2, 96);
__copy($__bloodpdfEngineM, (($l3 + 2248) & 0xFFFFFFFF) | 1, ($l3 + 2361) & 0xFFFFFFFF, 103);
} while (false);
__copy($__bloodpdfEngineM, ($l3 + 2128) & 0xFFFFFFFF, ($l3 + 2256) & 0xFFFFFFFF, 96);
if (($addr = $l3 + 2204) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t57;
if (($addr = $l3 + 2208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t58;
F1383::run(($l3 + 2128) & 0xFFFFFFFF);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 32, 0);
__storeF64($l0 + 16, ((float)$l1) * (0.75));
__storeF64($l0 + 8, ((float)$l2) * (0.75));
$l4 = 1;
} while (false);
__storeI328($l0, $l4);
$__bloodpdfEngineG0 = ($l3 + 2848) & 0xFFFFFFFF;
}
}
