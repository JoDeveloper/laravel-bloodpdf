<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1689 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
do {
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
$l3 = __add64($l2, -1);
$t1 = !__ltu64($l3, $l1);
if ($t1) { break 1; }
$t2 = __loadI32((((($l0 + (__mul32((($l3 & 0xFFFFFFFF)), 96))) & 0xFFFFFFFF) + 72) & 0xFFFFFFFF));
$t3 = ($t2 === $l2);
if ($t3) { break 2; }
} while (false);
$l0 = ($l0 + 72) & 0xFFFFFFFF;
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t4 = ($l1 !== $l3);
if ($t4) { break 1; }
$s0 = $l1;
return $s0;
} while (false);
$t5 = __loadI32($l0);
$t6 = ($t5 === $l2);
if ($t6) { break 2; }
$l0 = ($l0 + 96) & 0xFFFFFFFF;
$l3 = __add64($l3, 1);
continue 1;
}
} while (false);
return $l3;
}
}
