<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2725 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l2 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = __loadI64((((((($l1 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) + 1276952) & 0xFFFFFFFF));
F20::run($l2, __sub64($t0, (((int)(__ltu64(((\is_int($v64 = $l1 + -398) ? $v64 : __add64($l1, -398))), -56))))), 0, $l0, 0);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t1;
$__bloodpdfEngineG0 = ($l2 + 16) & 0xFFFFFFFF;
return $l1;
}
}
