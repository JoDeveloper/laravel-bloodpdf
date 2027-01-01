<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1804 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l7 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = 0;
__storeI64($l7 + 39, 0);
__storeI64($l7 + 32, 0);
$l9 = $l6 & 1;
$l10 = ($l9) ? 3 : 2;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l8 === $l4);
if ($t0) { break 2; }
$t1 = ($l8 === $l3);
if ($t1) { break 3; }
$l11 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
$l12 = ($l2 + (((($l8 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l12 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t2;
$l6 = 20;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t3 = (((int)(($l13 === 0))) === 0);
if ($t3) { break 1; }
$l8 = $l11;
continue 3;
} while (false);
if (($addr = $l12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = ($t4 + $l6) & 0xFFFFFFFF;
$t5 = __loadI6416U((($l14 + 2) & 0xFFFFFFFF));
$l15 = $t5;
$t6 = __loadI32((($l14 + 4294967280) & 0xFFFFFFFF));
$l16 = $t6;
do {
do {
$t7 = ($l9 === 0);
if ($t7) { break 1; }
$t8 = __loadI6416U($l14);
$l16 = (int)((((\is_int($v64 = $t8 + $l16) ? $v64 : __add64($t8, $l16))) === $l5));
break 2;
} while (false);
$l16 = (int)(($l5 === $l16));
} while (false);
do {
$t9 = !__ltu64($l4, ((\is_int($v64 = $l8 + $l15) ? $v64 : __add64($l8, $l15))));
if ($t9) { break 1; }
$t10 = ($l16 === 0);
if ($t10) { break 1; }
$t11 = __loadI32((($l14 + 4294967276) & 0xFFFFFFFF));
F1802::run(($l7 + 16) & 0xFFFFFFFF, $l1, $t11, $l10);
F524::run($l7, ($l7 + 32) & 0xFFFFFFFF, ($l7 + 16) & 0xFFFFFFFF);
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 40, $t12);
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 32, $t13);
} while (false);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : __add64($l13, -1));
$l6 = ($l6 + 28) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
if (($addr = $l7 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t14);
if (($addr = $l7 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t15);
$__bloodpdfEngineG0 = ($l7 + 48) & 0xFFFFFFFF;
return;
} while (false);
F48::run(925593136, 12);
throw new \RuntimeException('wasm trap: unreachable');
}
}
