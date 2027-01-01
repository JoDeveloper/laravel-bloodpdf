<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1258 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
do {
$t0 = ($l0 > 65535);
if ($t0) { break 1; }
$l1 = 4294967295;
$l2 = 1223248;
$l3 = 32;
$l4 = $l0 & 65535;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l3 === 0);
if ($t1) { break 2; }
$l3 = __add64($l3, -1);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t2 = __loadI3216U($l2);
$l5 = $t2;
$l2 = ($l2 + 2) & 0xFFFFFFFF;
$t3 = ($l5 !== $l4);
if ($t3) { continue 1; }
break;
}
$t4 = __loadI3216U(((((($l1 ^ 1) << (1 & 31)) & 0xFFFFFFFF) + 1223248) & 0xFFFFFFFF));
$l0 = $t4;
} while (false);
return $l0;
}
}
