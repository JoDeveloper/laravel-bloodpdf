<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1902 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = 0.0;
do {
$t0 = ($l4 >= 32);
if ($t0) { break 1; }
do {
$t1 = __loadI328U($l0 + 102);
$t2 = ($t1 !== 3);
if ($t2) { break 1; }
F413::run($l5, $l0, $l1, $l2, $l3);
$t3 = __loadF64($l5 + 16);
$l6 = $t3;
break 2;
} while (false);
$l7 = ($l4 + 1) & 0xFFFFFFFF;
$t4 = __loadI64($l0 + 40);
$l8 = $t4;
$l6 = 0.0;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = ($l8 === 0);
if ($t5) { break 2; }
$t6 = __loadI32($l0 + 32);
$t7 = F1902::run(($t6 + $l4) & 0xFFFFFFFF, $l1, $l2, $l3, $l7);
$l9 = $t7;
$l6 = (($l9 > $l6)) ? $l9 : $l6;
$l8 = __add64($l8, -1);
$l4 = ($l4 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
return $l6;
}
}
