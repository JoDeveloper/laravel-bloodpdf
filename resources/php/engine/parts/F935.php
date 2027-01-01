<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F935 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = $l3 & 65535;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t0 = (((int)(($l1 === 0))) === 0);
if ($t0) { break 1; }
$s0 = 0;
return $s0;
} while (false);
do {
do {
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t2 = ($t1 !== $l2);
if ($t2) { break 1; }
$t3 = __loadI3216U((($l0 + 4) & 0xFFFFFFFF));
$t4 = ($t3 === $l3);
if ($t4) { break 2; }
} while (false);
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : __add64($l1, -1));
$l0 = ($l0 + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t5 = __loadI6416U($l0 + 6);
return ($t5 << (16 & 63)) | 1;
}
}
