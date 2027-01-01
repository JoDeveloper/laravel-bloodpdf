<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1083 {
public static function run($l0, $l1) {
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
$l11 = 0;
$l2 = ($__bloodpdfEngineG0 - 256) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 0;
__fill($__bloodpdfEngineM, ($l2 + 96) & 0xFFFFFFFF, 0, 40);
__fill($__bloodpdfEngineM, ($l2 + 56) & 0xFFFFFFFF, 0, 40);
F65::run(($l2 + 32) & 0xFFFFFFFF, $l1);
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
__storeI64($l2 + 248, $l4);
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1;
__storeI64($l2 + 240, $l5);
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 232, $t2);
F670::run(($l2 + 8) & 0xFFFFFFFF, ($l2 + 232) & 0xFFFFFFFF);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t3;
__storeI64($l2 + 224, $l6);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t4;
__storeI64($l2 + 216, $l7);
if (($addr = $l2 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 212, $t5);
if (($addr = $l2 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t6;
__storeI32($l2 + 208, $l1);
do {
$l8 = (int)(($l6 < -6917529027641081856));
$t7 = ((($l8) ? (((($l6 >> 56) & 255)) & 31) : $l7) !== 4);
if ($t7) { break 1; }
$t8 = __loadI32((($l8) ? (($l2 + 208) & 0xFFFFFFFF) : $l1));
$l3 = (int)(($t8 === 1869903201));
} while (false);
do {
$t9 = ($l6 < 1);
if ($t9) { break 1; }
F64::run(($l2 + 208) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
$t10 = $l3;
if ($t10) { break 1; }
$t11 = (((($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $l5) !== 0);
if ($t11) { break 2; }
} while (false);
$t12 = ($l4 < 1);
if ($t12) { break 2; }
F64::run(($l2 + 232) & 0xFFFFFFFF);
break 2;
} while (false);
F688::run(($l2 + 184) & 0xFFFFFFFF, ($l2 + 232) & 0xFFFFFFFF, 47);
do {
$t13 = ($l4 < 1);
if ($t13) { break 1; }
F64::run(($l2 + 232) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l2 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t14;
$t15 = ($l6 !== 0);
if ($t15) { break 1; }
if (($addr = $l2 + 184) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t16, 0, $t17);
break 2;
} while (false);
__storeI64($l2 + 164, 0);
$l3 = 1097352;
__storeI32($l2 + 160, 1097352);
__storeI64($l2 + 172, 0);
$l1 = 0;
__storeI32($l2 + 180, 0);
__storeI64($l2 + 140, 0);
__storeI32($l2 + 136, 1097352);
__storeI64($l2 + 148, 0);
__storeI32($l2 + 156, 0);
if (($addr = $l2 + 184) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t18;
F1105::run(($l2 + 96) & 0xFFFFFFFF, $l9);
if (($addr = $l2 + 128) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t19 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t19;
$l10 = ($l8) ? (($l2 + 136) & 0xFFFFFFFF) : (($l2 + 160) & 0xFFFFFFFF);
if (($addr = $l2 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10, $t20);
if (($addr = $l2 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 8, $t21);
if (($addr = $l2 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 16, $t22);
if (($addr = $l2 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = ($l8) ? 0 : $t23;
if (($addr = $l2 + 132) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t24;
$l8 = ($l8) ? ((($l11 > 1)) ? $l11 : 1) : 1;
do {
do {
do {
$t25 = ($l6 === 1);
if ($t25) { break 1; }
F1105::run(($l2 + 56) & 0xFFFFFFFF, ($l9 + 24) & 0xFFFFFFFF);
if (($addr = $l2 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l9, $l6, $t26);
if (($addr = $l2 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t27;
if (($addr = $l2 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t28;
if (($addr = $l2 + 68) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t29;
if (($addr = $l2 + 64) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t30;
do {
if (($addr = $l2 + 88) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t31 = \ord($__bloodpdfEngineM[$addr]);
$t32 = $t31;
if ($t32) { break 1; }
if (($addr = $l2 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t33;
$t34 = (($l10 >= 0x80000000 ? $l10 - 0x100000000 : $l10) < __s32(1));
if ($t34) { break 4; }
$t35 = (($l9 >= 0x80000000 ? $l9 - 0x100000000 : $l9) <= ($l10 >= 0x80000000 ? $l10 - 0x100000000 : $l10));
if ($t35) { break 4; }
if (($addr = $l2 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t36;
if (($addr = $l2 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t38 = (((($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $t37) !== 0);
if ($t38) { break 4; }
$l8 = ((((($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $l4) === 0)) ? (($l9 - $l10) & 0xFFFFFFFF) : $l8;
break 4;
} while (false);
if (($addr = $l2 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t39;
$l9 = (int)(($l8 > 1));
do {
if (($addr = $l2 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t41 = ($t40 < 1);
if ($t41) { break 1; }
F64::run(($l2 + 136) & 0xFFFFFFFF);
} while (false);
$l8 = ($l9) ? $l8 : 1;
__storeI64($l2 + 152, $l6);
__storeI64($l2 + 144, $l4);
__storeI32($l2 + 140, $l1);
__storeI32($l2 + 136, $l3);
$l3 = 1097352;
$l1 = 0;
break 2;
} while (false);
if (($addr = $l2 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l9, 1, $t42);
} while (false);
$l6 = 0;
$l4 = 0;
$l9 = 0;
} while (false);
__storeI32($l0 + 80, $l9);
__storeI32($l0 + 76, $l8);
__storeI32($l0 + 72, $l10);
if (($addr = $l2 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t43);
if (($addr = $l2 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t44);
if (($addr = $l2 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t45);
__storeI64($l0 + 40, $l6);
__storeI64($l0 + 32, $l4);
__storeI32($l0 + 28, $l1);
__storeI32($l0 + 24, $l3);
if (($addr = $l2 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 48, $t46);
if (($addr = $l2 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 56, $t47);
if (($addr = $l2 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 64, $t48);
break 2;
} while (false);
F2357::run($l0);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 256) & 0xFFFFFFFF;
}
}
