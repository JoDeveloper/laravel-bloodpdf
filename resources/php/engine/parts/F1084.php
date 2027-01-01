<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1084 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
do {
do {
$t0 = ($l1 >= 32);
if ($t0) { break 1; }
$l2 = 1;
$t1 = F1083::run($l0);
$t2 = $t1 & 1;
if ($t2) { break 2; }
$t3 = __loadI328U($l0 + 102);
$t4 = $t3;
if ($t4) { break 1; }
$l3 = ($l1 + 1) & 0xFFFFFFFF;
$t5 = __loadI64($l0 + 40);
$l4 = __add64($t5, 1);
$l1 = 4294967192;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = __add64($l4, -1);
$t6 = ($l4 === 0);
if ($t6) { break 2; }
$l2 = 1;
$t7 = __loadI32($l0 + 32);
$l1 = ($l1 + 104) & 0xFFFFFFFF;
$t8 = F1084::run(($t7 + $l1) & 0xFFFFFFFF, $l3);
$t9 = $t8 & 1;
if ($t9) { break 3; }
continue 1;
}
} while (false);
$l2 = 0;
} while (false);
return $l2;
}
}
