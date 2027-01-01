<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F173 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = ($__bloodpdfEngineG0 - 992) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$t0 = __loadI32(0 + 1298696);
$l4 = $t0;
$t1 = __loadI64(0 + 1297104);
$l5 = $t1;
F57::run(($l3 + 16) & 0xFFFFFFFF, (int)(($l4 === 0)), $l5);
$t2 = __loadI64(0 + 1298464);
$l6 = $t2;
__storeI64($l3 + 8, $l6);
do {
$t3 = ($l6 === 0);
if ($t3) { break 1; }
__storeI64(0 + 1298464, 0);
} while (false);
do {
do {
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
F174::run(($l3 + 528) & 0xFFFFFFFF, $l0);
$l2 = 4294967295;
if (($addr = $l3 + 528) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$t9 = ($t8 === 0);
if ($t9) { break 4; }
$l7 = ((($l3 + 528) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l3 + 216) & 0xFFFFFFFF, $l7, 312);
__storeI64($l3 + 984, 0);
F175::run(($l3 + 848) & 0xFFFFFFFF, $l1, $l6, ($l3 + 984) & 0xFFFFFFFF, 0, 128);
$l8 = ((($l3 + 848) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
do {
do {
if (($addr = $l3 + 848) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
$t11 = $t10;
if ($t11) { break 1; }
__copy($__bloodpdfEngineM, ($l3 + 928) & 0xFFFFFFFF, $l8, 56);
if (($addr = $l3 + 984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F176::run(($l3 + 848) & 0xFFFFFFFF, $l1, $l6, $t12);
$l1 = ($l3 + 120) & 0xFFFFFFFF;
if (($addr = $l3 + 848) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t13 = \ord($__bloodpdfEngineM[$addr]);
$t14 = $t13;
if ($t14) { break 2; }
__copy($__bloodpdfEngineM, $l1, ($l3 + 928) & 0xFFFFFFFF, 56);
__copy($__bloodpdfEngineM, ($l3 + 848) & 0xFFFFFFFF, $l1, 56);
F177::run(($l3 + 192) & 0xFFFFFFFF, ($l3 + 848) & 0xFFFFFFFF);
do {
if (($addr = $l3 + 848) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t15 = \ord($__bloodpdfEngineM[$addr]);
$t16 = ($t15 < 2);
if ($t16) { break 1; }
F178::run(($l3 + 848) & 0xFFFFFFFF);
} while (false);
$l1 = ($l3 + 496) & 0xFFFFFFFF;
do {
if (($addr = $l3 + 512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t18 = ($t17 === 0);
if ($t18) { break 1; }
$t19 = __loadI6432U($l3 + 496);
F85::run($t19);
} while (false);
if (($addr = $l3 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 16, $t20);
if (($addr = $l3 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 8, $t21);
if (($addr = $l3 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1, $t22);
if (($addr = $l3 + 504) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t23;
F179::run($l0, ($l3 + 216) & 0xFFFFFFFF);
break 6;
} while (false);
__copy($__bloodpdfEngineM, ($l3 + 120) & 0xFFFFFFFF, $l8, 72);
break 4;
} while (false);
__copy($__bloodpdfEngineM, $l1, ($l3 + 856) & 0xFFFFFFFF, 72);
if (($addr = $l3 + 928) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t24 = \ord($__bloodpdfEngineM[$addr]);
$t25 = ($t24 < 2);
if ($t25) { break 3; }
F178::run(($l3 + 928) & 0xFFFFFFFF);
break 3;
} while (false);
F51::run(1856425150, 4294967295);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F51::run(1856425150, 4294967295);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__copy($__bloodpdfEngineM, ($l3 + 848) & 0xFFFFFFFF, ($l3 + 120) & 0xFFFFFFFF, 72);
F180::run($l7);
F181::run(($l3 + 848) & 0xFFFFFFFF);
} while (false);
do {
$t26 = __loadI32(0 + 1298696);
$t27 = ($t26 === 0);
if ($t27) { break 1; }
do {
do {
$t28 = __loadI32(0 + 1297096);
$t29 = $t28;
if ($t29) { break 1; }
__storeI64(0 + 1297104, $l5);
break 2;
} while (false);
F55::run($l5);
} while (false);
$t30 = $l4;
if ($t30) { break 1; }
F56::run();
} while (false);
F58::run(($l3 + 16) & 0xFFFFFFFF);
do {
$t31 = __loadI64(0 + 1298464);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l0 = $t32;
$t33 = ($t31 === $l0);
if ($t33) { break 1; }
__storeI64(0 + 1298464, $l0);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 992) & 0xFFFFFFFF;
return $l2;
}
}
