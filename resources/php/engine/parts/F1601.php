<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1601 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l3 = ($l0 + 776) & 0xFFFFFFFF;
$t0 = __loadI64($l1 + 152);
$l4 = $t0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l0 = 4294967295;
do {
do {
$t1 = ($l2 === 4294967295);
if ($t1) { break 1; }
$t2 = !__ltu64($l2, $l4);
if ($t2) { break 1; }
$t3 = F534::run($l3, $l2);
$t4 = (($t3 & 1) === 0);
if ($t4) { break 2; }
$l0 = $l2;
} while (false);
$s0 = $l0;
return $s0;
} while (false);
$t5 = __loadI32($l1 + 144);
$t6 = __loadI32((($t5 + (__mul32($l2, 28))) & 0xFFFFFFFF));
$l2 = $t6;
continue 1;
}
return $s0;
}
}
