<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2973 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$t0 = __loadI32($l0);
$l1 = $t0;
$l2 = ($l1 + 32) & 0xFFFFFFFF;
$t1 = __loadI64($l0 + 8);
$l3 = $t1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l3 === 0);
if ($t2) { break 2; }
$t3 = __loadI32($l2);
$t4 = __loadI64($l2 + 8);
$t5 = __loadI64($l2 + 16);
F2974::run($t3, $t4, $t5);
$l3 = __add64($l3, -1);
$l2 = ($l2 + 144) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F85::run($l1);
}
}
