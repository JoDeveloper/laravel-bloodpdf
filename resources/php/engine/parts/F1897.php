<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1897 {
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
$l2 = ($__bloodpdfEngineG0 - 304) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F1895::run(($l2 + 248) & 0xFFFFFFFF, $l0, $l1, 1225464);
do {
do {
if (($addr = $l2 + 248) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
if (($addr = $l2 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 296, $t2);
if (($addr = $l2 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 288, $t3);
if (($addr = $l2 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 280, $t4);
F65::run(($l2 + 48) & 0xFFFFFFFF, ($l2 + 280) & 0xFFFFFFFF);
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t5;
__storeI64($l2 + 160, $l3);
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t6;
__storeI64($l2 + 152, $l4);
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 144, $t7);
$l4 = (($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $l4;
do {
$t8 = ($l3 < 1);
if ($t8) { break 1; }
F64::run(($l2 + 144) & 0xFFFFFFFF);
} while (false);
do {
$t9 = (((int)(($l4 === 0))) === 0);
if ($t9) { break 1; }
$l5 = 0;
if (($addr = $l2 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t11 = ($t10 < 1);
if ($t11) { break 3; }
F64::run(($l2 + 280) & 0xFFFFFFFF);
break 3;
} while (false);
F704::run(($l2 + 96) & 0xFFFFFFFF, ($l2 + 280) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t13 = ($t12 < 1);
if ($t13) { break 1; }
F64::run(($l2 + 280) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t14;
$l5 = ($l6 + 4294967272) & 0xFFFFFFFF;
$l3 = -1;
if (($addr = $l2 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t15;
if (($addr = $l2 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t16;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
$t17 = ($l4 === $l3);
if ($t17) { break 2; }
$l5 = ($l5 + 24) & 0xFFFFFFFF;
$t18 = F383::run(1225536, $l5);
$t19 = $t18 & 1;
if ($t19) { continue 1; }
break;
}
F344::run($l6, $l4, $l7);
$l5 = 0;
break 3;
} while (false);
F344::run($l6, $l4, $l7);
} while (false);
F1895::run(($l2 + 216) & 0xFFFFFFFF, $l0, $l1, 1225344);
do {
if (($addr = $l2 + 216) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t20 = \ord($__bloodpdfEngineM[$addr]);
$t21 = ($t20 === 0);
if ($t21) { break 1; }
if (($addr = $l2 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 208, $t22);
if (($addr = $l2 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 200, $t23);
if (($addr = $l2 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 192, $t24);
F1236::run(($l2 + 72) & 0xFFFFFFFF, ($l2 + 192) & 0xFFFFFFFF, 44);
do {
if (($addr = $l2 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t26 = ($t25 < 1);
if ($t26) { break 1; }
F64::run(($l2 + 192) & 0xFFFFFFFF);
} while (false);
$l7 = -1;
if (($addr = $l2 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t27;
if (($addr = $l2 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t28;
if (($addr = $l2 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t29;
$l5 = $l6;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
$t30 = ($l9 === $l7);
if ($t30) { break 2; }
F65::run(($l2 + 24) & 0xFFFFFFFF, $l5);
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t31;
__storeI64($l2 + 136, $l10);
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 128, $t32);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 120, $t33);
F1744::run($l2, ($l2 + 120) & 0xFFFFFFFF);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t34;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t35;
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t36;
do {
$t37 = ($l10 < 1);
if ($t37) { break 1; }
F64::run(($l2 + 120) & 0xFFFFFFFF);
} while (false);
__storeI32($l2 + 172, 0);
__storeI32($l2 + 168, $l1);
__storeI64($l2 + 184, $l3);
__storeI64($l2 + 176, $l4);
do {
do {
$l0 = (int)(($l3 < -6917529027641081856));
$t38 = ((($l0) ? (((($l3 >> 56) & 255)) & 31) : $l4) !== 2);
if ($t38) { break 1; }
$t39 = __loadI3216U((($l0) ? (($l2 + 168) & 0xFFFFFFFF) : $l1));
$t40 = ($t39 !== 28261);
if ($t40) { break 1; }
$t41 = ($l3 < 1);
if ($t41) { break 2; }
F64::run(($l2 + 168) & 0xFFFFFFFF);
break 2;
} while (false);
$t42 = F66::run(($l2 + 168) & 0xFFFFFFFF, 1225560);
$l1 = $t42;
do {
$t43 = ($l3 < 1);
if ($t43) { break 1; }
F64::run(($l2 + 168) & 0xFFFFFFFF);
} while (false);
$l5 = ($l5 + 24) & 0xFFFFFFFF;
$t44 = (($l1 & 1) === 0);
if ($t44) { continue 2; }
} while (false);
break;
}
F344::run($l6, $l9, $l8);
break 2;
} while (false);
F344::run($l6, $l9, $l8);
$l5 = 0;
break 2;
} while (false);
$l5 = 1;
} while (false);
$__bloodpdfEngineG0 = ($l2 + 304) & 0xFFFFFFFF;
return $l5;
}
}
