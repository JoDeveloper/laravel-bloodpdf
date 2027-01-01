<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2495 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0.0;
$l6 = 0;
do {
$l5 = $l3 - $l1;
$t0 = $l5 * $l5;
$l5 = $l4 - $l2;
$t1 = (((int)((($t0 + ($l5 * $l5)) > (1.0E-8)))) === 0);
if ($t1) { break 1; }
$t2 = F280::run($l0, 72, 2188456909);
$l6 = $t2;
__storeI64($l6 + 16, 0);
__storeF64($l6 + 8, $l2);
__storeF64($l6, $l1);
__storeI328($l6 + 64, 0);
__storeI64($l6 + 24, 0);
__storeI64($l6 + 32, 0);
__storeI64($l6 + 40, 0);
__storeF64($l6 + 56, $l4);
__storeF64($l6 + 48, $l3);
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, (\is_int($v64 = $t3 + 1) ? $v64 : __add64($t3, 1)));
} while (false);
}
}
