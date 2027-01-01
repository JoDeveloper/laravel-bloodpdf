<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F20 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0;
$l6 = 0;
$l5 = (($l3 >> 32) & 4294967295);
$l6 = (($l1 >> 32) & 4294967295);
$t0 = __add64((__add64(((\is_int($v64 = $l5 * $l6) ? $v64 : __mul64($l5, $l6))), ((\is_int($v64 = $l2 * $l3) ? $v64 : __mul64($l2, $l3))))), ((\is_int($v64 = $l4 * $l1) ? $v64 : __mul64($l4, $l1))));
$l3 = $l3 & 4294967295;
$l1 = $l1 & 4294967295;
$l2 = (\is_int($v64 = $l3 * $l1) ? $v64 : __mul64($l3, $l1));
$l3 = __add64(((($l2 >> 32) & 4294967295)), ((\is_int($v64 = $l3 * $l6) ? $v64 : __mul64($l3, $l6))));
$l1 = __add64(($l3 & 4294967295), ((\is_int($v64 = $l5 * $l1) ? $v64 : __mul64($l5, $l1))));
__storeI64($l0 + 8, __add64((__add64($t0, ((($l3 >> 32) & 4294967295)))), ((($l1 >> 32) & 4294967295))));
__storeI64($l0, ($l1 << (32 & 63)) | ($l2 & 4294967295));
}
}
