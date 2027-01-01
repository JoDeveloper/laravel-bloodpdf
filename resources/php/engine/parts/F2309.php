<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2309 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l6 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
F97::run(($l6 + 8) & 0xFFFFFFFF, __add64((__add64($l2, $l4)), 96));
F98::run(($l6 + 8) & 0xFFFFFFFF, 1093505, 3);
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
F214::run(($l6 + 8) & 0xFFFFFFFF, $l1, $l2);
F99::run(($l6 + 8) & 0xFFFFFFFF, 32);
} while (false);
do {
do {
$t1 = (($l5 & 1) === 0);
if ($t1) { break 1; }
F98::run(($l6 + 8) & 0xFFFFFFFF, 1092293, 29);
break 2;
} while (false);
F98::run(($l6 + 8) & 0xFFFFFFFF, 1092326, 8);
} while (false);
F666::run(($l6 + 8) & 0xFFFFFFFF, $l4);
F98::run(($l6 + 8) & 0xFFFFFFFF, 1094038, 11);
F214::run(($l6 + 8) & 0xFFFFFFFF, $l3, $l4);
F98::run(($l6 + 8) & 0xFFFFFFFF, 1055299, 10);
$t2 = __loadI64($l6 + 24);
__storeI64($l0 + 16, $t2);
$t3 = __loadI64($l6 + 16);
__storeI64($l0 + 8, $t3);
$t4 = __loadI64($l6 + 8);
__storeI64($l0, $t4);
$__bloodpdfEngineG0 = ($l6 + 32) & 0xFFFFFFFF;
}
}
