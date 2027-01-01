<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2611 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l5 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
do {
$t0 = F2661::run($l1, $l2, $l4);
$l6 = $t0;
$t1 = ($l6 === 0);
if ($t1) { break 1; }
$t2 = F2609::run($l1, $l2, $l6);
$t3 = $t2 & 1;
if ($t3) { break 2; }
} while (false);
F2662::run(($l0 + 8) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, 1232992);
__storeI328($l0, 1);
break 2;
} while (false);
do {
$t4 = (($l6 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t4) { break 1; }
$t5 = (($l2 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t5) { break 1; }
$l7 = ($l0 + 40) & 0xFFFFFFFF;
F2663::run($l5, ($l1 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l6 - $l4) ? $v64 : __sub64($l6, $l4)));
do {
do {
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t7 = ($t6 !== 0);
if ($t7) { break 1; }
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t8;
__storeI64($l3, $l6);
$t9 = __ltu64(($l2 & 9223372036854775807), 9218868437227405312);
if ($t9) { break 2; }
__storeI328($l0 + 8, 0);
__storeI328($l0 + 72, 7);
__storeI64($l0 + 64, $l4);
__storeI328($l0, 1);
$t10 = __loadI64(0 + 1232992);
__storeI64($l7, $t10);
$t11 = __loadI64(0 + 1233000);
__storeI64($l7 + 8, $t11);
$t12 = __loadI64(0 + 1233008);
__storeI64($l7 + 16, $t12);
break 4;
} while (false);
__storeI328($l0 + 8, 0);
__storeI328($l0 + 72, 7);
__storeI64($l0 + 64, $l4);
__storeI328($l0, 1);
$t13 = __loadI64(0 + 1232992);
__storeI64($l7, $t13);
$t14 = __loadI64(0 + 1233000);
__storeI64($l7 + 8, $t14);
$t15 = __loadI64(0 + 1233008);
__storeI64($l7 + 16, $t15);
break 3;
} while (false);
__storeI64($l0 + 8, $l2);
__storeI328($l0, 0);
break 2;
} while (false);
F48::run(222625019, 28);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l5 + 16) & 0xFFFFFFFF;
}
}
