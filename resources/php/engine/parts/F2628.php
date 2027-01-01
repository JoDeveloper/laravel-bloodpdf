<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2628 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$t0 = F2151::run($l1);
$l3 = $t0;
__storeI6432($l0 + 8, (($l3 >> 32) & 4294967295));
__storeI64($l0, __shru64($l3, ((\is_int($v64 = $l2 * 56) ? $v64 : __mul64($l2, 56)))));
}
}
