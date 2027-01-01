<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F494 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0.0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = __loadI32((($l0 + 88) & 0xFFFFFFFF));
F111::run($l2, $t0, ($l1 + 2000) & 0xFFFFFFFF);
$t1 = F517::run($l0, $l1, 0, 1);
$t2 = __loadF64($l2 + 24);
$l3 = $t1 + $t2;
$t3 = __loadI64($l0 + 40);
$l4 = $t3;
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = ((__mul32((($l5 & 0xFFFFFFFF)), 104)) + 103) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l4 === $l5);
if ($t4) { break 2; }
$l5 = __add64($l5, 1);
$t5 = __loadI32($l0 + 32);
$l7 = $t5;
$l8 = ($l7 + $l6) & 0xFFFFFFFF;
$l9 = ($l6 + 104) & 0xFFFFFFFF;
$l6 = $l9;
$t6 = __loadI328U($l8);
$t7 = (($t6 & 16) === 0);
if ($t7) { continue 1; }
break;
}
$t8 = F517::run(((($l7 + $l9) & 0xFFFFFFFF) + 4294967089) & 0xFFFFFFFF, $l1, 1, 0);
$t9 = F152::run($l3, $t8);
$l3 = $t9;
continue 2;
} while (false);
break;
}
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return $l3;
}
}
