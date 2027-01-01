<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2649 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
do {
$t0 = __ltu64($l3, 9);
if ($t0) { break 1; }
$t1 = __ltu64($l1, $l3);
if ($t1) { break 1; }
$l4 = __sub64($l1, $l3);
$l5 = 0;
$t2 = __loadI328U($l2);
$l6 = $t2 & 255;
$l7 = ((($l3 & 0xFFFFFFFF)) + 4294967295) & 0xFFFFFFFF;
$t3 = __loadI328U((($l2 + $l7) & 0xFFFFFFFF));
$l8 = $t3 & 255;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = __ltu64($l4, $l5);
if ($t4) { break 2; }
do {
$t5 = __loadI328U($l0);
$t6 = ($t5 !== $l6);
if ($t6) { break 1; }
$t7 = __loadI328U((($l0 + $l7) & 0xFFFFFFFF));
$t8 = ($t7 !== $l8);
if ($t8) { break 1; }
$t9 = F2648::run($l0, $l3, $l2, $l3);
$t10 = (($t9 & 1) === 0);
if ($t10) { break 1; }
$l1 = $l5;
break 3;
} while (false);
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l5 = __add64($l5, 1);
continue 1;
}
} while (false);
return $l1;
}
}
