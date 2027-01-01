<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2528 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l7 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
do {
do {
$l6 = $l6 & 255;
$t0 = ($l6 !== 1);
if ($t0) { break 1; }
F2132::run(($l7 + 8) & 0xFFFFFFFF, $l4, $l5, 1, ($l0 + 280) & 0xFFFFFFFF);
if (($addr = $l7 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t1;
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t2;
F2502::run($l0, $l1, $l2, $l3, (($l5 === 0)) ? 1298688 : $l6, $l5, 1);
if (($addr = $l7 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t4 = ($t3 === 0);
if ($t4) { break 2; }
F85::run($l6);
break 2;
} while (false);
F2502::run($l0, $l1, $l2, $l3, $l4, $l5, (int)(($l6 === 2)));
} while (false);
$__bloodpdfEngineG0 = ($l7 + 32) & 0xFFFFFFFF;
}
}
