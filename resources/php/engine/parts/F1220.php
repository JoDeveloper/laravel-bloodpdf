<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1220 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
do {
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t0;
$t1 = (((int)(($l1 === 0))) === 0);
if ($t1) { break 1; }
$s0 = 1;
return $s0;
} while (false);
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : __add64($l1, -1));
__storeI64($l0 + 8, $l1);
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t3 = __loadI6432U((($t2 + (((($l1 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
return $t3 << (32 & 63);
}
}
