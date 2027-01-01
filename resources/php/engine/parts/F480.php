<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F480 {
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
$l8 = 0.0;
$l9 = 0;
$l2 = ($__bloodpdfEngineG0 - 784) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F182::run(($l2 + 552) & 0xFFFFFFFF, $l1, 1234656);
F189::run(($l2 + 152) & 0xFFFFFFFF, ($l2 + 552) & 0xFFFFFFFF, 1059309, 0, 5, 0);
if (($addr = $l2 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 544, $t0);
if (($addr = $l2 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 536, $t1);
if (($addr = $l2 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 528, $t2);
do {
if (($addr = $l2 + 552) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$t4 = ($t3 < 2);
if ($t4) { break 1; }
F178::run(($l2 + 552) & 0xFFFFFFFF);
} while (false);
F190::run(($l2 + 128) & 0xFFFFFFFF, ($l2 + 528) & 0xFFFFFFFF);
if (($addr = $l2 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 776, $t5);
if (($addr = $l2 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 768, $t6);
if (($addr = $l2 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 760, $t7);
do {
if (($addr = $l2 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t9 = ($t8 < 1);
if ($t9) { break 1; }
F64::run(($l2 + 528) & 0xFFFFFFFF);
} while (false);
F182::run(($l2 + 472) & 0xFFFFFFFF, $l1, 1234296);
F189::run(($l2 + 104) & 0xFFFFFFFF, ($l2 + 472) & 0xFFFFFFFF, 1050626, 0, 4, 0);
if (($addr = $l2 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 464, $t10);
if (($addr = $l2 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 456, $t11);
if (($addr = $l2 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 448, $t12);
do {
if (($addr = $l2 + 472) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t13 = \ord($__bloodpdfEngineM[$addr]);
$t14 = ($t13 < 2);
if ($t14) { break 1; }
F178::run(($l2 + 472) & 0xFFFFFFFF);
} while (false);
F190::run(($l2 + 80) & 0xFFFFFFFF, ($l2 + 448) & 0xFFFFFFFF);
if (($addr = $l2 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 752, $t15);
if (($addr = $l2 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 744, $t16);
if (($addr = $l2 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 736, $t17);
do {
if (($addr = $l2 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t19 = ($t18 < 1);
if ($t19) { break 1; }
F64::run(($l2 + 448) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 728, 0);
__storeI64($l2 + 720, 18);
__storeI32($l2 + 716, 0);
__storeI32($l2 + 712, 1090545);
F191::run(($l2 + 760) & 0xFFFFFFFF, ($l2 + 712) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t21 = ($t20 < 1);
if ($t21) { break 1; }
F64::run(($l2 + 760) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 712) & 0xFFFFFFFF, 1090526, 18, 2388655151);
F191::run(($l2 + 736) & 0xFFFFFFFF, ($l2 + 712) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t23 = ($t22 < 1);
if ($t23) { break 1; }
F64::run(($l2 + 736) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 712) & 0xFFFFFFFF, 1091186, 1, 2388655151);
F187::run($l0, ($l2 + 712) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t25 = ($t24 < 1);
if ($t25) { break 1; }
F64::run(($l2 + 712) & 0xFFFFFFFF);
} while (false);
F182::run(($l2 + 392) & 0xFFFFFFFF, $l1, 1246128);
F189::run(($l2 + 56) & 0xFFFFFFFF, ($l2 + 392) & 0xFFFFFFFF, 1059456, 0, 5, 0);
if (($addr = $l2 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t26;
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t27;
if (($addr = $l2 + 60) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t28;
if (($addr = $l2 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t29;
do {
if (($addr = $l2 + 392) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t30 = \ord($__bloodpdfEngineM[$addr]);
$t31 = ($t30 < 2);
if ($t31) { break 1; }
F178::run(($l2 + 392) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 704, $l3);
__storeI64($l2 + 696, $l4);
__storeI32($l2 + 692, $l5);
__storeI32($l2 + 688, $l6);
F182::run(($l2 + 632) & 0xFFFFFFFF, $l1, 1245792);
do {
do {
do {
do {
do {
do {
if (($addr = $l2 + 632) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t32 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t32;
$t33 = ($l5 !== 4);
if ($t33) { break 1; }
$t34 = F184::run(($l2 + 632) & 0xFFFFFFFF);
$l7 = $t34;
$t35 = (((int)(($l7 === 0))) === 0);
if ($t35) { break 2; }
break 3;
} while (false);
$t36 = ($l5 >= 2);
if ($t36) { break 2; }
break 3;
} while (false);
do {
$t37 = ($l3 < 1);
if ($t37) { break 1; }
F64::run(($l2 + 688) & 0xFFFFFFFF);
} while (false);
F187::run($l0, 1233936);
$l3 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t38 = ($l7 === $l3);
if ($t38) { break 2; }
do {
$t39 = ($l3 === 0);
if ($t39) { break 1; }
F187::run($l0, 1244232);
} while (false);
F193::run(($l2 + 176) & 0xFFFFFFFF, ($l2 + 632) & 0xFFFFFFFF, $l3);
__copy($__bloodpdfEngineM, ($l2 + 336) & 0xFFFFFFFF, ($l2 + 176) & 0xFFFFFFFF, 56);
$t40 = F195::run(($l2 + 336) & 0xFFFFFFFF, 0.0);
$l8 = $t40;
do {
if (($addr = $l2 + 336) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t41 = \ord($__bloodpdfEngineM[$addr]);
$t42 = ($t41 < 2);
if ($t42) { break 1; }
F178::run(($l2 + 336) & 0xFFFFFFFF);
} while (false);
F208::run(($l2 + 32) & 0xFFFFFFFF, $l8);
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t43;
__storeI64($l2 + 328, $l4);
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 320, $t44);
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 312, $t45);
F187::run($l0, ($l2 + 312) & 0xFFFFFFFF);
do {
$t46 = ($l4 < 1);
if ($t46) { break 1; }
F64::run(($l2 + 312) & 0xFFFFFFFF);
} while (false);
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
continue 1;
}
} while (false);
F178::run(($l2 + 632) & 0xFFFFFFFF);
$l6 = 1235208;
break 3;
} while (false);
F178::run(($l2 + 632) & 0xFFFFFFFF);
} while (false);
$l5 = 0;
do {
do {
$l9 = (int)(($l3 < -6917529027641081856));
$t47 = ((($l9) ? (((($l3 >> 56) & 255)) & 31) : $l4) !== 6);
if ($t47) { break 1; }
$l6 = ($l9) ? (($l2 + 688) & 0xFFFFFFFF) : $l6;
$t48 = F21::run($l6, 1059798, 6);
$t49 = ($t48 === 0);
if ($t49) { break 2; }
$t50 = F21::run($l6, 1059560, 6);
$l5 = (int)(($t50 === 0));
} while (false);
do {
$t51 = ($l3 < 1);
if ($t51) { break 1; }
F64::run(($l2 + 688) & 0xFFFFFFFF);
} while (false);
$l6 = 1233576;
$t52 = $l5;
if ($t52) { break 2; }
break 3;
} while (false);
$l6 = 1234320;
$t53 = ($l3 < 1);
if ($t53) { break 1; }
F64::run(($l2 + 688) & 0xFFFFFFFF);
} while (false);
F187::run($l0, $l6);
} while (false);
F182::run(($l2 + 256) & 0xFFFFFFFF, $l1, 1234128);
$t54 = F195::run(($l2 + 256) & 0xFFFFFFFF, 0.0);
$l8 = $t54;
do {
if (($addr = $l2 + 256) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t55 = \ord($__bloodpdfEngineM[$addr]);
$t56 = ($t55 < 2);
if ($t56) { break 1; }
F178::run(($l2 + 256) & 0xFFFFFFFF);
} while (false);
do {
$t57 = ($l8 == (0.0));
if ($t57) { break 1; }
__storeI64($l2 + 624, 0);
__storeI64($l2 + 616, 20);
__storeI32($l2 + 612, 0);
__storeI32($l2 + 608, 1090396);
F208::run(($l2 + 8) & 0xFFFFFFFF, $l8);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t58;
__storeI64($l2 + 248, $l3);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 240, $t59);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 232, $t60);
F191::run(($l2 + 232) & 0xFFFFFFFF, ($l2 + 608) & 0xFFFFFFFF);
do {
$t61 = ($l3 < 1);
if ($t61) { break 1; }
F64::run(($l2 + 232) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 608) & 0xFFFFFFFF, 1091186, 1, 2388655151);
F187::run($l0, ($l2 + 608) & 0xFFFFFFFF);
if (($addr = $l2 + 624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t63 = ($t62 < 1);
if ($t63) { break 1; }
F64::run(($l2 + 608) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 784) & 0xFFFFFFFF;
}
}
