<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2732 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = __ltu64($l3, 27);
if ($t0) { break 2; }
$l3 = __add64($l3, -27);
$t1 = F2735::run($l0, $l1, $l2, 7450580596923828125, 0);
$l2 = $t1;
continue 1;
}
} while (false);
do {
$t2 = ($l3 === 0);
if ($t2) { break 1; }
$t3 = __loadI64((((((($l3 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) + 1287592) & 0xFFFFFFFF));
$t4 = F2735::run($l0, $l1, $l2, $t3, 0);
$l2 = $t4;
} while (false);
return $l2;
}
}
