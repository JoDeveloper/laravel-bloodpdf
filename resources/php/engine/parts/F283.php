<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F283 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l4 = ($__bloodpdfEngineG0 - 432) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
__storeI64($l4 + 208, 0);
__storeI64($l4 + 200, 0);
__storeI64($l4 + 192, 0);
$l5 = ((($l4 + 56) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l6 = ((($l4 + 328) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l7 = ((($l4 + 216) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t0 = ($l3 === 0);
if ($t0) { break 1; }
do {
$l8 = ($l2 + 80) & 0xFFFFFFFF;
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2 = ($t1 === 0);
if ($t2) { break 1; }
$t3 = __loadI64((($l2 + 88) & 0xFFFFFFFF));
__storeI64($l4 + 136, $t3);
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 128, $t4);
$t5 = __loadI64((($l2 + 72) & 0xFFFFFFFF));
__storeI64($l4 + 120, $t5);
F284::run(($l4 + 120) & 0xFFFFFFFF);
break 3;
} while (false);
$t6 = __loadI64((($l2 + 40) & 0xFFFFFFFF));
$l9 = $t6;
$t7 = __loadI64((($l2 + 32) & 0xFFFFFFFF));
$t8 = (((($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $t7) === 0);
if ($t8) { break 3; }
F285::run(($l4 + 216) & 0xFFFFFFFF, 0, ($l2 + 24) & 0xFFFFFFFF, 0);
do {
do {
if (($addr = $l4 + 216) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t9 = \ord($__bloodpdfEngineM[$addr]);
$t10 = $t9;
if ($t10) { break 1; }
__copy($__bloodpdfEngineM, ($l4 + 328) & 0xFFFFFFFF, $l7, 104);
do {
do {
do {
do {
if (($addr = $l4 + 328) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t11 = \ord($__bloodpdfEngineM[$addr]);
$t12 = ($t11 + 4294967294) & 0xFFFFFFFF;
if ($t12 === 0) { break 3; } elseif ($t12 === 1) { break 1; } else { break 2; }
} while (false);
if (($addr = $l4 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t13;
if (($addr = $l4 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t14;
if (($addr = $l4 + 364) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t15;
if (($addr = $l4 + 360) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t16;
if (($addr = $l4 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t18 = ($t17 < 1);
if ($t18) { break 3; }
F64::run($l6);
break 3;
} while (false);
F286::run(($l4 + 328) & 0xFFFFFFFF);
$l8 = 1060053;
$l11 = 0;
$l9 = 35;
$l10 = 0;
break 4;
} while (false);
if (($addr = $l4 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t19;
if (($addr = $l4 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t20;
if (($addr = $l4 + 340) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t21;
if (($addr = $l4 + 336) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t22;
} while (false);
__storeI64($l4 + 136, $l9);
__storeI64($l4 + 128, $l10);
__storeI32($l4 + 124, $l8);
__storeI32($l4 + 120, $l11);
break 4;
} while (false);
if (($addr = $l4 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t23;
if (($addr = $l4 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t24;
if (($addr = $l4 + 228) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t25;
if (($addr = $l4 + 224) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t26;
} while (false);
__storeI64($l4 + 184, $l10);
__storeI64($l4 + 176, $l9);
__storeI32($l4 + 172, $l11);
__storeI32($l4 + 168, $l8);
__storeI64($l4 + 160, 0);
__storeI64($l4 + 152, 12);
__storeI32($l4 + 148, 0);
__storeI32($l4 + 144, 1090063);
F191::run($l2, ($l4 + 144) & 0xFFFFFFFF);
F186::run(($l4 + 144) & 0xFFFFFFFF, 1093596, 3, 2594317933);
F191::run(($l4 + 168) & 0xFFFFFFFF, ($l4 + 144) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t28 = ($t27 < 1);
if ($t28) { break 1; }
F64::run(($l4 + 168) & 0xFFFFFFFF);
} while (false);
$t29 = F74::run(($l4 + 192) & 0xFFFFFFFF, 24, 2594317933);
$l8 = $t29;
if (($addr = $l4 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 16, $t30);
if (($addr = $l4 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 8, $t31);
if (($addr = $l4 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8, $t32);
break 3;
} while (false);
if (($addr = $l4 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t33);
if (($addr = $l4 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t34);
if (($addr = $l4 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t35);
$__bloodpdfEngineG0 = ($l4 + 432) & 0xFFFFFFFF;
return;
} while (false);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t36;
__storeI64($l4 + 72, $l9);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 64, $t37);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 56, $t38);
do {
do {
$t39 = ($l9 > 0);
if ($t39) { break 1; }
$t40 = ($l9 !== -5764607523034234880);
if ($t40) { break 2; }
} while (false);
F73::run(($l4 + 56) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5, $t41);
if (($addr = $l4 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 8, $t42);
if (($addr = $l4 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 16, $t43);
$t44 = __loadI328U((($l2 + 108) & 0xFFFFFFFF));
__storeI328($l4 + 116, $t44);
$t45 = __loadI32((($l2 + 104) & 0xFFFFFFFF));
__storeI32($l4 + 112, $t45);
$t46 = __loadF64((($l2 + 96) & 0xFFFFFFFF));
__storeF64($l4 + 104, $t46);
F287::run(($l4 + 216) & 0xFFFFFFFF, $l1, ($l4 + 56) & 0xFFFFFFFF, 1);
if (($addr = $l4 + 216) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t47 = \ord($__bloodpdfEngineM[$addr]);
$t48 = ($t47 === 0);
if ($t48) { break 1; }
if (($addr = $l4 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 48, $t49);
if (($addr = $l4 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 40, $t50);
if (($addr = $l4 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 32, $t51);
__storeI64($l4 + 24, 0);
__storeI64($l4 + 16, 12);
__storeI32($l4 + 12, 0);
__storeI32($l4 + 8, 1090063);
F191::run($l2, ($l4 + 8) & 0xFFFFFFFF);
F186::run(($l4 + 8) & 0xFFFFFFFF, 1093596, 3, 2594317933);
F191::run(($l4 + 32) & 0xFFFFFFFF, ($l4 + 8) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t53 = ($t52 < 1);
if ($t53) { break 1; }
F64::run(($l4 + 32) & 0xFFFFFFFF);
} while (false);
$t54 = F74::run(($l4 + 192) & 0xFFFFFFFF, 24, 2594317933);
$l8 = $t54;
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 16, $t55);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 8, $t56);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8, $t57);
} while (false);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l2 = ($l2 + 112) & 0xFFFFFFFF;
continue 1;
}
}
}
