<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2981 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$t0 = __loadI64($l0 + 8);
$l1 = $t0;
$t1 = __loadI32($l0);
$l2 = $t1;
$l0 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l1 === 0);
if ($t2) { break 2; }
$t3 = __loadI32($l0);
$t4 = __loadI64($l0 + 8);
$t5 = __loadI64($l0 + 16);
F3029::run($t3, $t4, $t5);
$l1 = __add64($l1, -1);
$l0 = ($l0 + 48) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F85::run($l2);
}
}
