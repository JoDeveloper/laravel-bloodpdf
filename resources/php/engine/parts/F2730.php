<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2730 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l6 = ($__bloodpdfEngineG0 - 384) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
__fill($__bloodpdfEngineM, ($l6 + 32) & 0xFFFFFFFF, 0, 352);
__storeI64($l6 + 16, 0);
__storeI64($l6 + 24, $l4);
$t0 = F2731::run(($l6 + 32) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, ($l6 + 24) & 0xFFFFFFFF, ($l6 + 16) & 0xFFFFFFFF);
$l3 = $t0;
do {
do {
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t1;
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = (\is_int($v64 = $l2 + $t2) ? $v64 : __add64($l2, $t2));
$t3 = ($l4 <= 309);
if ($t3) { break 1; }
$l5 = INF;
break 2;
} while (false);
do {
$t4 = ($l4 >= -323);
if ($t4) { break 1; }
$l5 = 0.0;
break 2;
} while (false);
__storeI64($l6 + 8, 44);
__storeI32($l6, ($l6 + 32) & 0xFFFFFFFF);
$t5 = F2732::run($l6, $l3, $l2, $l5);
$l5 = $t5;
} while (false);
$__bloodpdfEngineG0 = ($l6 + 384) & 0xFFFFFFFF;
return $l5;
}
}
