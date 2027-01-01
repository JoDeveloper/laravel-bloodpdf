<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1415 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
$t0 = $l2;
if ($t0) { break 1; }
F98::run($l1, 1094917, 14);
return;
} while (false);
F98::run($l1, 1093466, 15);
if (($addr = $l0 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F726::run($l1, $t1);
F98::run($l1, 1094963, 8);
$t2 = F74::run(($l0 + 48) & 0xFFFFFFFF, 4, 877220337);
__storeI32($t2, $l2);
}
}
