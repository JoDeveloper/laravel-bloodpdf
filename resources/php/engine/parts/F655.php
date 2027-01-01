<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F655 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l3 = ($__bloodpdfEngineG0 - 1024) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$t0 = __loadI32(0 + 1298696);
$l4 = $t0;
$t1 = __loadI64(0 + 1297104);
$l5 = $t1;
F57::run(($l3 + 40) & 0xFFFFFFFF, (int)(($l4 === 0)), $l5);
$t2 = __loadI64(0 + 1298464);
$l6 = $t2;
__storeI64($l3 + 32, $l6);
do {
$t3 = ($l6 === 0);
if ($t3) { break 1; }
__storeI64(0 + 1298464, 0);
} while (false);
do {
do {
$t4 = (($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2) < __s32(0));
if ($t4) { break 1; }
$l6 = $l2;
$t5 = !__ltu64(((\is_int($v64 = $l1 + $l6) ? $v64 : __add64($l1, $l6))), 4294967296);
if ($t5) { break 1; }
do {
$t6 = $l1;
if ($t6) { break 1; }
$t7 = $l2;
if ($t7) { break 3; }
} while (false);
__fill($__bloodpdfEngineM, ($l3 + 448) & 0xFFFFFFFF, 0, 56);
F174::run(($l3 + 504) & 0xFFFFFFFF, $l0);
$l2 = 4294967295;
do {
if (($addr = $l3 + 504) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$t9 = ($t8 === 0);
if ($t9) { break 1; }
$l2 = ($l3 + 512) & 0xFFFFFFFF;
do {
if (($addr = $l3 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t11 = ($t10 === 0);
if ($t11) { break 1; }
if (($addr = $l3 + 792) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F85::run($t12);
} while (false);
$l7 = ($l3 + 416) & 0xFFFFFFFF;
F639::run(($l3 + 8) & 0xFFFFFFFF, $l1, $l6);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t13;
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t14;
if (($addr = $l3 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t15;
if (($addr = $l3 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t16;
__copy($__bloodpdfEngineM, ($l3 + 136) & 0xFFFFFFFF, $l2, 280);
F656::run(($l3 + 920) & 0xFFFFFFFF);
$l1 = 0;
__fill($__bloodpdfEngineM, ($l3 + 824) & 0xFFFFFFFF, 0, 80);
__storeI64($l3 + 912, 4194304);
__storeI64($l3 + 904, 32);
F657::run(($l3 + 448) & 0xFFFFFFFF, $l10, $l9, $l8, $l6, ($l3 + 136) & 0xFFFFFFFF, ($l3 + 920) & 0xFFFFFFFF, ($l3 + 824) & 0xFFFFFFFF);
F336::run(($l3 + 824) & 0xFFFFFFFF);
F658::run(($l3 + 920) & 0xFFFFFFFF);
if (($addr = $l3 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t17;
if (($addr = $l3 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t18;
$l6 = $l11;
if (($addr = $l3 + 472) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t19;
$l2 = $l9;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t20 = ($l6 === 0);
if ($t20) { break 2; }
do {
do {
$t21 = F66::run($l2, 1217824);
$t22 = (($t21 & 1) === 0);
if ($t22) { break 1; }
$l1 = $l1 | 1;
break 2;
} while (false);
do {
$t23 = F66::run($l2, 1217464);
$t24 = (($t23 & 1) === 0);
if ($t24) { break 1; }
$l1 = $l1 | 2;
break 2;
} while (false);
do {
do {
$t25 = F66::run($l2, 1217560);
$t26 = $t25 & 1;
if ($t26) { break 1; }
$t27 = F66::run($l2, 1217800);
$t28 = (($t27 & 1) === 0);
if ($t28) { break 2; }
} while (false);
$l1 = $l1 | 4;
break 2;
} while (false);
$t29 = F66::run($l2, 1217704);
$l1 = ($t29 & 1) ? ($l1 | 4) : $l1;
} while (false);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$l2 = ($l2 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F344::run($l9, $l11, $l8);
if (($addr = $l3 + 456) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t30;
F647::run(($l3 + 136) & 0xFFFFFFFF);
if (($addr = $l3 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 16, $t31);
if (($addr = $l3 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8, $t32);
if (($addr = $l3 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7, $t33);
__storeI32($l3 + 440, $l1);
F179::run($l0, ($l3 + 136) & 0xFFFFFFFF);
} while (false);
do {
$t34 = __loadI32(0 + 1298696);
$t35 = ($t34 === 0);
if ($t35) { break 1; }
do {
do {
$t36 = __loadI32(0 + 1297096);
$t37 = $t36;
if ($t37) { break 1; }
__storeI64(0 + 1297104, $l5);
break 2;
} while (false);
F55::run($l5);
} while (false);
$t38 = $l4;
if ($t38) { break 1; }
F56::run();
} while (false);
F58::run(($l3 + 40) & 0xFFFFFFFF);
do {
$t39 = __loadI64(0 + 1298464);
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t40;
$t41 = ($t39 === $l6);
if ($t41) { break 1; }
__storeI64(0 + 1298464, $l6);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 1024) & 0xFFFFFFFF;
$s0 = $l2;
return $s0;
} while (false);
F51::run(700306636, 4294967295);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F51::run(700306636, 4294967295);
throw new \RuntimeException('wasm trap: unreachable');
}
}
