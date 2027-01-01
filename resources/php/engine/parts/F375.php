<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F375 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l2 = ($l0 + 72) & 0xFFFFFFFF;
$l0 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l1 === 0);
if ($t0) { break 2; }
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t1;
$l0 = (($l3 > $l0)) ? $l3 : $l0;
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : __add64($l1, -1));
$l2 = ($l2 + 96) & 0xFFFFFFFF;
continue 1;
}
} while (false);
return $l0;
}
}
