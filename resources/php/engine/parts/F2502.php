<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2502 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l7 = 0;
$l7 = ($l0 + 688) & 0xFFFFFFFF;
if (($addr = $l0 + 832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2267::run($l7, $t0, ($l0 + 712) & 0xFFFFFFFF, $l1);
F98::run($l7, 1093517, 3);
do {
$t1 = ($l3 === 0);
if ($t1) { break 1; }
F212::run($l7, $l2, $l3);
F99::run($l7, 32);
} while (false);
$l0 = $l6 & 1;
F98::run($l7, ($l0) ? 1092305 : 1092338, ($l0) ? 29 : 8);
F726::run($l7, $l5);
F98::run($l7, 1094050, 11);
F212::run($l7, $l4, $l5);
F98::run($l7, 1094075, 18);
}
}
