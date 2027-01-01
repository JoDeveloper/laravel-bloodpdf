<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2414 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l7 = 0;
$t0 = F280::run($l0, 624, 4259886273);
$l7 = $t0;
__storeF64($l7 + 48, $l5);
__storeI32($l7 + 40, $l4);
__storeF64($l7 + 32, $l2);
__storeF64($l7 + 24, $l3);
__storeF64($l7 + 16, $l2);
__storeF64($l7 + 8, $l1);
$l4 = $l6 & 255;
__storeI328($l7 + 56, ($l4) ? $l6 : 2);
__storeI328($l7, ($l4) ? 23 : 22);
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, (\is_int($v64 = $t1 + 1) ? $v64 : __add64($t1, 1)));
}
}
