<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2487 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l1 = (\is_int($v64 = $l1 + 1) ? $v64 : __add64($l1, 1));
$l0 = ($l0 + 24) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : __add64($l1, -1));
$t0 = (((int)(($l1 === 0))) === 0);
if ($t0) { break 1; }
$s0 = 0;
return $s0;
} while (false);
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t1;
$l4 = ($l0 + 64) & 0xFFFFFFFF;
$l0 = $l4;
$t2 = ($l3 !== $l2);
if ($t2) { continue 1; }
break;
}
$t3 = __loadI648U((($l4 + 4294967208) & 0xFFFFFFFF) + 56);
return ($t3 << (8 & 63)) | 1;
}
}
