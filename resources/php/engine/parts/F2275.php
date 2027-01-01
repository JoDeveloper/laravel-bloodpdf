<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2275 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
$t0 = __loadI64((($l0 + 2864) & 0xFFFFFFFF));
$t1 = ($t0 === 0);
if ($t1) { break 1; }
if (($addr = $l0 + 2856) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = $t2;
if (($addr = $l0 + 2792) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$t4 = __loadI328U((($l0 + 2793) & 0xFFFFFFFF));
F334::run($t3, $t4, $l1);
} while (false);
}
}
