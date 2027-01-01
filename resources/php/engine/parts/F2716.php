<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2716 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
do {
$l4 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
$t0 = !(($l4 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$t1 = __loadI328U((($l1 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l4 = ((($t1 + 4294967253) & 0xFFFFFFFF) & 253) ? $l4 : ((\is_int($v64 = $l3 + 2) ? $v64 : __add64($l3, 2)));
} while (false);
$t2 = F2717::run($l1, $l2, $l4);
$l3 = $t2;
$l1 = (int)(($l3 === $l4));
__storeI64($l0 + 8, ($l1) ? 0 : $l3);
__storeI64($l0, ($l1) ? ((($l3 === $l2)) ? 1 : 2) : 0);
}
}
