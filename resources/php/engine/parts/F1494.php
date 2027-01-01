<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1494 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0;
$l4 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = __loadI328U($l1);
$t1 = $t0;
if ($t1) { break 1; }
$l5 = 0;
$l6 = 0;
break 2;
} while (false);
F1466::run(($l4 + 40) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t2 = __loadI328U($l4 + 88);
$l7 = $t2;
$t3 = __loadF64($l4 + 80);
$l8 = $t3;
$t4 = __loadF64($l4 + 72);
$l9 = $t4;
$t5 = __loadI328U($l4 + 64);
$l1 = $t5;
$t6 = __loadI328U($l4 + 40);
$t7 = __loadF64($l4 + 48);
$t8 = __loadF64($l4 + 56);
F1468::run(($l4 + 24) & 0xFFFFFFFF, $t6, $t7, $t8, $l2, $l3);
$l5 = 0;
$l6 = 0;
$t9 = __loadI64($l4 + 24);
$t10 = ($t9 !== 1);
if ($t10) { break 1; }
$t11 = __loadI64($l4 + 32);
$l10 = $t11;
F1468::run(($l4 + 8) & 0xFFFFFFFF, $l1, $l9, $l8, $l2, $l3);
$l5 = 0;
$l6 = 0;
$t12 = __loadI64($l4 + 8);
$t13 = ($t12 !== 1);
if ($t13) { break 1; }
$t14 = __loadI64($l4 + 16);
$l1 = $l7 | ((int)(((\unpack('e', \pack('q', $t14))[1]) > (\unpack('e', \pack('q', $l10))[1]))));
$l6 = ($l1 & 1) ? 0 : $l10;
$l5 = (($l1 ^ 4294967295)) & 1;
} while (false);
__storeI64($l0, $l5);
__storeI64($l0 + 8, $l6);
$__bloodpdfEngineG0 = ($l4 + 96) & 0xFFFFFFFF;
}
}
