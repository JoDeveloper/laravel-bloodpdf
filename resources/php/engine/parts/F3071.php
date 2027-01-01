<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F3071 {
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
$l1 = __add64($l1, -1);
F3021::run($l0);
$l0 = ($l0 + 176) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F85::run($l2);
}
}
