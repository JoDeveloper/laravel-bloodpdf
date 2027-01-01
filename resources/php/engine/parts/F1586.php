<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1586 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l3 = $l2;
$t0 = ($l1 !== $l3);
if ($t0) { break 1; }
$l3 = $l1;
break 3;
} while (false);
$t1 = __loadI328S($l0);
$l4 = $t1;
$t2 = (__s32($l4) < __s32(0));
if ($t2) { break 2; }
$t3 = ($l4 === 63);
if ($t3) { break 2; }
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l2 = __add64($l3, 1);
$t4 = (($l4 & 255) !== 45);
if ($t4) { continue 1; }
break;
}
} while (false);
return (int)(!__ltu64($l3, $l1));
}
}
