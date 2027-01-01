<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2202 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = !__ltu64(((\is_int($v64 = $l1 + 1) ? $v64 : __add64($l1, 1))), $t0);
if ($t1) { break 1; }
F1839::run($l0);
return;
} while (false);
F452::run($l0, $l1);
}
}
