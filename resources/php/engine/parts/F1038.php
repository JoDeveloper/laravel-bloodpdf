<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1038 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
$t0 = F1039::run($l1);
$l3 = $t0;
$t1 = (((int)(($l3 <= (0.014443844)))) === 0);
if ($t1) { break 1; }
F1040::run(($l2 + 12) & 0xFFFFFFFF, $l1);
F1040::run($l0, ($l2 + 12) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t2 = (((int)(($l3 > (0.83077)))) === 0);
if ($t2) { break 1; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0, $t3);
break 2;
} while (false);
F1040::run($l0, $l1);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 16) & 0xFFFFFFFF;
}
}
