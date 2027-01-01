<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1083 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
do {
do {
$t0 = __loadI328U($l0 + 102);
$t1 = ($t0 !== 6);
if ($t1) { break 1; }
$t2 = __loadI64($l0 + 40);
$l1 = __add64($t2, 1);
$l2 = 103;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = __add64($l1, -1);
$t3 = ($l1 === 0);
if ($t3) { break 2; }
$t4 = __loadI32($l0 + 32);
$l3 = ($t4 + $l2) & 0xFFFFFFFF;
$l4 = 1;
$l2 = ($l2 + 104) & 0xFFFFFFFF;
$t5 = __loadI328U($l3);
$t6 = ($t5 === 1);
if ($t6) { break 3; }
continue 1;
}
} while (false);
$l4 = 0;
} while (false);
return $l4;
}
}
