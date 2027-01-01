<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2194 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
$t0 = __loadI328U($l0 + 54);
$t1 = $t0;
if ($t1) { break 1; }
F98::run($l1, 1094817, 3);
__storeI328($l0 + 54, 1);
} while (false);
do {
do {
$t2 = __loadI328U($l0 + 53);
$t3 = ($t2 !== 1);
if ($t3) { break 1; }
$t4 = __loadI32($l0 + 48);
$t5 = ($t4 !== $l2);
if ($t5) { break 1; }
$t6 = __loadF64($l0 + 24);
$t7 = ($t6 == $l3);
if ($t7) { break 2; }
} while (false);
F98::run($l1, 1061517, 2);
F666::run($l1, $l2);
F99::run($l1, 32);
F1424::run($l1, $l3);
F98::run($l1, 1094163, 4);
__storeI32($l0 + 48, $l2);
__storeI328($l0 + 53, 1);
__storeF64($l0 + 24, $l3);
} while (false);
}
}
