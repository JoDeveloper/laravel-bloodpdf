<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2618 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l2 = __divu64($l1, 100000000);
$t0 = F2151::run(($l2 & 0xFFFFFFFF));
$l3 = $t0;
$t1 = F2151::run(((__add64(((\is_int($v64 = $l2 * 4194967296) ? $v64 : __mul64($l2, 4194967296))), $l1)) & 0xFFFFFFFF));
__storeI64($l0 + 8, $t1);
__storeI64($l0, $l3);
}
}
