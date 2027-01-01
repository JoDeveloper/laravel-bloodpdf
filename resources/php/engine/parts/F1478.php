<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1478 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0;
$l6 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
F2065::run($l1, $l3 << (3 & 63));
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t0;
if (($addr = $l0 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t1;
$l9 = 2;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = !(($l9 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t2) { break 2; }
$t3 = __loadF32($l2);
$t4 = F1477::run($l4 + $t3);
$l10 = $t4;
$t5 = __loadF32((($l2 + 4) & 0xFFFFFFFF));
$t6 = F1477::run($l5 + $t5);
$l11 = $t6;
$t7 = (int)(($l10 < $l8));
$l8 = (\is_int($v64 = $l10 - $l8) ? $v64 : __sub64($l10, $l8));
$t8 = ($t7 !== ((int)(($l8 < 0))));
if ($t8) { break 3; }
F2066::run($l1, $l8);
F99::run($l1, 32);
$l8 = (\is_int($v64 = $l11 - $l7) ? $v64 : __sub64($l11, $l7));
$t9 = (((int)(($l11 < $l7))) !== ((int)(($l8 < 0))));
if ($t9) { break 4; }
F2066::run($l1, $l8);
F98::run($l1, 1059883, 3);
__storeI64($l0 + 40, $l11);
__storeI64($l0 + 32, $l10);
__storeI32($l6 + 12, 174740542);
__storeI328($l6 + 7, 60);
$t10 = __loadF32((($l2 + 8) & 0xFFFFFFFF));
$l12 = $t10;
$l13 = (($l12 > (0.0))) ? (__sat_u32($l12)) : 0;
$t11 = __loadI328U(((($l13 & 15) + 1244376) & 0xFFFFFFFF));
__storeI328($l6 + 11, $t11);
$t12 = __loadI328U((((($l13 >> (4 & 31)) & 15) + 1244376) & 0xFFFFFFFF));
__storeI328($l6 + 10, $t12);
$t13 = __loadI328U((((($l13 >> (8 & 31)) & 15) + 1244376) & 0xFFFFFFFF));
__storeI328($l6 + 9, $t13);
$t14 = __loadI328U((((($l13 >> (12 & 31)) & 15) + 1244376) & 0xFFFFFFFF));
__storeI328($l6 + 8, $t14);
F212::run($l1, ($l6 + 7) & 0xFFFFFFFF, 9);
$l9 = (\is_int($v64 = $l9 + 3) ? $v64 : __add64($l9, 3));
$l2 = ($l2 + 12) & 0xFFFFFFFF;
$l7 = $l11;
$l8 = $l10;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l6 + 16) & 0xFFFFFFFF;
return;
} while (false);
F45::run(90234102, 39);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(90234102, 48);
throw new \RuntimeException('wasm trap: unreachable');
}
}
