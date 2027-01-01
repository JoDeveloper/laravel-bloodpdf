<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2067 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l7 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
do {
$t0 = __loadF64($l4 + 16);
$t1 = ($t0 <= (0.0));
if ($t1) { break 1; }
$t2 = __loadF64($l4 + 24);
$t3 = ($t2 <= (0.0));
if ($t3) { break 1; }
$t4 = __loadI328U($l5 + 3);
$t5 = (($t4 & 255) === 0);
if ($t5) { break 1; }
do {
$t6 = __loadI64($l2 + 8);
$t7 = ($t6 !== 0);
if ($t7) { break 1; }
F98::run($l2, 1093804, 32);
F1529::run($l2, $l6 * (4.166666667249075E-8));
F98::run($l2, 1094033, 4);
} while (false);
do {
$t8 = __loadI328U($l1 + 272);
$t9 = ($t8 !== 1);
if ($t9) { break 1; }
F1048::run($l3, $l2);
F98::run($l2, 1094910, 14);
} while (false);
__fill($__bloodpdfEngineM, $l7, 0, 64);
__storeI64($l7 + 40, -4647714812233515008);
__storeI64($l7 + 32, -4647714812233515008);
F1400::run($l0, $l1, $l2, $l3, $l4, $l7, $l5, $l6);
$t10 = __loadI328U($l1 + 272);
$t11 = ($t10 !== 1);
if ($t11) { break 1; }
F98::run($l2, 1094905, 4);
} while (false);
$__bloodpdfEngineG0 = ($l7 + 64) & 0xFFFFFFFF;
}
}
