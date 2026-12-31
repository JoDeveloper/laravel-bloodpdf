<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1426 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F59::run(($l2 + 24) & 0xFFFFFFFF, $l1);
$l3 = 0;
__storeI64($l2 + 64, 0);
__storeI32($l2 + 52, 0);
__storeI32($l2 + 48, 302843);
$t0 = __loadI64($l2 + 40);
$l4 = $t0;
__storeI64($l2 + 88, $l4);
$t1 = __loadI64($l2 + 32);
__storeI64($l2 + 80, $t1);
$t2 = __loadI64($l2 + 24);
__storeI64($l2 + 72, $t2);
__storeI64($l2 + 56, 1);
$t3 = F76::run(($l2 + 72) & 0xFFFFFFFF, ($l2 + 48) & 0xFFFFFFFF);
$l5 = $t3;
do {
$t4 = ($l4 < 1);
if ($t4) { break 1; }
F61::run(($l2 + 72) & 0xFFFFFFFF);
} while (false);
do {
do {
$t5 = (($l5 & 1) === 0);
if ($t5) { break 1; }
$l4 = 0;
break 2;
} while (false);
F1012::run(($l2 + 8) & 0xFFFFFFFF, $l1, 0.0, 1.0);
$l4 = 0;
$t6 = __loadI64($l2 + 8);
$t7 = ($t6 !== 1);
if ($t7) { break 1; }
$t8 = __loadI64($l2 + 16);
$l6 = \unpack('e', \pack('q', $t8))[1];
$l1 = (int)(($l6 < (0.0)));
$l4 = ($l1) ? 0 : (\unpack('q', \pack('e', ($l6 * (0.75))))[1]);
$l3 = ($l1 ^ 1);
} while (false);
__storeI64($l0 + 8, $l4);
__storeI64($l0, $l3);
$__bloodpdfEngineG0 = ($l2 + 96) & 0xFFFFFFFF;
}
}
