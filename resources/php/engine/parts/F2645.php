<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2645 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l6 = 0;
$l7 = 0;
do {
$t0 = __ltu64($l1, (__add64($l3, 4)));
if ($t0) { break 1; }
$l0 = ($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l6 = __add64((__sub64($l1, $l3)), -4);
$l7 = ($l3 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = __ltu64($l6, $l2);
if ($t1) { break 2; }
do {
$t2 = __loadI32($l0);
$t3 = ($t2 !== $l4);
if ($t3) { break 1; }
$t4 = __loadI32((($l0 + $l7) & 0xFFFFFFFF));
$t5 = ($t4 !== $l5);
if ($t5) { break 1; }
$l1 = $l2;
break 3;
} while (false);
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l2 = __add64($l2, 1);
continue 1;
}
} while (false);
return $l1;
}
}
