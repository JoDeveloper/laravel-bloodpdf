<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F3093 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t0;
do {
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2 = ($t1 !== 0);
if ($t2) { break 1; }
$t3 = __loadI32((($l1 + 32) & 0xFFFFFFFF));
$t4 = __loadI64((($l1 + 40) & 0xFFFFFFFF));
$t5 = __loadI64((($l1 + 48) & 0xFFFFFFFF));
F473::run($t3, $t4, $t5);
} while (false);
F85::run($l1);
}
}
