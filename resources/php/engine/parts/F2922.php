<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2922 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
$l3 = ($l0 + 8) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l1 === 0);
if ($t1) { break 2; }
$t2 = __loadI32($l3);
$t3 = __loadI64($l3 + 8);
$t4 = __loadI64($l3 + 16);
F3099::run($t2, $t3, $t4);
$l1 = __add64($l1, -1);
$l3 = ($l3 + 32) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F85::run($l0);
} while (false);
}
}
