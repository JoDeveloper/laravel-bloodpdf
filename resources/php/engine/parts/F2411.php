<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2411 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$t0 = F267::run(16, 4, 3695911597);
$l3 = $t0;
$l4 = ($l3 & 0xFFFFFFFF);
$l5 = $l2;
$l6 = $l1;
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l5 === 0);
if ($t1) { break 2; }
do {
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$l7 = $t2;
$t3 = ($l7 === 0);
if ($t3) { break 1; }
$t4 = ($l7 >= 16);
if ($t4) { break 4; }
$l7 = ($l4 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = ($t5 + 1) & 0xFFFFFFFF;
$t6 = ($l8 === 0);
if ($t6) { break 5; }
__storeI32($l7, $l8);
} while (false);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t7 = F267::run(16, 4, 3695911597);
$l9 = $t7;
$l10 = ($l9 & 0xFFFFFFFF);
$l7 = ($l10 + 4) & 0xFFFFFFFF;
$l6 = 0;
$l5 = 15;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t8 = ($l5 === 0);
if ($t8) { break 1; }
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = ($l6 + $t9) & 0xFFFFFFFF;
$t10 = ($l8 >= $l6);
if ($t10) { break 2; }
F45::run(1847955798, 38);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F85::run($l3 & 4294967295);
$t11 = (((int)(($l2 === 0))) === 0);
if ($t11) { break 3; }
$l11 = 0;
break 4;
} while (false);
$l6 = ($l8 << (1 & 31)) & 0xFFFFFFFF;
__storeI32($l7, $l6);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$l4 = ($l4 + 4) & 0xFFFFFFFF;
$l7 = ($l7 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t12 = F267::run($l2, 2, 3695911597);
$l11 = ($t12 & 0xFFFFFFFF);
} while (false);
$l5 = $l2;
$l6 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t13 = ($l5 === 0);
if ($t13) { break 4; }
do {
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t14 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t14;
$t15 = ($l4 === 0);
if ($t15) { break 1; }
$t16 = ($l4 >= 16);
if ($t16) { break 6; }
$l8 = ($l10 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t17;
$l12 = ($l7 + 1) & 0xFFFFFFFF;
$t18 = ($l12 === 0);
if ($t18) { break 7; }
__storeI32($l8, $l12);
$t19 = ($l7 >= 65536);
if ($t19) { break 8; }
$t20 = __loadI328U(((($l7 & 255) + 1238019) & 0xFFFFFFFF));
$t21 = __loadI328U(((($l7 >> (8 & 31)) + 1238019) & 0xFFFFFFFF));
__storeI3216($l6, ((($t20 << (8 & 31)) & 0xFFFFFFFF) | $t21) >> (((16 - $l4) & 0xFFFFFFFF) & 31));
} while (false);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l6 = ($l6 + 2) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(1847955798, 19);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1847955798, 18);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F85::run($l9 & 4294967295);
__storeI64($l0 + 16, $l2);
__storeI64($l0 + 8, $l2);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l11);
return;
} while (false);
F48::run(1847955798, 71);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1847955798, 81);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1847955798, 94);
throw new \RuntimeException('wasm trap: unreachable');
}
}
