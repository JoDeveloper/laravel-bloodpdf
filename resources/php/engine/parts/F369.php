<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F369 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
F370::run($l0, $l1);
do {
if (($addr = $l0 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1 = ($t0 === 0);
if ($t1) { break 1; }
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t2;
$t3 = F74::run($l1, 1, 3740981143);
$l1 = $t3;
__storeI32($l0 + 8, 0);
__storeI64($l0, 0);
__storeI648($l1, $l2);
} while (false);
}
}
