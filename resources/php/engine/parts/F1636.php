<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1636 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = ($__bloodpdfEngineG0 - 432) & 0xFFFFFFFF;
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
F174::run(($l3 + 112) & 0xFFFFFFFF, $l0);
do {
if (($addr = $l3 + 112) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$t9 = $t8;
if ($t9) { break 1; }
$l7 = 4294967295;
break 6;
} while (false);
$l8 = ($l3 + 120) & 0xFFFFFFFF;
$l7 = 4294967295;
if (($addr = $l3 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t11 = ($t10 === $l6);
if ($t11) { break 3; }
break 4;
} while (false);
F51::run(649050549, 4294967295);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F51::run(649050549, 4294967295);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l3 + 424) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t12;
if (($addr = $l3 + 400) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1637::run($l1, $l6, ($l2) ? $t13 : 1298688, $l6);
} while (false);
F180::run($l8);
} while (false);
do {
$t14 = __loadI32(0 + 1298696);
$t15 = ($t14 === 0);
if ($t15) { break 1; }
do {
do {
$t16 = __loadI32(0 + 1297096);
$t17 = $t16;
if ($t17) { break 1; }
__storeI64(0 + 1297104, $l5);
break 2;
} while (false);
F55::run($l5);
} while (false);
$t18 = $l4;
if ($t18) { break 1; }
F56::run();
} while (false);
F58::run(($l3 + 16) & 0xFFFFFFFF);
do {
$t19 = __loadI64(0 + 1298464);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t20;
$t21 = ($t19 === $l6);
if ($t21) { break 1; }
__storeI64(0 + 1298464, $l6);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 432) & 0xFFFFFFFF;
return $l7;
}
}
